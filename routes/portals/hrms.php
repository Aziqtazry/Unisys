<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/hrms', '/hrms/dashboard')->name('hrms.home');

Route::prefix('hrms')
    ->name('hrms.')
    ->middleware(['auth', 'portal:hrms'])
    ->group(function (): void {
        Route::get('/dashboard', fn () => Inertia::render('HRMS/Pages/Dashboard'))
            ->name('dashboard');

        Route::get('/profile', fn () => Inertia::render('HRMS/Pages/Profile/Index'))
            ->name('profile');

        Route::get('/employees', fn () => Inertia::render('HRMS/Pages/Employees/Index'))
            ->name('employees.index');

        Route::get('/employees/create', fn () => Inertia::render('HRMS/Pages/Employees/Create'))
            ->name('employees.create');

        Route::get('/employees/{staffNo}', fn () => Inertia::render('HRMS/Pages/Employees/Show'))
            ->name('employees.show');

        Route::get('/organization', fn () => Inertia::render('HRMS/Pages/Organization/Index'))
            ->name('organization.index');

        Route::get('/leave', fn () => Inertia::render('HRMS/Pages/Leave/Index'))
            ->name('leave.index');

        Route::get('/attendance', fn () => Inertia::render('HRMS/Pages/Attendance/Index'))
            ->name('attendance.index');

        Route::get('/team/attendance', fn () => Inertia::render('HRMS/Pages/Attendance/Team'))
            ->name('team.attendance.index');

        Route::get('/applications/leave', fn () => Inertia::render('HRMS/Pages/Applications/Leave/Index'))
            ->name('applications.leave.index');

        Route::get('/applications/overtime', fn () => Inertia::render('HRMS/Pages/Applications/Overtime/Index'))
            ->name('applications.overtime.index');

        Route::get('/applications/medical-claims', fn () => Inertia::render('HRMS/Pages/Applications/MedicalClaims/Index'))
            ->name('applications.medical-claims.index');

        Route::get('/applications/training', fn () => Inertia::render('HRMS/Pages/Applications/Training/Index'))
            ->name('applications.training.index');

        Route::get('/approvals', fn () => Inertia::render('HRMS/Pages/Approvals/Index'))
            ->name('approvals.index');

        Route::get('/overtime', fn () => Inertia::render('HRMS/Pages/Overtime/Index'))
            ->name('overtime.index');

        Route::get('/medical-claims', fn () => Inertia::render('HRMS/Pages/MedicalClaims/Index'))
            ->name('medical-claims.index');

        Route::get('/training', fn () => Inertia::render('HRMS/Pages/Training/Index'))
            ->name('training.index');

        Route::get('/kpi', fn () => Inertia::render('HRMS/Pages/KPI/Index'))
            ->name('kpi.index');

        Route::get('/payslips', fn () => Inertia::render('HRMS/Pages/Payslips/Index'))
            ->name('payslips.index');

        Route::get('/payslip-uploads', fn () => Inertia::render('HRMS/Pages/PayslipUploads/Index'))
            ->name('payslip-uploads.index');

        Route::get('/reports', fn () => Inertia::render('HRMS/Pages/Reports/Index'))
            ->name('reports.index');

        Route::get('/settings', fn () => Inertia::render('HRMS/Pages/Settings/Index'))
            ->name('settings.index');

        Route::get('/settings/organization', fn () => Inertia::render('HRMS/Pages/Settings/Organization/Index'))
            ->name('settings.organization.index');

        Route::get('/settings/leave', fn () => Inertia::render('HRMS/Pages/Settings/Leave/Index'))
            ->name('settings.leave.index');

        Route::get('/settings/overtime-training', fn () => Inertia::render('HRMS/Pages/Settings/OvertimeTraining/Index'))
            ->name('settings.overtime-training.index');

        Route::get('/settings/calendar', fn () => Inertia::render('HRMS/Pages/Settings/Calendar/Index'))
            ->name('settings.calendar.index');

        Route::get('/settings/system', fn () => Inertia::render('HRMS/Pages/Settings/System/Index'))
            ->name('settings.system.index');

        Route::get('/settings/benefits', fn () => Inertia::render('HRMS/Pages/Settings/Benefits/Index'))
            ->name('settings.benefits.index');

        Route::get('/settings/kpi', fn () => Inertia::render('HRMS/Pages/Settings/KPI/Index'))
            ->name('settings.kpi.index');

        Route::get('/settings/attendance', fn () => Inertia::render('HRMS/Pages/Settings/Attendance/Index'))
            ->name('settings.attendance.index');

        Route::get('/roles-permissions', fn () => Inertia::render('HRMS/Pages/Settings/RolesPermissions/Index'))
            ->name('roles-permissions.index');

        Route::get('/portal-access', fn () => Inertia::render('HRMS/Pages/PortalAccess/Index'))
            ->name('portal-access.index');

        Route::get('/audit-trail', fn () => Inertia::render('HRMS/Pages/AuditTrail/Index'))
            ->name('audit-trail.index');

        Route::get('/users', fn () => Inertia::render('HRMS/Pages/Users/Index'))
            ->name('users.index');
    });
