<?php

declare(strict_types=1);

namespace Clockster\Generated;

use Clockster\Exception\ApiException;
use Clockster\Exception\InvalidBodyException;
use Clockster\Exception\TransportException;
use Clockster\Http\Caller;
use Generator;

/**
 * The operations of `$clockster->tasks`.
 *
 * @phpstan-import-type Task from Shapes
 * @phpstan-import-type TasksDeleteResponse from Shapes
 * @phpstan-import-type TasksGetResponse from Shapes
 * @phpstan-import-type TasksInclude from Shapes
 * @phpstan-import-type TasksListResponse from Shapes
 * @phpstan-import-type TasksStatus from Shapes
 * @phpstan-import-type TasksUpsertBody from Shapes
 * @phpstan-import-type TasksUpsertResponse from Shapes
 */
final class Tasks
{
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Delete a task.
     *
     * Deletes a task and its steps, and sends `task.deleted` the way a deletion in the web
     * application does.
     *
     * **A task a request or a checklist issue owns is refused** — 409, `task_flow_owned`. It is
     * settled where it came from.
     *
     * A `404` on a repeated delete means it is gone. Polling with `updated_since` cannot see a
     * deletion; `task.deleted` can.
     *
     * @param int $id The id of the row, as this API issued it.
     *
     * @return TasksDeleteResponse
     *
     * @throws ApiException|TransportException
     */
    public function delete(int $id): array
    {
        /** @var TasksDeleteResponse $answer */
        $answer = $this->caller->call(
            'DELETE',
            sprintf('/company/v3/tasks/%d', $id),
        );

        return $answer;
    }

    /**
     * Read one task.
     *
     * The same keys the listing answers with, and the same `include` vocabulary. Another company's
     * id is a `404`.
     *
     * @param int $id The id of the row, as this API issued it.
     * @param list<TasksInclude> $include Relations to load, comma-separated. Anything not named is
     * absent from the answer rather than null.
     *
     * @return TasksGetResponse
     *
     * @throws ApiException|TransportException
     */
    public function get(int $id, array $include = []): array
    {
        /** @var TasksGetResponse $answer */
        $answer = $this->caller->call(
            'GET',
            sprintf('/company/v3/tasks/%d', $id),
            [
                'include' => $include,
            ],
        );

        return $answer;
    }

    /**
     * List tasks.
     *
     * Work as we hold it: what was issued, what became of it, and how it measured up.
     *
     * `kpi_fact` against `kpi_plan`, plus `time_worked`, are the point of reading a task back
     * — what was asked for, what was achieved, how long it took. `status` says where it got
     * to.
     *
     * **Twenty-four fields, not the forty the table has.** Eight of the rest configure how the
     * mobile application behaves while the job is done — whether it demands a photo, records a
     * location, keeps the steps in order. That is a task template's business, and neither
     * useful nor settable here.
     *
     * `include=items` adds the steps, `include=managers` the people who approve or are
     * notified. Without them the keys are absent, never null standing in for "not asked for".
     *
     * **`updated_since` is what an export should page on**, as an instant: a task moves
     * through its statuses inside a working day, so a caller polling for completions needs to
     * say which minute.
     *
     * `statuses` takes `created`, `started`, `paused`, `completed`, `incompleted` and
     * `pastdue`. Three more exist in the database and none is offered: `finished` and
     * `unfinished` are deprecated spellings, and `pending` is reached only through approval.
     * A value that cannot be explained is worse than one that is absent.
     *
     * **Oldest first.** A first call lands on the earliest task this company ever issued,
     * which for a long-standing one is years back. That order is what lets a full export
     * finish in one walk, and it is not what you want for "what happened lately": ask with
     * `updated_since`, or narrow with `due_from` and `due_to`.
     *
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $cursor The `meta.next_cursor` of the previous page. Omit it for the first. A cursor is bound to the filters it was issued under — change them and start again.
     * @param list<string> $externalIds Only rows carrying these keys of yours. The other half of an
     * upsert: write with your key, read back with it.
     * @param list<int> $users Only rows belonging to these people, by id.
     * @param list<int> $categories Only rows in these categories.
     * @param list<TasksStatus> $statuses Only rows in these states.
     * @param bool|null $active Only rows switched on (`true`) or off (`false`). Omit for both.
     * @param string|null $search Free text over the names the section lists.
     * @param string|null $dueFrom Due at or after this date (YYYY-MM-DD).
     * @param string|null $dueTo Due at or before this date (YYYY-MM-DD).
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param list<TasksInclude> $include Relations to load, comma-separated. Anything not named is
     * absent from the answer rather than null.
     *
     * @return TasksListResponse
     *
     * @throws ApiException|TransportException
     */
    public function list(
        ?int $perPage = null,
        ?string $cursor = null,
        array $externalIds = [],
        array $users = [],
        array $categories = [],
        array $statuses = [],
        ?bool $active = null,
        ?string $search = null,
        ?string $dueFrom = null,
        ?string $dueTo = null,
        ?string $updatedSince = null,
        array $include = [],
    ): array {
        /** @var TasksListResponse $answer */
        $answer = $this->caller->call(
            'GET',
            '/company/v3/tasks',
            [
                'per_page' => $perPage,
                'cursor' => $cursor,
                'external_ids' => $externalIds,
                'users' => $users,
                'categories' => $categories,
                'statuses' => $statuses,
                'active' => $active,
                'search' => $search,
                'due_from' => $dueFrom,
                'due_to' => $dueTo,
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
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param list<string> $externalIds Only rows carrying these keys of yours. The other half of an
     * upsert: write with your key, read back with it.
     * @param list<int> $users Only rows belonging to these people, by id.
     * @param list<int> $categories Only rows in these categories.
     * @param list<TasksStatus> $statuses Only rows in these states.
     * @param bool|null $active Only rows switched on (`true`) or off (`false`). Omit for both.
     * @param string|null $search Free text over the names the section lists.
     * @param string|null $dueFrom Due at or after this date (YYYY-MM-DD).
     * @param string|null $dueTo Due at or before this date (YYYY-MM-DD).
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param list<TasksInclude> $include Relations to load, comma-separated. Anything not named is
     * absent from the answer rather than null.
     *
     * @return \Generator<int, Task>
     *
     * @throws ApiException|TransportException
     */
    public function listAll(
        ?int $perPage = null,
        array $externalIds = [],
        array $users = [],
        array $categories = [],
        array $statuses = [],
        ?bool $active = null,
        ?string $search = null,
        ?string $dueFrom = null,
        ?string $dueTo = null,
        ?string $updatedSince = null,
        array $include = [],
    ): Generator {
        $cursor = null;
        $seen = [];

        while (true) {
            $page = $this->list(
                perPage: $perPage,
                externalIds: $externalIds,
                users: $users,
                categories: $categories,
                statuses: $statuses,
                active: $active,
                search: $search,
                dueFrom: $dueFrom,
                dueTo: $dueTo,
                updatedSince: $updatedSince,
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
     * Issue tasks.
     *
     * Up to 100 pieces of work in one call, matched on `external_id`, which is required here
     * — a task has no natural key of its own, since the same round is issued every week under
     * the same title.
     *
     * **`status` is not accepted, and neither are the timestamps around it.** The product
     * moves a task through its lifecycle with events — completing notifies, approval routes,
     * reopening makes it pastdue again — and a status written straight onto the row fires none
     * of that. Issue the work here; read where it got to with `GET /company/v3/tasks`.
     *
     * **Eight fields are not accepted either** — `req_photo`, `req_sequence`, `gallery`,
     * `get_location`, `get_timing`, `is_keep_status`, `req_approve`, `req_notify`. They
     * configure the mobile application, not the job.
     *
     * **Where the work sits is taken from whoever it is for.** Omit `location_id`,
     * `department_id` and `position_id` and they come from the assignee — your system knows
     * the person, not our org chart. Send them to override.
     *
     * **`items` is an exception to the omitted-field rule**: sending it replaces the steps
     * outright, because a step carries no key
     * to match an incoming one against — and replacing them discards the completion the person
     * doing the work recorded. Omit the key to leave them alone. `managers` likewise states
     * who approves now rather than adding to them.
     *
     * `kpi_plan` has no "unset" — the column is NOT NULL with a default of 0, so an omitted
     * plan is a plan of zero.
     *
     * What each field is:
     *
     * - `tasks` — The tasks to write, up to 100 a call.
     * - `tasks[].external_id` — Your own key for this row. Send it on every write and the next
     *   one updates rather than duplicates.
     * - `tasks[].title` — The name this is shown under.
     * - `tasks[].description` — Free text about this row, for people rather than for your code.
     * - `tasks[].user_id` — The employee this belongs to, by the id this API issued.
     * - `tasks[].category_id` — The category it belongs to, by id.
     * - `tasks[].location_id` — The location this is filed against, by id. Null clears it.
     * - `tasks[].department_id` — The department this is filed against, by id. Null clears it.
     * - `tasks[].position_id` — The position this is filed against, by id. Null clears it.
     * - `tasks[].due_date` — The day it is due, `YYYY-MM-DD`.
     * - `tasks[].time_start` — When in the day it starts, as a clock time `HH:MM:SS`.
     * - `tasks[].time_end` — When in the day it ends, as a clock time `HH:MM:SS`.
     * - `tasks[].timezone` — The UTC offset the clock times beside it are read in — `Z`, or
     *   `+05:00`. An offset rather than a zone name, so the day is fixed to a moment rather than to
     *   a rule that may be changed later.
     * - `tasks[].priority` — Whether the task is flagged as a priority: `1` if it is, `0` if not.
     * - `tasks[].active` — Whether the task is active.
     * - `tasks[].kpi_plan` — The planned figure this task is measured against.
     * - `tasks[].managers` — Who may decide on this task, by id. Up to ten.
     * - `tasks[].items` — The checklist inside this task, in the order given.
     * - `tasks[].items[].title` — The name this is shown under.
     * - `tasks[].items[].order` — Where this item sits in the checklist, counting from zero.
     *
     * @param TasksUpsertBody $body
     *
     * @return TasksUpsertResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function upsert(array $body): array
    {
        /** @var TasksUpsertResponse $answer */
        $answer = $this->caller->call(
            'POST',
            '/company/v3/tasks/upsert',
            body: $body,
        );

        return $answer;
    }
}
