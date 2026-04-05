<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
     Schema::create('grading_schemes', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // e.g., "British Curriculum Scale", "GPA Scale"
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_schemes');
    }
};
