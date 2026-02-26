<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\BreakTime;
use Carbon\Carbon;

class AttendanceBreakTest extends TestCase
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
        Carbon::setTestNow(Carbon::create(2026, 2, 22, 10, 30, 0));
    }
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_user_can_start_break()
    {

        $user = User::factory()->create();

        Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->get('/attendance');
        $response->assertSee('休憩入');

        $this->post('/attendance', [
            'action' => 'break_start'
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('休憩中');
    }

    public function test_user_can_take_multiple_breaks()
    {

        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user);

        $this->post('/attendance', ['action' => 'break_start']);
        $this->post('/attendance', ['action' => 'break_end']);

        $response = $this->get('/attendance');
        $response->assertSee('休憩入');
    }

    public function test_user_can_end_break()
    {

        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->get('/attendance');
        $response->assertSee('休憩入');

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 11, 0, 0));
        $this->post('/attendance', [
            'action' => 'break_start'
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('休憩中');
        $response->assertSee('休憩戻');

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 11, 15, 0));
        $this->post('/attendance', [
            'action' => 'break_end'
        ]);

        $this->assertDatabaseHas('break_times', [
            'attendance_id' => $attendance->id,
            'start_time' => '2026-02-22 11:00:00',
            'finish_time' => '2026-02-22 11:15:00',
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('出勤中');
    }

    public function test_user_can_repeat_break_cycle()
    {


        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user);

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 10, 30));
        $this->post('/attendance', ['action' => 'break_start']);

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 10, 45));
        $this->post('/attendance', ['action' => 'break_end']);

        $response = $this->get('/attendance');
        $response->assertSee('休憩入');

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 11, 0));
        $this->post('/attendance', [
            'action' => 'break_start'
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('休憩中');
        $response->assertSee('休憩戻');

        $this->assertDatabaseCount('break_times', 2);
    }

    public function test_user_can_check_break_time_in_attendance_list()
    {
        $user = User::factory()->create();


        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => now(),
        ]);

        $this->actingAs($user);

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 12, 0, 0));
        $this->post('/attendance', [
            'action' => 'break_start'
        ]);

        Carbon::setTestNow(Carbon::create(2026, 2, 22, 12, 30, 0));
        $this->post('/attendance', [
            'action' => 'break_end'
        ]);

        $this->assertDatabaseHas('break_times', [
            'attendance_id' => $attendance->id,
            'start_time' => '2026-02-22 12:00:00',
            'finish_time' => '2026-02-22 12:30:00',
        ]);

        $response = $this->get('/attendance/list');
        $response->assertSee('0:30');

    }
}
