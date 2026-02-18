<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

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
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '佐藤花子',
            'email' => 'user2@test.com',
            'is_admin' => false,
        ]);

        User::factory()->create([
            'name' => '鈴木次郎',
            'email' => 'user3@test.com',
            'is_admin' => false,
        ]);
    }
}
