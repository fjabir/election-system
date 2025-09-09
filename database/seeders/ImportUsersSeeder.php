<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ImportUsersSeeder extends Seeder
{
    public function run()
    {
        $file = storage_path('app/users.csv');
        $rows = array_map('str_getcsv', file($file));
        $header = array_shift($rows); // remove header row

        foreach ($rows as $row) {
            $data = array_combine($header, $row);

            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?? '123456'),
                'role' => $data['role'] ?? 'candidate',
            ]);
        }
    }
}
