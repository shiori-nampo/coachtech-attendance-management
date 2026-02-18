<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Attendance;
use App\Models\User;

class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'requested_data' => [
                'clock_in' => '09:30:00',
                'clock_out' => '18:30:00',
                'breaks' => [
                    ['start' => '12:00', 'end' => '13:00']
                ],
                'remarks' => '電車遅延',
            ],
            'status' => 'pending',
        ];
    }
}
