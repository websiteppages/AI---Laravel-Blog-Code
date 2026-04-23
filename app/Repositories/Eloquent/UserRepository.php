<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(protected User $model) {}

    public function all(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->withCount('posts')
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?User
    {
        return $this->model
            ->withCount(['posts', 'publishedPosts'])
            ->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }

    public function activeAuthors(): Collection
    {
        // Published posts உள்ள users மட்டும்
        return $this->model
            ->whereHas('publishedPosts')
            ->withCount('publishedPosts')
            ->orderByDesc('published_posts_count')
            ->get(['id', 'name', 'email', 'avatar', 'bio']);
    }
}
