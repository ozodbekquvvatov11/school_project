<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Grade 10", "Class A"
            $table->string('slug')->unique(); // e.g., "grade-10"
            $table->integer('level')->default(1); // For sorting: 1, 2, 3...
            $table->integer('capacity')->nullable(); // Max students allowed
            $table->unsignedBigInteger('homeroom_teacher_id')->nullable();
            $table->string('section')->nullable(); // e.g., "A", "B", "C"
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};