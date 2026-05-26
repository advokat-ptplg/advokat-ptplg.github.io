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
    public function run(): void
    {
        User::create([
            'name' => 'PT Palembang',
            'username' => 'admin', // Sesuai loginProses Anda
            'email' => 'admin@advokat.go.id',
            'password' => Hash::make('Admin-123'), // Ganti dengan password yang aman
            'role' => 'superadmin',
            'is_active' => 1,
            'hp' => '08123456789'
        ]);
    }
}
