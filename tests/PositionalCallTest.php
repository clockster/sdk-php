<?php

declare(strict_types=1);

namespace Clockster\Tests;

use Clockster\Client;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * Calls written the 0.10.1 way, by position, against the methods that gained a parameter since.
 */
#[CoversNothing]
final class PositionalCallTest extends TestCase
{
    private const PAGE = '{"data":[],"links":{},"meta":{"next_cursor":null}}';

    public function testAttendanceKeepsIncludeInItsPlace(): void
    {
        $transport = RecordingTransport::answering(self::PAGE);
        $clockster = new Client('token', transport: $transport);

        $clockster->attendance->list('2026-12-01', '2026-12-31', 50, null, [7], [], [], [], ['user']);
        iterator_to_array($clockster->attendance->listAll('2026-12-01', '2026-12-31', 50, [7], [], [], [], ['user']));

        foreach ([0, 1] as $call) {
            self::assertSame('user', $transport->query($call)['include']);
            self::assertSame('7', $transport->query($call)['users']);
            self::assertArrayNotHasKey('updated_since', $transport->query($call));
        }
    }

    public function testWritesAndReadsKeepTheirArguments(): void
    {
        $transport = RecordingTransport::answering('{"data":{}}');
        $clockster = new Client('token', transport: $transport);

        $clockster->checklists->create(['checklists' => []]);
        $clockster->files->upload('bytes', 'agreement.pdf', 'agreement');
        $clockster->userRequests->get(5);

        self::assertArrayNotHasKey('Idempotency-Key', $transport->seen[0]->headers);
        self::assertStringContainsString('filename="agreement.pdf"', (string) $transport->seen[1]->body);
        self::assertStringContainsString("name=\"name\"\r\n\r\nagreement\r\n", (string) $transport->seen[1]->body);
        self::assertSame([], $transport->query(2));
    }
}
