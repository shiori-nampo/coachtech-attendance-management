<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceListTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_user_can_see_all_of_their_attendances()
    {
        Carbon::setTestNow('2026-02-22');

        $user = User::factory()->create();

        $attendances = [
            Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->subDays(2),
        ]),
            Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->subDays(1),
        ]),
            Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now(),
            ]),
        ];

        $this->actingAs($user);

        $response = $this->get(route('attendance.index'));

        $response->assertStatus(200);

        foreach ($attendances as $attendance) {
            $response->assertSee(
                $attendance->work_date->format('m/d')
            );
        }
    }

    public function test_user_can_see_this_month_on_attendance_list()
    {
        Carbon::setTestNow('2026-02-22');

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('attendance.index'));

        $response->assertStatus(200);

        $currentMonth = now()->format('Y/m');

        $response->assertSee($currentMonth);
    }

    public function test_user_can_see_last_month_on_attendance_list()
    {
        Carbon::setTestNow('2026-02-22');

        $user = User::factory()->create();

        $lastMonthDate = now()->subMonth()->startOfMonth()->addDays(5);
        $thisMonthDate = now()->startOfMonth()->addDays(5);


        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $lastMonthDate,
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
        ]);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $thisMonthDate,
            'clock_in' => '10:00:00',
            'clock_out' => '19:00:00',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.index', [
            'month' => $lastMonthDate->format('Y-m')
        ]));

        $response->assertStatus(200);

        $response->assertSee($lastMonthDate->format('Y/m'));

        $response->assertSee('09:00');

        $response->assertDontSee('10:00');

    }

    public function test_user_can_see_next_month_on_attendance_list()
    {
        Carbon::setTestNow('2026-02-22');

        $user = User::factory()->create();

        $thisMonthDate = now()->startOfMonth()->addDays(5);
        $nextMonthDate = now()->copy()->addMonth()->startOfMonth()->addDays(5);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $nextMonthDate,
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
        ]);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $thisMonthDate,
            'clock_in' => '10:00:00',
            'clock_out' => '19:00:00',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.index', [
            'month' => $nextMonthDate->format('Y-m')
        ]));

        $response->assertStatus(200);

        $response->assertSee($nextMonthDate->format('Y/m'));

        $response->assertSee('09:00');

        $response->assertDontSee('10:00');
    }

    public function test_user_can_go_to_attendance_detail()
    {
        Carbon::setTestNow('2026-02-22');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $listResponse = $this->get(route('attendance.index'));
        $listResponse->assertSee('詳細');

        $response = $this->get(route('attendance.show', $attendance->id));

        $response->assertStatus(200);

        $response->assertSee($attendance->work_date->format('Y年'));
        $response->assertSee($attendance->work_date->format('n月j日'));
    }
}
