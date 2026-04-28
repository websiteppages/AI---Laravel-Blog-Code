<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Frontend\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct(
        protected ProfileService $profileService
    ) {}

    public function show(User $user)
    {
        $user->loadCount(['posts', 'publishedPosts']);
        $posts = $this->profileService->getPublishedPosts($user, 9);

        return view('profile.index', compact('user', 'posts'));
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email',
                                   Rule::unique('users')->ignore($user->id)],
            'bio'              => ['nullable', 'string', 'max:1000'],
            'avatar'           => ['nullable', 'image', 'max:2048'],
            'current_password' => ['nullable', 'string'],
            'password'         => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if ($request->filled('password') &&
            !$this->profileService->verifyCurrentPassword(
                $user, $request->input('current_password')
            )) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $this->profileService->updateProfile($request, $user);

        return back()->with('success', 'Profile updated successfully!');
    }
}
