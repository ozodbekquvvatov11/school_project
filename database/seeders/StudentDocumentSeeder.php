<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Database\Seeder;

/**
 * Student Document Seeder
 * 
 * Seeds the database with standard documents (Birth Certificate, Transfer Certificate)
 * for all students.
 * 
 * @package Database\Seeders
 */
class StudentDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();

        if ($students->isEmpty()) {
            $this->command->warn("Skipping Documents: No students found.");
            return;
        }

        $this->command->info("⏳ Generating standard documents for students...");

        \Illuminate\Support\Facades\DB::transaction(function () use ($students) {
            $requiredDocs = ['Birth Certificate', 'Transfer Certificate'];

            foreach ($students as $student) {
                foreach ($requiredDocs as $docTitle) {
                    StudentDocument::firstOrCreate(
                        [
                            'student_id' => $student->id,
                            'title' => $docTitle,
                        ],
                        [
                            'file_path' => 'documents/defaults/placeholder.pdf',
                            'file_name' => str_replace(' ', '_', strtolower($docTitle)) . '.pdf',
                            'file_type' => 'pdf',
                            'file_size' => '1.2 MB',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        });

        $this->command->info('Student Documents Seeded for ' . $students->count() . ' students.');
    }
}