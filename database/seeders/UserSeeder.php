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
        User::factory()->state([
            'email' => env('ADMIN_EMAIL', 'admin@example.com'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'changeme123')),
            'role' => env('ADMIN_ROLE'),
            'name' => env('ADMIN_NAME'),
        ])->create();
        User::factory()->count(1)->state([
            'email' => env('VISTER_EMAIL', 'visitor0000@gmail.com'),
            'password' => Hash::make(env('VISTER_PASSWORD', 'visitor0000')),
            'role' => env('VISTER_ROLE', 'visitor'),
            'fakename' => env('VISTER_FAKENAME', '無名'),
        ])->create();
    }
}
