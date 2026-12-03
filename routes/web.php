<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\HrFileController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\ReportExportController;
use App\Livewire;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

// Maintenance: clear caches after a deploy (config/route/view + Spatie permissions).
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    try { Artisan::call('permission:cache-reset'); } catch (\Throwable $e) {}

    return 'Cache cleared: '.now()->toDateTimeString();
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/login/code', [AuthenticatedSessionController::class, 'twoFactor'])->name('login.two-factor');
    Route::post('/login/code', [AuthenticatedSessionController::class, 'verifyTwoFactor'])->middleware('throttle:10,1')->name('login.two-factor.verify');
    Route::post('/login/code/resend', [AuthenticatedSessionController::class, 'resendTwoFactor'])->middleware('throttle:4,1')->name('login.two-factor.resend');
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::get('/files/documents/{document}', [HrFileController::class, 'signedDocument'])->middleware(['signed', 'throttle:30,1'])->name('files.document');
Route::get('/files/documents/{document}/viewer', [HrFileController::class, 'documentViewer'])->middleware(['signed', 'throttle:30,1'])->name('files.document.viewer');
Route::get('/files/payslips/{payslip}', [HrFileController::class, 'signedPayslip'])->middleware(['signed', 'throttle:30,1'])->name('files.payslip');
Route::get('/files/payslip-requests/{payslipRequest}', [\App\Http\Controllers\PayslipRequestController::class, 'signed'])->middleware(['signed', 'throttle:30,1'])->name('files.payslip-request');
// An invoice the customer opens from the shared link (no sign-in; the signature makes the link unguessable).
Route::get('/estimate/{estimate}/view', [\App\Http\Controllers\BillingPrintController::class, 'publicEstimate'])->middleware(['signed', 'throttle:60,1'])->name('billing.estimates.public');
Route::get('/statement/{customer}', [\App\Http\Controllers\BillingPrintController::class, 'publicStatement'])->middleware(['signed', 'throttle:60,1'])->name('billing.customers.statement.public');
Route::get('/invoice/{invoice}/download', [\App\Http\Controllers\BillingPrintController::class, 'publicInvoiceDownload'])->middleware(['signed', 'throttle:60,1'])->name('billing.invoices.public.download');
Route::get('/invoice/{invoice}/view', [\App\Http\Controllers\BillingPrintController::class, 'publicInvoice'])->middleware(['signed', 'throttle:60,1'])->name('billing.invoices.public');
Route::get('/files/support/{attachment}', [\App\Http\Controllers\SupportAttachmentController::class, 'signed'])->middleware(['signed', 'throttle:60,1'])->name('files.support-attachment');

Route::middleware(['auth', 'account.active'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', Livewire\Hr\Dashboard::class)->name('dashboard');
    Route::get('/search', Livewire\Search::class)->name('search');
    Route::get('/search/suggest', \App\Http\Controllers\SearchController::class)->middleware('throttle:120,1')->name('search.suggest');
    Route::get('/letters/certificate-preview/{token}', \App\Http\Controllers\CertificatePreviewController::class)->where('token', '[A-Za-z0-9]{24}')->middleware('throttle:120,1')->name('letters.certificate-preview');
    Route::get('/profile', Livewire\Account\Profile::class)->name('account.profile');

    // Client portal (client logins only — see ClientPortalOnly)
    Route::prefix('client')->name('client.')->group(function () {
        Route::get('/', Livewire\Client\Dashboard::class)->name('dashboard');
        Route::get('/tasks', Livewire\Client\Tasks::class)->name('tasks');
        Route::get('/task-files/{attachment}', [\App\Http\Controllers\TaskFileController::class, 'client'])->name('task-file');
        Route::get('/timesheet', Livewire\Client\Timesheet::class)->name('timesheet');
        Route::get('/timesheet/export', \App\Http\Controllers\ClientTimesheetExportController::class)->name('timesheet.export');
        Route::get('/invoices', Livewire\Client\Invoices::class)->name('invoices');
        Route::get('/invoices/{invoice}', [\App\Http\Controllers\BillingPrintController::class, 'clientInvoice'])->name('invoices.print');
    });
    // Client timesheets and clients (staff)
    Route::middleware('access:projects.manage,hr.manage')->group(function () {
        Route::get('/work/timesheets', Livewire\Work\Timesheets::class)->name('work.timesheets');
        Route::get('/work/timesheets/export', \App\Http\Controllers\TimesheetExportController::class)->name('work.timesheets.export');
        Route::get('/work/clients', Livewire\Work\Clients::class)->name('work.clients');
    });

    // People
    Route::middleware('access:employees.manage,hr.manage')->group(function () {
        Route::get('/people/employees', Livewire\People\Employees::class)->name('people.employees');
        Route::get('/people/trainees', Livewire\People\Trainees::class)->name('people.trainees');
        Route::get('/people/departments', Livewire\People\Departments::class)->name('people.departments');
        Route::get('/people/managers', Livewire\People\Managers::class)->name('people.managers');
    });
    Route::get('/people/employees/{employee}', Livewire\People\EmployeeProfile::class)->name('people.employees.show');
    // View as employee (Master Admin): the website as that person sees it; Return ends it.
    Route::post('/people/employees/{employee}/view-as', [\App\Http\Controllers\ImpersonationController::class, 'start'])->middleware('throttle:20,1')->name('people.view-as');
    Route::post('/view-as/stop', [\App\Http\Controllers\ImpersonationController::class, 'stop'])->name('people.view-as.stop');
    // Employee photo: any signed-in colleague may see it (like the org chart); stored privately.
    Route::get('/people/photos/{employee}', function (\App\Models\AttendanceEmployee $employee) {
        abort_unless($employee->photo_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($employee->photo_path), 404);

        return \Illuminate\Support\Facades\Storage::disk('local')->response($employee->photo_path, null, ['Cache-Control' => 'private, max-age=86400']);
    })->name('people.photo');
    Route::get('/people/my-team', Livewire\People\MyTeam::class)->middleware('access:manager')->name('people.my-team');
    Route::get('/people/teams', Livewire\People\Teams::class)->middleware('access:teams.manage,hr.manage,profile')->name('people.teams');

    // Attendance
    Route::get('/attendance/my', Livewire\Attendance\MyAttendance::class)->middleware('access:profile')->name('attendance.my');
    Route::get('/attendance/team', Livewire\Attendance\Dashboard::class)->middleware('access:attendance.view,hr.manage,employees.manage')->name('attendance.dashboard');
    Route::get('/attendance/records', Livewire\Attendance\Records::class)->middleware('access:hr.manage,employees.manage')->name('attendance.records');
    Route::get('/attendance/{session}/photo/{kind}', [HrFileController::class, 'attendancePhoto'])->name('attendance.photo');
    Route::post('/attendance/records/import', [ImportController::class, 'attendance'])->middleware('access:hr.manage,employees.manage')->name('attendance.records.import');
    Route::post('/attendance/records/import/for-employee', [ImportController::class, 'attendanceFor'])->middleware('access:hr.manage,employees.manage')->name('attendance.records.import-for');
    Route::get('/attendance/corrections', Livewire\Attendance\Corrections::class)->middleware('access:profile,attendance.correct,approvals.manage')->name('attendance.corrections');
    Route::get('/attendance/conflicts', Livewire\Attendance\Conflicts::class)->middleware('access:attendance.correct,leave.manage,hr.manage')->name('attendance.conflicts');
    Route::get('/attendance/devices', Livewire\Attendance\Devices::class)->middleware('access:employees.manage,hr.manage')->name('attendance.devices');
    Route::get('/attendance/shifts', Livewire\Attendance\Shifts::class)->middleware('access:shifts.manage,hr.manage')->name('attendance.shifts');
    Route::post('/attendance/web-ping', function (\Illuminate\Http\Request $request) {
        $employee = $request->user()?->employeeProfile;
        if ($employee) app(\App\Services\AttendanceService::class)->webPing($employee);

        return response()->noContent();
    })->name('attendance.web-ping');

    // Work
    Route::get('/work/projects', Livewire\Work\Projects::class)->middleware('access:projects.manage,hr.manage')->name('work.projects');
    Route::get('/work/my-projects', Livewire\Work\Projects::class)->middleware('access:profile')->name('work.my-projects');
    Route::get('/work/tasks', Livewire\Work\Tasks::class)->middleware('access:tasks.manage,hr.manage,manager')->name('work.tasks');
    Route::get('/work/my-tasks', Livewire\Work\Tasks::class)->middleware('access:profile')->name('work.my-tasks');
    Route::get('/work/task-files/{attachment}', [\App\Http\Controllers\TaskFileController::class, 'download'])->middleware('access:profile,tasks.manage,hr.manage,manager')->name('work.task-file');
    Route::get('/work/my-timesheet', Livewire\Work\Timesheets::class)->middleware('access:profile')->name('work.my-timesheet');
    Route::get('/work/timer', Livewire\Work\Timer::class)->middleware('access:profile')->name('work.timer');
    Route::get('/work/daily-status', Livewire\Work\DailyStatus::class)->middleware('access:profile,attendance.view,hr.manage')->name('work.daily-status');

    // Leave & time
    Route::get('/leave/requests', Livewire\Leave\Requests::class)->middleware('access:profile,leave.manage,leave.approve')->name('leave.requests');
    Route::get('/leave/balances', Livewire\Leave\Balances::class)->middleware('access:profile,leave.manage')->name('leave.balances');
    Route::get('/leave/late-arrival', Livewire\Leave\LateArrival::class)->middleware('access:profile,hr.manage,approvals.manage,manager')->name('leave.late-arrival');
    Route::get('/leave/night-work', Livewire\Leave\NightWork::class)->middleware('access:profile,hr.manage,approvals.manage,manager')->name('leave.night-work');
    Route::get('/leave/off-days', Livewire\Leave\OffDays::class)->middleware('access:profile,hr.manage,approvals.manage')->name('leave.off-days');
    Route::get('/leave/overtime', Livewire\Leave\Overtime::class)->middleware('access:profile,overtime.manage')->name('leave.overtime');

    // Expenses
    Route::get('/expenses', Livewire\Expenses\Claims::class)->middleware('access:profile,expenses.manage,approvals.manage')->name('expenses.index');
    Route::get('/expenses/{claim}/receipt', [HrFileController::class, 'receipt'])->name('expenses.receipt');

    // Payroll
    Route::get('/payroll/day-wise', Livewire\Payroll\DayWise::class)->middleware('access:payroll.manage,payroll.approve,hr.manage,employees.manage,manager')->name('payroll.day-wise');
    Route::get('/payroll/salary', Livewire\Payroll\Salary::class)->middleware('access:profile,payroll.manage,payroll.approve,hr.manage')->name('payroll.salary');
    Route::post('/payroll/salary/import', [ImportController::class, 'salary'])->middleware('access:payroll.manage,hr.manage')->name('payroll.salary.import');
    Route::get('/payroll/legacy-salary', Livewire\Payroll\LegacySalary::class)->middleware('access:payroll.manage,hr.manage')->name('payroll.legacy');
    Route::post('/payroll/legacy-salary/import', [ImportController::class, 'legacySalary'])->middleware('access:payroll.manage,hr.manage')->name('payroll.legacy.import');
    Route::get('/imports/{type}/template', [ImportController::class, 'template'])->middleware('access:payroll.manage,hr.manage,employees.manage')->name('imports.template');
    Route::get('/payroll/runs', Livewire\Payroll\Runs::class)->middleware('access:payroll.manage,payroll.approve')->name('payroll.runs');
    Route::get('/payroll/approvals', Livewire\Payroll\Runs::class)->middleware('access:payroll.approve')->name('payroll.approvals');
    Route::get('/payroll/payslips', Livewire\Payroll\Payslips::class)->middleware('access:profile,payroll.manage,payroll.approve')->name('payroll.payslips');
    Route::get('/payroll/payslips/{payslip}', [PayslipController::class, 'show'])->name('hr.payslips.show');
    Route::get('/payroll/payslip-requests/{payslipRequest}', [\App\Http\Controllers\PayslipRequestController::class, 'show'])->name('payslip-requests.show');
    Route::get('/payroll/advances', Livewire\Payroll\Advances::class)->middleware('access:profile,salary.advance,salary.adjust')->name('payroll.advances');
    Route::get('/payroll/payments', Livewire\Payroll\Payments::class)->middleware('access:payroll.manage,payroll.approve')->name('payroll.payments');

    // Billing / Invoicing (per company: a company owner sees and makes his company's)
    Route::middleware('access:hr.manage,payroll.manage')->group(function () {
        Route::get('/billing/customers', Livewire\Billing\Customers::class)->name('billing.customers');
        Route::get('/billing/customers/export', [\App\Http\Controllers\BillingExportController::class, 'customers'])->name('billing.customers.export');
        Route::get('/billing/customers/sample', [\App\Http\Controllers\BillingExportController::class, 'customerSample'])->name('billing.customers.sample');
        Route::get('/billing/customers/{customer}', Livewire\Billing\CustomerShow::class)->name('billing.customers.show');
        Route::get('/billing/customers/{customer}/statement', [\App\Http\Controllers\BillingPrintController::class, 'statement'])->name('billing.customers.statement');
        Route::get('/billing/products', Livewire\Billing\Products::class)->name('billing.products');
        Route::get('/billing/taxes', Livewire\Billing\Taxes::class)->name('billing.taxes');
        Route::get('/billing/invoices', Livewire\Billing\Invoices::class)->name('billing.invoices');
        Route::get('/billing/invoices/export', [\App\Http\Controllers\BillingExportController::class, 'invoices'])->name('billing.invoices.export');
        Route::get('/billing/invoices/create', Livewire\Billing\InvoiceForm::class)->name('billing.invoices.create');
        Route::get('/billing/invoices/{invoice}/edit', Livewire\Billing\InvoiceForm::class)->name('billing.invoices.edit');
        Route::get('/billing/invoices/{invoice}', Livewire\Billing\InvoiceShow::class)->name('billing.invoices.show');
        Route::get('/billing/estimates', Livewire\Billing\Estimates::class)->name('billing.estimates');
        Route::get('/billing/estimates/export', [\App\Http\Controllers\BillingExportController::class, 'estimates'])->name('billing.estimates.export');
        Route::get('/billing/estimates/create', Livewire\Billing\EstimateForm::class)->name('billing.estimates.create');
        Route::get('/billing/estimates/{estimate}/edit', Livewire\Billing\EstimateForm::class)->name('billing.estimates.edit');
        Route::get('/billing/estimates/{estimate}', Livewire\Billing\EstimateShow::class)->name('billing.estimates.show');
        Route::get('/billing/bank-accounts', Livewire\Billing\BankAccounts::class)->name('billing.bank-accounts');
        Route::get('/billing/transfers', Livewire\Billing\Transfers::class)->name('billing.transfers');
        Route::get('/billing/vendors', Livewire\Billing\Vendors::class)->name('billing.vendors');
        Route::get('/billing/vendors/export', [\App\Http\Controllers\BillingExportController::class, 'vendors'])->name('billing.vendors.export');
        Route::get('/billing/bills', Livewire\Billing\Bills::class)->name('billing.bills');
        Route::get('/billing/bills/create', Livewire\Billing\BillForm::class)->name('billing.bills.create');
        Route::get('/billing/bills/{bill}/edit', Livewire\Billing\BillForm::class)->name('billing.bills.edit');
        Route::get('/billing/bills/{bill}', Livewire\Billing\BillShow::class)->name('billing.bills.show');
        Route::get('/billing/expenses', Livewire\Billing\Expenses::class)->name('billing.expenses');
        Route::get('/billing/debit-notes', Livewire\Billing\DebitNotes::class)->name('billing.debit-notes');
        Route::get('/billing/categories', Livewire\Billing\Categories::class)->name('billing.categories');
        Route::get('/billing/receipts/{kind}/{id}', [\App\Http\Controllers\BillingFileController::class, 'receipt'])->whereIn('kind', ['payment', 'revenue', 'bill-payment', 'expense'])->whereNumber('id')->name('billing.receipt-file');
        Route::get('/billing/credit-notes', Livewire\Billing\CreditNotes::class)->name('billing.credit-notes');
        Route::get('/billing/revenue', Livewire\Billing\Revenues::class)->name('billing.revenue');
        Route::get('/billing/settings', Livewire\Billing\Settings::class)->name('billing.settings');
        Route::get('/billing/payments/{payment}/receipt', [\App\Http\Controllers\BillingPrintController::class, 'receipt'])->name('billing.payments.receipt');
        Route::get('/billing/invoices/{invoice}/print', [\App\Http\Controllers\BillingPrintController::class, 'invoice'])->name('billing.invoices.print');
        Route::get('/billing/estimates/{estimate}/print', [\App\Http\Controllers\BillingPrintController::class, 'estimate'])->name('billing.estimates.print');
    });

    // Performance
    Route::get('/performance/goals', Livewire\Performance\Goals::class)->middleware('access:profile,performance.review,hr.manage')->name('performance.goals');
    Route::get('/performance/reviews', Livewire\Performance\Reviews::class)->middleware('access:profile,performance.review,hr.manage')->name('performance.reviews');
    Route::get('/performance/productivity', Livewire\Performance\Productivity::class)->middleware('access:reports.view,hr.manage')->name('performance.productivity');

    // Compliance
    Route::get('/compliance', Livewire\Compliance\Policies::class)->middleware('access:policies.manage,penalties.manage')->name('compliance.policies');
    Route::get('/compliance/penalties', Livewire\Compliance\Penalties::class)->middleware('access:profile,penalties.manage')->name('compliance.penalties');

    // Company
    Route::get('/company/announcements', Livewire\Company\Announcements::class)->middleware('access:any')->name('company.announcements');
    Route::get('/company/holidays', Livewire\Company\Holidays::class)->middleware('access:any')->name('company.holidays');
    Route::get('/company/instructions', Livewire\Company\Instructions::class)->middleware('access:any')->name('company.instructions');
    Route::get('/company/celebrations', Livewire\Company\Celebrations::class)->middleware('access:any')->name('company.celebrations');
    Route::get('/company/org-chart', Livewire\Company\OrgChart::class)->middleware('access:any')->name('company.org-chart');
    // Company management (Master Admin only): list / create / edit companies.
    Route::get('/company/companies', Livewire\Company\Companies::class)->middleware('access:company.manage')->name('company.companies');
    // Company logins (Master Admin only): create logins for a company.
    Route::get('/company/companies/{company}/logins', Livewire\Company\CompanyLogins::class)->middleware('access:company.manage')->name('company.logins');
    // Company profile: each company's own rules (salary, calendar, penalties, leave types). The Super Admin gets the list.
    Route::get('/company/profile/{company?}', Livewire\Company\Profile::class)->middleware('access:policies.manage')->name('company.profile');

    // Recruitment
    Route::get('/recruitment/jobs', Livewire\Recruitment\Jobs::class)->middleware('access:recruitment.manage')->name('recruitment.jobs');
    Route::get('/recruitment/candidates', Livewire\Recruitment\Candidates::class)->middleware('access:recruitment.manage')->name('recruitment.candidates');
    Route::get('/recruitment/interviews', Livewire\Recruitment\Interviews::class)->middleware('access:recruitment.manage,interviewer')->name('recruitment.interviews');
    Route::get('/recruitment/candidates/{candidate}/resume', [HrFileController::class, 'resume'])->name('recruitment.resume');

    // Monitoring (optional screen capture)
    Route::get('/monitoring/policy', Livewire\Monitoring\Policy::class)->middleware('access:profile,monitoring.view,monitoring.manage')->name('monitoring.policy');
    Route::get('/monitoring/screenshots', Livewire\Monitoring\Screenshots::class)->middleware('access:profile,monitoring.view,approvals.manage')->name('monitoring.screenshots');
    Route::get('/monitoring/screenshots/{screenshot}/image', [HrFileController::class, 'screenshot'])->name('monitoring.screenshot');
    // Team monitoring: managers (their team) and HR / Admin (everyone); the scope is checked again on every request.
    Route::get('/monitoring/team', Livewire\Monitoring\Team::class)->middleware('access:monitoring.team,monitoring.view')->name('monitoring.team');
    Route::get('/monitoring/team/{employee}', Livewire\Monitoring\TeamMember::class)->middleware('access:monitoring.team,monitoring.view')->name('monitoring.team.show');
    Route::get('/monitoring/audit', Livewire\Monitoring\AuditLog::class)->middleware('access:monitoring.view')->name('monitoring.audit');

    // Training
    Route::get('/training/my', Livewire\Training\MyTraining::class)->middleware('access:profile')->name('training.my');
    Route::get('/training/my-fees', Livewire\Training\MyFees::class)->middleware('access:profile')->name('training.my-fees');
    Route::get('/training/mentoring', Livewire\Training\MyTrainees::class)->middleware('access:profile,training.manage')->name('training.mentoring');
    Route::get('/training/courses', Livewire\Training\Courses::class)->middleware('access:training.manage,training.assign')->name('training.courses');
    Route::get('/training/fees', Livewire\Training\Fees::class)->middleware('access:training.manage')->name('training.fees');

    // Approvals
    Route::middleware('access:approver')->group(function () {
        Route::get('/approvals', Livewire\Approvals\Center::class)->name('approvals.center');
        Route::get('/approvals/pending', Livewire\Approvals\Center::class)->name('approvals.pending');
        Route::get('/approvals/history', Livewire\Approvals\Center::class)->name('approvals.history');
    });

    // Notes
    Route::get('/notes', Livewire\Notes\Notes::class)->name('notes.my');
    Route::get('/notes/team', Livewire\Notes\Notes::class)->middleware('access:profile,notes.manage,hr.manage')->name('notes.team');

    // Employee lifecycle
    Route::get('/lifecycle/documents', Livewire\Lifecycle\Documents::class)->middleware('access:profile,lifecycle.manage')->name('lifecycle.documents');
    Route::get('/lifecycle/documents/{document}/download', [EmployeeDocumentController::class, 'download'])->name('hr.documents.download');
    Route::get('/lifecycle/documents/{document}/view', [EmployeeDocumentController::class, 'view'])->name('hr.documents.view');
    Route::get('/lifecycle/letters', Livewire\Lifecycle\LetterTemplates::class)->middleware('access:lifecycle.manage,hr.manage')->name('lifecycle.letters');
    Route::get('/lifecycle/assets', Livewire\Lifecycle\Assets::class)->middleware('access:profile,lifecycle.manage')->name('lifecycle.assets');
    Route::get('/lifecycle/onboarding', Livewire\Lifecycle\Cases::class)->middleware('access:lifecycle.manage')->name('lifecycle.onboarding');
    Route::get('/lifecycle/offboarding', Livewire\Lifecycle\Cases::class)->middleware('access:lifecycle.manage')->name('lifecycle.offboarding');
    Route::get('/lifecycle/settlements', Livewire\Lifecycle\Settlements::class)->middleware('access:lifecycle.manage,payroll.manage,payroll.approve')->name('lifecycle.settlements');

    // Reports
    Route::get('/reports/exports', Livewire\Reports\ExportCenter::class)->middleware('access:reports.view,hr.manage,payroll.manage,payroll.approve,audit.view')->name('reports.exports');
    Route::get('/reports/{type}', Livewire\Reports\Report::class)->whereIn('type', array_keys(\App\Services\ReportService::TYPES))->name('reports.show');
    Route::get('/reports/{type}/export', ReportExportController::class)->name('hr.reports.export');

    // Security
    Route::get('/security/vault', Livewire\Security\Vault::class)->middleware('access:credentials.manage,credentials.view')->name('security.vault');
    Route::get('/security/audit', Livewire\Security\AuditLogs::class)->middleware('access:audit.view')->name('security.audit');

    // Help & Support: employees (own requests), support staff (desk), admins (reports, categories). The request page checks access itself.
    Route::get('/support', Livewire\Support\MyRequests::class)->middleware('access:profile')->name('support.my');
    Route::get('/support/desk', Livewire\Support\Desk::class)->middleware('access:support.manage,support.handle')->name('support.desk');
    Route::get('/support/reports', Livewire\Support\Reports::class)->middleware('access:support.manage')->name('support.reports');
    Route::get('/support/settings', Livewire\Support\Settings::class)->middleware('access:support.manage')->name('support.settings');
    Route::get('/support/requests/{ticket}', Livewire\Support\TicketShow::class)->whereNumber('ticket')->name('support.show');
    Route::get('/support/attachments/{attachment}', [\App\Http\Controllers\SupportAttachmentController::class, 'show'])->whereNumber('attachment')->name('support.attachments.show');

    // System
    Route::get('/notifications', Livewire\System\Notifications::class)->name('system.notifications');
    Route::get('/notifications/live', [NotificationController::class, 'live'])->name('system.notifications.live');
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('system.notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('system.notifications.read-all');
    // A company owner (logins.manage) gives roles to his own company's people here.
    Route::get('/system/roles', Livewire\System\Roles::class)->middleware('access:roles.manage,logins.manage')->name('system.roles');
    Route::get('/system/telegram', Livewire\System\Telegram::class)->middleware('access:roles.manage')->name('system.telegram');
    Route::get('/system/settings', Livewire\System\Settings::class)->middleware('access:policies.manage')->name('system.settings');
});

