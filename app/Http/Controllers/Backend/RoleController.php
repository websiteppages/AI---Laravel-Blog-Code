<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Permission as Perm;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    // Role list page
    public function index()
    {
        $roles = Role::withCount('users')
                     ->with('permissions')
                     ->orderBy('name')
                     ->get();

        return view('admin.roles.index', compact('roles'));
    }

    // Create form
    public function create()
    {
        // Permissions grouped by category
        $groupedPermissions = Perm::grouped();
        $allPermissions     = Permission::orderBy('name')->get();

        return view('admin.roles.create', compact(
            'groupedPermissions',
            'allPermissions'
        ));
    }

    // Store new role
    public function store(Request $request)
    {
        $request->validate([
            'name'        => [
                'required', 'string', 'max:60',
                'unique:roles,name',
                'regex:/^[a-z_]+$/', // lowercase + underscore only
            ],
            'permissions' => ['required', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" created with "
                . count($request->permissions) . " permissions.");
    }

    // Edit form
    public function edit(Role $role)
    {
        // Owner role-ஐ edit செய்ய விடக்கூடாது
        abort_if(
            $role->name === 'owner',
            403,
            'Owner role cannot be modified.'
        );

        $groupedPermissions    = Perm::grouped();
        $rolePermissionNames   = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact(
            'role',
            'groupedPermissions',
            'rolePermissionNames'
        ));
    }

    // Update role permissions
    public function update(Request $request, Role $role)
    {
        abort_if($role->name === 'owner', 403, 'Owner role cannot be modified.');

        $request->validate([
            'permissions'   => ['required', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role->syncPermissions($request->permissions);

        // Cache clear — permission changes immediate effect-க்கு
        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" updated.");
    }

    // Delete role
    public function destroy(Role $role)
    {
        // Protected roles — delete செய்யக்கூடாது
        $protected = ['owner', 'admin', 'reader'];

        abort_if(
            in_array($role->name, $protected),
            403,
            "The \"{$role->name}\" role cannot be deleted."
        );

        // Users உள்ள role delete செய்யக்கூடாது
        if ($role->users()->count() > 0) {
            return back()->with('error',
                "Cannot delete \"{$role->name}\" — "
                . $role->users()->count() . " users have this role.");
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" deleted.");
    }
}
