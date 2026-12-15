<?php

declare(strict_types=1);

namespace Clockster\Tests;

use Clockster\Client;
use Clockster\Generated\Enum\WebhooksEvent;
use Clockster\Http\Response;
use Clockster\Webhooks;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * Event names are an open set: one this release does not know is read, sent back and verified as
 * the string it is.
 */
#[CoversNothing]
final class WebhookEventTest extends TestCase
{
    private const UNKNOWN = 'payroll.exploded';

    public function testAnUnknownEventIsReadAndSentBackUnrefused(): void
    {
        $endpoint = [
            'id' => 5,
            'title' => null,
            'url' => 'https://example.test/hook',
            'contact_email' => null,
            'secret' => '****abcd',
            'events' => [WebhooksEvent::TASK_DELETED, self::UNKNOWN],
            'auth' => ['type' => 'none', 'username' => null],
            'active' => true,
            'health' => [],
        ];
        $transport = new RecordingTransport(
            new Response(200, (string) json_encode(['data' => $endpoint])),
            new Response(200, (string) json_encode(['data' => $endpoint])),
        );
        $clockster = new Client('token', transport: $transport, validate: true);

        $read = $clockster->webhooks->get(5)['data'];

        $clockster->webhooks->update(5, [
            'url' => $read['url'],
            'events' => $read['events'],
            'active' => $read['active'],
        ]);

        self::assertSame(['task.deleted', self::UNKNOWN], $read['events']);
        self::assertSame(['task.deleted', self::UNKNOWN], $transport->body(1)['events']);
    }

    public function testAPlainStringFiltersDeliveries(): void
    {
        $transport = RecordingTransport::answering('{"data":[],"links":{},"meta":{}}');

        (new Client('token', transport: $transport))->webhooks->deliveries->list(events: [$this->named()]);

        self::assertSame(self::UNKNOWN, $transport->query()['events']);
    }

    public function testAnUnknownEventIsVerifiedAndAnswered(): void
    {
        $body = '{"id":9,"event":"' . self::UNKNOWN . '","occurred_at":"2026-12-15T09:00:00+00:00","data":{}}';
        $timestamp = gmdate('Y-m-d\TH:i:sP');
        $signature = 'sha256=' . hash_hmac('sha256', $timestamp . '.' . $body, 'whsec_test');

        $event = Webhooks::verify($body, $signature, $timestamp, 'whsec_test');

        $handled = match ($event['event']) {
            WebhooksEvent::USER_CREATED, WebhooksEvent::USER_UPDATED => 'user',
            default => $event['event'],
        };

        self::assertSame(self::UNKNOWN, $handled);
        self::assertNotContains(self::UNKNOWN, WebhooksEvent::values());
    }

    /** A string as a caller holds one, rather than a literal the analyser can see. */
    private function named(): string
    {
        return self::UNKNOWN;
    }
}
