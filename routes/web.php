<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root Redirection
Route::get('/', fn() => redirect('landing'));

Route::view('/landing', 'landing')->name('landing');

// Authentication View
Route::view('/login', 'admin.auth.login')->name('login');

    // Admin Dashboard
    Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');

    // Admin Panel Views
    Route::prefix('admin')->group(function () {
        // Academic
        Route::view('/academic/academic-years', 'admin.academic.academic-years');
        Route::view('/academic/classes', 'admin.academic.classes');
        Route::view('/academic/sections', 'admin.academic.sections');
        Route::view('/academic/timetable', 'admin.academic.timetable');

        // People
        Route::view('/students', 'admin.student.index');
        Route::view('/students/create', 'admin.student.create');
        Route::view('/student/documents', 'admin.student.documents');
        Route::view('/student/remarks', 'admin.student.remarks');
        Route::view('/staff/teachers', 'admin.staff.teachers');
        Route::view('/staff/parents', 'admin.staff.parents');
        Route::view('/staff/roles', 'admin.staff.roles');

        // Curriculum
        Route::view('/curriculum/subjects', 'admin.curriculum.subjects');
        Route::view('/curriculum/assignments', 'admin.curriculum.assignments');
        Route::view('/curriculum/homework', 'admin.curriculum.homework');

        // Examination
        Route::view('/exam/exams', 'admin.exam.exams');
        Route::view('/exam/scores', 'admin.exam.scores');
        Route::view('/exam/grading', 'admin.exam.grading');

        // Tracking & Communication
        Route::view('/tracking/attendance', 'admin.tracking.attendance');
        Route::view('/tracking/behavior', 'admin.tracking.behavior');
        Route::view('/communication/announcements', 'admin.communication.announcements');

        // Settings
        Route::view('/setting/general', 'admin.setting.general');
    // Dashboard
    Route::view('/dashboard', 'admin.dashboard');

    // Academic
    Route::view('/academic/academic-years', 'admin.academic.academic-years');
    Route::view('/academic/classes', 'admin.academic.classes');
    Route::view('/academic/sections', 'admin.academic.sections');
    Route::view('/academic/timetable', 'admin.academic.timetable');

    // People
    Route::view('/students', 'admin.student.index');
    Route::view('/students/create', 'admin.student.create');
    Route::view('/student/documents', 'admin.student.documents');
    Route::view('/student/remarks', 'admin.student.remarks');
    Route::view('/staff/teachers', 'admin.staff.teachers');
    Route::view('/staff/parents', 'admin.staff.parents');
    Route::view('/staff/roles', 'admin.staff.roles');

    // Curriculum
    Route::view('/curriculum/subjects', 'admin.curriculum.subjects');
    Route::view('/curriculum/assignments', 'admin.curriculum.assignments');
    Route::view('/curriculum/homework', 'admin.curriculum.homework');

    // Examination
    Route::view('/exam/exams', 'admin.exam.exams');
    Route::view('/exam/scores', 'admin.exam.scores');
    Route::view('/exam/grading', 'admin.exam.grading');

    // Tracking & Communication
    Route::view('/tracking/attendance', 'admin.tracking.attendance');
    Route::view('/tracking/behavior', 'admin.tracking.behavior');
    Route::view('/communication/announcements', 'admin.communication.announcements');

    // Settings
    Route::view('/setting/general', 'admin.setting.general');
    });
