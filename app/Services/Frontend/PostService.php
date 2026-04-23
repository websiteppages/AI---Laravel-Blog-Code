<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;

class PostService
{
    public function __construct(
        protected PostRepositoryInterface $postRepository,
    ) {}

    public function getPublishedPosts(int $perPage = 12)
    {
        return $this->postRepository->published($perPage);
    }

    public function getPostBySlug(string $slug): Post
    {
        $post = $this->postRepository->findBySlug($slug);
        $this->postRepository->incrementViews($post);
        return $post;
    }

    public function getRelatedPosts(Post $post, int $limit = 3)
    {
        return $this->postRepository->related($post, $limit);
    }
}
