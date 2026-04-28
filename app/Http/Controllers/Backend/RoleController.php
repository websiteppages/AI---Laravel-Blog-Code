<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\Admin\RoleService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    public function index()
    {
        return view('admin.roles.index', [
            'roles' => $this->roleService->getAll(),
        ]);
    }

    public function create()
    {
        return view('admin.roles.create', [
            'groupedPermissions' => $this->roleService->getPermissionsGrouped(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:60',
                'unique:roles,name',
                'regex:/^[a-z_]+$/',
            ],
            'permissions'   => ['required', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = $this->roleService->create([
            'name'        => $request->input('name'),
            'permissions' => $request->input('permissions', []),
        ]);

        return redirect()
            ->route('admin.roles.index')
            ->with('success',
                "Role \"{$role->name}\" created with "
                . count($request->permissions) . " permissions."
            );
    }

    public function edit(Role $role)
    {
        abort_if(
            $this->roleService->isImmutable($role),
            403,
            "Role \"{$role->name}\" cannot be modified."
        );

        return view('admin.roles.edit', [
            'role'               => $role,
            'groupedPermissions' => $this->roleService->getPermissionsGrouped(),
            'rolePermissionNames'=> $this->roleService->getRolePermissions($role),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'permissions'   => ['required', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        try {
            $this->roleService->update(
                $role,
                $request->input('permissions', [])
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" permissions updated.");
    }

    public function destroy(Role $role)
    {
        try {
            $this->roleService->delete($role);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" deleted.");
    }
}
