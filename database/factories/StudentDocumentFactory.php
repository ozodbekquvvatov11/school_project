<?php

namespace Database\Factories;

use App\Models\StudentDocument;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Student Document Factory
 * 
 * Generates fake student document data for seeding and testing.
 * 
 * @package Database\Factories
 */
class StudentDocumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StudentDocument::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'title' => $this->faker->sentence(3),
            'file_path' => 'student-documents/test.pdf',
            'file_name' => 'test_file.pdf',
            'file_type' => 'pdf',
            'file_size' => '1.5 MB',
        ];
    }
}