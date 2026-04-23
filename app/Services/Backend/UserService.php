<?php

namespace App\Services\Backend;

use App\Actions\User\CreateUser;
use App\DTOs\UserData;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    use UploadTrait;

    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected CreateUser              $createUser,
    ) {}

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->all($perPage);
    }

    public function createFromRequest(UserRequest $request): User
    {
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->uploadFile($request->file('avatar'), 'avatars');
        }

        $data = UserData::fromRequest($request, $avatarPath);
        return $this->createUser->execute($data);
    }

    public function updateFromRequest(UserRequest $request, User $user): User
    {
        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->replaceFile($request->file('avatar'), $user->avatar, 'avatars');
        }

        $data = UserData::fromRequest($request, $avatarPath);
        return $this->userRepository->update($user, $data->toArray());
    }

    public function delete(User $user): bool
    {
        if ($user->avatar) {
            $this->deleteFile($user->avatar);
        }
        return $this->userRepository->delete($user);
    }
}
