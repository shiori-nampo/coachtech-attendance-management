<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = user::where('is_admin', false)->get();

        foreach ($users as $user) {

            $baseMonth = now()->subMonth()->startOfMonth();

            for ($m = 0; $m < 3; $m++) {

                $currentMonth = $baseMonth->copy()->addMonths($m);

            for ($d = 0; $d < $currentMonth->daysInMonth; $d++) {

                $workDate = $currentMonth->copy()->addDays($d);

                if ($workDate->isWeekend()) {
                    continue;
                }

                Attendance::factory()->create([
                    'user_id' => $user->id,
                    'work_date' => $workDate->toDateString(),
                    'clock_in' => $workDate->copy()->setTime(9,0),
                    'clock_out' => $workDate->copy()->setTime(18,0),
                ]);
            }

            }
        }
    }

}