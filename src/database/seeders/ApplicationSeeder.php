<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\Attendance;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $attendances = Attendance::inRandomOrder()->take(5)->get();

        foreach ($attendances as $attendance) {
            Application::factory()->create([
                'attendance_id' => $attendance->id,
                'user_id' => $attendance->user->id,
            ]);
        }

        $approvedAttendances = Attendance::inRandomOrder()->take(2)->get();

        foreach ($approvedAttendances as $attendance) {
            Application::factory()->create([
                'attendance_id' => $attendance->id,
                'user_id' => $attendance->user->id,
                'status' => 'approved',
            ]);
        }
    }
}
