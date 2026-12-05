<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default administrator account.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@lolosabdi.id'],
            [
                'name' => 'Admin ASNVERSE',
                'password' => 'password',
                'phone' => '081234567890',
            ],
        );

        if (is_null($admin->email_verified_at)) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }

        $admin->assignRole(UserRole::Admin->value);
    }
}
