<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AdminStaffListTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_admin_can_see_all_general_users()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $users = User::factory()->count(7)->create([
            'is_admin' => false,
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('staff.index'));

        $response->assertStatus(200);

        foreach ($users as $user) {
            $response->assertSeeText($user->name);
            $response->assertSeeText($user->email);
        }
    }

    public function test_admin_can_see_selected_user_attendance_list()
    {
        Carbon::setTestNow('2026-02-24');

        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendances = Attendance::factory()->count(7)->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('staff.show', ['id' => $user->id]));

        $response->assertStatus(200);
        $response->assertSee($user->name);

        foreach ($attendances as $attendance) {
            $response->assertSeeText('09:00');
            $response->assertSeeText('18:00');
            $response->assertSeeText(Carbon::parse($attendance->work_date)->locale('ja')->isoFormat('MM/DD(ddd)'));
        }
    }

    public function test_admin_can_see_previous_month_attendance()
    {
        Carbon::setTestNow('2026-02-24');

        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $febAttendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => '2026-02-24',
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $janAttendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => '2026-01-15',
            'clock_in' => '10:00',
            'clock_out' => '19:00',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('staff.show', ['id' => $user->id, 'month' => '2026-02']));
        $response->assertStatus(200);
        $response->assertSeeText('09:00');
        $response->assertSeeText('18:00');
        $response->assertSeeText(Carbon::parse($febAttendance->work_date)->locale('ja')->isoFormat('MM/DD(ddd'));

        $response = $this->get(route('staff.show',['id' => $user->id, 'month' => '2026-01']));
        $response->assertStatus(200);
        $response->assertSeeText('10:00');
        $response->assertSeeText('19:00');
        $response->assertSeeText(Carbon::parse($janAttendance->work_date)->locale('ja')->isoFormat('MM/DD(ddd)'));
    }

    public function test_admin_next_month_button_shows_next_month()
    {
        Carbon::setTestNow('2026-02-24');

        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $nextMonth = now()->addMonth()->format('Y-m');

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->addMonth()->startOfMonth(),
            'clock_in' => '10:00',
            'clock_out' => '19:00',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('staff.show', ['id' => $user->id, 'month' => $nextMonth]));

        $response->assertStatus(200);
        $response->assertSeeText('10:00');
        $response->assertSeeText('19:00');
        $response->assertSeeText(Carbon::parse($attendance->work_date)->locale('ja')->isoFormat('MM/DD(dd)'));
    }

    public function test_admin_can_navigate_to_attendance_detail()
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 10));
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->startOfMonth()->addDay()->format('Y-m-d'),
            'clock_in' => now()->setTime(9, 0),
            'clock_out' => now()->setTime(18, 0),
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('staff.show', ['id' => $user->id, 'month' => now()->format('Y-m'),
    ]));
        $response->assertStatus(200);

        $response->assertSee(route('admin.show', $attendance->id), false);

        $detailResponse = $this->get(route('admin.show', $attendance->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('09:00', false);
        $detailResponse->assertSee('18:00', false);
        $detailResponse->assertSeeText($user->name);
    }
}
