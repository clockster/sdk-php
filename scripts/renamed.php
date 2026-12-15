<?php

declare(strict_types=1);

/**
 * Shape names a release published and a later one replaced: the old name => the type it now stands
 * for. generate.php writes each as a deprecated alias in Shapes.php; an entry goes in 2.0.
 */
return [
    // 1.0.0: shapes the document now names, and two that became objects with any keys.
    'AttendanceListRow' => 'AttendanceRecord',
    'AttendanceRecordRow' => 'AttendanceOutcome',
    'EmployeeDismissal' => 'DismissalReason',
    'FilesUploadData' => 'UploadedFile',
    'MeData' => 'Company',
    'PayrollPayslipsListRow' => 'Payslip',
    'PayrollPayslipsListRowPeriod' => 'PayslipPeriod',
    'PayrollPayslipsListRowSalary' => 'PayslipSalary',
    'PayrollPayslipsListRowUser' => 'EmployeeRef',
    'ScheduleUser' => 'EmployeeRef',
    'SingleAdjustmentUser' => 'EmployeeRef',
    'TimesheetsListMeta' => 'TimesheetPageMeta',
    'TimesheetsListRow' => 'TimesheetDay',
    'TimesheetsListRowActual' => 'TimesheetActual',
    'TimesheetsListRowActualShift' => 'TimesheetActualShift',
    'TimesheetsListRowPlanned' => 'TimesheetPlan',
    'TimesheetsListRowPlannedShift' => 'TimesheetPlanShift',
    'TimesheetsListRowVariance' => 'TimesheetVariance',
    'UserRequestContent' => 'array<string, mixed>',
    'UserRequestContentClockin' => 'array<string, mixed>',
    'WebhookDeliveryPayload' => 'array<string, mixed>',
    'WebhookEndpointAuth' => 'WebhookAuth',
];
