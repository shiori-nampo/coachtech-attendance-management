<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceClockInTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_user_can_clock_in()
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 22, 9, 30, 0));

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/attendance');
        $response->assertSee('出勤');

        $this->post('/attendance', [
            'action' => 'clock_in',
        ]);

        $response = $this->get('/attendance');

        $response->assertSee('出勤中');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
        ]);

    }

    public function test_user_cannot_clock_in_twice()
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 22, 9, 30, 0));

        $user = User::factory()->create();

        Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
            'clock_out' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->get('/attendance');

        $response->assertDontSee('出勤');
    }

    public function test_clock_in_time_is_displayed_in_list()
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 22, 9, 30, 0));

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance', [
            'action' => 'clock_in',
        ]);

        $response = $this->get('/attendance/list');

        $response->assertSee('09:30');
    }
}
