<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Carbon\Carbon;
use App\Models\User;

class AttendanceDateTimeTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_current_datetime_is_displayed_correctly()
    {
        $fixedNow = Carbon::create(2026, 2 , 19, 20, 5, 0);

        Carbon::setTestNow($fixedNow);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/attendance');

        $response->assertStatus(200);

        $dayMap = [
            'Sun' => '日',
            'Mon' => '月',
            'Tue' => '火',
            'Wed' => '水',
            'Thu' => '木',
            'Fri' => '金',
            'Sat' => '土',
        ];

        $expectedDate = $fixedNow->format('Y年m月d日') . '(' . $dayMap[$fixedNow->format('D')] . ')';

        $response->assertSee($expectedDate);

        $response->assertSee($fixedNow->format('H:i'));
    }
}
