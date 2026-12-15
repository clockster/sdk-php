<?php

declare(strict_types=1);

namespace Clockster\Generated;

use Clockster\Exception\ApiException;
use Clockster\Exception\InvalidBodyException;
use Clockster\Exception\TransportException;
use Clockster\Http\Caller;
use Generator;

/**
 * The operations of `$clockster->attendance`.
 *
 * @phpstan-import-type AttendanceInclude from Shapes
 * @phpstan-import-type AttendanceListResponse from Shapes
 * @phpstan-import-type AttendanceRecord from Shapes
 * @phpstan-import-type AttendanceRecordBody from Shapes
 * @phpstan-import-type AttendanceRecordResponse from Shapes
 * @phpstan-import-type AttendanceSource from Shapes
 * @phpstan-import-type AttendanceStatus from Shapes
 */
final class Attendance
{
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * List clock-ins.
     *
     * Marks inside a window of days, oldest first.
     *
     * **The window is required and capped at 90 days.** This is the largest table in the
     * product; an unbounded read of it has no plan that finishes. `date_from` and `date_to`
     * are plain dates matched against the clock the mark was stamped with, not against an
     * instant — a day means the same thing here as it does to the person who worked it.
     *
     * **`datetime` is the moment as it was recorded**, offset included — the stored wall clock
     * read in the stored zone, never shifted anywhere else. It is one field because it is one
     * fact: the wall clock is the value without its offset, and the zone is the offset. On the
     * rare row whose zone cannot be read it comes back with no offset at all, which is how you
     * see that the zone was not known.
     *
     * `status` is `in`, `out` or `break`, not the integer the column keeps.
     *
     * **Late marks are what `updated_since` is for.** A device that was offline uploads what it
     * recorded earlier, and a mark entered by hand is dated the day it is for, so either can
     * appear inside a window you have already read. Keep the window over the days that may
     * still change and pass the time of your last read: you get the marks written since.
     *
     * @param string $dateFrom Start of the window, inclusive (YYYY-MM-DD).
     * @param string $dateTo End of the window, inclusive (YYYY-MM-DD).
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $cursor The `meta.next_cursor` of the previous page. Omit it for the first. A cursor is bound to the filters it was issued under — change them and start again.
     * @param list<int> $users Only rows belonging to these people, by id.
     * @param list<int> $locations Only these locations, by id.
     * @param list<AttendanceStatus> $statuses Only rows in these states.
     * @param list<AttendanceSource> $sources Only marks recorded this way — a device, the mobile
     * app, or a person entering them by hand.
     * @param list<AttendanceInclude> $include Relations to load, comma-separated. Anything not
     * named is absent from the answer rather than null.
     * @param string|null $updatedSince Only marks written at or after this instant (ISO 8601), whatever day they are for; `created_at` says when each reached us, null on marks written before it was recorded. A mark's time and direction never change, but a device sending one again can rewrite its location and zone without changing `created_at`. A deleted mark is no longer listed, so polling cannot see a deletion: read the window again without `updated_since` and drop the ids it no longer lists.
     *
     * @return AttendanceListResponse
     *
     * @throws ApiException|TransportException
     */
    public function list(
        string $dateFrom,
        string $dateTo,
        ?int $perPage = null,
        ?string $cursor = null,
        array $users = [],
        array $locations = [],
        array $statuses = [],
        array $sources = [],
        array $include = [],
        ?string $updatedSince = null,
    ): array {
        /** @var AttendanceListResponse $answer */
        $answer = $this->caller->call(
            'GET',
            '/company/v3/attendance',
            [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'per_page' => $perPage,
                'cursor' => $cursor,
                'users' => $users,
                'locations' => $locations,
                'statuses' => $statuses,
                'sources' => $sources,
                'updated_since' => $updatedSince,
                'include' => $include,
            ],
        );

        return $answer;
    }

    /**
     * Every row of list(), a page at a time.
     *
     * A refused page is thrown where it was refused, so half a listing is never mistaken for the
     * whole of one. A cursor belongs to the filters it was issued under: change them and walk
     * again.
     *
     * @param string $dateFrom Start of the window, inclusive (YYYY-MM-DD).
     * @param string $dateTo End of the window, inclusive (YYYY-MM-DD).
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param list<int> $users Only rows belonging to these people, by id.
     * @param list<int> $locations Only these locations, by id.
     * @param list<AttendanceStatus> $statuses Only rows in these states.
     * @param list<AttendanceSource> $sources Only marks recorded this way — a device, the mobile
     * app, or a person entering them by hand.
     * @param list<AttendanceInclude> $include Relations to load, comma-separated. Anything not
     * named is absent from the answer rather than null.
     * @param string|null $updatedSince Only marks written at or after this instant (ISO 8601), whatever day they are for; `created_at` says when each reached us, null on marks written before it was recorded. A mark's time and direction never change, but a device sending one again can rewrite its location and zone without changing `created_at`. A deleted mark is no longer listed, so polling cannot see a deletion: read the window again without `updated_since` and drop the ids it no longer lists.
     *
     * @return \Generator<int, AttendanceRecord>
     *
     * @throws ApiException|TransportException
     */
    public function listAll(
        string $dateFrom,
        string $dateTo,
        ?int $perPage = null,
        array $users = [],
        array $locations = [],
        array $statuses = [],
        array $sources = [],
        array $include = [],
        ?string $updatedSince = null,
    ): Generator {
        $cursor = null;
        $seen = [];

        while (true) {
            $page = $this->list(
                dateFrom: $dateFrom,
                dateTo: $dateTo,
                perPage: $perPage,
                users: $users,
                locations: $locations,
                statuses: $statuses,
                sources: $sources,
                include: $include,
                updatedSince: $updatedSince,
                cursor: $cursor,
            );

            foreach ($page['data'] as $row) {
                yield $row;
            }

            $cursor = $page['meta']['next_cursor'] ?? null;

            // A cursor that repeats would page until the process is killed, which is worse
            // than stopping.
            if ($cursor === null || isset($seen[$cursor])) {
                return;
            }

            $seen[$cursor] = true;
        }
    }

    /**
     * Record attendance.
     *
     * Marks recorded by something you run — a turnstile of your own, a kiosk, your app.
     *
     * **`datetime` carries its own offset and is the only place time is stated** — send
     * `2026-08-10T09:03:00+05:00` and `09:03:00` goes on file with `+05:00` beside it. There
     * is no separate timezone field, and the offset is not optional: the wall clock and the
     * zone are read off that one value, so they cannot disagree. A mark may not be dated in the
     * future, nor more than 24 hours back: older than that is history being rewritten, and
     * lateness already computed against the day would move under it.
     *
     * `status` is `in`, `out` or `break`, and the answer echoes it back in those words, with
     * the moment as the instant it was recorded at — the same shapes the listing answers with.
     *
     * **A mark already on file for the same person, moment and direction is not written
     * again**, whether it repeats across two requests or inside one. There is no key you own
     * on this resource, so no promise of idempotency is made in general — but a retried upload
     * will not double somebody's day. The answer says `created` or `unchanged` per item, with
     * the id either way.
     *
     * The shift a mark belongs to is worked out afterwards, so `shift_id` is yours to send
     * only if you already know it.
     *
     * What each field is:
     *
     * - `attendance` — The marks to record, up to 100 a call.
     * - `attendance[].user_id` — The employee this belongs to, by the id this API issued.
     * - `attendance[].location_id` — Where the mark was made, by id.
     * - `attendance[].shift_id` — The shift this mark belongs to, by id, where you know which one
     *   it is.
     * - `attendance[].status` — What the mark is: coming in, going out, or going on a break.
     * - `attendance[].datetime` — When it happened, as `2026-08-01T09:00:00+05:00`. The offset is
     *   part of it rather than optional. Not in the future, and at most 24 hours late.
     * - `attendance[].comment` — A note carried alongside, for people to read.
     *
     * @param AttendanceRecordBody $body
     *
     * @return AttendanceRecordResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function record(array $body): array
    {
        /** @var AttendanceRecordResponse $answer */
        $answer = $this->caller->call(
            'POST',
            '/company/v3/attendance',
            body: $body,
        );

        return $answer;
    }
}
