<?php

use App\Http\Controllers\ToyyibPayController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/eacademic/hepa', '/eacademic/hepa/dashboard')->name('eacademic.hepa.home');

Route::prefix('eacademic/hepa')
    ->name('eacademic.hepa.')
    ->middleware(['auth', 'portal:hepa'])
    ->group(function (): void {
        Route::get('/dashboard', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Dashboard'))->name('dashboard');
        Route::get('/register-roles', fn () => Inertia::render('eACADEMIC/Hepa/Pages/RegisterRoles'))->name('register-roles');
        Route::get('/activity', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Activity'))->name('activity');

        // Discipline
        Route::get('/discipline', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Discipline/Index'))->name('discipline');
        Route::get('/discipline/type', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Discipline/Type'))->name('discipline.type');
        Route::get('/discipline/detail', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Discipline/Detail'))->name('discipline.detail');
        Route::get('/discipline/complaint-type', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Discipline/ComplaintType'))->name('discipline.complaint-type');
        Route::get('/discipline/complaint', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Discipline/Complaint'))->name('discipline.complaint');

        // Hostel
        Route::get('/hostel', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/Index'))->name('hostel');
        Route::get('/hostel/settings', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/Settings'))->name('hostel.settings');
        Route::get('/hostel/new-student', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/NewStudent'))->name('hostel.new-student');
        Route::get('/hostel/booking', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/Booking'))->name('hostel.booking');
        Route::get('/hostel/check-in-out', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/CheckInOut'))->name('hostel.check-in-out');
        Route::get('/hostel/change', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/Change'))->name('hostel.change');
        Route::get('/hostel/damage-complaint-type', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/DamageComplaintType'))->name('hostel.damage-complaint-type');
        Route::get('/hostel/damage-complaint', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Hostel/DamageComplaint'))->name('hostel.damage-complaint');

        // Counseling
        Route::get('/counseling', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Counseling/Index'))->name('counseling');
        Route::get('/counseling/issue', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Counseling/Issue'))->name('counseling.issue');
        Route::get('/counseling/counselor', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Counseling/Counselor'))->name('counseling.counselor');
        Route::get('/counseling/application', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Counseling/Application'))->name('counseling.application');
        Route::get('/counseling/timetable', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Counseling/Timetable'))->name('counseling.timetable');

        // Warden
        Route::get('/warden', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Warden'))->name('warden');

        // Payables (Student Payment Management)
        Route::get('/payables', [ToyyibPayController::class, 'hepaIndex'])->name('payables');
        Route::get('/payables/student-lookup', [ToyyibPayController::class, 'studentLookup'])->name('payables.student-lookup');
        Route::post('/payables', [ToyyibPayController::class, 'hepaStore'])->name('payables.store');
        Route::delete('/payables/{payable}', [ToyyibPayController::class, 'hepaDestroy'])->name('payables.destroy');

        // Reporting
        Route::get('/reporting', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Activity'))->name('reporting');
        Route::get('/reporting/activity', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Activity'))->name('reporting.activity');
        Route::get('/reporting/discipline', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Discipline'))->name('reporting.discipline');
        Route::get('/reporting/counseling', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Counseling'))->name('reporting.counseling');

        // Reporting > Hostel
        Route::get('/reporting/hostel/summary', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/Summary'))->name('reporting.hostel.summary');
        Route::get('/reporting/hostel/list-student', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/ListStudent'))->name('reporting.hostel.list-student');
        Route::get('/reporting/hostel/baitulmal', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/Baitulmal'))->name('reporting.hostel.baitulmal');
        Route::get('/reporting/hostel/unreside', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/Unreside'))->name('reporting.hostel.unreside');
        Route::get('/reporting/hostel/assigned', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/Assigned'))->name('reporting.hostel.assigned');
        Route::get('/reporting/hostel/check-in', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/CheckIn'))->name('reporting.hostel.check-in');
        Route::get('/reporting/hostel/check-out', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/CheckOut'))->name('reporting.hostel.check-out');
        Route::get('/reporting/hostel/details', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/Details'))->name('reporting.hostel.details');
        Route::get('/reporting/hostel/change', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/Change'))->name('reporting.hostel.change');
        Route::get('/reporting/hostel/damage-complaint', fn () => Inertia::render('eACADEMIC/Hepa/Pages/Reporting/Hostel/DamageComplaint'))->name('reporting.hostel.damage-complaint');
    });
