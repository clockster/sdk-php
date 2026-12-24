<?php

declare(strict_types=1);

namespace Clockster\Generated;

/**
 * Every shape the Company API answers with or accepts, as array shapes a static analyser
 * reads.
 *
 * Generated from openapi/company-v3.json — see scripts/generate.php. A key marked optional is absent
 * rather than null: an `include` relation is not there unless it was asked for, and a field
 * left out of a write keeps whatever is stored where a null one clears it.
 *
 * They are documentation and nothing else. What a method answers is a plain array, and a key
 * the API adds tomorrow is in it whether or not this file knows the name.
 *
 * The sets of values come first, written out, and the constants for each are a class of
 * their own under Enum. A closed set is on something you send, never in an answer, so
 * writing a field as one closes nothing you read. A set ending in `|string` is open: the API
 * adds values to it in minor releases, so any string passes where one is sent, and answers
 * carry it too.
 *
 * Names an earlier release used come last, each an alias of the type that replaced it.
 * They are deprecated and go in 2.0.
 *
 * @phpstan-type AttendanceInclude 'user'|'location'|'attachments'
 * @phpstan-type AttendanceSource 'device'|'mobile'|'frontend'|'api'|'system'
 * @phpstan-type AttendanceStatus 'out'|'in'|'break'
 * @phpstan-type ChecklistsInclude 'items'|'managers'|'users'|'issues'|'comments'|'attachments'|'author'
 * @phpstan-type ChecklistsItemType 'checkbox'|'boolean'|'option'|'number'|'comment'
 * @phpstan-type ChecklistsPriority 'low'|'normal'|'high'
 * @phpstan-type ChecklistsStatus 'created'|'started'|'completed'|'incompleted'|'pastdue'|'pending'
 * @phpstan-type ChecklistsType 'default'|'audit'
 * @phpstan-type DepartmentsInclude 'managers'
 * @phpstan-type DocumentsEmploymentType 'full_time'|'part_time'|'irregular_hours'|'contract_1'|'contract_2'|'apprenticeship'|'traineeship'|'piece_rate'|'probation'|'outstaffing'
 * @phpstan-type DocumentsInclude 'attachments'|'signers'|'labor_contract'
 * @phpstan-type DocumentsParty 'employee'|'counterparty'
 * @phpstan-type DocumentsType 'passport'|'cv'|'diploma'|'medical'|'photo'|'other'|'medical_book'|'employment_agreement'|'termination_of_employment_agreement'|'equipment_agreement'|'application'|'order'|'supplementary_agreement'|'job_description'|'nda'|'non_compete_agreement'|'data_processing_agreement'|'act_of_service_acceptance'|'health_and_safety_briefing'|'shift_schedule'|'letter'|'vacation_schedule'|'contract'|'agreement'|'goods_release_note'|'reconciliation_act'|'return_to_supplier'|'asset_transfer_act'|'driver_license'|'birth_certificate'|'marriage_certificate'|'divorce_certificate'|'change_fio_certificate'|'srts'|'vaccination'|'social_id'|'disability_certificate'|'large_family_certificate'|'asp_certificate'|'tech_passport'|'pension'|'rk_passport'|'student_card'|'vnzh'|'pcr_certificate'|'lbg_card'|'insurance_policy'|'hunter'|'oralman'|'attorney'
 * @phpstan-type LocationsInclude 'managers'
 * @phpstan-type PayrollPayslipsStatus 'draft'|'approved'|'paid'
 * @phpstan-type PayrollSingleAdjustmentsType 'service_charge'|'single_addition_pre_tax'|'single_addition_post_tax'|'single_loan'|'single_deduction_pre_tax'|'single_deduction_post_tax'|'withholding'
 * @phpstan-type PermissionTemplatesRole 'admin'|'employee'
 * @phpstan-type SchedulesLeaveType 'annual'|'unpaid'|'sick'|'unpaid_sick'|'maternity'|'paternity'|'special'|'day_off'|'compensatory'|'personal'|'emergency'|'unexcused_absence'
 * @phpstan-type SchedulesType 'work'|'free'|'leave'
 * @phpstan-type TasksInclude 'items'|'managers'|'user'|'author'
 * @phpstan-type TasksStatus 'created'|'started'|'paused'|'completed'|'incompleted'|'pastdue'
 * @phpstan-type TimesheetsInclude 'actual'|'variance'|'user'|'location'|'department'|'position'
 * @phpstan-type UserFiltersInclude 'managers'
 * @phpstan-type UserRequestsInclude 'content'|'user'|'author'|'approvers'
 * @phpstan-type UserRequestsLeaveType 'annual'|'unpaid'|'sick'|'unpaid_sick'|'maternity'|'paternity'|'special'|'partial_day'|'day_off'|'compensatory'|'personal'|'emergency'
 * @phpstan-type UserRequestsStatus 'pending'|'accepted'|'rejected'|'cancelled'|'approval'|'execution'|'signing'
 * @phpstan-type UserRequestsType 'leave'|'work'|'general'|'finance'
 * @phpstan-type UsersEmployment 'full_time'|'part_time'|'irregular_hours'|'contract_1'|'contract_2'|'apprenticeship'|'traineeship'|'piece_rate'|'probation'|'outstaffing'
 * @phpstan-type UsersGender 'male'|'female'|'other'
 * @phpstan-type UsersInclude 'location'|'locations'|'department'|'position'|'user_filters'|'dismissal'|'meta'|'permission_template'|'managed_locations'|'managed_departments'|'managed_user_filters'
 * @phpstan-type UsersLocale 'en'|'ru'|'kk'|'uk'|'id'|'uz'|'az'|'fr'|'vi'|'zh'
 * @phpstan-type UsersRole 'admin'|'employee'
 * @phpstan-type UsersStatus 'active'|'dismissed'|'all'
 * @phpstan-type WebhooksDeliveriesInclude 'payload'
 * @phpstan-type WebhooksEvent 'user.created'|'user.updated'|'user.deleted'|'user.restored'|'user.purged'|'location.created'|'location.updated'|'location.deleted'|'department.created'|'department.updated'|'department.deleted'|'position.created'|'position.updated'|'position.deleted'|'task.created'|'task.completed'|'task.approved'|'task.rejected'|'task.reopened'|'task.deleted'|'checklist.created'|'checklist.completed'|'checklist.approved'|'checklist.rejected'|'checklist.deleted'|'document.signed'|'document.rejected'|'document.revoked'|'document.annulled'|'payslip.approved'|'payslip.deleted'|'user_request.created'|'user_request.approved'|'user_request.rejected'|'user_request.cancelled'|string
 * @phpstan-type MeResponse array{
 *     data: Company,
 * }
 * @phpstan-type Company array{
 *     id: int,
 *     title: string,
 * }
 * @phpstan-type AttendanceListResponse array{
 *     data: list<AttendanceRecord>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type AttendanceRecord array{
 *     id: int,
 *     user_id: int,
 *     location_id: int|null,
 *     datetime: string,
 *     status: string,
 *     source: string,
 *     latitude: float|null,
 *     longitude: float|null,
 *     address: string|null,
 *     comment: string|null,
 *     created_at: string|null,
 *     user?: EmployeeShort|null,
 *     location?: Location|null,
 *     attachments?: list<Attachment>,
 * }
 * @phpstan-type EmployeeShort array{
 *     id: int,
 *     external_id: string|null,
 *     code: string|null,
 *     first_name: string,
 *     middle_name: string|null,
 *     last_name: string|null,
 * }
 * @phpstan-type Location array{
 *     id: int,
 *     external_id: string|null,
 *     code: string|null,
 *     title: string,
 *     description: string|null,
 *     latitude: float|null,
 *     longitude: float|null,
 *     radius: int,
 *     created_at: string|null,
 *     updated_at: string|null,
 *     managers?: list<EmployeeShort>,
 * }
 * @phpstan-type Attachment array{
 *     id: int,
 *     name: string,
 *     description: string|null,
 *     format: string,
 *     url: string,
 *     created_at: string,
 * }
 * @phpstan-type PageLinks array{
 *     first: null,
 *     last: null,
 *     prev: string|null,
 *     next: string|null,
 * }
 * @phpstan-type PageMeta array{
 *     path?: string,
 *     per_page: int,
 *     next_cursor: string|null,
 *     prev_cursor: string|null,
 * }
 * @phpstan-type AttendanceRecordBody array{
 *     attendance: list<AttendanceRecordAttendanceItem>,
 * }
 * @phpstan-type AttendanceRecordAttendanceItem array{
 *     user_id: int,
 *     location_id?: int|null,
 *     shift_id?: int|null,
 *     status: AttendanceStatus,
 *     datetime: string,
 *     comment?: string|null,
 * }
 * @phpstan-type AttendanceRecordResponse array{
 *     data: list<AttendanceOutcome>,
 * }
 * @phpstan-type AttendanceOutcome array{
 *     user_id: int,
 *     datetime: string,
 *     status: string,
 *     id: int,
 *     result: string,
 * }
 * @phpstan-type ChecklistsCreateBody array{
 *     checklists: list<ChecklistsCreateChecklist>,
 * }
 * @phpstan-type ChecklistsCreateChecklist array{
 *     external_id: string,
 *     title: string,
 *     description?: string|null,
 *     type: ChecklistsType,
 *     priority: ChecklistsPriority,
 *     timezone: string,
 *     date_start: string,
 *     date_end: string,
 *     time_start?: string|null,
 *     time_end?: string|null,
 *     time_notify?: string|null,
 *     req_approve?: bool,
 *     req_notify?: bool,
 *     geofence?: bool,
 *     gallery?: bool,
 *     is_keep_status?: bool,
 *     min_score?: int|null,
 *     author_id?: int|null,
 *     locations?: list<int>|null,
 *     departments?: list<int>|null,
 *     positions?: list<int>|null,
 *     user_filters?: list<int>|null,
 *     users?: list<int>|null,
 *     managers?: list<int>|null,
 *     items: list<ChecklistsCreateChecklistItem>,
 * }
 * @phpstan-type ChecklistsCreateChecklistItem array{
 *     section?: string|null,
 *     title: string,
 *     type: ChecklistsItemType,
 *     is_required: bool,
 *     photos: int,
 *     geofence: bool,
 *     time_start?: string|null,
 *     time_end?: string|null,
 *     score?: int|null,
 *     min_number?: int|null,
 *     max_number?: int|null,
 * }
 * @phpstan-type ChecklistsCreateResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type UpsertOutcome array{
 *     external_id: string|null,
 *     id: int,
 *     result: string,
 * }
 * @phpstan-type ChecklistsDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type DeleteOutcome array{
 *     id: int,
 *     result: string,
 * }
 * @phpstan-type ChecklistsGetResponse array{
 *     data: Checklist,
 * }
 * @phpstan-type Checklist array{
 *     id: int,
 *     external_id: string|null,
 *     title: string,
 *     description: string|null,
 *     type: string,
 *     status: string,
 *     priority: string,
 *     min_score: int|null,
 *     score_percent: int,
 *     template_id: int|null,
 *     author_id: int|null,
 *     locations: list<int>,
 *     departments: list<int>,
 *     positions: list<int>,
 *     user_filters: list<int>,
 *     date_start: string|null,
 *     date_end: string|null,
 *     time_start: string|null,
 *     time_end: string|null,
 *     timezone: string|null,
 *     time_notify: string|null,
 *     req_approve: bool,
 *     req_notify: bool,
 *     geofence: bool,
 *     gallery: bool,
 *     is_keep_status: bool,
 *     time_worked: int,
 *     started_at: string|null,
 *     completed_at: string|null,
 *     created_at: string,
 *     updated_at: string,
 *     items?: list<ChecklistItem>,
 *     managers?: list<ChecklistManager>,
 *     users?: list<EmployeeShort>,
 *     issues?: list<ChecklistIssue>,
 *     comments?: list<ChecklistComment>,
 *     attachments?: list<Attachment>,
 *     author?: EmployeeShort|null,
 * }
 * @phpstan-type ChecklistItem array{
 *     id: int,
 *     section: string|null,
 *     title: string,
 *     type: string,
 *     is_required: bool,
 *     photos: int,
 *     geofence: bool,
 *     time_start: string|null,
 *     time_end: string|null,
 *     min_number: int|null,
 *     max_number: int|null,
 *     value: mixed,
 *     note: string|null,
 *     score: int,
 *     is_completed: bool,
 *     completed_at: string|null,
 *     user: EmployeeShort|null,
 *     latitude: float|null,
 *     longitude: float|null,
 *     has_issue: bool,
 *     issue: string|null,
 *     attachments: list<Attachment>,
 * }
 * @phpstan-type ChecklistManager array{
 *     id: int,
 *     external_id: string|null,
 *     code: string|null,
 *     first_name: string,
 *     middle_name: string|null,
 *     last_name: string|null,
 *     status: string,
 *     updated_at: string,
 * }
 * @phpstan-type ChecklistIssue array{
 *     id: int,
 *     item_id: int,
 *     stage: string,
 *     severity: string,
 *     description: string|null,
 *     reporter_id: int|null,
 *     assignee_id: int|null,
 *     due_date: string|null,
 *     resolved_note: string|null,
 *     resolved_at: string|null,
 *     resolved_by: int|null,
 *     verified_at: string|null,
 *     verified_by: int|null,
 *     created_at: string,
 * }
 * @phpstan-type ChecklistComment array{
 *     id: int,
 *     parent_id: int|null,
 *     user: EmployeeShort|null,
 *     text: string,
 *     created_at: string,
 * }
 * @phpstan-type ChecklistsListResponse array{
 *     data: list<Checklist>,
 *     meta: PageMeta,
 * }
 * @phpstan-type DepartmentsDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type DepartmentsGetResponse array{
 *     data: Department,
 * }
 * @phpstan-type Department array{
 *     id: int,
 *     external_id: string|null,
 *     title: string,
 *     description: string|null,
 *     created_at: string|null,
 *     updated_at: string|null,
 *     managers?: list<EmployeeShort>,
 * }
 * @phpstan-type DepartmentsListResponse array{
 *     data: list<Department>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type DepartmentsUpsertBody array{
 *     items: list<DepartmentsUpsertItem>,
 * }
 * @phpstan-type DepartmentsUpsertItem array{
 *     external_id: string,
 *     title: string,
 *     description?: string|null,
 * }
 * @phpstan-type DepartmentsUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type DocumentsDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type DocumentsGetResponse array{
 *     data: Document,
 * }
 * @phpstan-type Document array{
 *     id: int,
 *     external_id: string|null,
 *     user_id: int|null,
 *     author_id: int|null,
 *     party: string,
 *     type: string,
 *     name: string|null,
 *     contract_number: string|null,
 *     employment_type: string|null,
 *     start_date: string|null,
 *     end_date: string|null,
 *     expiration_date: string|null,
 *     parent_document_id: int|null,
 *     signature: DocumentSignature,
 *     revoked_at: string|null,
 *     created_at: string,
 *     updated_at: string|null,
 *     attachments?: list<Attachment>,
 *     signers?: list<DocumentSigner>,
 *     labor_contract?: LaborContract|null,
 * }
 * @phpstan-type DocumentSignature array{
 *     state: string,
 *     completed_at: string|null,
 * }
 * @phpstan-type DocumentSigner array{
 *     type: string,
 *     status: string,
 *     signed_at: string|null,
 *     signed_via: string|null,
 *     party_id: int,
 *     party_type: string,
 * }
 * @phpstan-type LaborContract array{
 *     id: int,
 *     external_contract_id: string,
 *     iin: string,
 *     contract_number: string|null,
 *     contract_date: string|null,
 *     begin_date: string|null,
 *     end_date: string|null,
 *     termination_date: string|null,
 *     established_post: string|null,
 *     has_contract_file: bool,
 * }
 * @phpstan-type DocumentsListResponse array{
 *     data: list<Document>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type DocumentsUpsertBody array{
 *     documents: list<DocumentsUpsertDocument>,
 * }
 * @phpstan-type DocumentsUpsertDocument array{
 *     external_id: string,
 *     type: DocumentsType,
 *     user_id: int,
 *     name?: string|null,
 *     contract_number?: string|null,
 *     employment_type?: DocumentsEmploymentType|null,
 *     start_date?: string|null,
 *     end_date?: string|null,
 *     expiration_date?: string|null,
 *     parent_external_id?: string|null,
 *     file_id?: int|null,
 * }
 * @phpstan-type DocumentsUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type FilesUploadResponse array{
 *     data: UploadedFile,
 * }
 * @phpstan-type UploadedFile array{
 *     id: int,
 *     name: string,
 *     format: string,
 *     url: string,
 *     created_at: string,
 * }
 * @phpstan-type LocationsDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type LocationsGetResponse array{
 *     data: Location,
 * }
 * @phpstan-type LocationsListResponse array{
 *     data: list<Location>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type LocationsUpsertBody array{
 *     items: list<LocationsUpsertItem>,
 * }
 * @phpstan-type LocationsUpsertItem array{
 *     external_id: string,
 *     title: string,
 *     description?: string|null,
 *     code?: string|null,
 *     latitude?: float|null,
 *     longitude?: float|null,
 *     radius?: int,
 * }
 * @phpstan-type LocationsUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type PayrollPayslipsListResponse array{
 *     data: list<Payslip>,
 *     meta: PageMeta,
 * }
 * @phpstan-type Payslip array{
 *     id: int,
 *     user: EmployeeRef,
 *     author_id: int|null,
 *     period: PayslipPeriod,
 *     status: string,
 *     currency: string|null,
 *     take_home: float|null,
 *     ctc: float|null,
 *     salary: PayslipSalary,
 *     additions: list<PayslipLine>,
 *     deductions: list<PayslipLine>,
 *     allowances: list<PayslipLine>,
 *     loan_repaid: float,
 *     updated_at: string|null,
 * }
 * @phpstan-type EmployeeRef array{
 *     id: int,
 *     external_id: string|null,
 * }
 * @phpstan-type PayslipPeriod array{
 *     from: string,
 *     to: string,
 *     month: string|null,
 * }
 * @phpstan-type PayslipSalary array{
 *     basic_rate: float|null,
 *     basic_type: string|null,
 *     work_days: int|null,
 *     worked_days: int|null,
 * }
 * @phpstan-type PayslipLine array{
 *     title: string,
 *     type: string,
 *     value: float,
 *     pre_tax: bool,
 *     comment: string|null,
 * }
 * @phpstan-type PayrollSingleAdjustmentsCreateBody array{
 *     adjustments: list<PayrollSingleAdjustmentsCreateAdjustment>,
 * }
 * @phpstan-type PayrollSingleAdjustmentsCreateAdjustment array{
 *     user_id: int,
 *     type: PayrollSingleAdjustmentsType,
 *     amount: float,
 *     date: string,
 *     title?: string|null,
 * }
 * @phpstan-type PayrollSingleAdjustmentsCreateResponse array{
 *     data: list<SingleAdjustment>,
 * }
 * @phpstan-type SingleAdjustment array{
 *     id: int,
 *     user: EmployeeRef,
 *     type: string,
 *     title: string|null,
 *     amount: float|null,
 *     date: string,
 *     created_at: string,
 * }
 * @phpstan-type PayrollSingleAdjustmentsDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type PayrollSingleAdjustmentsListResponse array{
 *     data: list<SingleAdjustment>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type PermissionTemplatesGetResponse array{
 *     data: PermissionTemplate,
 * }
 * @phpstan-type PermissionTemplate array{
 *     id: int,
 *     title: string,
 *     description: string|null,
 *     role: string|null,
 *     is_default: bool,
 *     created_at: string,
 *     updated_at: string,
 * }
 * @phpstan-type PermissionTemplatesListResponse array{
 *     data: list<PermissionTemplate>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type PositionsDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type PositionsGetResponse array{
 *     data: Position,
 * }
 * @phpstan-type Position array{
 *     id: int,
 *     external_id: string|null,
 *     title: string,
 *     description: string|null,
 *     created_at: string|null,
 *     updated_at: string|null,
 * }
 * @phpstan-type PositionsListResponse array{
 *     data: list<Position>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type PositionsUpsertBody array{
 *     items: list<PositionsUpsertItem>,
 * }
 * @phpstan-type PositionsUpsertItem array{
 *     external_id: string,
 *     title: string,
 *     description?: string|null,
 * }
 * @phpstan-type PositionsUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type SchedulesCreateBody array{
 *     schedules: list<WorkSchedule|FreeSchedule|LeaveSchedule>,
 * }
 * @phpstan-type WorkSchedule array{
 *     type: SchedulesType,
 *     dates: list<string>,
 *     users: list<int>,
 *     location_id?: int|null,
 *     department_id?: int|null,
 *     position_id?: int|null,
 *     timezone: string,
 *     start?: string|null,
 *     end?: string|null,
 *     break_time?: int|null,
 *     grace_start?: int|null,
 *     grace_end?: int|null,
 *     boundary_start?: int|null,
 *     boundary_end?: int|null,
 *     shifts?: list<WorkScheduleShift>|null,
 * }
 * @phpstan-type WorkScheduleShift array{
 *     start: string,
 *     end: string,
 *     location_id?: int|null,
 *     department_id?: int|null,
 *     position_id?: int|null,
 * }
 * @phpstan-type FreeSchedule array{
 *     type: SchedulesType,
 *     dates: list<string>,
 *     users: list<int>,
 *     location_id?: int|null,
 *     department_id?: int|null,
 *     position_id?: int|null,
 *     timezone: string,
 *     start: string,
 *     end: string,
 *     time_planned?: int|null,
 *     boundary_end?: int|null,
 * }
 * @phpstan-type LeaveSchedule array{
 *     type: SchedulesType,
 *     dates: list<string>,
 *     users: list<int>,
 *     location_id?: int|null,
 *     department_id?: int|null,
 *     position_id?: int|null,
 *     leave_type: SchedulesLeaveType,
 * }
 * @phpstan-type SchedulesCreateResponse array{
 *     data: list<Schedule>,
 * }
 * @phpstan-type Schedule array{
 *     id: int,
 *     type: string,
 *     leave_type: string|null,
 *     is_split: bool,
 *     dates: list<string>,
 *     timezone: string|null,
 *     start: string|null,
 *     end: string|null,
 *     time_planned: int,
 *     break_time: int,
 *     grace_start: int,
 *     grace_end: int,
 *     boundary_start: int,
 *     boundary_end: int,
 *     location_id: int|null,
 *     department_id: int|null,
 *     position_id: int|null,
 *     shifts: list<ScheduleShift>,
 *     users: list<EmployeeRef>,
 * }
 * @phpstan-type ScheduleShift array{
 *     id: int,
 *     start: string|null,
 *     end: string|null,
 *     time_planned: int,
 *     location_id: int|null,
 *     department_id: int|null,
 *     position_id: int|null,
 * }
 * @phpstan-type SchedulesDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type SchedulesGetResponse array{
 *     data: Schedule,
 * }
 * @phpstan-type TasksDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type TasksGetResponse array{
 *     data: Task,
 * }
 * @phpstan-type Task array{
 *     id: int,
 *     external_id: string|null,
 *     title: string,
 *     description: string|null,
 *     status: string,
 *     active: bool,
 *     priority: int,
 *     user_id: int|null,
 *     author_id: int|null,
 *     category_id: int|null,
 *     location_id: int|null,
 *     department_id: int|null,
 *     position_id: int|null,
 *     due_date: string|null,
 *     time_start: string|null,
 *     time_end: string|null,
 *     timezone: string|null,
 *     kpi_plan: float,
 *     kpi_fact: float,
 *     time_worked: int,
 *     started_at: string|null,
 *     finished_at: string|null,
 *     created_at: string,
 *     updated_at: string,
 *     items?: list<TaskItem>,
 *     managers?: list<EmployeeShort>,
 *     user?: EmployeeShort|null,
 *     author?: EmployeeShort|null,
 * }
 * @phpstan-type TaskItem array{
 *     id: int,
 *     title: string,
 *     order: int|null,
 *     is_completed: bool,
 * }
 * @phpstan-type TasksListResponse array{
 *     data: list<Task>,
 *     meta: PageMeta,
 * }
 * @phpstan-type TasksUpsertBody array{
 *     tasks: list<TasksUpsertTask>,
 * }
 * @phpstan-type TasksUpsertTask array{
 *     external_id: string,
 *     title: string,
 *     description?: string|null,
 *     user_id: int,
 *     category_id?: int|null,
 *     location_id?: int|null,
 *     department_id?: int|null,
 *     position_id?: int|null,
 *     due_date?: string|null,
 *     time_start?: string|null,
 *     time_end?: string|null,
 *     timezone?: string|null,
 *     priority?: 0|1,
 *     active?: bool,
 *     kpi_plan?: float|null,
 *     managers?: list<int>|null,
 *     items?: list<TasksUpsertTaskItem>|null,
 * }
 * @phpstan-type TasksUpsertTaskItem array{
 *     title: string,
 *     order?: int|null,
 * }
 * @phpstan-type TasksUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type TimesheetsListResponse array{
 *     data: list<TimesheetDay>,
 *     meta: TimesheetPageMeta,
 * }
 * @phpstan-type TimesheetDay array{
 *     date: string,
 *     user: EmployeeIdentity,
 *     planned: TimesheetPlan|null,
 *     actual?: TimesheetActual,
 *     variance?: TimesheetVariance,
 * }
 * @phpstan-type EmployeeIdentity array{
 *     id: int,
 *     external_id: string|null,
 *     code?: string|null,
 *     first_name?: string,
 *     middle_name?: string|null,
 *     last_name?: string|null,
 * }
 * @phpstan-type TimesheetPlan array{
 *     schedule_id: int,
 *     type: string,
 *     leave_type: string|null,
 *     is_split: bool,
 *     timezone: string|null,
 *     start: string|null,
 *     end: string|null,
 *     time_planned: int,
 *     break_time: int,
 *     grace_start: int,
 *     grace_end: int,
 *     shifts: list<TimesheetPlanShift>,
 *     location_id: int|null,
 *     department_id: int|null,
 *     position_id: int|null,
 *     location?: EntityRef|null,
 *     department?: EntityRef|null,
 *     position?: EntityRef|null,
 * }
 * @phpstan-type TimesheetPlanShift array{
 *     id: int,
 *     code: string|null,
 *     start: string|null,
 *     end: string|null,
 *     time_planned: int,
 *     location_id: int|null,
 *     department_id: int|null,
 *     position_id: int|null,
 *     location?: EntityRef|null,
 *     department?: EntityRef|null,
 *     position?: EntityRef|null,
 * }
 * @phpstan-type EntityRef array{
 *     id: int,
 *     external_id: string|null,
 *     title: string,
 * }
 * @phpstan-type TimesheetActual array{
 *     in: string|null,
 *     out: string|null,
 *     time_worked: int,
 *     time_break: int,
 *     time_worked_day_off: int,
 *     time_night: int,
 *     shifts: list<TimesheetActualShift>,
 * }
 * @phpstan-type TimesheetActualShift array{
 *     id: int,
 *     in: string|null,
 *     out: string|null,
 *     time_worked: int,
 * }
 * @phpstan-type TimesheetVariance array{
 *     time_late: int,
 *     time_early_left: int,
 *     time_overworked: int,
 *     time_underworked: int,
 * }
 * @phpstan-type TimesheetPageMeta array{
 *     users_per_page: int,
 *     next_cursor: string|null,
 *     prev_cursor: string|null,
 * }
 * @phpstan-type UserFiltersDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type UserFiltersGetResponse array{
 *     data: UserFilter,
 * }
 * @phpstan-type UserFilter array{
 *     id: int,
 *     external_id: string|null,
 *     title: string,
 *     description: string|null,
 *     created_at: string,
 *     updated_at: string,
 *     managers?: list<EmployeeShort>,
 * }
 * @phpstan-type UserFiltersListResponse array{
 *     data: list<UserFilter>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type UserFiltersUpsertBody array{
 *     items: list<UserFiltersUpsertItem>,
 * }
 * @phpstan-type UserFiltersUpsertItem array{
 *     external_id: string,
 *     title: string,
 *     description?: string|null,
 * }
 * @phpstan-type UserFiltersUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type UserRequestsApproveBody array{
 *     approver_id: int,
 *     comment?: string|null,
 * }
 * @phpstan-type UserRequestsApproveResponse array{
 *     data: UserRequest,
 * }
 * @phpstan-type UserRequest array{
 *     id: int,
 *     type: string,
 *     subtype: string|null,
 *     status: string,
 *     awaiting_signature: bool,
 *     user_id: int|null,
 *     author_id: int|null,
 *     period: UserRequestPeriod,
 *     comment: string|null,
 *     amount: float|null,
 *     currency: string|null,
 *     created_at: string,
 *     updated_at: string,
 *     content?: array<string, mixed>,
 *     user?: EmployeeShort|null,
 *     author?: EmployeeShort|null,
 *     approvers?: list<UserRequestApprover>,
 * }
 * @phpstan-type UserRequestPeriod array{
 *     date_start: string|null,
 *     date_end: string|null,
 * }
 * @phpstan-type UserRequestApprover array{
 *     id: int,
 *     external_id: string|null,
 *     code: string|null,
 *     first_name: string,
 *     middle_name: string|null,
 *     last_name: string|null,
 *     status: string,
 *     decided_at: string|null,
 * }
 * @phpstan-type UserRequestsCancelBody array{
 *     comment?: string|null,
 * }
 * @phpstan-type UserRequestsCancelResponse array{
 *     data: UserRequest,
 * }
 * @phpstan-type LeaveRequestInput array{
 *     type: UserRequestsType,
 *     user_id: int,
 *     comment?: string|null,
 *     approver_ids?: list<int>|null,
 *     file_ids?: list<int>|null,
 *     leave_type: UserRequestsLeaveType,
 *     dates: list<string>,
 *     start?: string|null,
 *     end?: string|null,
 *     timezone?: string|null,
 * }
 * @phpstan-type UserRequestsCreateResponse array{
 *     data: UserRequest,
 * }
 * @phpstan-type UserRequestsGetResponse array{
 *     data: UserRequest,
 * }
 * @phpstan-type UserRequestsListResponse array{
 *     data: list<UserRequest>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type UserRequestsRejectBody array{
 *     approver_id: int,
 *     comment?: string|null,
 * }
 * @phpstan-type UserRequestsRejectResponse array{
 *     data: UserRequest,
 * }
 * @phpstan-type UsersDismissBody array{
 *     users: list<UsersDismissUser>,
 * }
 * @phpstan-type UsersDismissUser array{
 *     external_id?: string,
 *     id?: int,
 * }
 * @phpstan-type UsersDismissResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type UsersGetResponse array{
 *     data: Employee,
 * }
 * @phpstan-type Employee array{
 *     id: int,
 *     external_id: string|null,
 *     code: string|null,
 *     first_name: string,
 *     middle_name: string|null,
 *     last_name: string|null,
 *     email: string|null,
 *     phone: string|null,
 *     extra_phone: string|null,
 *     role: string|null,
 *     gender: string|null,
 *     national_id: string|null,
 *     tax_id: string|null,
 *     insurance_id: string|null,
 *     employment: string|null,
 *     locale: string,
 *     timezone: string|null,
 *     date_birth: string|null,
 *     date_hire: string|null,
 *     date_leave: string|null,
 *     photo: string|null,
 *     created_at: string,
 *     updated_at: string,
 *     dismissed_at: string|null,
 *     location?: Location|null,
 *     locations?: list<Location>,
 *     department?: Department|null,
 *     position?: Position|null,
 *     user_filters?: list<UserFilter>,
 *     dismissal?: DismissalReason|null,
 *     meta?: EmployeeMeta|null,
 *     permission_template?: PermissionTemplate|null,
 *     managed_locations?: list<Location>,
 *     managed_departments?: list<Department>,
 *     managed_user_filters?: list<UserFilter>,
 * }
 * @phpstan-type DismissalReason array{
 *     id: int,
 *     title: string,
 * }
 * @phpstan-type EmployeeMeta array{
 *     birth_place: string|null,
 *     marital_status: string|null,
 *     religion: string|null,
 *     blood_type: string|null,
 *     children: int|null,
 *     contact_name: string|null,
 *     relationship: string|null,
 *     phone: string|null,
 *     domicile_address: string|null,
 *     domicile_city: string|null,
 *     domicile_province: string|null,
 *     domicile_district: string|null,
 *     domicile_postal_code: string|null,
 *     document_address: string|null,
 *     document_city: string|null,
 *     document_province: string|null,
 *     document_district: string|null,
 *     document_postal_code: string|null,
 *     education_level: string|null,
 *     education_institution: string|null,
 *     education_major: string|null,
 *     graduation_year: int|null,
 *     education_gpa: float|null,
 *     full_name: string|null,
 *     alias_name: string|null,
 *     local_name: string|null,
 *     nationality: string|null,
 *     marriage_date: string|null,
 *     retire_age: int|null,
 *     retire_date: string|null,
 *     ethnic_origin: string|null,
 *     contract_number: string|null,
 *     health_insurance_id: string|null,
 *     gov_savings_id: string|null,
 *     gov_savings_acc: string|null,
 * }
 * @phpstan-type UsersListResponse array{
 *     data: list<Employee>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type UsersUpsertBody array{
 *     users: list<UsersUpsertUser>,
 * }
 * @phpstan-type UsersUpsertUser array{
 *     id?: int|null,
 *     external_id?: string|null,
 *     first_name?: string,
 *     middle_name?: string|null,
 *     last_name?: string|null,
 *     code?: string|null,
 *     email?: string|null,
 *     phone?: string|null,
 *     extra_phone?: string|null,
 *     role?: UsersRole,
 *     gender?: UsersGender|null,
 *     locale?: UsersLocale|null,
 *     timezone?: string|null,
 *     date_hire?: string|null,
 *     date_leave?: string|null,
 *     date_birth?: string|null,
 *     national_id?: string|null,
 *     tax_id?: string|null,
 *     insurance_id?: string|null,
 *     employment?: UsersEmployment|null,
 *     responsibility?: string|null,
 *     location_id?: int,
 *     locations?: list<int>|null,
 *     department_id?: int|null,
 *     position_id?: int|null,
 *     user_filters?: list<int>|null,
 *     permission_template_id?: int|null,
 *     managed_locations?: list<int>|null,
 *     managed_departments?: list<int>|null,
 *     managed_user_filters?: list<int>|null,
 * }
 * @phpstan-type UsersUpsertResponse array{
 *     data: list<UpsertOutcome>,
 * }
 * @phpstan-type WebhooksCreateBody array{
 *     title?: string|null,
 *     url: string,
 *     contact_email?: string|null,
 *     events: list<WebhooksEvent>,
 *     auth_basic?: WebhooksCreateAuthBasic|null,
 *     auth_token?: string|null,
 *     active: bool,
 * }
 * @phpstan-type WebhooksCreateAuthBasic array{
 *     username?: string,
 *     password?: string,
 * }
 * @phpstan-type WebhooksCreateResponse array{
 *     data: WebhookEndpoint,
 * }
 * @phpstan-type WebhookEndpoint array{
 *     id: int,
 *     title: string|null,
 *     url: string,
 *     contact_email: string|null,
 *     secret: string,
 *     events: list<WebhooksEvent>,
 *     auth: WebhookAuth,
 *     active: bool,
 *     health: WebhookHealth,
 * }
 * @phpstan-type WebhookAuth array{
 *     type: string,
 *     username: string|null,
 * }
 * @phpstan-type WebhookHealth array{
 *     consecutive_failures: int,
 *     last_success_at: string|null,
 *     last_failure_at: string|null,
 *     last_failure_status: int|null,
 *     disabled_at: string|null,
 *     disabled_reason: string|null,
 * }
 * @phpstan-type WebhooksDeleteResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type WebhooksGetResponse array{
 *     data: WebhookEndpoint,
 * }
 * @phpstan-type WebhooksListResponse array{
 *     data: list<WebhookEndpoint>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type WebhooksRotateSecretResponse array{
 *     data: WebhookEndpoint,
 * }
 * @phpstan-type WebhooksUpdateBody array{
 *     title?: string|null,
 *     url: string,
 *     contact_email?: string|null,
 *     events: list<WebhooksEvent>,
 *     auth_basic?: WebhooksUpdateAuthBasic|null,
 *     auth_token?: string|null,
 *     active: bool,
 * }
 * @phpstan-type WebhooksUpdateAuthBasic array{
 *     username?: string,
 *     password?: string,
 * }
 * @phpstan-type WebhooksUpdateResponse array{
 *     data: WebhookEndpoint,
 * }
 * @phpstan-type WebhooksDeliveriesGetResponse array{
 *     data: WebhookDelivery,
 * }
 * @phpstan-type WebhookDelivery array{
 *     id: int,
 *     webhook_id: int|null,
 *     event: WebhooksEvent,
 *     state: string,
 *     attempts: int,
 *     response_status: int|null,
 *     failure_reason: string|null,
 *     occurred_at: string,
 *     next_attempt_at: string|null,
 *     processed_at: string|null,
 *     payload?: array<string, mixed>,
 * }
 * @phpstan-type WebhooksDeliveriesListResponse array{
 *     data: list<WebhookDelivery>,
 *     links: PageLinks,
 *     meta: PageMeta,
 * }
 * @phpstan-type WebhooksDeliveriesRedeliverResponse array{
 *     data: DeleteOutcome,
 * }
 * @phpstan-type WebhooksEventsListResponse array{
 *     data: list<WebhooksEvent>,
 * }
 *
 * Deprecated: use AttendanceRecord.
 * @phpstan-type AttendanceListRow AttendanceRecord
 * Deprecated: use AttendanceOutcome.
 * @phpstan-type AttendanceRecordRow AttendanceOutcome
 * Deprecated: use DismissalReason.
 * @phpstan-type EmployeeDismissal DismissalReason
 * Deprecated: use UploadedFile.
 * @phpstan-type FilesUploadData UploadedFile
 * Deprecated: use Company.
 * @phpstan-type MeData Company
 * Deprecated: use Payslip.
 * @phpstan-type PayrollPayslipsListRow Payslip
 * Deprecated: use PayslipPeriod.
 * @phpstan-type PayrollPayslipsListRowPeriod PayslipPeriod
 * Deprecated: use PayslipSalary.
 * @phpstan-type PayrollPayslipsListRowSalary PayslipSalary
 * Deprecated: use EmployeeRef.
 * @phpstan-type PayrollPayslipsListRowUser EmployeeRef
 * Deprecated: use EmployeeRef.
 * @phpstan-type ScheduleUser EmployeeRef
 * Deprecated: use EmployeeRef.
 * @phpstan-type SingleAdjustmentUser EmployeeRef
 * Deprecated: use TimesheetPageMeta.
 * @phpstan-type TimesheetsListMeta TimesheetPageMeta
 * Deprecated: use TimesheetDay.
 * @phpstan-type TimesheetsListRow TimesheetDay
 * Deprecated: use TimesheetActual.
 * @phpstan-type TimesheetsListRowActual TimesheetActual
 * Deprecated: use TimesheetActualShift.
 * @phpstan-type TimesheetsListRowActualShift TimesheetActualShift
 * Deprecated: use TimesheetPlan.
 * @phpstan-type TimesheetsListRowPlanned TimesheetPlan
 * Deprecated: use TimesheetPlanShift.
 * @phpstan-type TimesheetsListRowPlannedShift TimesheetPlanShift
 * Deprecated: use TimesheetVariance.
 * @phpstan-type TimesheetsListRowVariance TimesheetVariance
 * Deprecated: use array<string, mixed>.
 * @phpstan-type UserRequestContent array<string, mixed>
 * Deprecated: use array<string, mixed>.
 * @phpstan-type UserRequestContentClockin array<string, mixed>
 * Deprecated: use array<string, mixed>.
 * @phpstan-type WebhookDeliveryPayload array<string, mixed>
 * Deprecated: use WebhookAuth.
 * @phpstan-type WebhookEndpointAuth WebhookAuth
 */
final class Shapes
{
}
