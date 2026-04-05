<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            
            // Accountability: Who posted this?
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Professional touch: Targeting
            // Options: 'all', 'teachers', 'parents', 'students'
            $table->string('target_audience')->default('all'); 
            
            // Optional: Target a specific class
            $table->foreignId('school_class_id')->nullable()->constrained()->nullOnDelete();
            
            // Expiry: When should this announcement disappear from the dashboard?
            $table->date('expires_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};