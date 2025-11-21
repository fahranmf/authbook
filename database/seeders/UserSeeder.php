<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Staff Perpustakaan',
                'email' => 'staff@example.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ],
            [
                'name' => 'Viewer Sistem',
                'email' => 'viewer@example.com',
                'password' => Hash::make('password'),
                'role' => 'viewer',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Optional: generate user random lainnya
        User::factory(5)->create();
    }
}
