<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Admin\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index(Request $request)
    {
        return view('admin.users.index', [
            'users' => $this->userService->getPaginated(
                $request->only(['search', 'role'])
            ),
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(UserRequest $request)
    {
        $user = $this->userService->createFromRequest($request);

        if ($request->filled('role')) {
            $user->syncRoles([$request->input('role')]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" created.");
    }

    public function show(User $user)
    {
        $user->loadCount(['posts', 'publishedPosts']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $this->userService->updateFromRequest($request, $user);

        if ($request->filled('role')
            && auth()->user()->hasPermissionTo('assign roles')
            && !$user->hasRole('owner')) {
            $user->syncRoles([$request->input('role')]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" updated.");
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account.');
        }

        $this->userService->delete($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted.');
    }
}
