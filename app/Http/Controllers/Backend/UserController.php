<?php

namespace App\Http\Controllers\Backend; // ← Backend namespace

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Backend\UserService;
use Spatie\LaravelPermission\Models\Role;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index()
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.viewAny'),
            403
        );

        $users = $this->userService->getPaginated();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.create'),
            403
        );

        // Spatie roles — dropdown-க்கு
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.create'),
            403
        );

        $user = $this->userService->createFromRequest($request);

        // Role assign — Spatie
        if ($request->filled('role')) {
            $user->assignRole($request->role);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" created.");
    }

    public function show(User $user)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.viewAny'),
            403
        );

        $user->loadCount(['posts', 'publishedPosts']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.edit'),
            403
        );

        $roles = Role::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UserRequest $request, User $user)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.edit'),
            403
        );

        $this->userService->updateFromRequest($request, $user);

        // Role sync — Spatie
        if ($request->filled('role')) {
            $user->syncRoles([$request->role]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" updated.");
    }

    public function destroy(User $user)
    {
        abort_unless(
            auth()->user()->hasPermissionTo('user.delete'),
            403
        );

        if ($user->id === auth()->id()) {
            return back()->with('error',
                'You cannot delete your own account.');
        }

        $this->userService->delete($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted.');
    }
}
