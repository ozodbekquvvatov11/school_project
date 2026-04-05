<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exam_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            
            // Professional touch: Who entered the marks?
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->decimal('score', 5, 2); // Supports scores like 95.50
            $table->text('teacher_remarks')->nullable();
            
            // Prevent duplicate entries
            $table->unique(['exam_id', 'student_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_scores');
    }
};