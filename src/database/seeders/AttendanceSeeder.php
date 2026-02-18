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

            $start = now()->startOfMonth();

            for ($i = 0; $i < now()->daysInMonth; $i++) {

                Attendance::factory()->create([
                    'user_id' => $user->id,
                    'work_date' => $start->copy()->addDays($i)->toDateString(),
                ]);
            }
        }
    }

}