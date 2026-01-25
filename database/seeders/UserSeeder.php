<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sch.sch.id',
            'password' => Hash::make('password123'), // Change this in production!
            'email_verified_at' => now(),
        ]);
    }
}