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
            ['email' => 'atmintuwaga@jobfinder.t'],
            [
                'name' => 'Admin JobFinder',
                'password' => Hash::make('atmin'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pencarilowongan@jobfinder.com'],
            [
                'name' => 'Pelamar JobFinder',
                'password' => Hash::make('lapanganpekerjaan'),
                'role' => 'pelamar',
            ]
        );
    }
}
