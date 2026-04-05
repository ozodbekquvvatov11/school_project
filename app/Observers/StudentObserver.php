<?php

namespace App\Observers;

use App\Models\Student;
use Illuminate\Support\Facades\Log;

/**
 * Student Observer
 * 
 * Handles events triggered by Student model operations.
 * 
 * @package App\Observers
 */
class StudentObserver
{
    /**
     * Handle the Student "created" event.
     *
     * @param Student $student
     * @return void
     */
    public function created(Student $student): void
    {
        Log::info('Student created: ' . $student->id);
    }

    /**
     * Handle the Student "updated" event.
     *
     * @param Student $student
     * @return void
     */
    public function updated(Student $student): void
    {
        Log::info('Student updated: ' . $student->id);
    }

    /**
     * Handle the Student "deleted" event.
     *
     * @param Student $student
     * @return void
     */
    public function deleted(Student $student): void
    {
        Log::info('Student deleted: ' . $student->id);
    }

    /**
     * Handle the Student "restored" event.
     *
     * @param Student $student
     * @return void
     */
    public function restored(Student $student): void
    {
        Log::info('Student restored: ' . $student->id);
    }

    /**
     * Handle the Student "force deleted" event.
     *
     * @param Student $student
     * @return void
     */
    public function forceDeleted(Student $student): void
    {
        Log::info('Student permanently deleted: ' . $student->id);
    }
}