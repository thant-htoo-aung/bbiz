<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'bbizadmin@example.com'],
            [
                'name' => 'Bbiz Admin',
                'password' => bcrypt('bbiz@2026'),
                'role' => 'System Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'bbizowner@example.com'],
            [
                'name' => 'Bbiz Owner',
                'password' => bcrypt('bbiz@2026'),
                'role' => 'System User',
            ]
        );
    }
}
