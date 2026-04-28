<?php

namespace Database\Seeders;

use App\Enums\Permission as Perm;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Create all permissions from Enum ──────────────────
        foreach (Perm::values() as $permission) {
            Permission::firstOrCreate([
                'name'       => $permission,
                'guard_name' => 'web',
            ]);
        }

        $this->command->info('✓ ' . count(Perm::values()) . ' permissions created');

        // ── Role → Permission mapping ──────────────────────────
        $map = [

            UserRole::Owner->value => Perm::values(), // All permissions

            UserRole::Admin->value => [
                Perm::AccessDashboard->value,
                Perm::ViewAnalytics->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::EditAnyPost->value,
                Perm::DeletePosts->value,
                Perm::DeleteAnyPost->value,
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

            UserRole::Developer->value => [
                Perm::AccessDashboard->value,
                Perm::ViewAnalytics->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::EditAnyPost->value,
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

            UserRole::Editor->value => [
                Perm::AccessDashboard->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,
                Perm::EditAnyPost->value,   // Can edit others' posts
                Perm::DeletePosts->value,
                Perm::PublishPosts->value,
                Perm::FeaturePosts->value,
                Perm::ViewCategories->value,
                Perm::CreateCategories->value,
                Perm::EditCategories->value,
                Perm::ViewTags->value,
                Perm::CreateTags->value,
                Perm::ViewComments->value,
                Perm::ApproveComments->value,
                Perm::UploadMedia->value,
                Perm::ViewReports->value,
            ],

            UserRole::Author->value => [
                Perm::AccessDashboard->value,
                Perm::ViewPosts->value,
                Perm::CreatePosts->value,
                Perm::EditPosts->value,     // Own posts only
                Perm::DeletePosts->value,   // Own posts only
                Perm::ViewCategories->value,
                Perm::ViewTags->value,
                Perm::UploadMedia->value,
            ],

            UserRole::Moderator->value => [
                Perm::AccessDashboard->value,
                Perm::ViewPosts->value,
                Perm::ViewComments->value,
                Perm::ApproveComments->value,
                Perm::DeleteComments->value,
            ],

            UserRole::Reader->value => [
                Perm::ViewPosts->value,
            ],
        ];

        foreach ($map as $roleName => $perms) {
            $role = Role::firstOrCreate([
                'name'       => $roleName,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($perms);
            $this->command->info("  ✓ {$roleName}: " . count($perms) . ' permissions');
        }

        // ── Assign roles to known users ────────────────────────
        $assignments = [
            'admin@inkwell.app'  => UserRole::Owner->value,
            'sarah@inkwell.app'  => UserRole::Editor->value,
            'marcus@inkwell.app' => UserRole::Author->value,
            'priya@inkwell.app'  => UserRole::Author->value,
            'raj@inkwell.app'    => UserRole::Author->value,
            'ama@inkwell.app'    => UserRole::Editor->value,
            'leo@inkwell.app'    => UserRole::Author->value,
        ];

        foreach ($assignments as $email => $role) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->syncRoles([$role]);
                $this->command->line("  → {$email} : {$role}");
            }
        }

        // Remaining → reader
        User::whereDoesntHave('roles')
            ->get()
            ->each(fn($u) => $u->assignRole(UserRole::Reader->value));

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->info('✅ Roles & permissions seeded!');
    }
}
