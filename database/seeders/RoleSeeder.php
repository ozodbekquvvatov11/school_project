<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

/**
 * Role Seeder
 * 
 * Seeds the database with system roles (Admin, Teacher, Parent, Student).
 * 
 * @package Database\Seeders
 */
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            1 => 'admin',
            2 => 'teacher',
            3 => 'parent',
            4 => 'student',
        ];

        foreach ($roles as $id => $name) {
            Role::firstOrCreate(
                ['id' => $id],
                ['name' => $name]
            );
        }

        $this->command->info('Roles seeded successfully.');
    }
}