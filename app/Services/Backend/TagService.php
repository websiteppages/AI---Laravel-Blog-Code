<?php

namespace App\Services\Backend;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TagService
{
    public function __construct(
        protected TagRepositoryInterface $tagRepository
    ) {}

    public function getPaginated(): LengthAwarePaginator
    {
        return $this->tagRepository->paginate(30);
    }

    public function getAll()
    {
        return $this->tagRepository->all();
    }

    public function create(array $data): Tag
    {
        $data['slug'] = Str::slug($data['name']);
        return $this->tagRepository->create($data);
    }

    public function delete(Tag $tag): bool
    {
        return $this->tagRepository->delete($tag);
    }
}
