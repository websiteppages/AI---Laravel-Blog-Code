<?php

namespace App\Actions\Post;

use App\DTOs\PostData;
use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;

class UpdatePost
{
    use UploadTrait;

    public function __construct(
        protected PostRepositoryInterface $postRepository
    ) {}

    public function execute(Post $post, PostData $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            // Old cover replace ஆனால் delete
            if (
                $data->coverImagePath &&
                $post->cover_image &&
                $post->cover_image !== $data->coverImagePath
            ) {
                $this->deleteFile($post->cover_image);
            }

            $updated = $this->postRepository->update(
                $post,
                $data->toArray()
            );

            $this->postRepository->syncTags($updated, $data->tagIds);

            return $updated->load(['author', 'category', 'tags']);
        });
    }
}
