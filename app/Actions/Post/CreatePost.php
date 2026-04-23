<?php

namespace App\Actions\Post;

use App\DTOs\PostData;
use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreatePost
{
    public function __construct(
        protected PostRepositoryInterface $postRepository
    ) {}

    public function execute(PostData $data, int $authorId): Post
    {
        return DB::transaction(function () use ($data, $authorId) {
            $post = $this->postRepository->create(
                array_merge($data->toArray(), ['user_id' => $authorId])
            );

            if (!empty($data->tagIds)) {
                $this->postRepository->syncTags($post, $data->tagIds);
            }

            return $post->load(['author', 'category', 'tags']);
        });
    }
}
