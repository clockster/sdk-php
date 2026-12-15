<?php

declare(strict_types=1);

namespace Clockster\Tests;

use Clockster\Client;
use Clockster\Generated\Shapes;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Names an earlier release published still resolve, to the type that replaced them.
 *
 * @phpstan-import-type TimesheetDay from Shapes
 * @phpstan-import-type TimesheetsListRow from Shapes
 * @phpstan-import-type TimesheetsListRowPlanned from Shapes
 * @phpstan-import-type WebhookAuth from Shapes
 * @phpstan-import-type WebhookEndpointAuth from Shapes
 */
#[CoversNothing]
final class DeprecatedNamesTest extends TestCase
{
    public function testEveryRenamedShapeIsAnAliasOfItsNewName(): void
    {
        /** @var array<string, string> $renamed */
        $renamed = require __DIR__ . '/../scripts/renamed.php';
        $declared = (string) (new ReflectionClass(Shapes::class))->getDocComment();

        self::assertNotSame([], $renamed);

        foreach ($renamed as $old => $now) {
            self::assertStringContainsString(
                sprintf("* Deprecated: use %s.\n * @phpstan-type %s %s\n", $now, $old, $now),
                $declared,
                $old,
            );
            self::assertSame(1, substr_count($declared, '@phpstan-type ' . $old . ' '), $old);

            if (preg_match('/^\w+$/', $now) === 1) {
                self::assertStringContainsString('@phpstan-type ' . $now . ' ', $declared, $now);
            }
        }
    }

    public function testCodeWrittenAgainstTheOldNamesReadsTheNewAnswers(): void
    {
        $day = [
            'date' => '2026-12-01',
            'user' => ['id' => 7],
            'planned' => ['start' => null, 'end' => null],
        ];
        $transport = RecordingTransport::answering((string) json_encode([
            'data' => [$day],
            'meta' => ['users_per_page' => 50, 'next_cursor' => null],
        ]));

        $rows = (new Client('token', transport: $transport))->timesheets->listAll(
            dateFrom: '2026-12-01',
            dateTo: '2026-12-31',
        );

        foreach ($rows as $row) {
            self::assertSame('2026-12-01', $this->dateOf($row));
            self::assertSame('', $this->startOf($row['planned']));
        }

        self::assertSame('basic', $this->kindOf(['type' => 'basic', 'username' => null]));
    }

    /** @param TimesheetsListRow $row */
    private function dateOf(array $row): string
    {
        return $this->asNew($row)['date'];
    }

    /**
     * @param TimesheetsListRow $row
     *
     * @return TimesheetDay
     */
    private function asNew(array $row): array
    {
        return $row;
    }

    /** @param TimesheetsListRowPlanned|null $planned */
    private function startOf(?array $planned): string
    {
        return $planned['start'] ?? '';
    }

    /** @param WebhookEndpointAuth $auth */
    private function kindOf(array $auth): string
    {
        return $this->auth($auth)['type'];
    }

    /**
     * @param WebhookAuth $auth
     *
     * @return WebhookEndpointAuth
     */
    private function auth(array $auth): array
    {
        return $auth;
    }
}
