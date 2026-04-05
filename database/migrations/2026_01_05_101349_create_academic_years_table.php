<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // 2025-2026
            $table->date('start_date');
            $table->date('end_date');
            $table->string('description')->nullable();
            
            // Professional touch: track if this year is currently being used
            $table->boolean('is_current')->default(false);
            
            // Track if the year is active (for historical lookups)
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes(); // Senior practice: never delete history
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};