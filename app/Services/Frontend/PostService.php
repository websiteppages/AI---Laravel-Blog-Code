<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PostService
{
    public function __construct(
        protected PostRepositoryInterface    $postRepository,
        protected SettingRepositoryInterface $settingRepository,
    ) {}

    public function getPublishedPosts(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) $this->settingRepository->get('posts_per_page', 9);
        $sort    = $this->settingRepository->get('posts_sort', 'latest');

        $filters['sort'] = $filters['sort'] ?? $sort;

        return $this->postRepository->getPublished($filters, $perPage);
    }

    public function getPostBySlug(string $slug): ?Post
    {
        return $this->postRepository->findBySlug($slug);
    }

    public function getRelatedPosts(Post $post, int $limit = 3): Collection
    {
        return $this->postRepository->getRelated($post, $limit);
    }

    public function recordView(Post $post, string $sessionKey): void
    {
        if (!session()->has($sessionKey)) {
            $this->postRepository->incrementViews($post);
            session()->put($sessionKey, true);
        }
    }
}
