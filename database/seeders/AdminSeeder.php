<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Set a valid ADMIN_EMAIL in your .env file before seeding an admin.');
        }

        if (! is_string($password) || strlen($password) < 12) {
            throw new InvalidArgumentException('Set an ADMIN_PASSWORD with at least 12 characters in your .env file.');
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => config('admin.name'),
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ])->save();
    }
}