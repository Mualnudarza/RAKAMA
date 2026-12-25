<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = (string) env('SEED_ADMIN_PASSWORD', 'RakamaAdmin123!');
        $editorPassword = (string) env('SEED_EDITOR_PASSWORD', 'RakamaEditor123!');

        User::query()->updateOrCreate(
            ['email' => 'admin@rakama.local'],
            [
                'name' => 'Administrator RAKAMA',
                'email_verified_at' => now(),
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@rakama.local'],
            [
                'name' => 'Editor Konten RAKAMA',
                'email_verified_at' => now(),
                'password' => Hash::make($editorPassword),
                'role' => User::ROLE_EDITOR,
                'is_active' => true,
            ]
        );
    }
}
