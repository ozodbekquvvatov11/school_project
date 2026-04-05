<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('behavior_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            
            // Accountability: The teacher or warden who reported the incident
            $table->foreignId('staff_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Professional touch: Type and Categories
            $table->enum('type', ['merit', 'demerit'])->default('merit');
            $table->string('category'); // e.g., 'discipline', 'academic_excellence', 'sportsmanship'
            
            $table->integer('points'); // Merit (+10) or Demerit (-10)
            $table->text('description');
            $table->date('record_date');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('behavior_records');
    }
};