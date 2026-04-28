<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;

class ProfileService
{
    use UploadTrait;

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function getPublishedPosts(User $user, int $perPage = 9): LengthAwarePaginator
    {
        return Post::with(['category', 'tags'])
            ->where('user_id', $user->id)
            ->published()
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function updateProfile(Request $request, User $user): User
    {
        $data = [
            'name'  => $request->input('name'),
            'email' => $request->input('email'),
            'bio'   => $request->input('bio'),
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->replaceFile(
                $request->file('avatar'),
                $user->avatar,
                'avatars'
            );
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        return $this->userRepository->update($user, $data);
    }

    public function verifyCurrentPassword(User $user, ?string $password): bool
    {
        if (empty($password)) return true;
        return Hash::check($password, $user->password);
    }
}
