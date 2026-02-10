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
            'name' => 'Publisher Account',
            'email' => 'publisher@gmail.com',
            'password' => Hash::make('password'), // para ma  encrypt ung data 
            'role' => 'publisher',
        ]);

        User::create([
            'name' => 'Editor Account',
            'email' => 'editor@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'editor',
        ]);

        User::create([
            'name' => 'User Account',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
