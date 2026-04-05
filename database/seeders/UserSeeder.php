<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\ParentModel;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * User Seeder
 * 
 * Seeds the database with demo user accounts for all roles.
 * Creates Admin, Teacher, Parent, and Student accounts with their respective profiles.
 * 
 * @package Database\Seeders
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Account
        User::firstOrCreate(
            ['email' => 'admin@school.com'],
            [
                'full_name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role_id' => 1,
                'is_active' => true,
            ]
        );

        // Teacher Account
        $teacherUser = User::firstOrCreate(
            ['email' => 'teacher@school.com'],
            [
                'full_name' => 'Demo Teacher',
                'password' => Hash::make('password'),
                'role_id' => 2,
                'is_active' => true,
            ]
        );

        Teacher::firstOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'phone' => '555-0100',
                'qualification' => 'B.Ed in Mathematics',
                'joining_date' => '2020-09-01',
                'status' => 'active',
                'subjects' => ['Mathematics', 'Science'],
                'classes_taught' => ['Grade 5', 'Grade 6'],
            ]
        );

        // Parent Account
        $parentUser = User::firstOrCreate(
            ['email' => 'parent@school.com'],
            [
                'full_name' => 'Demo Parent',
                'password' => Hash::make('password'),
                'role_id' => 3,
                'is_active' => true,
            ]
        );

        $parentProfile = ParentModel::firstOrCreate(
            ['user_id' => $parentUser->id],
            [
                'phone' => '555-0200',
                'address' => '123 Demo Street, City',
                'occupation' => 'Engineer',
                'relationship' => 'Father',
            ]
        );

        // Student Account
        $studentUser = User::firstOrCreate(
            ['email' => 'student@school.com'],
            [
                'full_name' => 'Demo Student',
                'password' => Hash::make('password'),
                'role_id' => 4,
                'is_active' => true,
            ]
        );

        Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'parent_model_id' => $parentProfile->id,
                'school_class_id' => null,
                'section_id' => null,
                'gender' => 'male',
                'birth_date' => '2012-05-15',
                'phone' => null,
                'address' => '123 Demo Street, City',
                'status' => 'active',
            ]
        );

        $this->command->info('✅ Demo accounts seeded successfully.');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@school.com', 'password'],
                ['Teacher', 'teacher@school.com', 'password'],
                ['Parent', 'parent@school.com', 'password'],
                ['Student', 'student@school.com', 'password'],
            ]
        );
    }
}