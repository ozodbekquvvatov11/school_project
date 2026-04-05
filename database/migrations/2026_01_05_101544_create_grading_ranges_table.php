<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
   Schema::create('grading_ranges', function (Blueprint $table) {
    $table->id();
    $table->foreignId('grading_scheme_id')->constrained()->cascadeOnDelete();
    $table->string('grade_name'); // e.g., "A+", "B", "Excellent"
    $table->decimal('min_percentage', 5, 2); // e.g., 90.00
    $table->decimal('max_percentage', 5, 2); // e.g., 100.00
    $table->decimal('grade_points', 3, 2)->nullable(); // e.g., 4.00
    $table->string('remarks')->nullable();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_ranges');
    }
};
