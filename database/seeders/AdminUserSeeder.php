<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'SindangKasih Admin',
            'email' => 'sindangkasih25@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('SindangkasihAdmin'),
            'role' => 'admin',
        ]);
    }
}
