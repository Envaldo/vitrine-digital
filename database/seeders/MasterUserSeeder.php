<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class MasterUserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('role', UserRole::Master)->exists()) {
            return;
        }

        $email = config('master.email');
        $password = config('master.password');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Set a valid MASTER_EMAIL before seeding the master user.');
        }

        if (! is_string($password) || $password === '') {
            throw new InvalidArgumentException('Set MASTER_PASSWORD before seeding the master user.');
        }

        User::query()->create([
            'name' => 'Master',
            'email' => $email,
            'email_verified_at' => now(),
            'password' => $password,
            'role' => UserRole::Master,
        ]);
    }
}
