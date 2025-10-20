<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // akun admin otomatis
        User::updateOrCreate(
            ['email' => 'admin@desa.com'],
            [
                'name' => 'Admin Desa',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
