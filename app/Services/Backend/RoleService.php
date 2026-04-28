<?php

namespace App\Services\Backend;

use App\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

class RoleService
{
    // Roles that cannot be deleted
    private const PROTECTED_ROLES = ['owner', 'admin', 'reader'];

    // Roles that cannot be edited
    private const IMMUTABLE_ROLES = ['owner'];

    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->roleRepository->all();
    }

    public function getPaginated(): LengthAwarePaginator
    {
        return $this->roleRepository->paginate(20);
    }

    public function findById(int $id): ?Role
    {
        return $this->roleRepository->findById($id);
    }

    public function getPermissionsGrouped(): array
    {
        return $this->roleRepository->getPermissionsGrouped();
    }

    public function getRolePermissions(Role $role): array
    {
        return $role->permissions->pluck('name')->toArray();
    }

    public function create(array $data): Role
    {
        $role = $this->roleRepository->create($data);
        $role = $this->roleRepository->syncPermissions(
            $role,
            $data['permissions'] ?? []
        );
        return $role;
    }

    public function update(Role $role, array $permissions): Role
    {
        if ($this->isImmutable($role)) {
            throw new \RuntimeException(
                "Role \"{$role->name}\" cannot be modified."
            );
        }

        return $this->roleRepository->syncPermissions($role, $permissions);
    }

    public function delete(Role $role): bool
    {
        if ($this->isProtected($role)) {
            throw new \RuntimeException(
                "Role \"{$role->name}\" is protected and cannot be deleted."
            );
        }

        if ($role->users()->count() > 0) {
            throw new \RuntimeException(
                "Cannot delete \"{$role->name}\" — {$role->users()->count()} users have this role."
            );
        }

        return $this->roleRepository->delete($role);
    }

    public function isProtected(Role $role): bool
    {
        return in_array($role->name, self::PROTECTED_ROLES);
    }

    public function isImmutable(Role $role): bool
    {
        return in_array($role->name, self::IMMUTABLE_ROLES);
    }
}
