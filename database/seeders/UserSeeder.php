<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->count(1)->state([
            'email' => 'admin0000@gmail.com',
            'password' => Hash::make('admin0000'),
            'role' => 'admin',
        ])->create();
        User::factory()->count(1)->state([
            'email' => 'visitor0000@gmail.com',
            'password' => Hash::make('visitor0000'),
            'role' => 'visitor',
            'fakename' => null,
        ])->create();

        User::factory()->count(10)->create();
    }
}
