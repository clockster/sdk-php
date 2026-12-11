<?php

declare(strict_types=1);

namespace Clockster\Generated;

use Clockster\Exception\ApiException;
use Clockster\Exception\InvalidBodyException;
use Clockster\Exception\TransportException;
use Clockster\Http\Caller;
use Generator;

/**
 * The operations of `$clockster->users`.
 *
 * @phpstan-import-type Employee from Shapes
 * @phpstan-import-type UsersDismissBody from Shapes
 * @phpstan-import-type UsersDismissResponse from Shapes
 * @phpstan-import-type UsersEmployment from Shapes
 * @phpstan-import-type UsersGetResponse from Shapes
 * @phpstan-import-type UsersInclude from Shapes
 * @phpstan-import-type UsersListResponse from Shapes
 * @phpstan-import-type UsersStatus from Shapes
 * @phpstan-import-type UsersUpsertBody from Shapes
 * @phpstan-import-type UsersUpsertResponse from Shapes
 */
final class Users
{
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Dismiss employees.
     *
     * Up to 100 people in one call, each named by `external_id` or by `id`, exactly one per
     * item.
     *
     * **This is dismissal, not erasure.** The record stays and stays readable: the person
     * appears under `status=dismissed` with `dismissed_at` set, and the seat is freed for
     * somebody else. It is the shape leaving actually has — a nightly sync noticing that
     * twelve people are no longer on the roster.
     *
     * **There is no hard delete on this API.** Erasing a person takes their attendance,
     * payroll, documents and bank details with them, with no way to undo it, and one ability
     * grants this whole API — an integrator that syncs your roster cannot be given that
     * without also being given erasure. If a retention obligation needs it, ask us.
     *
     * **Somebody already gone answers `already_dismissed`** rather than failing, which matters
     * here because dismissing frees the key for a new hire.
     *
     * **If a key is held by two people** — one who left and one hired since — the living one
     * is the one dismissed.
     *
     * **Dismissing an admin needs `access:write`** beside `users:write` (`full` covers both,
     * except through the MCP server, which never dismisses an admin): it takes away someone
     * who runs the company. A batch naming one without it dismisses nobody.
     *
     * What happens that you cannot see, and cannot undo:
     *
     * - Their sessions end immediately and their phone is unpaired.
     * - Every terminal at their locations is told to forget their face. That is sent once and
     *   not retried, so a terminal that is offline at the time keeps admitting them.
     * - Their own pending requests are cancelled. **A request still waiting on them to approve
     *   skips their turn** and moves on to the next approver; it is cancelled only when they
     *   were the last approver left to decide. Approvals they already gave stand.
     * - An offboarding process starts, if the company has one configured.
     * - `date_leave` is filled in with today's date if it was empty.
     *
     * What each field is:
     *
     * - `users` — The people to dismiss, up to 100 a call.
     * - `users[].external_id` — Who to dismiss, by your key for them. This or `id`, exactly one
     *   per item.
     * - `users[].id` — Who to dismiss, by the id this API issued. This or `external_id`, exactly
     *   one per item.
     *
     * @param UsersDismissBody $body
     *
     * @return UsersDismissResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function dismiss(array $body): array
    {
        /** @var UsersDismissResponse $answer */
        $answer = $this->caller->call(
            'POST',
            '/company/v3/users/dismiss',
            body: $body,
        );

        return $answer;
    }

    /**
     * Read one employee.
     *
     * One employee by our id. Prefer it over `?ids=` when you expect exactly one: someone who
     * is not yours answers `404`, where the listing answers `200` with an empty array, so a
     * status can be branched on without counting. `permission_template` and the three
     * `managed_*` relations need `access:read`.
     *
     * Reachable for a dismissed person too.
     *
     * @param int $id The id of the row, as this API issued it.
     * @param list<UsersInclude> $include Relations to load, comma-separated. Anything not named is
     * absent from the answer rather than null.
     *
     * @return UsersGetResponse
     *
     * @throws ApiException|TransportException
     */
    public function get(int $id, array $include = []): array
    {
        /** @var UsersGetResponse $answer */
        $answer = $this->caller->call(
            'GET',
            sprintf('/company/v3/users/%d', $id),
            [
                'include' => $include,
            ],
        );

        return $answer;
    }

    /**
     * List employees.
     *
     * The roster as we hold it. Every scalar is always present; a relation appears only when
     * `include` names it. `permission_template` and the three `managed_*` relations say what a
     * person may do, and need `access:read`. The same scope read from the other side, the
     * `managers` of a location, department or grouping, needs only `structure:read`.
     *
     * **`status` decides whether the people who left are in the answer** — `active` by
     * default, `dismissed` for only them, `all` for both. A dismissed employee keeps their
     * record: `date_leave` says when they were let go and `dismissed_at` when the record was
     * closed. A sync that never asks for them cannot learn that anyone left, so ask
     * periodically even if your day-to-day reads are `active`.
     *
     * **`external_ids` is the other half of the roster write.** Ask with the same keys you
     * sent to `/users/upsert` and reconcile without keeping a map of our ids.
     *
     * `updated_since` reads only what changed, against the `updated_at` every row carries.
     *
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $cursor The `meta.next_cursor` of the previous page. Omit it for the first. A cursor is bound to the filters it was issued under — change them and start again.
     * @param string|null $search Free text over the names the section lists.
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param UsersStatus|null $status Whether the people who left are in the answer: `active`, `dismissed`, or `all`.
     * @param list<int> $ids Only these ids.
     * @param list<string> $codes Only these employee codes.
     * @param list<string> $externalIds Only rows carrying these keys of yours. The other half of an
     * upsert: write with your key, read back with it.
     * @param list<int> $locations Only these locations, by id.
     * @param list<int> $departments Only these departments, by id.
     * @param list<int> $positions Only these positions, by id.
     * @param list<int> $userFilters Only these user filters, by id.
     * @param list<UsersEmployment> $employment Only people on these employment terms.
     * @param list<UsersInclude> $include Relations to load, comma-separated. Anything not named is
     * absent from the answer rather than null.
     *
     * @return UsersListResponse
     *
     * @throws ApiException|TransportException
     */
    public function list(
        ?int $perPage = null,
        ?string $cursor = null,
        ?string $search = null,
        ?string $updatedSince = null,
        ?string $status = null,
        array $ids = [],
        array $codes = [],
        array $externalIds = [],
        array $locations = [],
        array $departments = [],
        array $positions = [],
        array $userFilters = [],
        array $employment = [],
        array $include = [],
    ): array {
        /** @var UsersListResponse $answer */
        $answer = $this->caller->call(
            'GET',
            '/company/v3/users',
            [
                'per_page' => $perPage,
                'cursor' => $cursor,
                'search' => $search,
                'updated_since' => $updatedSince,
                'status' => $status,
                'ids' => $ids,
                'codes' => $codes,
                'external_ids' => $externalIds,
                'locations' => $locations,
                'departments' => $departments,
                'positions' => $positions,
                'user_filters' => $userFilters,
                'employment' => $employment,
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
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $search Free text over the names the section lists.
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param UsersStatus|null $status Whether the people who left are in the answer: `active`, `dismissed`, or `all`.
     * @param list<int> $ids Only these ids.
     * @param list<string> $codes Only these employee codes.
     * @param list<string> $externalIds Only rows carrying these keys of yours. The other half of an
     * upsert: write with your key, read back with it.
     * @param list<int> $locations Only these locations, by id.
     * @param list<int> $departments Only these departments, by id.
     * @param list<int> $positions Only these positions, by id.
     * @param list<int> $userFilters Only these user filters, by id.
     * @param list<UsersEmployment> $employment Only people on these employment terms.
     * @param list<UsersInclude> $include Relations to load, comma-separated. Anything not named is
     * absent from the answer rather than null.
     *
     * @return \Generator<int, Employee>
     *
     * @throws ApiException|TransportException
     */
    public function listAll(
        ?int $perPage = null,
        ?string $search = null,
        ?string $updatedSince = null,
        ?string $status = null,
        array $ids = [],
        array $codes = [],
        array $externalIds = [],
        array $locations = [],
        array $departments = [],
        array $positions = [],
        array $userFilters = [],
        array $employment = [],
        array $include = [],
    ): Generator {
        $cursor = null;
        $seen = [];

        while (true) {
            $page = $this->list(
                perPage: $perPage,
                search: $search,
                updatedSince: $updatedSince,
                status: $status,
                ids: $ids,
                codes: $codes,
                externalIds: $externalIds,
                locations: $locations,
                departments: $departments,
                positions: $positions,
                userFilters: $userFilters,
                employment: $employment,
                include: $include,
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
     * Create or update employees.
     *
     * The roster, written in batches of up to 100. An item names the person it updates by
     * `id`, the one this API issued, or by `external_id`, your own key; an item naming neither
     * always creates. `first_name` and `location_id` are the minimum on an item that may
     * create. Send `id` and `external_id` together to give your key to somebody added in the
     * web application. A dismissed person's `id` is refused: they come back in the application.
     *
     * The field set is what an HR system holds about an employee, and what they may do.
     *
     * **Access needs its own scope.** `role`, `permission_template_id` and the three
     * `managed_*` lists set what a person may do, so an item changing them needs
     * `access:write` beside `users:write` (`full` covers both, except through the MCP server,
     * which never sets them): any template or managed list sent, a role other than the one
     * held, or a new admin. These fields carry `x-clockster-scope` in this document. Moving an
     * admin to another location adds it to what they manage, and a new `date_leave` dismisses
     * them the night after it passes, so both need `access:write` too; neither does for an
     * employee, and clearing `date_leave` never does. Sending the role, location and leaving
     * date a person already has needs nothing more, so a roster resend keeps working on
     * `users:write`.
     *
     * Managed scope narrows only an admin whose permission template cannot see every location,
     * department or grouping: they then see the people of what they manage. No managed
     * groupings means no limit by grouping, while no managed locations or departments means
     * nobody to see through them. An admin moved to another location manages it from then on.
     *
     * A demoted admin loses their managed scope. **A request still waiting on them to approve
     * skips their turn** and moves on to the next approver; it is cancelled, and its requester
     * told, only when they were the last approver left to decide.
     *
     * A person created here reaches the turnstiles of their location, and every location's
     * devices are told once for the whole batch rather than once per person.
     *
     * What each field is:
     *
     * - `users` — The people to write, up to 100 a call.
     * - `users[].id` — Who to update, by the id this API issued. Names somebody already here and
     *   never creates.
     * - `users[].external_id` — Your own key for the person. Without `id`, whoever holds it is
     *   updated, or someone new created under it; beside `id`, it is given to that person, and null
     *   takes theirs off.
     * - `users[].first_name` — Given name. Required on an item that may create someone: every
     *   item without `id`.
     * - `users[].middle_name` — Middle name, where the place they live uses one.
     * - `users[].last_name` — Family name.
     * - `users[].code` — A short code people read, yours to choose. The listing beside this write
     *   can filter on it.
     * - `users[].email` — Their email address.
     * - `users[].phone` — Their phone number.
     * - `users[].extra_phone` — A second phone number.
     * - `users[].role` — Whether the person administers the company or is an employee in it;
     *   someone new is an employee unless this says otherwise. A role other than the one held, or a
     *   new admin, needs `access:write`, and resets their abilities to the role's own, taking any
     *   permission template off.
     * - `users[].gender` — Their gender, as the personnel file records it.
     * - `users[].locale` — Which language the application speaks to them in.
     * - `users[].timezone` — The zone they work in, as a name — `Asia/Almaty`. A name rather
     *   than an offset, unlike a schedule or a task, because a person's zone follows the rules of
     *   the place they are in.
     * - `users[].date_hire` — The day they started, `YYYY-MM-DD`.
     * - `users[].date_leave` — The day they leave or left, `YYYY-MM-DD`. Filled in for you on a
     *   dismissal that does not carry one. The night after it passes they are dismissed, so giving
     *   an admin a new one needs `access:write`.
     * - `users[].date_birth` — Their date of birth, `YYYY-MM-DD`.
     * - `users[].national_id` — Their national identifier.
     * - `users[].tax_id` — Their tax identifier.
     * - `users[].insurance_id` — Their insurance identifier.
     * - `users[].employment` — The terms they are employed on.
     * - `users[].responsibility` — Free text about what this person is responsible for.
     * - `users[].location_id` — The location they are filed under, by id. Required on an item
     *   that may create someone — everybody belongs somewhere. An admin manages the location they
     *   are moved to, so moving one needs `access:write`.
     * - `users[].locations` — Every other location they may work at, by id, beside the one they
     *   are filed under.
     * - `users[].department_id` — The department this is filed against, by id. Null clears it.
     * - `users[].position_id` — The position this is filed against, by id. Null clears it.
     * - `users[].user_filters` — The groupings they belong to, by id.
     * - `users[].permission_template_id` — The permission template to give them, by id from `GET
     *   /permission-templates`. It sets their role too, so a `role` beside it must match. Null
     *   takes their template off, leaving the role's own abilities. Needs `access:write`.
     * - `users[].managed_locations` — The locations they manage, by id, replacing those they do;
     *   null or an empty list clears them. Their own location is always among them. Admins only;
     *   needs `access:write`.
     * - `users[].managed_departments` — The departments they manage, by id, replacing those they
     *   do; null or an empty list clears them. Admins only; needs `access:write`.
     * - `users[].managed_user_filters` — The groupings whose members they manage, by id,
     *   replacing those they do; null or an empty list clears them. Admins only; needs
     *   `access:write`.
     *
     * @param UsersUpsertBody $body
     *
     * @return UsersUpsertResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function upsert(array $body): array
    {
        /** @var UsersUpsertResponse $answer */
        $answer = $this->caller->call(
            'POST',
            '/company/v3/users/upsert',
            body: $body,
        );

        return $answer;
    }
}
