<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'role' => 'admin',
            'login' => 'admin',
            'email' => 'admin@learn.com',
            'password' => Hash::make('1234'),
        ]);

        User::create([
            'name' => 'manager',
            'role' => 'manager',
            'login' => 'manager',
            'email' => 'manager@learn.com',
            'password' => Hash::make('1234'),
        ]);

        User::create([
            'name' => 'teacher',
            'role' => 'teacher',
            'login' => 'teacher',
            'email' => 'teacher@learn.com',
            'password' => Hash::make('1234'),
        ]);

        User::create([
            'name' => 'student',
            'role' => 'student',
            'login' => 'student',
            'email' => 'student1@learn.com',
            'password' => Hash::make('1234'),
        ]);
    }
}
