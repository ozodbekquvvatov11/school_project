<?php

namespace App\Providers;

use App\Models\Exam;
use App\Models\Student;
use App\Models\Teacher;
use App\Observers\ExamObserver;
use App\Observers\StudentObserver;
use App\Observers\TeacherObserver;
use App\Policies\Exam\ExamPolicy;
use App\Policies\Staff\TeacherPolicy;
use App\Policies\Student\StudentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/**
 * Domain Service Provider
 * 
 * Registers domain-specific observers and policies for the application.
 * 
 * @package App\Providers
 */
class DomainServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        // Register interfaces and special bindings here if needed
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerObservers();
        $this->registerPolicies();
    }

    /**
     * Register model observers.
     *
     * @return void
     */
    protected function registerObservers(): void
    {
        Student::observe(StudentObserver::class);
        Teacher::observe(TeacherObserver::class);
        Exam::observe(ExamObserver::class);
    }

    /**
     * Register authorization policies.
     *
     * @return void
     */
    protected function registerPolicies(): void
    {
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(Teacher::class, TeacherPolicy::class);
        Gate::policy(Exam::class, ExamPolicy::class);
    }
}