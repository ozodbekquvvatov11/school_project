<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {    
        Schema::create('parent_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->string('phone');
            $table->string('secondary_phone')->nullable(); // For emergencies
            $table->string('address')->nullable();
            $table->string('occupation')->nullable();
            $table->string('relationship')->nullable(); // e.g., Father, Mother, Guardian
            $table->softDeletes();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_models');
    }
};