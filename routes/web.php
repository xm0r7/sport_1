<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\CoachController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\TrainingProgramController;
use App\Http\Controllers\Admin\TrainingSessionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\LoginAttemptController;
use App\Http\Controllers\Admin\SystemErrorLogController;
use App\Http\Controllers\Admin\DiscountCouponController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\OverdueReportController;
use App\Http\Controllers\Admin\RevenueDashboardController;
use App\Http\Controllers\Admin\CalendarController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['ar', 'en'], true), 404);

    session(['locale' => $locale]);

    return back();
})->name('locale.switch');


/*
|--------------------------------------------------------------------------
| Dashboard (General Redirect Page After Login)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})
->middleware(['auth', 'verified'])
->name('dashboard');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (role:admin only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Users
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle');

        // Employees Export (must be before resource to avoid {employee} conflict)
        Route::get('employees/export/excel', [EmployeeController::class, 'exportExcel'])
            ->name('employees.export.excel');
        Route::get('employees/export/pdf', [EmployeeController::class, 'exportPdf'])
            ->name('employees.export.pdf');

        // Employees
        Route::resource('employees', EmployeeController::class);
        Route::patch('employees/{employee}/toggle', [EmployeeController::class, 'toggle'])
            ->name('employees.toggle');

        // Coaches Export (must be before resource to avoid {coach} conflict)
        Route::get('coaches/export/excel', [CoachController::class, 'exportExcel'])
            ->name('coaches.export.excel');
        Route::get('coaches/export/pdf', [CoachController::class, 'exportPdf'])
            ->name('coaches.export.pdf');

        // Coaches
        Route::resource('coaches', CoachController::class);
        Route::patch('coaches/{coach}/toggle', [CoachController::class, 'toggle'])
            ->name('coaches.toggle');

        // Members
        Route::resource('members', MemberController::class);
        Route::patch('members/{member}/toggle', [MemberController::class, 'toggle'])
            ->name('members.toggle');
        Route::get('members/export/excel', [MemberController::class, 'exportExcel'])
            ->name('members.export.excel');
        Route::get('members/export/pdf', [MemberController::class, 'exportPdf'])
            ->name('members.export.pdf');

        // Activity Logs Export
        Route::get('activity-logs/export/excel', [ActivityLogController::class, 'exportExcel'])
            ->name('activity-logs.export.excel');
        Route::get('activity-logs/export/pdf', [ActivityLogController::class, 'exportPdf'])
            ->name('activity-logs.export.pdf');

        // Activity Logs
        Route::get('activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])
            ->name('settings.index');
        Route::put('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])
            ->name('settings.update');

        // Subscription Types
        Route::resource('subscription-types', \App\Http\Controllers\Admin\SubscriptionTypeController::class);
        Route::patch('subscription-types/{subscriptionType}/toggle', [\App\Http\Controllers\Admin\SubscriptionTypeController::class, 'toggle'])
            ->name('subscription-types.toggle');

        // Subscriptions Export
        Route::get('subscriptions/export/excel', [SubscriptionController::class, 'exportExcel'])
            ->name('subscriptions.export.excel');
        Route::get('subscriptions/export/pdf', [SubscriptionController::class, 'exportPdf'])
            ->name('subscriptions.export.pdf');

        // Subscriptions
        Route::resource('subscriptions', SubscriptionController::class);

        // Payments Export
        Route::get('payments/export/excel', [PaymentController::class, 'exportExcel'])
            ->name('payments.export.excel');
        Route::get('payments/export/pdf', [PaymentController::class, 'exportPdf'])
            ->name('payments.export.pdf');

        // Payments
        Route::resource('payments', PaymentController::class)->except(['destroy']);

        // Attendance Export
        Route::get('attendances/export/excel', [AttendanceController::class, 'exportExcel'])
            ->name('attendances.export.excel');
        Route::get('attendances/export/pdf', [AttendanceController::class, 'exportPdf'])
            ->name('attendances.export.pdf');

        // Attendance
        Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
        Route::post('attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::patch('attendances/{attendance}/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.check-out');

        // Training Programs
        Route::resource('training-programs', TrainingProgramController::class);

        // Training Sessions
        Route::resource('training-sessions', TrainingSessionController::class);

        // Calendar
        Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
        Route::get('calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('members', [ReportController::class, 'members'])->name('members');
            Route::get('subscriptions', [ReportController::class, 'subscriptions'])->name('subscriptions');
            Route::get('payments', [ReportController::class, 'payments'])->name('payments');
            Route::get('attendance', [ReportController::class, 'attendance'])->name('attendance');
            Route::get('coaches', [ReportController::class, 'coaches'])->name('coaches');
        });

        // Notifications
        Route::get('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/{notification}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('notifications/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

        // Login Attempts Log (Security)
        Route::get('login-attempts', [LoginAttemptController::class, 'index'])->name('login-attempts.index');

        // System Error Logs (Security)
        Route::get('system-errors', [SystemErrorLogController::class, 'index'])->name('system-errors.index');
        Route::get('system-errors/{systemErrorLog}', [SystemErrorLogController::class, 'show'])->name('system-errors.show');

        // ── Finance Module ──────────────────────────────────────────

        // Discount Coupons
        Route::resource('discount-coupons', DiscountCouponController::class)->except(['show']);
        Route::post('discount-coupons/validate', [DiscountCouponController::class, 'validateCoupon'])
            ->name('discount-coupons.validate');

        // Refunds
        Route::get('refunds', [RefundController::class, 'index'])->name('refunds.index');
        Route::get('refunds/create', [RefundController::class, 'create'])->name('refunds.create');
        Route::post('refunds', [RefundController::class, 'store'])->name('refunds.store');
        Route::patch('refunds/{refund}/approve', [RefundController::class, 'approve'])->name('refunds.approve');
        Route::patch('refunds/{refund}/reject', [RefundController::class, 'reject'])->name('refunds.reject');

        // Overdue Dues Report
        Route::get('reports/overdue', [OverdueReportController::class, 'index'])->name('reports.overdue');

        // Revenue Dashboard
        Route::get('finance/dashboard', [RevenueDashboardController::class, 'index'])->name('finance.dashboard');

        // Member Documents
        Route::get('members/{member}/documents', [\App\Http\Controllers\Admin\MemberDocumentController::class, 'index'])->name('members.documents.index');
        Route::get('members/{member}/documents/create', [\App\Http\Controllers\Admin\MemberDocumentController::class, 'create'])->name('members.documents.create');
        Route::post('members/{member}/documents', [\App\Http\Controllers\Admin\MemberDocumentController::class, 'store'])->name('members.documents.store');
        Route::get('documents/{document}/download', [\App\Http\Controllers\Admin\MemberDocumentController::class, 'download'])->name('documents.download');
        Route::delete('documents/{document}', [\App\Http\Controllers\Admin\MemberDocumentController::class, 'destroy'])->name('documents.destroy');

        // Medical Consent
        Route::get('members/{member}/medical-consent', [\App\Http\Controllers\Admin\MedicalConsentController::class, 'show'])->name('members.medical-consent.show');
        Route::get('members/{member}/medical-consent/create', [\App\Http\Controllers\Admin\MedicalConsentController::class, 'create'])->name('members.medical-consent.create');
        Route::post('members/{member}/medical-consent', [\App\Http\Controllers\Admin\MedicalConsentController::class, 'store'])->name('members.medical-consent.store');

        // Subscription Contract
        Route::get('subscriptions/{subscription}/contract', [\App\Http\Controllers\Admin\SubscriptionContractController::class, 'show'])->name('subscriptions.contract');

        // Member Progress Report
        Route::get('members/{member}/progress', [\App\Http\Controllers\Admin\MemberProgressController::class, 'show'])->name('members.progress');

    });


/*
|--------------------------------------------------------------------------
| EMPLOYEE ROUTES (role:employee only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Employee\DashboardController::class, 'index'])
            ->name('dashboard');

        // Members (no destroy)
        Route::resource('members', \App\Http\Controllers\Employee\MemberController::class)
            ->except(['destroy']);

        // Subscriptions (no destroy)
        Route::resource('subscriptions', \App\Http\Controllers\Employee\SubscriptionController::class)
            ->except(['destroy']);

        // Payments (index, create, store, show only)
        Route::resource('payments', \App\Http\Controllers\Employee\PaymentController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Attendance
        Route::get('attendances', [\App\Http\Controllers\Employee\AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('attendances/create', [\App\Http\Controllers\Employee\AttendanceController::class, 'create'])->name('attendances.create');
        Route::post('attendances', [\App\Http\Controllers\Employee\AttendanceController::class, 'store'])->name('attendances.store');
        Route::patch('attendances/{attendance}/check-out', [\App\Http\Controllers\Employee\AttendanceController::class, 'checkOut'])->name('attendances.check-out');

        // Member Documents
        Route::get('members/{member}/documents', [\App\Http\Controllers\Employee\MemberDocumentController::class, 'index'])->name('members.documents.index');
        Route::get('members/{member}/documents/create', [\App\Http\Controllers\Employee\MemberDocumentController::class, 'create'])->name('members.documents.create');
        Route::post('members/{member}/documents', [\App\Http\Controllers\Employee\MemberDocumentController::class, 'store'])->name('members.documents.store');
        Route::get('documents/{document}/download', [\App\Http\Controllers\Employee\MemberDocumentController::class, 'download'])->name('documents.download');

        // Calendar
        Route::get('calendar', [\App\Http\Controllers\Employee\CalendarController::class, 'index'])->name('calendar.index');
        Route::get('calendar/events', [\App\Http\Controllers\Employee\CalendarController::class, 'events'])->name('calendar.events');

        // Profile
        Route::get('profile', [\App\Http\Controllers\Employee\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [\App\Http\Controllers\Employee\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('profile', [\App\Http\Controllers\Employee\ProfileController::class, 'destroy'])->name('profile.destroy');

        // Notifications
        Route::get('notifications', [\App\Http\Controllers\Employee\NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/{notification}/read', [\App\Http\Controllers\Employee\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('notifications/mark-all-read', [\App\Http\Controllers\Employee\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    });


/*
|--------------------------------------------------------------------------
| COACH ROUTES (role:coach only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:coach'])
    ->prefix('coach')
    ->name('coach.')
    ->group(function () {

        // Dashboard (handles missing coach record gracefully)
        Route::get('/dashboard', [\App\Http\Controllers\Coach\DashboardController::class, 'index'])
            ->name('dashboard');

        // Profile (uses $request->user(), no coach record needed)
        Route::get('profile', [\App\Http\Controllers\Coach\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [\App\Http\Controllers\Coach\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('profile', [\App\Http\Controllers\Coach\ProfileController::class, 'destroy'])->name('profile.destroy');

        // Notifications (uses Auth::id(), no coach record needed)
        Route::get('notifications', [\App\Http\Controllers\Coach\NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/{notification}/read', [\App\Http\Controllers\Coach\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('notifications/mark-all-read', [\App\Http\Controllers\Coach\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

        // Routes that require a linked Coach record
        Route::middleware('ensure.coach')->group(function () {
            // Members (read-only)
            Route::get('members', [\App\Http\Controllers\Coach\MemberController::class, 'index'])->name('members.index');
            Route::get('members/{member}', [\App\Http\Controllers\Coach\MemberController::class, 'show'])->name('members.show');

            // Programs (read-only)
            Route::get('programs', [\App\Http\Controllers\Coach\ProgramController::class, 'index'])->name('programs.index');
            Route::get('programs/{program}', [\App\Http\Controllers\Coach\ProgramController::class, 'show'])->name('programs.show');

            // Sessions (read + update status)
            Route::get('sessions', [\App\Http\Controllers\Coach\SessionController::class, 'index'])->name('sessions.index');
            Route::get('sessions/{session}', [\App\Http\Controllers\Coach\SessionController::class, 'show'])->name('sessions.show');
            Route::patch('sessions/{session}', [\App\Http\Controllers\Coach\SessionController::class, 'update'])->name('sessions.update');

            // Notes (index, create, store)
            Route::get('notes', [\App\Http\Controllers\Coach\NoteController::class, 'index'])->name('notes.index');
            Route::get('notes/create', [\App\Http\Controllers\Coach\NoteController::class, 'create'])->name('notes.create');
            Route::post('notes', [\App\Http\Controllers\Coach\NoteController::class, 'store'])->name('notes.store');

            // Attendance (index + update)
            Route::get('attendance', [\App\Http\Controllers\Coach\AttendanceController::class, 'index'])->name('attendance.index');
            Route::patch('attendance/{session}', [\App\Http\Controllers\Coach\AttendanceController::class, 'update'])->name('attendance.update');

            // Body Measurements
            Route::get('members/{member}/measurements', [\App\Http\Controllers\Coach\BodyMeasurementController::class, 'index'])->name('members.measurements.index');
            Route::get('members/{member}/measurements/create', [\App\Http\Controllers\Coach\BodyMeasurementController::class, 'create'])->name('members.measurements.create');
            Route::post('members/{member}/measurements', [\App\Http\Controllers\Coach\BodyMeasurementController::class, 'store'])->name('members.measurements.store');

            // Training Goals
            Route::get('members/{member}/goals', [\App\Http\Controllers\Coach\TrainingGoalController::class, 'index'])->name('members.goals.index');
            Route::get('members/{member}/goals/create', [\App\Http\Controllers\Coach\TrainingGoalController::class, 'create'])->name('members.goals.create');
            Route::post('members/{member}/goals', [\App\Http\Controllers\Coach\TrainingGoalController::class, 'store'])->name('members.goals.store');
            Route::get('goals/{goal}/edit', [\App\Http\Controllers\Coach\TrainingGoalController::class, 'edit'])->name('goals.edit');
            Route::put('goals/{goal}', [\App\Http\Controllers\Coach\TrainingGoalController::class, 'update'])->name('goals.update');

            // Member Progress Report
            Route::get('members/{member}/progress', [\App\Http\Controllers\Coach\MemberProgressController::class, 'show'])->name('members.progress');

            // Calendar
            Route::get('calendar', [\App\Http\Controllers\Coach\CalendarController::class, 'index'])->name('calendar.index');
            Route::get('calendar/events', [\App\Http\Controllers\Coach\CalendarController::class, 'events'])->name('calendar.events');
        });
    });


/*
|--------------------------------------------------------------------------
| MEMBER ROUTES (role:member only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:member'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {

        // Dashboard (handles missing member record gracefully)
        Route::get('/dashboard', [\App\Http\Controllers\Member\DashboardController::class, 'index'])
            ->name('dashboard');

        // Profile (uses $request->user(), no member record needed)
        Route::get('profile', [\App\Http\Controllers\Member\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [\App\Http\Controllers\Member\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('profile', [\App\Http\Controllers\Member\ProfileController::class, 'destroy'])->name('profile.destroy');

        // Notifications (uses Auth::id(), no member record needed)
        Route::get('notifications', [\App\Http\Controllers\Member\NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/{notification}/read', [\App\Http\Controllers\Member\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('notifications/mark-all-read', [\App\Http\Controllers\Member\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

        // Routes that require a linked Member record
        Route::middleware('ensure.member')->group(function () {
            // Subscriptions (read-only)
            Route::get('subscriptions', [\App\Http\Controllers\Member\SubscriptionController::class, 'index'])->name('subscriptions.index');
            Route::get('subscriptions/{subscription}', [\App\Http\Controllers\Member\SubscriptionController::class, 'show'])->name('subscriptions.show');

            // Payments (read-only)
            Route::get('payments', [\App\Http\Controllers\Member\PaymentController::class, 'index'])->name('payments.index');
            Route::get('payments/{payment}', [\App\Http\Controllers\Member\PaymentController::class, 'show'])->name('payments.show');

            // Attendance (read-only)
            Route::get('attendance', [\App\Http\Controllers\Member\AttendanceController::class, 'index'])->name('attendance.index');

            // Programs (read-only)
            Route::get('programs', [\App\Http\Controllers\Member\ProgramController::class, 'index'])->name('programs.index');
            Route::get('programs/{program}', [\App\Http\Controllers\Member\ProgramController::class, 'show'])->name('programs.show');

            // Sessions (read-only)
            Route::get('sessions', [\App\Http\Controllers\Member\SessionController::class, 'index'])->name('sessions.index');
            Route::get('sessions/{session}', [\App\Http\Controllers\Member\SessionController::class, 'show'])->name('sessions.show');

            // My Progress
            Route::get('progress', [\App\Http\Controllers\Member\ProgressController::class, 'index'])->name('progress.index');

            // My Documents
            Route::get('documents', [\App\Http\Controllers\Member\DocumentController::class, 'index'])->name('documents.index');
            Route::get('documents/{document}/download', [\App\Http\Controllers\Member\DocumentController::class, 'download'])->name('documents.download');

            // Calendar
            Route::get('calendar', [\App\Http\Controllers\Member\CalendarController::class, 'index'])->name('calendar.index');
            Route::get('calendar/events', [\App\Http\Controllers\Member\CalendarController::class, 'events'])->name('calendar.events');
        });
    });


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (All Logged-in Users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Shared coupon validation (admin + employee)
    Route::post('/validate-coupon', [DiscountCouponController::class, 'validateCoupon'])
        ->middleware('role:admin|employee')
        ->name('validate-coupon');

    // اختبار RBAC
    Route::get('/rbac-check', function () {
        return 'RBAC OK: you can view employees';
    })
    ->middleware('permission:employees.view')
    ->name('rbac.check');
});


require __DIR__ . '/auth.php';
