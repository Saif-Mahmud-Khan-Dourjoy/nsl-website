<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates the admin from ADMIN_EMAIL / ADMIN_PASSWORD. An existing account is left alone,
     * so re-running the seeder never resets a password that was changed later.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set: admin user not created.');

            return;
        }

        if (strlen($password) < 12) {
            $this->command?->error('ADMIN_PASSWORD must be at least 12 characters: admin user not created.');

            return;
        }

        $user = User::firstOrCreate(
            ['email' => strtolower($email)],
            ['name' => config('admin.name'), 'password' => $password, 'email_verified_at' => now()],
        );

        $this->command?->info($user->wasRecentlyCreated ? "Admin user {$user->email} created." : "Admin user {$user->email} already exists.");
    }
}
