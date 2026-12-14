<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Assigns roles to existing users.
 *
 * Usage: set ADMIN_EMAIL and/or TEACHER_EMAIL in the environment, then run
 *   php artisan db:seed --class=PromoteAdminSeeder --force
 *
 * Users must already be registered; this seeder never creates
 * accounts or sets passwords. It does nothing for an empty
 * variable or an email with no matching user.
 */
class PromoteAdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->assignRole(env('ADMIN_EMAIL'), Role::Admin);
        $this->assignRole(env('TEACHER_EMAIL'), Role::Teacher);
    }

    private function assignRole(?string $email, Role $role): void
    {
        $email = trim((string) $email);

        if ($email === '') {
            return;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $this->command?->warn("No user found for {$email}; register first, then re-run.");

            return;
        }

        $user->forceFill(['role' => $role])->save();

        $this->command?->info("{$email} is now {$role->value}.");
    }
}
