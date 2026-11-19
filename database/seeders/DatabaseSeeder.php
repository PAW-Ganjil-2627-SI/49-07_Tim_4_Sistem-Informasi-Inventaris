<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Create or refresh two local demonstration accounts.
     * These credentials are for coursework/local testing only.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff@inventaris.test'],
            [
                'name' => 'Petugas Gudang',
                'password' => Hash::make('Staff123!'),
                'role' => 'staff',
            ],
        );
    }
}
