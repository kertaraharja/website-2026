<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Roles are plain taxonomy (no secrets) — always safe to seed, in any
        // environment. RegisteredUserController::store() assigns the
        // 'nasabah' role to every public signup, so this role in particular
        // must always exist, even on a fresh production database.
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $nasabahRole = Role::firstOrCreate(['name' => 'nasabah', 'guard_name' => 'web']);

        // Only the default admin USER (predictable hardcoded password) is
        // unsafe to seed in production. If the initial admin genuinely needs
        // (re-)creating there, do it manually via tinker with a real,
        // randomly-chosen password instead.
        if (app()->environment('production')) {
            $this->command?->warn('Roles seeded. Skipped default admin user in production (predictable password) — create it manually if needed.');

            return;
        }

        // Create a default admin user if one doesn't exist
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@bpr.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
            ]
        );

        // Assign the admin role to the default admin user
        if (!$adminUser->hasRole('admin')) {
            $adminUser->assignRole($adminRole);
        }
    }
}
