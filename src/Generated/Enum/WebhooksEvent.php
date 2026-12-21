<?php

declare(strict_types=1);

namespace Clockster\Generated\Enum;

/**
 * The values of `event` this release knows.
 *
 * Sent in a `$clockster->webhooks->create()` body, a `$clockster->webhooks->update()` body, a
 * filter on `$clockster->webhooks->deliveries->list()`; read in `WebhookDelivery.event`,
 * `WebhookEndpoint.events`, `WebhooksEventsListResponse.data`.
 *
 * Constants rather than the cases of an enum, so one goes wherever the string goes:
 * `WebhooksEvent::USER_CREATED` is `'user.created'`, and a static analyser reads the two as one
 * value. Open: the API adds values in minor releases, so a string this class does not hold is still
 * sent and still reaches you. Switch on one with a default branch.
 */
final class WebhooksEvent
{
    public const USER_CREATED = 'user.created';
    public const USER_UPDATED = 'user.updated';
    public const USER_DELETED = 'user.deleted';
    public const USER_RESTORED = 'user.restored';
    public const USER_PURGED = 'user.purged';
    public const LOCATION_CREATED = 'location.created';
    public const LOCATION_UPDATED = 'location.updated';
    public const LOCATION_DELETED = 'location.deleted';
    public const DEPARTMENT_CREATED = 'department.created';
    public const DEPARTMENT_UPDATED = 'department.updated';
    public const DEPARTMENT_DELETED = 'department.deleted';
    public const POSITION_CREATED = 'position.created';
    public const POSITION_UPDATED = 'position.updated';
    public const POSITION_DELETED = 'position.deleted';
    public const TASK_CREATED = 'task.created';
    public const TASK_COMPLETED = 'task.completed';
    public const TASK_APPROVED = 'task.approved';
    public const TASK_REJECTED = 'task.rejected';
    public const TASK_REOPENED = 'task.reopened';
    public const TASK_DELETED = 'task.deleted';
    public const CHECKLIST_CREATED = 'checklist.created';
    public const CHECKLIST_COMPLETED = 'checklist.completed';
    public const CHECKLIST_APPROVED = 'checklist.approved';
    public const CHECKLIST_REJECTED = 'checklist.rejected';
    public const CHECKLIST_DELETED = 'checklist.deleted';
    public const DOCUMENT_SIGNED = 'document.signed';
    public const DOCUMENT_REJECTED = 'document.rejected';
    public const DOCUMENT_REVOKED = 'document.revoked';
    public const DOCUMENT_ANNULLED = 'document.annulled';
    public const PAYSLIP_APPROVED = 'payslip.approved';
    public const PAYSLIP_DELETED = 'payslip.deleted';
    public const USER_REQUEST_CREATED = 'user_request.created';
    public const USER_REQUEST_APPROVED = 'user_request.approved';
    public const USER_REQUEST_REJECTED = 'user_request.rejected';
    public const USER_REQUEST_CANCELLED = 'user_request.cancelled';

    /** @return list<'user.created'|'user.updated'|'user.deleted'|'user.restored'|'user.purged'|'location.created'|'location.updated'|'location.deleted'|'department.created'|'department.updated'|'department.deleted'|'position.created'|'position.updated'|'position.deleted'|'task.created'|'task.completed'|'task.approved'|'task.rejected'|'task.reopened'|'task.deleted'|'checklist.created'|'checklist.completed'|'checklist.approved'|'checklist.rejected'|'checklist.deleted'|'document.signed'|'document.rejected'|'document.revoked'|'document.annulled'|'payslip.approved'|'payslip.deleted'|'user_request.created'|'user_request.approved'|'user_request.rejected'|'user_request.cancelled'> */
    public static function values(): array
    {
        return [
            self::USER_CREATED,
            self::USER_UPDATED,
            self::USER_DELETED,
            self::USER_RESTORED,
            self::USER_PURGED,
            self::LOCATION_CREATED,
            self::LOCATION_UPDATED,
            self::LOCATION_DELETED,
            self::DEPARTMENT_CREATED,
            self::DEPARTMENT_UPDATED,
            self::DEPARTMENT_DELETED,
            self::POSITION_CREATED,
            self::POSITION_UPDATED,
            self::POSITION_DELETED,
            self::TASK_CREATED,
            self::TASK_COMPLETED,
            self::TASK_APPROVED,
            self::TASK_REJECTED,
            self::TASK_REOPENED,
            self::TASK_DELETED,
            self::CHECKLIST_CREATED,
            self::CHECKLIST_COMPLETED,
            self::CHECKLIST_APPROVED,
            self::CHECKLIST_REJECTED,
            self::CHECKLIST_DELETED,
            self::DOCUMENT_SIGNED,
            self::DOCUMENT_REJECTED,
            self::DOCUMENT_REVOKED,
            self::DOCUMENT_ANNULLED,
            self::PAYSLIP_APPROVED,
            self::PAYSLIP_DELETED,
            self::USER_REQUEST_CREATED,
            self::USER_REQUEST_APPROVED,
            self::USER_REQUEST_REJECTED,
            self::USER_REQUEST_CANCELLED,
        ];
    }
}
