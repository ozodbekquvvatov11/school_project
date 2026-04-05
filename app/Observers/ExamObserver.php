<?php

namespace App\Observers;

use App\Models\Exam;
use Illuminate\Support\Facades\Log;

/**
 * Exam Observer
 * 
 * Handles events triggered by Exam model operations.
 * 
 * @package App\Observers
 */
class ExamObserver
{
    /**
     * Handle the Exam "created" event.
     *
     * @param Exam $exam
     * @return void
     */
    public function created(Exam $exam): void
    {
        Log::info('Exam created: ' . $exam->id);
    }

    /**
     * Handle the Exam "updated" event.
     *
     * @param Exam $exam
     * @return void
     */
    public function updated(Exam $exam): void
    {
        Log::info('Exam updated: ' . $exam->id);
    }

    /**
     * Handle the Exam "deleted" event.
     *
     * @param Exam $exam
     * @return void
     */
    public function deleted(Exam $exam): void
    {
        Log::info('Exam deleted: ' . $exam->id);
    }

    /**
     * Handle the Exam "restored" event.
     *
     * @param Exam $exam
     * @return void
     */
    public function restored(Exam $exam): void
    {
        Log::info('Exam restored: ' . $exam->id);
    }

    /**
     * Handle the Exam "force deleted" event.
     *
     * @param Exam $exam
     * @return void
     */
    public function forceDeleted(Exam $exam): void
    {
        Log::info('Exam permanently deleted: ' . $exam->id);
    }
}