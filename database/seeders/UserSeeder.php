<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Arief Pengguna', 'email' => 'arief@benahi.com', 'role' => 'pengguna'],
            ['name' => 'Siska Pelanggan', 'email' => 'siska@benahi.com', 'role' => 'pengguna'],
            ['name' => 'Dani Konsumen', 'email' => 'dani@benahi.com', 'role' => 'pengguna'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], [
                'name' => $u['name'],
                'email' => $u['email'],
                'password' => Hash::make('password123'),
                'role' => $u['role'],
                'email_verified_at' => now(),
            ]);
        }
    }
}
