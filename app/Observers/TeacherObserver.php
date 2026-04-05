<?php

namespace App\Observers;

use App\Models\Teacher;
use Illuminate\Support\Facades\Log;

/**
 * Teacher Observer
 * 
 * Handles events triggered by Teacher model operations.
 * 
 * @package App\Observers
 */
class TeacherObserver
{
    /**
     * Handle the Teacher "created" event.
     *
     * @param Teacher $teacher
     * @return void
     */
    public function created(Teacher $teacher): void
    {
        Log::info('Teacher created: ' . $teacher->id);
    }

    /**
     * Handle the Teacher "updated" event.
     *
     * @param Teacher $teacher
     * @return void
     */
    public function updated(Teacher $teacher): void
    {
        Log::info('Teacher updated: ' . $teacher->id);
    }

    /**
     * Handle the Teacher "deleted" event.
     *
     * @param Teacher $teacher
     * @return void
     */
    public function deleted(Teacher $teacher): void
    {
        Log::info('Teacher deleted: ' . $teacher->id);
    }

    /**
     * Handle the Teacher "restored" event.
     *
     * @param Teacher $teacher
     * @return void
     */
    public function restored(Teacher $teacher): void
    {
        Log::info('Teacher restored: ' . $teacher->id);
    }

    /**
     * Handle the Teacher "force deleted" event.
     *
     * @param Teacher $teacher
     * @return void
     */
    public function forceDeleted(Teacher $teacher): void
    {
        Log::info('Teacher permanently deleted: ' . $teacher->id);
    }
}