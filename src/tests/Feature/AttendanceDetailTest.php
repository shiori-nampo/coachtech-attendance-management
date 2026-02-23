<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\BreakTime;
use Carbon\Carbon;

class AttendanceDetailTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_user_name_is_displayed_on_attendance_detail()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
            'clock_out' => null,
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.show', $attendance->id));

        $response->assertStatus(200);

        $response->assertSeeText($user->name);

        $response->assertDontSeeText($otherUser->name);
    }

    public function test_selected_date_is_displayed_on_attendance_detail()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.show', $attendance->id));

        $response->assertStatus(200);

        $response->assertSeeText(Carbon::parse($attendance->work_date)->format('Y年'));

        $response->assertSeeText(Carbon::parse($attendance->work_date)->format('n月j日'));
    }

    public function test_clock_in_and_clock_out_are_displayed_correctly()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.show', $attendance->id));

        $response->assertStatus(200);

        $response->assertSee('09:00');
        $response->assertSee('18:00');
    }


    public function test_break_time_are_displayed_correctly()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' =>now()->toDateString(),
            'clock_in' => '09:00:00',
            'clock_out' => '18:00:00',
        ]);

        BreakTime::create([
            'attendance_id' => $attendance->id,
            'start_time' => '12:00:00',
            'finish_time' => '12:30:00',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.show', $attendance->id));

        $response->assertStatus(200);

        $response->assertSee('12:00');
        $response->assertSee('12:30');

    }
}
