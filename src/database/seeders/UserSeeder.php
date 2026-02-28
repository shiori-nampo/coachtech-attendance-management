<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::factory()->create([
            'name' => '山田太郎',
            'email' => 'user1@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '佐藤花子',
            'email' => 'user2@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '鈴木次郎',
            'email' => 'user3@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '斎藤三郎',
            'email' => 'user4@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '山田雄介',
            'email' => 'user5@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '田中華子',
            'email' => 'user6@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '高橋悠一',
            'email' => 'user7@test.com',
            'password' => Hash::make('coachtech'),
            'is_admin' => false,
        ]);
    }
}
