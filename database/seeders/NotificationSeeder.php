<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * Notification Seeder
 * 
 * Seeds the database with system notifications for users.
 * 
 * @package Database\Seeders
 */
class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::inRandomOrder()->limit(1000)->get();

        if ($users->isEmpty()) {
            $this->command->warn("Skipping Notifications: No users found.");
            return;
        }

        $this->command->info("⏳ Generating system notifications...");

        $notifications = [];
        $now = now();

        foreach ($users as $user) {
            for ($i = 0; $i < 2; $i++) {
                $notifications[] = [
                    'id' => Str::uuid()->toString(),
                    'type' => 'App\Notifications\SystemAlert',
                    'notifiable_type' => 'App\Models\User',
                    'notifiable_id' => $user->id,
                    'data' => json_encode(['message' => 'Welcome to the School Management System! Please update your profile.']),
                    'read_at' => rand(1, 100) > 50 ? $now : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($notifications, 1000) as $chunk) {
            DB::table('notifications')->insert($chunk);
        }

        $this->command->info('✅ Seeded ' . count($notifications) . ' system notifications.');
    }
}