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
    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 2, 26, 10, 30, 0));
    }
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_user_can_clock_in()
    {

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
            'work_date' => now()->startOfDay()->toDateTimeString(),
        ]);

    }

    public function test_user_cannot_clock_in_twice()
    {

        $user = User::factory()->create();

        Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateTimeString(),
            'clock_in' => now(),
            'clock_out' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->get('/attendance');

        $response->assertDontSeeText('出勤');
    }

    public function test_clock_in_time_is_displayed_in_list()
    {

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance', [
            'action' => 'clock_in',
        ]);

        $response = $this->get('/attendance/list');

        $response->assertSee('10:30');
    }
}
