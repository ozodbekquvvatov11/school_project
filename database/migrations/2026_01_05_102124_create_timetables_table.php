<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('school_class_id')->nullable();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();

            // Professional touch: Use integer for days (1=Mon, 7=Sun) for easier sorting
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room_number')->nullable();

            // Prevent a teacher from being in two places at once
            // Prevent a section from having two classes at the same time
            $table->unique(['academic_year_id', 'section_id', 'day_of_week', 'start_time'], 'section_time_unique');
            $table->unique(['academic_year_id', 'teacher_id', 'day_of_week', 'start_time'], 'teacher_time_unique');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
