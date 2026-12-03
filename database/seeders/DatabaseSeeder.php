<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('adminpaw'), 'role' => 'admin'],
        );

        User::firstOrCreate(
            ['username' => 'petugas'],
            ['password' => Hash::make('password'), 'role' => 'staff'],
        );
    }
}
