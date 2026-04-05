<?php

use App\Http\Controllers\Academic\AcademicYearController;
use App\Http\Controllers\Academic\SchoolClassController;
use App\Http\Controllers\Academic\SectionController;
use App\Http\Controllers\Academic\TimetableController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Communication\AnnouncementController;
use App\Http\Controllers\Curriculum\ClassSubjectTeacherController;
use App\Http\Controllers\Curriculum\HomeworkController;
use App\Http\Controllers\Curriculum\SubjectController;
use App\Http\Controllers\Exam\ExamController;
use App\Http\Controllers\Exam\ExamScoreController;
use App\Http\Controllers\Exam\GradingRangeController;
use App\Http\Controllers\Exam\GradingSchemeController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\Staff\ParentController;
use App\Http\Controllers\Staff\RoleController;
use App\Http\Controllers\Staff\TeacherController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\StudentDocumentController;
use App\Http\Controllers\Student\StudentRemarkController;
use App\Http\Controllers\Tracking\AttendanceController;
use App\Http\Controllers\Tracking\BehaviorRecordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;   

/*
|--------------------------------------------------------------------------
| Public Routes (No Authentication Required)
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Authentication)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Authentication & Profile
    Route::get('/user', fn(Request $request) => $request->user());
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh-token', [AuthController::class, 'refreshToken']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/search', [DashboardController::class, 'globalSearch']);
    Route::get('/dashboard/charts', [DashboardController::class, 'chartData']);
    Route::get('/dashboard/activities', [DashboardController::class, 'recentActivities']);
    Route::get('/dashboard/events', [DashboardController::class, 'upcomingEvents']);

    // Academic Management
    Route::get('/academic-years/current', [AcademicYearController::class, 'current']);
    Route::apiResource('academic-years', AcademicYearController::class);
    Route::apiResource('classes', SchoolClassController::class)->parameters(['classes' => 'schoolClass']);
    Route::get('sections/active/list', [SectionController::class, 'getActive']);
    Route::put('sections/{id}/toggle-status', [SectionController::class, 'toggleStatus']);
    Route::apiResource('sections', SectionController::class);

    // Timetable
    Route::prefix('timetables')->group(function () {
        Route::get('/my', [TimetableController::class, 'getMyTimetable']);
        Route::get('/section/{sectionId}', [TimetableController::class, 'sectionView']);
        Route::get('/teacher/{teacherId}', [TimetableController::class, 'teacherView']);
        Route::post('/', [TimetableController::class, 'store']);
        Route::delete('/{timetable}', [TimetableController::class, 'destroy']);
    });

    // People Management
    Route::apiResource('students', StudentController::class)->parameters(['students' => 'student']);
    Route::apiResource('student-documents', StudentDocumentController::class)
        ->except(['update', 'show'])
        ->parameters(['student-documents' => 'document']);
    Route::apiResource('student-remarks', StudentRemarkController::class)
        ->except(['show', 'update'])
        ->parameters(['student-remarks' => 'remark']);

    Route::get('teachers/subject/{subjectId}', [TeacherController::class, 'getBySubject']);
    Route::get('teachers/{teacherId}/schedule', [TeacherController::class, 'getSchedule']);
    Route::get('/teachers/my-assigned-classes', [TeacherController::class, 'getMyAssignedClasses']);
    Route::get('/teachers/my-subjects/{classId}', [TeacherController::class, 'getMySubjectsForClass']);
    Route::apiResource('teachers', TeacherController::class);
    Route::apiResource('parents', ParentController::class)->parameters(['parents' => 'parent']);
    Route::apiResource('roles', RoleController::class)->only(['index', 'show']);

    // Curriculum
    Route::get('subjects/active/list', [SubjectController::class, 'getActive']);
    Route::put('subjects/{id}/toggle-status', [SubjectController::class, 'toggleStatus']);
    Route::apiResource('subjects', SubjectController::class);

    Route::post('/class-subject-teachers/bulk-assign', [ClassSubjectTeacherController::class, 'bulkAssign']);
    Route::post('/class-subject-teachers/copy-to-year', [ClassSubjectTeacherController::class, 'copyToYear']);
    Route::get('/classes/{classId}/subject-coverage', [ClassSubjectTeacherController::class, 'getSubjectCoverageReport']);
    Route::post('/class-subject-teachers/{id}/assign-assistant', [ClassSubjectTeacherController::class, 'assignAssistant']);
    Route::post('/class-subject-teachers/{id}/reassign', [ClassSubjectTeacherController::class, 'reassign']);
    Route::get('/class-subject-teachers/my-assignments', [ClassSubjectTeacherController::class, 'getTeacherAssignments']);
    Route::get('/teachers/{id}/teaching-load', [ClassSubjectTeacherController::class, 'getTeachingLoad']);
    Route::apiResource('class-subject-teachers', ClassSubjectTeacherController::class);

    Route::get('homework/upcoming/{classId?}', [HomeworkController::class, 'getUpcoming']);
    Route::apiResource('homework', HomeworkController::class);

    // Examinations
    Route::get('exams/upcoming/{classId?}', [ExamController::class, 'getUpcoming']);
    Route::apiResource('exams', ExamController::class);

    Route::get('exam-scores/my-scores', [ExamScoreController::class, 'myScores']);
    Route::get('exam-scores/parent-scores', [ExamScoreController::class, 'parentChildScores']);
    Route::post('exams/{id}/bulk-scores', [ExamScoreController::class, 'bulkUpload']);
    Route::get('exams/{id}/report', [ExamScoreController::class, 'generateReport']);
    Route::apiResource('exam-scores', ExamScoreController::class);
    Route::apiResource('grading-schemes', GradingSchemeController::class);
    Route::apiResource('grading-ranges', GradingRangeController::class);

    // Tracking
    Route::apiResource('attendances', AttendanceController::class);
    Route::apiResource('behaviors', BehaviorRecordController::class);

    // Communication & Settings
    Route::apiResource('announcements', AnnouncementController::class);

    Route::get('/settings', [SettingController::class, 'index']);
    Route::post('/settings/update', [SettingController::class, 'update']);
    Route::put('/settings/{key}', [SettingController::class, 'update']);

    // Notifications
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
});