<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@agency.com',
            'password' => Hash::make('password123'), // Ganti nanti
            'role' => 'admin',
            'phone_number' => '081234567890',
        ]);
    }
}
