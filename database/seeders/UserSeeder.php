<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'atmintuwaga@jobfinder.com'],
            [
                'name' => 'Admin JobFinder',
                'password' => Hash::make('atmin'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sobatnganggur@jobfinder.com'],
            [
                'name' => 'Pelamar JobFinder',
                'password' => Hash::make('caripekerjaan'),
                'role' => 'pelamar',
            ]
        );
    }
}
