<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

/**
 * Attendance Seeder
 * 
 * Seeds the database with realistic attendance records for the last 30 days.
 * Uses bulk insert for optimal performance.
 * 
 * @package Database\Seeders
 */
class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::select('id')->get();
        $teacherIds = User::where('role_id', 2)->pluck('id');

        if ($students->isEmpty() || $teacherIds->isEmpty()) {
            $this->command->warn("Skipping Attendance: Missing Students or Teachers.");
            return;
        }

        $this->command->info("⏳ Generating attendance for {$students->count()} students over the last 30 days...");

        // Clear existing attendance records
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('attendances')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $period = CarbonPeriod::create(Carbon::now()->subDays(30), Carbon::now());

        $statuses = array_merge(
            array_fill(0, 85, 'present'),
            array_fill(0, 10, 'absent'),
            array_fill(0, 5, 'late')
        );

        DB::transaction(function () use ($students, $teacherIds, $period, $statuses) {
            $batch = [];
            $batchSize = 2000;
            $totalRecords = 0;
            $now = now();

            foreach ($period as $date) {
                if ($date->isWeekend()) {
                    continue;
                }

                $dateString = $date->format('Y-m-d');
                $dailyTeacherId = $teacherIds->random();

                foreach ($students as $student) {
                    $status = $statuses[array_rand($statuses)];
                    $remark = 'Regular';

                    if ($status === 'late' && rand(1, 100) > 20) {
                        $remark = fake()->randomElement(['Traffic', 'Late bus', 'Overslept']);
                    } elseif ($status === 'absent' && rand(1, 100) > 20) {
                        $remark = fake()->randomElement(['Sick', 'Family emergency', 'Medical appointment']);
                    } elseif ($status === 'present' && rand(1, 100) > 70) {
                        $remark = fake()->randomElement(['Attentive', 'Good participation', 'On time directly']);
                    }

                    $batch[] = [
                        'student_id' => $student->id,
                        'date' => $dateString,
                        'recorded_by' => $dailyTeacherId,
                        'status' => $status,
                        'remarks' => $remark,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    if (count($batch) >= $batchSize) {
                        Attendance::insert($batch);
                        $totalRecords += count($batch);
                        $batch = [];
                    }
                }
            }

            if (count($batch) > 0) {
                Attendance::insert($batch);
                $totalRecords += count($batch);
            }

            $this->command->info("✅ Successfully generated {$totalRecords} attendance records.");
        });
    }
}