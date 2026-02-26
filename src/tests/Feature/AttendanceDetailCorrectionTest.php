<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\BreakTime;
use App\Models\Application;
use Carbon\Carbon;

class AttendanceDetailCorrectionTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_clock_in_must_be_before_clock_out()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this->from(route('attendance.show', $attendance->id))
        ->patch(route('attendance.update', $attendance->id),[
            'clock_in' => '19:00',
            'clock_out' => '18:00',
            'remarks' => 'テスト',
        ]);

        $response->assertSessionHasErrors([
            'clock_out' => '出勤時間もしくは退勤時間が不適切な値です'
        ]);
    }

    public function test_break_start_must_be_before_clock_out()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this->patch(route('attendance.update', $attendance->id), [
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'breaks' => [
                [
                'start' => '18:30',
                'end' => '19:00',
            ],
        ],
            'remarks' => 'テスト備考'
        ]);

        $response->assertSessionHasErrors([
            'breaks.0.start' => '休憩時間が不適切な値です'
        ]);
    }

    public function test_break_finish_must_be_before_clock_out()
    {
        Carbon::setTestNow('2026-02-23');

        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this->patch(route('attendance.update', $attendance->id), [
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'breaks' => [
                [
                'start' => '17:00',
                'end' => '19:00',
            ],
        ],
            'remarks' => 'テスト備考'
        ]);

        $response->assertSessionHasErrors([
            'breaks.0.end' => '休憩時間もしくは退勤時間が不適切な値です'
        ]);
    }

    public function test_remarks_is_required()
    {
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this->patch(route('attendance.update', $attendance->id), [
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'breaks' => [],
            'remarks' => '',
        ]);

        $response->assertSessionHasErrors([
            'remarks' => '備考を記入してください'
        ]);
    }

    public function test_correction_request_is_created()
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $this->patch(route('attendance.update', $attendance->id), [
            'clock_in' => '10:00',
            'clock_out' => '19:00',
            'remarks' => '修正申請テスト',
        ]);

        $this->assertDatabaseHas('applications', [
            'attendance_id' => $attendance->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('requests.index'));

        $response->assertStatus(200);
        $response->assertSee($user->name);

        $application = Application::where('attendance_id', $attendance->id)->first();

        $response = $this->get(route('requests.show', $application->id));
        $response->assertStatus(200);
    }

    public function test_pending_requests_are_displayed()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create(['is_admin' => true]);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $otherUser->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('requests.index', ['status' => 'pending']));

        $response->assertStatus(200);

        $response->assertSee($user->name);

        $response->assertDontSee($otherUser->name);

    }

    public function test_approved_requests_are_displayed()
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $application = Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('requests.index', [
            'status' => 'approved'
        ]));

        $response->assertStatus(200);

        $response->assertSee($user->name);

    }

    public function test_detail_link_redirects_to_attendance_detail()
    {
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $application = Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('requests.index'));
        $response->assertStatus(200);

        $detailResponse = $this->get(
            route('attendance.show', $attendance->id)
        );

        $detailResponse->assertStatus(200);

        $formatted = \Carbon\Carbon::parse($attendance->work_date);

        $detailResponse->assertSeeText($formatted->format('Y年'));
        $detailResponse->assertSeeText($formatted->format('n月j日'));


    }
}
