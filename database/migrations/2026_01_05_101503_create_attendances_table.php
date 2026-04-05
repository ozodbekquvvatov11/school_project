<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            
            // Professional touch: track who took the attendance (usually a teacher)
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'half_day'])->default('present');
            $table->string('remarks')->nullable(); // e.g., "Medical appointment" or "Family emergency"
            
            // Ensure a student only has one record per day
            $table->unique(['student_id', 'date']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};