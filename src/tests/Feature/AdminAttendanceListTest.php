<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AdminAttendanceListTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_admin_can_see_all_users_attendance_of_today()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $users = User::factory()->count(7)->create();

        foreach ($users as $user) {
            Attendance::factory()->create([
                'user_id' => $user->id,
                'work_date' => now()->toDateString(),
                'clock_in' => '09:00:00',
                'clock_out' => '18:00:00',
            ]);
        }

        $this->actingAs($admin);

        $response = $this->get(route('admin.index'));

        $response->assertStatus(200);

        foreach ($users as $user) {
            $response->assertSee($user->name);
        }
    }

    public function test_today_date_is_displayed_when_admin_opens_list()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin);

        $response = $this->get(route('admin.index'));

        $response->assertStatus(200);

        $response->assertSeeText(now()->format('Y年n月j日'));
    }

    public function test_previous_day_button_shows_previous_date_attendance()
    {
        Carbon::setTestNow('2026-02-24');

        $admin = User::factory()->create(['is_admin' => true]);

        $yesterday = now()->subDay()->toDateString();

        $user = User::factory()->create();

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $yesterday,
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('admin.index', [
            'date' => $yesterday,
        ]));

        $response->assertStatus(200);

        $response->assertSee($user->name);
    }

    public function test_next_day_button_shows_next_date_attendance()
    {
        Carbon::setTestNow('2026-02-24');

        $admin = USer::factory()->create(['is_admin' => true]);

        $tomorrow = now()->addDay()->toDateString();

        $user = User::factory()->create();

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $tomorrow,
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('admin.index', [
            'date' => $tomorrow,
        ]));

        $response->assertStatus(200);

        $response->assertSee($user->name);
    }
}
