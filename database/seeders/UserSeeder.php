<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Create admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create 10 candidate users
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Candidate {$i}",
                'email' => "candidate{$i}@example.com",
                'password' => Hash::make('password'),
            ]);
        }
    }
}
