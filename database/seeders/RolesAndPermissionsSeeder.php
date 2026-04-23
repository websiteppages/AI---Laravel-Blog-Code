<?php

namespace Database\Seeders;

use App\Enums\Permission as Perm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Cache clear
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Step 1: எல்லா permissions create ─────────────────
        foreach (Perm::values() as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── Step 2: Roles + permissions define ────────────────
        // Role-specific permissions array
        $rolePermissions = [

            // Owner — எல்லாவற்றையும் (admin-ஐ விட அதிகம்)
            'owner' => Perm::values(), // All permissions

            // Admin — எல்லாம் (role manage தவிர)
            'admin' => [
                Perm::AccessDashboard->value,
                Perm::ViewAnalytics->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::DeletePosts->value,
                Perm::PublishPosts->value,
                Perm::FeaturePosts->value,
                Perm::ViewCategories->value,
                Perm::CreateCategories->value,
                Perm::EditCategories->value,
                Perm::DeleteCategories->value,
                Perm::ViewTags->value,
                Perm::CreateTags->value,
                Perm::DeleteTags->value,
                Perm::ViewUsers->value,
                Perm::CreateUsers->value,
                Perm::EditUsers->value,
                Perm::DeleteUsers->value,
                Perm::ViewSettings->value,
                Perm::EditSettings->value,
                Perm::ViewComments->value,
                Perm::ApproveComments->value,
                Perm::DeleteComments->value,
                Perm::UploadMedia->value,
                Perm::DeleteMedia->value,
                Perm::ViewReports->value,
                Perm::ExportReports->value,
            ],

            // Developer — technical access
            'developer' => [
                Perm::AccessDashboard->value,
                Perm::ViewAnalytics->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::DeletePosts->value,
                Perm::PublishPosts->value,
                Perm::ViewCategories->value,
                Perm::CreateCategories->value,
                Perm::EditCategories->value,
                Perm::ViewTags->value,
                Perm::CreateTags->value,
                Perm::ViewSettings->value,
                Perm::EditSettings->value,
                Perm::ViewReports->value,
                Perm::UploadMedia->value,
            ],

            // Editor
            'editor' => [
                Perm::AccessDashboard->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::DeletePosts->value,
                Perm::PublishPosts->value,
                Perm::ViewCategories->value,
                Perm::CreateCategories->value,
                Perm::EditCategories->value,
                Perm::ViewTags->value,
                Perm::CreateTags->value,
                Perm::ViewComments->value,
                Perm::ApproveComments->value,
                Perm::UploadMedia->value,
            ],

            // Author
            'author' => [
                Perm::AccessDashboard->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::ViewCategories->value,
                Perm::ViewTags->value,
                Perm::UploadMedia->value,
            ],

            // Moderator
            'moderator' => [
                Perm::AccessDashboard->value,
                Perm::ViewPosts->value,
                Perm::ViewComments->value,
                Perm::ApproveComments->value,
                Perm::DeleteComments->value,
            ],

            // Reader
            'reader' => [
                Perm::ViewPosts->value,
            ],
        ];

        // ── Step 3: Roles create + permissions assign ─────────
        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($perms);

            $this->command->line(
                "  ✓ {$roleName} — " . count($perms) . " permissions"
            );
        }

        // ── Step 4: Known users-க்கு roles assign ─────────────
        $userRoles = [
            'admin@inkwell.app'  => 'owner',
            'sarah@inkwell.app'  => 'editor',
            'marcus@inkwell.app' => 'author',
            'priya@inkwell.app'  => 'author',
        ];

        foreach ($userRoles as $email => $role) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->syncRoles([$role]);
                $this->command->line("  ✓ {$email} → {$role}");
            }
        }

        // Remaining users → reader
        User::whereDoesntHave('roles')
            ->get()
            ->each(fn($u) => $u->assignRole('reader'));

        $this->command->info('✅ Roles & Permissions seeded successfully!');
    }
}
