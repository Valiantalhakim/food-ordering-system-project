<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'password' => Hash::make('12345678'),
                'nama_lengkap' => 'Owner',
                'email' => null,
                'role' => 'owner',
                'is_active' => true,
            ]
        );
    }
}
