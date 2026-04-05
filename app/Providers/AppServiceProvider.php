<?php

namespace App\Providers;

use App\Models\Exam;
use App\Models\Role;
use App\Models\User;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Homework;
use App\Models\ExamScore;
use App\Models\Timetable;
use App\Models\Attendance;
use App\Models\ParentModel;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\GradingRange;
use App\Models\GradingScheme;
use App\Models\StudentRemark;
use App\Models\BehaviorRecord;
use App\Models\StudentDocument;
use App\Policies\Auth\AuthPolicy;
use App\Policies\Exam\ExamPolicy;
use App\Policies\Staff\RolePolicy;
use App\Services\Auth\AuthService;
use App\Models\ClassSubjectTeacher;
use App\Policies\Staff\ParentPolicy;
use Illuminate\Support\Facades\Gate;
use App\Policies\Staff\TeacherPolicy;
use App\Policies\Exam\ExamScorePolicy;
use App\Policies\Setting\SettingPolicy;
use App\Policies\Student\StudentPolicy;
use Illuminate\Support\ServiceProvider;
use App\Policies\Academic\SectionPolicy;
use App\Policies\Exam\GradingRangePolicy;
use App\Policies\Academic\TimetablePolicy;
use App\Policies\Curriculum\SubjectPolicy;
use App\Policies\Exam\GradingSchemePolicy;
use App\Policies\Curriculum\HomeworkPolicy;
use App\Policies\Tracking\AttendancePolicy;
use App\Policies\Academic\SchoolClassPolicy;
use App\Policies\Academic\AcademicYearPolicy;
use App\Policies\Student\StudentRemarkPolicy;
use App\Policies\Student\StudentDocumentPolicy;
use App\Policies\Tracking\BehaviorRecordPolicy;
use App\Policies\Communication\AnnouncementPolicy;
use App\Policies\Curriculum\ClassSubjectTeacherPolicy;

/**
 * Application Service Provider
 * 
 * Registers policies and service bindings for the application.
 * 
 * @package App\Providers
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        AcademicYear::class => AcademicYearPolicy::class,
        SchoolClass::class => SchoolClassPolicy::class,
        Section::class => SectionPolicy::class,
        Timetable::class => TimetablePolicy::class,
        Announcement::class => AnnouncementPolicy::class,
        User::class => AuthPolicy::class,
        ClassSubjectTeacher::class => ClassSubjectTeacherPolicy::class,
        Homework::class => HomeworkPolicy::class,
        Subject::class => SubjectPolicy::class,
        ExamScore::class => ExamScorePolicy::class,
        Exam::class => ExamPolicy::class,
        GradingRange::class => GradingRangePolicy::class,
        GradingScheme::class => GradingSchemePolicy::class,
        Setting::class => SettingPolicy::class,
        ParentModel::class => ParentPolicy::class,
        Role::class => RolePolicy::class,
        Teacher::class => TeacherPolicy::class,
        StudentRemark::class => StudentRemarkPolicy::class,
        StudentDocument::class => StudentDocumentPolicy::class,
        Student::class => StudentPolicy::class,
        Attendance::class => AttendancePolicy::class,
        BehaviorRecord::class => BehaviorRecordPolicy::class,
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(AuthService::class, function () {
            return new AuthService();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}