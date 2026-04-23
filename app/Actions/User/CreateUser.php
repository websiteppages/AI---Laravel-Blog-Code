<?php

namespace App\Actions\User;

use App\DTOs\UserData;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class CreateUser
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function execute(UserData $data): User
    {
        return $this->userRepository->create($data->toArray());
    }
}
