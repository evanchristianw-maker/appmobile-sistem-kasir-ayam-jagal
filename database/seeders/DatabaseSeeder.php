<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('SEEDER_ADMIN_PASSWORD') ?? (app()->isLocal() ? 'adminjagal123' : Str::random(16));
        $kasirPassword = env('SEEDER_KASIR_PASSWORD') ?? (app()->isLocal() ? 'kasirjagal123' : Str::random(16));

        User::updateOrCreate(
            ['username' => env('SEEDER_ADMIN_USERNAME', 'admin')],
            [
                'nama_lengkap' => 'Administrator UMKM Ayam Jagal',
                'password' => $adminPassword,
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => env('SEEDER_KASIR_USERNAME', 'kasir')],
            [
                'nama_lengkap' => 'Kasir UMKM Ayam Jagal',
                'password' => $kasirPassword,
                'role' => 'kasir',
            ]
        );

        if (! app()->isLocal() && ! env('SEEDER_ADMIN_PASSWORD')) {
            $this->command?->info("Default Admin password generated: {$adminPassword}");
        }

        if (! app()->isLocal() && ! env('SEEDER_KASIR_PASSWORD')) {
            $this->command?->info("Default Kasir password generated: {$kasirPassword}");
        }
    }
}
