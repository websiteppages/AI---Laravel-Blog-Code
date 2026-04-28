{{--
    # Clear all permission cache
    ------------------------------
        php artisan permission:cache-reset

    # Fresh seed (recommended)
    ---------------------------
        php artisan migrate:fresh --seed

    # Or just re-seed permissions
    -------------------------------
        php artisan db:seed --class=RolesAndPermissionsSeeder

    # Verify
    ---------
        php artisan tinker
            >>> \Spatie\Permission\Models\Permission::pluck('name')
            >>> \Spatie\Permission\Models\Role::with('permissions')->get()->map(fn($r) => ['role' => $r->name, 'count' => $r->permissions->count()])




--}}
