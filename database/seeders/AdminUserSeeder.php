<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = Str::lower(trim((string) config('portal.admin.email')));
        $password = config('portal.admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('portal.admin.name') ?: 'Administrator',
                'password' => $password,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
