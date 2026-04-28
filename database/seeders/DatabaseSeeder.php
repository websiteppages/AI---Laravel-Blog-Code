<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('╔════════════════════════════════════╗');
        $this->command->info('║     Inkwell Blog — DB Seeding      ║');
        $this->command->info('╚════════════════════════════════════╝');
        $this->command->info('');

        $this->call([
            UserSeeder::class,                // 1. Users first (FK dependency)
            RolesAndPermissionsSeeder::class, // 2. Spatie roles + assign
            CategorySeeder::class,            // 3. Categories
            TagSeeder::class,                 // 4. Tags
            PostSeeder::class,                // 5. Posts + post_tag pivot
            CommentSeeder::class,             // 6. Comments
            SettingsSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('✅ Database seeding completed!');
        $this->command->info('');

        // ── Final Summary Table ───────────────────────────────
        $this->command->table(
            ['Table', 'Count', 'Notes'],
            [
                [
                    'users',
                    \App\Models\User::count(),
                    '4 known + random',
                ],
                [
                    'roles',
                    \Spatie\Permission\Models\Role::count(),
                    'owner,admin,editor,author,moderator,reader',
                ],
                [
                    'permissions',
                    \Spatie\Permission\Models\Permission::count(),
                    'All permissions',
                ],
                [
                    'categories',
                    \App\Models\Category::count(),
                    '6 parent + 24 children',
                ],
                [
                    'tags',
                    \App\Models\Tag::count(),
                    'Tech + career tags',
                ],
                [
                    'posts',
                    \App\Models\Post::count(),
                    'featured + published + draft',
                ],
                [
                    'comments',
                    \App\Models\Comment::count(),
                    'Approved + pending',
                ],
            ]
        );

        $this->command->info('');
        $this->command->info('🔑 Test Login Credentials (password: password)');
        $this->command->info('');

        $this->command->table(
            ['Name', 'Email', 'Role'],
            [
                ['Admin User', 'admin@inkwell.app',  'owner'],
                ['Sarah Chen', 'sarah@inkwell.app',  'editor'],
                ['Marcus Kim', 'marcus@inkwell.app', 'author'],
                ['Priya Tan',  'priya@inkwell.app',  'author'],
            ]
        );

        $this->command->info('');
        $this->command->info('🚀 Run: php artisan serve');
        $this->command->info('📍 URL: http://localhost:8000');
        $this->command->info('📍 Admin: http://localhost:8000/admin');
        $this->command->info('');
    }
}
