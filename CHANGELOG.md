# Changelog

## 0.10.1

No type or method changes: the documentation this package carries says what the API now does.

### Changed in the API

Reaches you whether or not you update this package.

- `GET /webhooks` and `GET /webhooks/{id}` answer an endpoint's `secret` in full only to a key
  that may also replace it, `webhooks:write` or `full`; any other key gets `****` and its last
  four characters, enough to tell which secret is current. `POST /webhooks` and
  `POST /webhooks/{id}/secret` still answer it in full: keep it from there, or read it with such
  a key.
- `POST /users/upsert` needs `access:write` beside `users:write` (`full` covers both) to move an
  admin to another `location_id`, which adds it to what they manage, or to give an admin a new
  `date_leave`, which dismisses them the night after it passes. Neither needs it for an employee,
  and resending the location and leaving date a person already has, or clearing `date_leave`,
  never does. Without it the call answers `403` `insufficient_scope` naming the field, and nothing
  of the batch is written.
- `POST /users/dismiss` naming an admin needs `access:write` too; without it the call answers
  `403` `insufficient_scope` and nobody of the batch is dismissed.
- `DELETE /departments/{id}` removes the auto-schedulers configured for the department; the
  shifts they already built stay in the schedule.
- Every key expires, at most a year after it is issued, and its company is mailed 30 and 7 days
  before. A key issued without an expiry is given one a year ahead. An expired key answers `401`.

## 0.10.0

### May break your build (types only)

- A shape the API answers in several places has one name, taken from the document,
  rather than one per place. `users->get()` answers `data: Employee` where it answered
  `UsersGetData`, and `users->listAll()` yields `Employee`. Every shape that went, and the one in
  its place:

| Now | Was |
|---|---|
| `Attachment` | `AttendanceListRowAttachment`, `ChecklistsGetDataAttachment`, `ChecklistsGetDataItemAttachment`, `ChecklistsListRowAttachment`, `ChecklistsListRowItemAttachment`, `DocumentsGetDataAttachment`, `DocumentsListRowAttachment` |
| `Checklist` | `ChecklistsGetData`, `ChecklistsListRow` |
| `ChecklistComment` | `ChecklistsGetDataComment`, `ChecklistsListRowComment` |
| `ChecklistIssue` | `ChecklistsGetDataIssue`, `ChecklistsListRowIssue` |
| `ChecklistItem` | `ChecklistsGetDataItem`, `ChecklistsListRowItem` |
| `ChecklistManager` | `ChecklistsGetDataManager`, `ChecklistsListRowManager` |
| `Department` | `DepartmentsGetData`, `DepartmentsListRow`, `UsersGetDataDepartment`, `UsersGetDataManagedDepartment`, `UsersListRowDepartment`, `UsersListRowManagedDepartment` |
| `Document` | `DocumentsGetData`, `DocumentsListRow` |
| `DocumentSignature` | `DocumentsGetDataSignature`, `DocumentsListRowSignature` |
| `DocumentSigner` | `DocumentsGetDataSigner`, `DocumentsListRowSigner` |
| `Employee` | `UsersGetData`, `UsersListRow` |
| `EmployeeDismissal` | `UsersGetDataDismissal`, `UsersListRowDismissal` |
| `EmployeeIdentity` | `TimesheetsListRowUser` |
| `EmployeeMeta` | `UsersGetDataMeta`, `UsersListRowMeta` |
| `EmployeeShort` | `ChecklistsGetDataAuthor`, `ChecklistsGetDataCommentUser`, `ChecklistsGetDataItemUser`, `ChecklistsListRowAuthor`, `ChecklistsListRowCommentUser`, `ChecklistsListRowItemUser`, `TasksGetDataAuthor`, `TasksGetDataUser`, `TasksListRowAuthor`, `TasksListRowUser`, `UserRequestsListRowAuthor`, `UserRequestsListRowUser` |
| `EntityRef` | `TimesheetsListRowPlannedDepartment`, `TimesheetsListRowPlannedLocation`, `TimesheetsListRowPlannedPosition`, `TimesheetsListRowPlannedShiftDepartment`, `TimesheetsListRowPlannedShiftLocation`, `TimesheetsListRowPlannedShiftPosition` |
| `LaborContract` | `DocumentsGetDataLaborContract`, `DocumentsListRowLaborContract` |
| `Location` | `AttendanceListRowLocation`, `LocationsGetData`, `LocationsListRow`, `UsersGetDataLocation`, `UsersGetDataManagedLocation`, `UsersListRowLocation`, `UsersListRowManagedLocation` |
| `PageMeta` | `ChecklistsListMeta`, `PayrollPayslipsListMeta`, `TasksListMeta` |
| `PayslipLine` | `PayrollPayslipsListRowAddition`, `PayrollPayslipsListRowAllowance`, `PayrollPayslipsListRowDeduction` |
| `PermissionTemplate` | `PermissionTemplatesGetData`, `PermissionTemplatesListRow`, `UsersGetDataPermissionTemplate`, `UsersListRowPermissionTemplate` |
| `Position` | `PositionsGetData`, `PositionsListRow`, `UsersGetDataPosition`, `UsersListRowPosition` |
| `Schedule` | `SchedulesCreateRow`, `SchedulesGetData` |
| `ScheduleShift` | `SchedulesCreateRowShift`, `SchedulesGetDataShift` |
| `ScheduleUser` | `SchedulesCreateRowUser`, `SchedulesGetDataUser` |
| `SingleAdjustment` | `PayrollSingleAdjustmentsCreateRow`, `PayrollSingleAdjustmentsListRow` |
| `SingleAdjustmentUser` | `PayrollSingleAdjustmentsCreateRowUser`, `PayrollSingleAdjustmentsListRowUser` |
| `Task` | `TasksGetData`, `TasksListRow` |
| `TaskItem` | `TasksGetDataItem`, `TasksListRowItem` |
| `UserFilter` | `UserFiltersGetData`, `UserFiltersListRow`, `UsersGetDataManagedUserFilter`, `UsersGetDataUserFilter`, `UsersListRowManagedUserFilter`, `UsersListRowUserFilter` |
| `UserRequest` | `UserRequestsGetData`, `UserRequestsListRow` |
| `UserRequestContent` | `UserRequestsGetDataContent`, `UserRequestsListRowContent` |
| `UserRequestContentClockin` | `UserRequestsGetDataContentClockin`, `UserRequestsListRowContentClockin` |
| `UserRequestPeriod` | `UserRequestsGetDataPeriod`, `UserRequestsListRowPeriod` |
| `WebhookDelivery` | `WebhooksDeliveriesGetData`, `WebhooksDeliveriesListRow` |
| `WebhookDeliveryPayload` | `WebhooksDeliveriesGetDataPayload`, `WebhooksDeliveriesListRowPayload` |
| `WebhookEndpoint` | `WebhooksCreateData`, `WebhooksGetData`, `WebhooksListRow`, `WebhooksRotateSecretData`, `WebhooksUpdateData` |
| `WebhookEndpointAuth` | `WebhooksCreateDataAuth`, `WebhooksGetDataAuth`, `WebhooksListRowAuth`, `WebhooksRotateSecretDataAuth`, `WebhooksUpdateDataAuth` |
| `WebhookHealth` | `WebhooksCreateDataHealth`, `WebhooksGetDataHealth`, `WebhooksListRowHealth`, `WebhooksRotateSecretDataHealth`, `WebhooksUpdateDataHealth` |

- Types only, the values unchanged: a payslip's `ctc`, `loan_repaid` and each line's `value`, and a
  task's `kpi_plan` and `kpi_fact`, are `float` where they were `int`. From `schedules->get()`,
  `start`, `end` and `timezone` may be `null`; from `userRequests->get()`, `period.date_start` and
  `period.date_end`; from `webhooks->deliveries->get()`, `processed_at`.
- Types only: `meta.path` is optional on every listing, as a page of tasks, checklists or payslips
  has none. From `webhooks->deliveries->get()`, `payload` is optional, and from
  `userRequests->get()`, `content` and `content.clockins`, as they are on the rows of the listings.
- Types only: a `WebhookEndpoint`'s `title` and `contact_email` may be `null`, on an endpoint saved
  without them; a `WebhookDelivery`'s `webhook_id` may be `null` once its endpoint is deleted, and
  its `response_status` before the first attempt and when the endpoint gave no answer.

### Changed in this package

- `userAgent` no longer replaces this client's name: requests carry `acme-hr/1.4
  clockster-php/0.10.0`, your value first. Without one, or with a blank one, they carry
  `clockster-php/0.10.0` as before. Anything matching the header exactly needs the new form.

### Changed in the API

Reaches you whether or not you update this package.

- Nothing the API answers changes; the document describes it anew. Each shape answered in several
  places — 38 in all, from `Location` to `WebhookDelivery` — is named once in `components` and
  referred to wherever it stands, through `oneOf` with `null` where the field may be null. A client
  generated from it gets one type per entity rather than one per place.
- The document now says what the API already answered: payslip amounts (`ctc`, `loan_repaid` and a
  line's `value`) and a task's `kpi_plan` and `kpi_fact` are decimals; a leave's `start`, `end` and
  `timezone` are `null` on `GET /schedules/{id}`, as on `POST /schedules`; and `period.date_start`
  and `period.date_end` may be `null` on `GET /user-requests/{id}`, as on `GET /user-requests`.
- So it does for webhooks: an endpoint saved without a `title` or `contact_email` answers `null`
  for it; a delivery's `processed_at` is `null` while it is pending, its `response_status` before
  the first attempt and when the endpoint gave no answer, and its `webhook_id` once the endpoint is
  deleted.
- A card and its listing share one shape, which admits what either answers: `meta.path` is
  optional, as the listings of tasks, checklists and payslips answer none; on
  `GET /user-requests/{id}`, `content` and its `clockins` are optional, and the listing's `user`,
  `author`, `content.amount` and `content.currency_id` are described; and `payload` is optional on
  `GET /webhooks/deliveries/{id}`.
- A location, department or user filter inside another answer is described by its own shape, whose
  `managers` is optional: absent there, as it always was.

### New

- `Location`, `Department` and `UserFilter` hold an optional `managers` wherever they stand; it is
  filled where `include=managers` is asked for, on their own listings and cards.
- From `userRequests->get()`, a `UserRequest` holds the listing's optional `user` and `author`, and
  its `content` the listing's `amount` and `currency_id`.

## 0.9.0

### May break your build (types only)

- PHPStan reads `user_id` and `author_id` on tasks and requests as `int|null`, and a task's or
  request's `user` and `author`, a user's `department`, `position`, `location`, `dismissal` and
  `meta`, and an attendance row's `location` as possibly `null`. The values are what the API
  already sent; nothing changes at runtime.

### Changed in the API

Reaches you whether or not you update this package.

- `POST /users/upsert` names a person by `id`, the one this API issued, or by `external_id`; an
  item naming neither always creates. Send both to give your key to somebody added in the web
  application. `first_name` and `location_id` are the minimum only on an item that may create, and
  `role` may be left out: a new person is an `employee`. A dismissed person's `id` is refused with
  `422`.
- The same call sets what a person may do: `permission_template_id`, and `managed_locations`,
  `managed_departments` and `managed_user_filters` for an admin. A template sets the role, and a
  managed list replaces what the person holds. An item changing any of them needs `access:write`
  beside `users:write` (`full` covers both); resending the role a person already holds needs
  nothing more.
- A demoted admin loses their managed scope, and a request still waiting on them to approve skips
  their turn. It is cancelled only when they were the last approver left to decide.
- `GET /users` and `GET /users/{id}` answer `permission_template`, `managed_locations`,
  `managed_departments` and `managed_user_filters` when `include` names them, with `access:read`.
- Webhooks announce checklists, documents and payslips: `checklist.created`, `checklist.completed`,
  `checklist.approved`, `checklist.rejected`, `checklist.deleted`, `document.signed`,
  `document.rejected`, `document.revoked`, `document.annulled`, `payslip.approved` and
  `payslip.deleted`. Subscribe to them in `events` of `POST /webhooks` and `PUT /webhooks/{id}`;
  `GET /webhooks/events` lists them, and the `events` filter of `GET /webhooks/deliveries` takes
  them, now up to 31. Each needs its section's read scope: `checklists:read`, `documents:read` or
  `payroll:read`.
- Documents answer `revoked_at`: when one stopped counting — withdrawn before everyone signed,
  closed with the request it was issued for, replaced by a re-issued order, or annulled after it
  was signed. `signature` keeps describing the signing, so check `revoked_at` before relying on a
  signed one.
- `include=author` on `GET /user-requests` answers whoever filed the request, as `author_id` names;
  before, it answered the request's user. `include=user` there answers `external_id`, `code` and
  `middle_name` as held, where it answered `null`.
- The document now says `null` where the API already answered it: a user's `department`,
  `position`, `location`, `dismissal` and `meta`, an attendance row's `location`, a task's `user`,
  `author`, `user_id` and `author_id` once that person is dismissed or deleted, and a request's once
  deleted.

### New

- `$clockster->permissionTemplates`: `list()`, `listAll()` and `get()` over
  `/permission-templates` — the company's permission templates, each with the `role` it sets;
  `is_default` marks the one a new employee gets. They need `access:read`.
- `users->upsert()` takes `id`, `permission_template_id`, `managed_locations`,
  `managed_departments` and `managed_user_filters`; `first_name`, `role` and `location_id` are
  optional.
- `PermissionTemplatesRole`, `UsersInclude::PERMISSION_TEMPLATE` and the three `MANAGED_*`, and
  eleven `WebhooksEvent` constants (`CHECKLIST_CREATED` …), each in its `values()`.

## 0.8.0

### May break your build (types only)

Nothing. The value is additive.

### Changed in the API

Reaches you whether or not you update this package.

- Webhooks announce `task.reopened`: a `completed` or `incompleted` task reopened in the app, which
  makes it `started` again. Subscribe to it in `events` of `POST /webhooks` and `PUT /webhooks/{id}`;
  `GET /webhooks/events` lists it, and the `events` filter of `GET /webhooks/deliveries` takes it,
  now up to 20.
- `POST /users/dismiss`: a request still waiting on someone dismissed to approve skips their turn
  and moves on to the next approver. It is cancelled only when they were the last approver left to
  decide, and approvals they already gave stand. Before, every such request was cancelled.
- `DELETE /checklists/{id}`: files on the checklist itself no longer keep it from being deleted,
  whoever uploaded them, and go with it. A file on an item still does.

### New

- `WebhooksEvent::TASK_REOPENED`, and the value in `WebhooksEvent::values()`.

## 0.7.0

### May break your build (types only)

Nothing. Four operations and five sets are new.

### New

- `$clockster->checklists`: `list()`, `listAll()`, `get()`, `create()` and `delete()` over
  `/checklists` — the checklists your company issues, one row shared by everyone a checklist is
  aimed at. `create()` files up to 100 of today's checklists, each once under your `external_id`: a
  key already on file answers `exists`, so a resend after a timeout is safe. `delete()` takes back
  one nobody has worked on yet; after that it answers `409` with `checklist_locked`.
- These calls need `checklists:read` and `checklists:write` on the API key, unless it is `full`.
- `Clockster\Generated\Enum\ChecklistsInclude`, `ChecklistsItemType`, `ChecklistsPriority`,
  `ChecklistsStatus` and `ChecklistsType`, a constant per value.

## 0.6.0

### May break your build (types only)

Nothing. The value is additive.

### Changed in the API

Reaches you whether or not you update this package.

- A single adjustment's `type` also takes `withholding` — in the `types` filter, which now takes up
  to seven, and in `POST /payroll/single-adjustments`. It comes off the take-home pay alone, as a
  loan repayment does, and leaves the company's cost as it is, where `single_deduction_post_tax`
  lowers both.
- `DELETE /documents/{id}` refuses a document sent to a counterparty, by e-mail or a copied signing
  link: `409` with `document_sent_to_counterparty`. It is withdrawn in the app instead.

### New

- `PayrollSingleAdjustmentsType::WITHHOLDING`, and the value in
  `PayrollSingleAdjustmentsType::values()`.

## 0.5.0

### May break your build (types only)

Nothing. The seventeen values are additive.

### Changed in the API

Reaches you whether or not you update this package.

- A company may hold up to ten API keys, each with full access or read or write access per
  section, and every operation names the scope it needs. A call outside the key's scopes answers
  `403` with `insufficient_scope`. A key issued before scopes has full access.
- The limit of 100 requests a minute is counted against the company and shared by all of its keys.
- A document's `type` also takes `srts`, `vaccination`, `social_id`, `disability_certificate`,
  `large_family_certificate`, `asp_certificate`, `tech_passport`, `pension`, `rk_passport`,
  `student_card`, `vnzh`, `pcr_certificate`, `lbg_card`, `insurance_policy`, `hunter`, `oralman`
  and `attorney` — in the `types` filter, which now takes up to 49, and in
  `POST /documents/upsert`.
- The API is also served to AI agents as an MCP server at `https://api.clockster.com/company/mcp`;
  the document's introduction says how to connect one.

### New

- A constant per new value on `DocumentsType`, and the seventeen in `DocumentsType::values()`.

## 0.4.0

### May break your build (types only)

Nothing. Three operations and one set are new.

### Changed in the API

Reaches you whether or not you update this package.

- `GET /payroll/payslips` answers the `external_id` of a dismissed employee. It was `null` on their
  payslips.

### New

- `$clockster->payroll->singleAdjustments`: `list()`, `listAll()`, `create()` and `delete()` over
  `/payroll/single-adjustments` — one-off additions and deductions that the next calculation of a
  payslip takes in. `create()` files up to 100 at a time, all or nothing; pass `idempotencyKey:` so a
  retry does not file them twice.
- `Clockster\Generated\Enum\PayrollSingleAdjustmentsType`, a constant per type, for `type` on
  `create()` and the `types` filter.

## 0.3.0

### May break your build (types only)

Nothing. The five values are additive.

### Changed in the API

Reaches you whether or not you update this package.

- A document's `type` also takes `driver_license`, `birth_certificate`, `marriage_certificate`,
  `divorce_certificate` and `change_fio_certificate` — in the `types` filter and in
  `POST /documents/upsert`.

### New

- A constant per new value on `DocumentsType`, and the five in `DocumentsType::values()`.

## 0.2.0

### May break your build (types only)

Nothing changes on the wire. Defer with `phpstan-baseline.neon` if you need to.

- `role`, `gender`, `locale`, `employment`, `type`, `status`, `leave_type` and `employment_type`
  were `string` and are now named sets. Use a constant (`UsersRole::EMPLOYEE`) or narrow your type.
- `links.first` and `links.last` were `mixed` and are now `null`, so a `!== null` check on either
  now reads as always false.
- `radius` no longer accepts `null`, and `priority` is now `0|1`.

### Changed in the API

Reaches you whether or not you update this package.

- A location's `radius` must be between 50 and 700. A value outside that is refused.
- `radius` cannot be cleared. Leave the key out to keep what is stored.
- `?employment=` takes only the ten terms of the set. An unknown one is refused rather than
  answering an empty page.

### New

- 27 classes of constants under `Clockster\Generated\Enum`, one per set of values.
- `Clockster\Write::filled()` drops the keys holding an empty string, so a blank cell in a file does
  not overwrite a stored value.
- `new Client($token, validate: true)` reads a body against the document and refuses one it says is
  wrong without sending it. Off by default.
- Every request body field carries its description in the docblock of the method that takes it.
