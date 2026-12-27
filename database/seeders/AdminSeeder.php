<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'مدیر سایت',
                'email' => 'admin@example.com',
                'password' => Hash::make('1234'),
                'is_admin' => true,
            ]
        );
    }
}