<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyUser;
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
        $admin = User::updateOrCreate(
            ['email' => 'bbizadmin@example.com'],
            [
                'name' => 'Bbiz Admin',
                'password' => bcrypt('bbiz@2026'),
                'role' => 'System Admin',
                'is_active' => true,
            ]
        );

        $company = Company::updateOrCreate(
            ['name' => 'BBIZ'],
            [
                'email' => 'bbizowner@example.com',
                'phone' => null,
                'address' => null,
                'is_active' => true,
            ]
        );

        $owner = User::updateOrCreate(
            ['email' => 'bbizowner@example.com'],
            [
                'name' => 'Bbiz Owner',
                'password' => bcrypt('bbiz@2026'),
                'role' => 'System User',
                'company_id' => $company->id,
                'is_active' => true,
            ]
        );

        $company->update(['owner_user_id' => $owner->id]);

        CompanyUser::updateOrCreate(
            ['company_id' => $company->id, 'user_id' => $owner->id],
            ['role' => 'owner', 'is_active' => true]
        );
    }
}
