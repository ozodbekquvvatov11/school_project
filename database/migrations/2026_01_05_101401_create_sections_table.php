<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "A", "B", "Blue", "Gold"
            $table->integer('capacity')->nullable(); // Max students in this specific section
            $table->boolean('is_active')->default(true);
            
            // Relationships
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            
            // Professional touch: Assign a Class Teacher (links to teachers table)
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};