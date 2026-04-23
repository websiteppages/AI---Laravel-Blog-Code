<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Known test users (login-க்கு easy) ───────────────

        // Admin user — password: password
        User::factory()
            ->admin()
            ->create([
                'name'  => 'Admin User',
                'email' => 'admin@inkwell.app',
                'bio'   => 'Platform administrator and chief editor at Inkwell.',
            ]);

        // Author user — password: password
        User::factory()
            ->author()
            ->create([
                'name'  => 'Sarah Chen',
                'email' => 'sarah@inkwell.app',
                'bio'   => 'Senior designer and writer focused on UX and product thinking.',
            ]);

        // Second author
        User::factory()->create([
            'name'  => 'Marcus Kim',
            'email' => 'marcus@inkwell.app',
            'bio'   => 'Backend engineer obsessed with clean architecture and performance.',
        ]);

        // Third author
        User::factory()->create([
            'name'  => 'Priya Tan',
            'email' => 'priya@inkwell.app',
            'bio'   => 'Full-stack developer and open source contributor.',
        ]);

        // ── Random users ──────────────────────────────────────
        User::factory(16)->create();

        $this->command->info('✅ Users seeded — 20 total');
    }
}
