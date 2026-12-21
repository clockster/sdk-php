<?php

declare(strict_types=1);

namespace Clockster\Generated;

use Clockster\Exception\ApiException;
use Clockster\Exception\InvalidBodyException;
use Clockster\Exception\TransportException;
use Clockster\Http\Caller;
use Generator;

/**
 * The operations of `$clockster->userRequests`.
 *
 * @phpstan-import-type LeaveRequestInput from Shapes
 * @phpstan-import-type UserRequest from Shapes
 * @phpstan-import-type UserRequestsApproveBody from Shapes
 * @phpstan-import-type UserRequestsApproveResponse from Shapes
 * @phpstan-import-type UserRequestsCancelBody from Shapes
 * @phpstan-import-type UserRequestsCancelResponse from Shapes
 * @phpstan-import-type UserRequestsCreateResponse from Shapes
 * @phpstan-import-type UserRequestsGetResponse from Shapes
 * @phpstan-import-type UserRequestsInclude from Shapes
 * @phpstan-import-type UserRequestsListResponse from Shapes
 * @phpstan-import-type UserRequestsRejectBody from Shapes
 * @phpstan-import-type UserRequestsRejectResponse from Shapes
 * @phpstan-import-type UserRequestsStatus from Shapes
 * @phpstan-import-type UserRequestsType from Shapes
 */
final class UserRequests
{
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Approve a request.
     *
     * Accepts the request as the approver whose turn it is. The last approval carries it out:
     * the leave's schedule is written and the balance drawn on, and the employee is told.
     *
     * **Only the approver it waits on may decide**, and only while they still may: one who was
     * dismissed or lost the right answers `409`, `not_approvers_turn`, as does anyone else on
     * the list. A leave request only — another kind answers `409`,
     * `user_request_type_unsupported`. One that is closed answers `user_request_closed`, one
     * whose statement is unsigned `user_request_awaiting_signature`, and a `partial_day` whose
     * date the employee no longer works `no_work_schedule`.
     *
     * The request's history shows the approver's decision with the key named beside it.
     * Needs `approvals:write`, which no agent connected through MCP is given.
     *
     * What each field is:
     *
     * - `approver_id` — The approver the request waits on, by id. The key decides as them.
     * - `comment` — Their words with the decision, posted in the request's discussion as theirs.
     *
     * @param int $id The id of the row, as this API issued it.
     * @param UserRequestsApproveBody $body
     * @param string|null $idempotencyKey A value of your own, so a retry of this write is answered with the first result rather than performed again.
     *
     * @return UserRequestsApproveResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function approve(int $id, array $body, ?string $idempotencyKey = null): array
    {
        /** @var UserRequestsApproveResponse $answer */
        $answer = $this->caller->call(
            'POST',
            sprintf('/company/v3/user-requests/%d/approve', $id),
            body: $body,
            idempotencyKey: $idempotencyKey,
        );

        return $answer;
    }

    /**
     * Cancel a request.
     *
     * Withdraws a pending leave request, as the employee may in the app, and releases a
     * statement waiting for their signature. Its history names the key.
     *
     * Refused with `409` once every approver has accepted — `user_request_fully_approved`,
     * the request is being carried out — for a request already closed,
     * `user_request_closed`, and for another kind, `user_request_type_unsupported`.
     *
     * What each field is:
     *
     * - `comment` — Why, posted in the request's discussion as the employee's.
     *
     * @param int $id The id of the row, as this API issued it.
     * @param UserRequestsCancelBody $body
     * @param string|null $idempotencyKey A value of your own, so a retry of this write is answered with the first result rather than performed again.
     *
     * @return UserRequestsCancelResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function cancel(int $id, array $body, ?string $idempotencyKey = null): array
    {
        /** @var UserRequestsCancelResponse $answer */
        $answer = $this->caller->call(
            'POST',
            sprintf('/company/v3/user-requests/%d/cancel', $id),
            body: $body,
            idempotencyKey: $idempotencyKey,
        );

        return $answer;
    }

    /**
     * File a leave request.
     *
     * One request a call, filed as the employee would file it from the app: approvers are
     * notified, the approval round runs, and an approved leave writes its schedule and draws
     * on the balance as any other does.
     *
     * **The employee's approval route decides who takes part**, as the request form applies it:
     * its approvers in order — the employee left out of their own round — its observers, its
     * executors with their tasks, and whether the employee acknowledges the outcome. Where no
     * route covers the employee, or theirs names nobody else to approve, `approver_ids` names
     * who decides, in the order sent; each must be an admin who may manage requests and manages
     * the employee's location and department. Route approvers win over `approver_ids`, silently.
     *
     * **Where the route asks for a statement**, it is produced on filing. If the route holds the
     * approvers until the employee signs it, the request answers `awaiting_signature: true`
     * and nobody can decide until they do. A statement naming something the employee's profile
     * lacks, such as their position, answers `422` on `application_input`, which this call does
     * not take: fill the profile in the web application, then file again.
     *
     * `dates` is stored as the apps store it: a run of consecutive days as a period, scattered
     * ones as a list. A `partial_day` needs `start`, `end` and `timezone`, and a work schedule
     * on its date — `422` on `dates` otherwise.
     *
     * The request has no author: the key files it for the employee, and its history names the
     * key. A company that accepts requests automatically has every approver accept it at once:
     * it answers `accepted`, or `pending` while the route's executors work on their tasks, as
     * after a last approval.
     *
     * **Send an `Idempotency-Key`.** A request carries no key of yours, so a retry after a
     * timeout files it a second time unless the header marks it as the same attempt.
     *
     * @param LeaveRequestInput $body
     * @param string|null $idempotencyKey A value of your own, so a retry of this write is answered with the first result rather than performed again.
     *
     * @return UserRequestsCreateResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        /** @var UserRequestsCreateResponse $answer */
        $answer = $this->caller->call(
            'POST',
            '/company/v3/user-requests',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );

        return $answer;
    }

    /**
     * Read one request.
     *
     * Answers with `content`, unlike the listing: one row is one shape to make sense of, not a
     * hundred. `include` takes the listing's values, and `content` adds nothing here.
     *
     * @param int $id The id of the row, as this API issued it.
     * @param list<UserRequestsInclude> $include Relations to load, comma-separated. Anything not
     * named is absent from the answer rather than null.
     *
     * @return UserRequestsGetResponse
     *
     * @throws ApiException|TransportException
     */
    public function get(int $id, array $include = []): array
    {
        /** @var UserRequestsGetResponse $answer */
        $answer = $this->caller->call(
            'GET',
            sprintf('/company/v3/user-requests/%d', $id),
            [
                'include' => $include,
            ],
        );

        return $answer;
    }

    /**
     * List requests.
     *
     * What people asked for, and what became of it — leave, schedule changes, corrections and
     * money.
     *
     * **Read this to learn that a timesheet moved.** Half of everything here is a batch
     * clock-in correction: somebody forgot to punch, a manager approved the fix, and the
     * attendance for those days changed after the fact. Only 48 per cent of those are approved
     * within three days of the day they correct, and a third reach back more than a week — so
     * a caller that pulled a timesheet last week cannot assume it still holds. The marks an
     * approved correction adds are answered by `GET /company/v3/attendance` with
     * `updated_since`; a leave or a schedule change approved here adds none, so this listing
     * paged on `updated_since` is the signal that those moved.
     *
     * `period` is the field that makes that usable: the span of days a request concerns,
     * wherever its kind happens to keep them. A clock-in correction keeps them inside the
     * punches, a leave request as a period or a list, a request for a certificate not at all —
     * both ends are null there rather than invented.
     *
     * `subtype` is the second half of `type`, and the product keeps it in two different places
     * — `content.type` for most kinds, `content.leave_type` for leave. It is answered as one
     * field, and `subtypes` filters on both.
     *
     * `comment` is what the author wrote when filing it, ordinarily the reason. Comments the
     * workflow writes itself — on acknowledgement, or when a spawned task closes — are not
     * answered here.
     *
     * **Oldest first.** A first call lands on the earliest request this company ever filed,
     * which for a long-standing one is years back. That order is what lets a full export
     * finish in one walk, and it is not what you want for "what changed lately": ask with
     * `updated_since`.
     *
     * `content` is behind `include=content`: its shape depends on the kind, and one schema
     * describes one shape everywhere else on this surface.
     *
     * `include=approvers` adds who decides, in the order the request waits on them: each
     * person with their `status` — `pending`, `accepted`, `rejected`, or `skipped` for one who
     * could no longer decide — and `decided_at`, when the current decision was taken, null
     * until there is one. Saving a request again starts the round over, every turn back to
     * `pending`, or `skipped` for one who can no longer decide. A decision that does not
     * settle the request leaves its `updated_at` where it was, so `updated_since` brings the
     * approvers back once it is accepted or rejected, with every decision in place. A company
     * that accepts requests automatically shows every approver accepted at the moment of
     * filing, or of the signature its statement waited for.
     *
     * `awaiting_signature` is true while the employee has yet to sign the statement the request
     * produced: nobody can decide until they do, and it is cancelled once a week passes unsigned.
     *
     * **Leave requests are written here too**: `POST /company/v3/user-requests` files one, and
     * `approve`, `reject` and `cancel` move it. Every other kind is read only.
     *
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $cursor The `meta.next_cursor` of the previous page. Omit it for the first. A cursor is bound to the filters it was issued under — change them and start again.
     * @param list<UserRequestsType> $types Only rows of these types.
     * @param list<UserRequestsStatus> $statuses Only rows in these states.
     * @param list<string> $subtypes Only rows of these subtypes, which narrow a type further.
     * @param list<int> $users Only rows belonging to these people, by id.
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param list<UserRequestsInclude> $include Relations to load, comma-separated. Anything not
     * named is absent from the answer rather than null.
     *
     * @return UserRequestsListResponse
     *
     * @throws ApiException|TransportException
     */
    public function list(
        ?int $perPage = null,
        ?string $cursor = null,
        array $types = [],
        array $statuses = [],
        array $subtypes = [],
        array $users = [],
        ?string $updatedSince = null,
        array $include = [],
    ): array {
        /** @var UserRequestsListResponse $answer */
        $answer = $this->caller->call(
            'GET',
            '/company/v3/user-requests',
            [
                'per_page' => $perPage,
                'cursor' => $cursor,
                'types' => $types,
                'statuses' => $statuses,
                'subtypes' => $subtypes,
                'users' => $users,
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
     * @param list<UserRequestsType> $types Only rows of these types.
     * @param list<UserRequestsStatus> $statuses Only rows in these states.
     * @param list<string> $subtypes Only rows of these subtypes, which narrow a type further.
     * @param list<int> $users Only rows belonging to these people, by id.
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param list<UserRequestsInclude> $include Relations to load, comma-separated. Anything not
     * named is absent from the answer rather than null.
     *
     * @return \Generator<int, UserRequest>
     *
     * @throws ApiException|TransportException
     */
    public function listAll(
        ?int $perPage = null,
        array $types = [],
        array $statuses = [],
        array $subtypes = [],
        array $users = [],
        ?string $updatedSince = null,
        array $include = [],
    ): Generator {
        $cursor = null;
        $seen = [];

        while (true) {
            $page = $this->list(
                perPage: $perPage,
                types: $types,
                statuses: $statuses,
                subtypes: $subtypes,
                users: $users,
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
     * Reject a request.
     *
     * Rejects the request as the approver whose turn it is, and ends the round: nobody after
     * them is asked. The refusals are those of approving, `no_work_schedule` aside.
     *
     * Needs `approvals:write`, which no agent connected through MCP is given.
     *
     * What each field is:
     *
     * - `approver_id` — The approver the request waits on, by id. The key decides as them.
     * - `comment` — Their reason, posted in the request's discussion as theirs.
     *
     * @param int $id The id of the row, as this API issued it.
     * @param UserRequestsRejectBody $body
     * @param string|null $idempotencyKey A value of your own, so a retry of this write is answered with the first result rather than performed again.
     *
     * @return UserRequestsRejectResponse
     *
     * @throws ApiException|InvalidBodyException|TransportException
     */
    public function reject(int $id, array $body, ?string $idempotencyKey = null): array
    {
        /** @var UserRequestsRejectResponse $answer */
        $answer = $this->caller->call(
            'POST',
            sprintf('/company/v3/user-requests/%d/reject', $id),
            body: $body,
            idempotencyKey: $idempotencyKey,
        );

        return $answer;
    }
}
