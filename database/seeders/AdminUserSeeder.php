<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.admin_default_password');

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException('Atur ADMIN_DEFAULT_PASSWORD minimal 12 karakter di .env sebelum menjalankan seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
