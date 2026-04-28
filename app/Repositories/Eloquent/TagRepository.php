<?php

namespace App\Repositories\Eloquent;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TagRepository implements TagRepositoryInterface
{
    public function all(): Collection
    {
        return Tag::orderBy('name')->get();
    }

    public function paginate(int $perPage = 30): LengthAwarePaginator
    {
        return Tag::withCount('posts')
                  ->orderByDesc('posts_count')
                  ->paginate($perPage);
    }

    public function findById(int $id): ?Tag
    {
        return Tag::find($id);
    }

    public function findBySlug(string $slug): ?Tag
    {
        return Tag::where('slug', $slug)->first();
    }

    public function create(array $data): Tag
    {
        return Tag::create($data);
    }

    public function delete(Tag $tag): bool
    {
        return (bool) $tag->delete();
    }

    public function popular(int $limit = 15): Collection
    {
        return Tag::withCount('posts')
                  ->having('posts_count', '>', 0)
                  ->orderByDesc('posts_count')
                  ->limit($limit)
                  ->get();
    }

    public function withPostCounts(): Collection
    {
        return Tag::withCount('posts')
                  ->orderByDesc('posts_count')
                  ->get();
    }
}
