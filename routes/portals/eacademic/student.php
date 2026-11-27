<?php

use App\Http\Controllers\ToyyibPayController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/eacademic/student', '/eacademic/student/dashboard')->name('eacademic.student.home');

$studentPages = [
    'student-info' => ['Student Info', 'Main', 'View and maintain the student profile, personal details, academic status, and contact information.'],
    'registration' => ['Registration', 'Registration', 'Registration overview for course, programme, exemption, and withdrawal services.'],
    'registration/info' => ['Registration Info', 'Registration', 'Review current registration status, registration period, and academic session information.'],
    'registration/course' => ['Course Registration', 'Registration', 'Add or drop available courses for the active semester.'],
    'registration/timetable' => ['Registered Course & Timetable', 'Registration', 'View registered courses, class groups, lecturer assignments, and weekly timetable.'],
    'registration/credit-exemption' => ['Credit Exemption', 'Registration', 'Submit and track credit exemption or credit transfer requests.'],
    'registration/programme-change' => ['Programme Change', 'Registration', 'Apply for programme change and follow approval status.'],
    'registration/withdraw' => ['Withdraw', 'Registration', 'Submit subject, semester, or programme withdrawal requests.'],
    'attendance' => ['Attendance', 'Attendance', 'Review class attendance summary and attendance status.'],
    'attendance/warning-letter' => ['Warning Letter', 'Attendance', 'View attendance warning letters and required actions.'],
    'examination' => ['Examination', 'Examination', 'Examination overview for results, final exam schedule, and related services.'],
    'examination/result' => ['Result', 'Examination', 'View published semester results and GPA/CGPA summary.'],
    'examination/final' => ['Final Examination', 'Examination', 'View final examination schedule, venue, and exam slip requirements.'],
    'examination/performance' => ['Performance', 'Examination', 'Academic performance overview across semesters.'],
    'graduation' => ['Graduation', 'Graduation', 'Graduation overview, eligibility, and audit status.'],
    'graduation/audit' => ['Graduation Audit', 'Graduation', 'Review graduation audit progress and outstanding requirements.'],
    'account' => ['Student Account', 'Student Account', 'Student finance overview and account actions.'],
    'account/financial-statement' => ['Financial Statement', 'Student Account', 'View invoices, payments, outstanding fees, and financial statement history.'],
    'account/payables' => ['Payables', 'Student Account', 'View and pay your outstanding fees, summons, and charges online.'],
    'activity' => ['Activity', 'Activity', 'Student activities record and details.'],
    'discipline' => ['Discipline', 'Discipline', 'Review discipline records, notices, and student conduct information.'],
    'discipline/complaint' => ['Complaint', 'Discipline', 'Submit and track discipline-related complaints.'],
    'hostel' => ['Hostel', 'Hostel', 'Hostel overview for booking, check-in/out, room changes, and damage complaints.'],
    'hostel/booking' => ['Booking', 'Hostel', 'Apply for hostel placement and review booking status.'],
    'hostel/check-in-out' => ['Check In/Check Out', 'Hostel', 'Manage hostel check-in, check-out, and room handover information.'],
    'hostel/change' => ['Change', 'Hostel', 'Request room or hostel placement changes.'],
    'hostel/damage-complaint' => ['Damage Complaint', 'Hostel', 'Submit hostel facility damage complaints and track resolution.'],
    'counseling' => ['Counseling', 'Counseling', 'Access counseling appointment, support, and student wellbeing services.'],
];

Route::prefix('eacademic/student')
    ->name('eacademic.student.')
    ->middleware(['auth', 'portal:student'])
    ->group(function () use ($studentPages): void {
        Route::get('/dashboard', fn () => Inertia::render('eACADEMIC/Student/Pages/Dashboard'))
            ->name('dashboard');

        Route::get('/student-info', fn () => Inertia::render('eACADEMIC/Student/Pages/StudentInfo'))
            ->name('student_info');

        Route::get('/activity', fn () => Inertia::render('eACADEMIC/Student/Pages/Activity'))
            ->name('activity');

        Route::get('/examination/result', fn () => Inertia::render('eACADEMIC/Student/Pages/Examination/Result'))
            ->name('examination_result');

        Route::get('/examination/final', fn () => Inertia::render('eACADEMIC/Student/Pages/Examination/Final'))
            ->name('examination_final');

        Route::get('/examination/performance', fn () => Inertia::render('eACADEMIC/Student/Pages/Examination/Performance'))
            ->name('examination.performance');

        Route::get('/registration/course', fn () => Inertia::render('eACADEMIC/Student/Pages/Registration/Course'))
            ->name('registration.course');

        Route::get('/registration/timetable', fn () => Inertia::render('eACADEMIC/Student/Pages/Registration/Timetable'))
            ->name('registration.timetable');

        Route::get('/account/financial-statement', fn () => Inertia::render('eACADEMIC/Student/Pages/Account/FinancialStatement'))
            ->name('account.financial_statement');

        Route::get('/account/payables', [ToyyibPayController::class, 'studentPayables'])
            ->name('account.payables');
        if (! config('app.vercel_demo')) {
            Route::post('/account/payables/{payable}/pay', [ToyyibPayController::class, 'createBill'])
                ->name('account.payables.pay');
        }
        Route::get('/account/payables/{payable}/receipt', [ToyyibPayController::class, 'receipt'])
            ->name('account.payables.receipt');

        Route::get('/graduation/audit', fn () => Inertia::render('eACADEMIC/Student/Pages/Graduation/Audit'))
            ->name('graduation.audit');

        Route::get('/discipline/complaint', fn () => Inertia::render('eACADEMIC/Student/Pages/Discipline/Complaint'))
            ->name('discipline.complaint');

        Route::get('/hostel/booking', fn () => Inertia::render('eACADEMIC/Student/Pages/Hostel/Booking'))
            ->name('hostel.booking');

        Route::get('/counseling', fn () => Inertia::render('eACADEMIC/Student/Pages/Counseling/Index'))
            ->name('counseling');

        Route::get('/registration/info', fn () => Inertia::render('eACADEMIC/Student/Pages/Registration/Info'))
            ->name('registration.info');

        Route::get('/registration/credit-exemption', fn () => Inertia::render('eACADEMIC/Student/Pages/Registration/CreditExemption'))
            ->name('registration.credit_exemption');

        Route::get('/registration/programme-change', fn () => Inertia::render('eACADEMIC/Student/Pages/Registration/ProgrammeChange'))
            ->name('registration.programme_change');

        Route::get('/registration/withdraw', fn () => Inertia::render('eACADEMIC/Student/Pages/Registration/Withdraw'))
            ->name('registration.withdraw');

        Route::get('/examination', fn () => Inertia::render('eACADEMIC/Student/Pages/Examination/Index'))
            ->name('examination');

        Route::get('/graduation', fn () => Inertia::render('eACADEMIC/Student/Pages/Graduation/Index'))
            ->name('graduation');

        Route::get('/account', fn () => Inertia::render('eACADEMIC/Student/Pages/Account/Index'))
            ->name('account');

        Route::get('/discipline', fn () => Inertia::render('eACADEMIC/Student/Pages/Discipline/Index'))
            ->name('discipline');

        Route::get('/hostel', fn () => Inertia::render('eACADEMIC/Student/Pages/Hostel/Index'))
            ->name('hostel');

        Route::get('/hostel/check-in-out', fn () => Inertia::render('eACADEMIC/Student/Pages/Hostel/CheckInOut'))
            ->name('hostel.check_in_out');

        Route::get('/hostel/change', fn () => Inertia::render('eACADEMIC/Student/Pages/Hostel/Change'))
            ->name('hostel.change');

        Route::get('/hostel/damage-complaint', fn () => Inertia::render('eACADEMIC/Student/Pages/Hostel/DamageComplaint'))
            ->name('hostel.damage_complaint');

        foreach ($studentPages as $path => [$title, $section, $description]) {
            if (in_array($path, [
                'student-info',
                'activity',
                'examination/result',
                'examination/final',
                'examination/performance',
                'registration/course',
                'registration/timetable',
                'account/financial-statement',
                'account/payables',
                'graduation/audit',
                'discipline/complaint',
                'hostel/booking',
                'counseling',
                'registration/info',
                'registration/credit-exemption',
                'registration/programme-change',
                'registration/withdraw',
                'examination',
                'graduation',
                'account',
                'discipline',
                'hostel',
                'hostel/check-in-out',
                'hostel/change',
                'hostel/damage-complaint',
            ])) {
                continue;
            }

            Route::get($path, fn () => Inertia::render('eACADEMIC/Student/Pages/StudentPage', [
                'title' => $title,
                'section' => $section,
                'description' => $description,
                'status' => 'Student Portal',
            ]))->name(str_replace(['/', '-'], ['.', '_'], $path));
        }
    });
