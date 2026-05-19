<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@lagusion.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Demo User',
            'email' => 'user@lagusion.com',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}
