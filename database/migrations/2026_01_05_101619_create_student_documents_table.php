<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            
            // Professional touch: metadata for files
            $table->string('title'); // e.g., "Birth Certificate"
            $table->string('file_path'); // Storage path
            $table->string('file_name'); // Original name for download
            $table->string('file_type')->nullable(); // pdf, jpg, png
            $table->string('file_size')->nullable(); // in KB/MB
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_documents');
    }
};