    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up(): void
        {
            Schema::create('class_subject_teachers', function (Blueprint $table) {
                $table->id();
                
                $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
                $table->foreignId('section_id')->nullable()->constrained()->cascadeOnDelete();
                $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
                $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();

                // Professional Fields required by your tests
                $table->integer('teaching_hours_per_week')->default(0);
                $table->boolean('is_primary_teacher')->default(true);

                // Prevent duplicate assignments for the same subject/class/year
                $table->unique(['school_class_id', 'subject_id', 'academic_year_id', 'teacher_id'], 'unique_assignment');

                $table->timestamps();
            });

            // Table for Reassignment History (Required by your reassign test)
            Schema::create('teacher_reassignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_subject_teacher_id')->constrained()->cascadeOnDelete();
                $table->foreignId('from_teacher_id')->constrained('teachers');
                $table->foreignId('to_teacher_id')->constrained('teachers');
                $table->string('reason')->nullable();
                $table->date('effective_date')->nullable();
                $table->timestamps();
            });
            
            // Table for Assistant Teachers (Required by assistant test)
            Schema::create('class_subject_assistants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_subject_id')->constrained('class_subject_teachers')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
                $table->string('role')->default('assistant'); // lab_assistant, grader, etc
                $table->timestamps();
            });
        }

        public function down(): void
        {
            Schema::dropIfExists('class_subject_assistants');
            Schema::dropIfExists('teacher_reassignments');
            Schema::dropIfExists('class_subject_teachers');
        }
    };