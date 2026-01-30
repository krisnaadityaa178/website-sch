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
            'email' => 'gajahmada@admin.sch.id',
            'password' => Hash::make('gajahmada19'),
            'email_verified_at' => now(),
        ]);
    }
}