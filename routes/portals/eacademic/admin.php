<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/eacademic/admin', '/eacademic/admin/select-campus')->name('eacademic.admin.home');

Route::prefix('eacademic/admin')
    ->name('eacademic.admin.')
    ->middleware(['auth', 'portal:admin'])
    ->group(function (): void {
        Route::get('/select-campus', fn () => Inertia::render('eACADEMIC/Admin/Pages/SelectCampus'))->name('select-campus');
        Route::get('/dashboard', fn () => Inertia::render('eACADEMIC/Admin/Pages/Dashboard'))->name('dashboard');

        // Core Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/academic-calendar', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/AcademicCalendar'))->name('academic-calendar');
            Route::get('/session-intake', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/SessionIntake'))->name('session-intake');
            Route::get('/faculty', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Faculty'))->name('faculty');
            Route::get('/programmes', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Programmes'))->name('programmes');
            Route::prefix('courses')->name('courses.')->group(function () {
                Route::get('/list', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Courses/CourseList'))->name('list');
                Route::get('/offerings', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Courses/CourseOfferings'))->name('offerings');
                Route::get('/grading', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Courses/GradingSchemes'))->name('grading');
                Route::get('/credits', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Courses/MinMaxCredits'))->name('credits');
            });
            Route::get('/classrooms', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/Classrooms'))->name('classrooms');
            Route::get('/user-groups', fn () => Inertia::render('eACADEMIC/Admin/Pages/Settings/UserGroups'))->name('user-groups');
        });

        // Student Management
        Route::prefix('students')->name('students.')->group(function () {
            Route::get('/info', fn () => Inertia::render('eACADEMIC/Admin/Pages/Students/StudentInfo'))->name('info');
            Route::get('/ce-ct', fn () => Inertia::render('eACADEMIC/Admin/Pages/Students/CECT'))->name('ce-ct');
            Route::get('/programme-change', fn () => Inertia::render('eACADEMIC/Admin/Pages/Students/ProgrammeChange'))->name('programme-change');
            Route::get('/withdrawals', fn () => Inertia::render('eACADEMIC/Admin/Pages/Students/Withdrawals'))->name('withdrawals');
            Route::get('/graduation-audit', fn () => Inertia::render('eACADEMIC/Admin/Pages/Students/GraduationAudit'))->name('graduation-audit');
        });

        // Academics & Teaching
        Route::prefix('academics')->name('academics.')->group(function () {
            Route::get('/lecturers', fn () => Inertia::render('eACADEMIC/Admin/Pages/Academics/Lecturers'))->name('lecturers');
            Route::get('/timetable', fn () => Inertia::render('eACADEMIC/Admin/Pages/Academics/Timetable'))->name('timetable');
            Route::get('/evaluation', fn () => Inertia::render('eACADEMIC/Admin/Pages/Academics/Evaluation'))->name('evaluation');
            Route::prefix('attendance')->name('attendance.')->group(function () {
                Route::get('/qr', fn () => Inertia::render('eACADEMIC/Admin/Pages/Academics/Attendance/QRCode'))->name('qr');
                Route::get('/students', fn () => Inertia::render('eACADEMIC/Admin/Pages/Academics/Attendance/StudentRecords'))->name('students');
            });
        });

        // Examination
        Route::prefix('examination')->name('examination.')->group(function () {
            Route::get('/types', fn () => Inertia::render('eACADEMIC/Admin/Pages/Examination/ExamTypes'))->name('types');
            Route::get('/centers', fn () => Inertia::render('eACADEMIC/Admin/Pages/Examination/ExamCenters'))->name('centers');
            Route::get('/timetables', fn () => Inertia::render('eACADEMIC/Admin/Pages/Examination/Timetables'))->name('timetables');
            Route::get('/applications', fn () => Inertia::render('eACADEMIC/Admin/Pages/Examination/Applications'))->name('applications');
            Route::get('/generate-gpa', fn () => Inertia::render('eACADEMIC/Admin/Pages/Examination/GenerateGPA'))->name('generate-gpa');
            Route::get('/pra-senat', fn () => Inertia::render('eACADEMIC/Admin/Pages/Examination/PraSenat'))->name('pra-senat');
        });

        // Policies
        Route::prefix('policies')->name('policies.')->group(function () {
            Route::get('/attendance', fn () => Inertia::render('eACADEMIC/Admin/Pages/Policies/AttendancePolicy'))->name('attendance');
            Route::get('/add-drop', fn () => Inertia::render('eACADEMIC/Admin/Pages/Policies/AddDropPolicy'))->name('add-drop');
            Route::get('/carry-mark', fn () => Inertia::render('eACADEMIC/Admin/Pages/Policies/CarryMarkPolicy'))->name('carry-mark');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/students', fn () => Inertia::render('eACADEMIC/Admin/Pages/Reports/StudentLists'))->name('students');
            Route::get('/examination', fn () => Inertia::render('eACADEMIC/Admin/Pages/Reports/Examination'))->name('examination');
            Route::get('/gpa', fn () => Inertia::render('eACADEMIC/Admin/Pages/Reports/GPA'))->name('gpa');
            Route::get('/graduation', fn () => Inertia::render('eACADEMIC/Admin/Pages/Reports/Graduation'))->name('graduation');
        });
    });
