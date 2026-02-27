<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Application;
use App\Models\BreakTime;
use Carbon\Carbon;

class AdminApplicationTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_admin_can_see_all_pending_correction_requests()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $users = User::factory()->count(7)->create();

        foreach ($users as $user) {
            $attendance = Attendance::factory()->create([
                'user_id' => $user->id,
            ]);

            Application::factory()->create([
                'attendance_id' => $attendance->id,
                'user_id' => $user->id,
                'status' => 'pending',
            ]);
        }

        $this->actingAs($admin);

        $response = $this->get(route('requests.index', [
            'status' => 'pending'
        ]));

        $response->assertStatus(200);

        foreach ($users as $user) {
            $response->assertSee($user->name);
        }
    }

    public function test_admin_can_see_all_approve_correction_requests()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $users = User::factory()->count(7)->create();

        foreach ($users as $user) {
            $attendance = Attendance::factory()->create([
                'user_id' => $user->id,
            ]);

            Application::factory()->create([
                'attendance_id' => $attendance->id,
                'user_id' => $user->id,
                'status' => 'approved',
            ]);
        }

        $this->actingAs($admin);

        $response = $this->get(route('requests.index', [
            'status' => 'approved'
        ]));

        $response->assertStatus(200);

        foreach ($users as $user) {
            $response->assertSee($user->name);
        }
    }

    public function test_admin_can_see_correction_detail()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now(),
        ]);

        $application = Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'requested_data' => [
            'clock_in' => '10:00',
            'clock_out' => '19:00',
            'breaks' => [
                [
                    'start' => '12:00',
                    'end' => '12:30',
                ]
                ],
            'remarks' => '修正申請',
            ],
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('requests.show', $application->id));

        $response->assertStatus(200);
        $response->assertSee('10:00');
        $response->assertSee('19:00');
        $response->assertSee('12:00');
        $response->assertSee('12:30');
        $response->assertSee('修正申請');
    }

    public function test_admin_can_approve_correction_request()
    {
        $today = Carbon::create('2026-2-24');
        Carbon::setTestNow($today);

        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' =>$user->id,
            'work_date' => $today,
            'clock_in' => $today->copy()->setTime(9, 0),
            'clock_out' => $today->copy()->setTime(18, 0),
        ]);

        $application = Application::factory()->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'requested_data' => [
            'clock_in' => '10:00',
            'clock_out' => '19:00',
            'breaks' => [
                [
                    'start' => '12:00',
                    'end' => '12:30',
                ]
                ],
            'remarks' => '修正後',
            ],
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        $response = $this->patch(route('requests.approve', $application->id));

        $response->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'clock_in' => Carbon::parse($attendance->work_date)->setTime(10, 0),
            'clock_out' => Carbon::parse($attendance->work_date)->setTime(19, 0),
        ]);
    }
}
