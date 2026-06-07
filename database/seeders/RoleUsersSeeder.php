<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Kaprodi
        User::updateOrCreate(
            ['email' => 'kaprodi@sistem-kp.test'],
            [
                'name' => 'Kaprodi',
                'password' => Hash::make('kaprodi123'),
                'role' => 'kaprodi',
            ]
        );

        // Dosen
        User::updateOrCreate(
            ['email' => 'dosen@sistem-kp.test'],
            [
                'name' => 'Dosen',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
            ]
        );
    }
}