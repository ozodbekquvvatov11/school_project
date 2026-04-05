<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_remarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();

            // Accountability: The teacher/staff who wrote the remark
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();

            $table->text('remark');

            // Professional touch: Categorize the feedback
            $table->string('category');
            // Allow marking remarks as "Private" (Only for staff, not parents)
            $table->boolean('is_private')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_remarks');
    }
};
