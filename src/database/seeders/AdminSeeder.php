<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::factory()->create([
            'name' => '管理者',
            'email' => 'admin@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => true,
        ]);
    }
}
