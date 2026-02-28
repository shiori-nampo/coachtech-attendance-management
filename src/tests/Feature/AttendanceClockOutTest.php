<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;

class AttendanceClockOutTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_user_can_clock_out()
    {
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => today(),
            'clock_in' => now()->subHours(3),
            'clock_out' => null,
        ]);

        $this->actingAs($user);

        $response = $this->get(route('attendance.create'));
        $response->assertSee('退勤');

        $this->post(route('attendance.store'),[
            'action' => 'clock_out',
        ]);

        $response = $this->get(route('attendance.create'));
        $response->assertSee('退勤済');

        $this->assertNotNull($attendance->fresh()->clock_out);
    }

    public function test_clock_out_time_is_displayed_on_attendance_list()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Date::setTestNow(now()->setDate(2026, 2,10)->setTime(18, 30));

        $this->post(route('attendance.store'), [
            'action' => 'clock_in',
        ]);

        $this->post(route('attendance.store'), [
            'action' => 'clock_out',
        ]);

        $attendance = Attendance::first();

        $this->assertNotNull($attendance->clock_out);
        $this->assertEquals('18:30', $attendance->clock_out->format('H:i'));

        $response = $this->get(route('attendance.index'));
        $response->assertSee('18:30');

        Date::setTestNow();
    }
}
