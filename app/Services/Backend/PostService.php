<?php

namespace App\Services\Backend;

use App\Actions\Post\CreatePost;
use App\Actions\Post\UpdatePost;
use App\DTOs\PostData;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Pagination\LengthAwarePaginator;

class PostService
{
    use UploadTrait;

    public function __construct(
        protected PostRepositoryInterface $postRepository,
        protected CreatePost              $createPost,
        protected UpdatePost              $updatePost,
    ) {}

    public function getPaginatedPosts(array $filters = []): LengthAwarePaginator
    {
        return $this->postRepository->all($filters);
    }

    public function createFromRequest(PostRequest $request, int $authorId): Post
    {
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $this->uploadFile($request->file('cover'), 'posts/covers');
        }

        $data = PostData::fromRequest($request, $coverPath);
        return $this->createPost->execute($data, $authorId);
    }

    public function updateFromRequest(PostRequest $request, Post $post): Post
    {
        $coverPath = $post->cover;
        if ($request->hasFile('cover')) {
            $coverPath = $this->replaceFile($request->file('cover'), $post->cover, 'posts/covers');
        }

        $data = PostData::fromRequest($request, $coverPath);
        return $this->updatePost->execute($post, $data);
    }

    public function delete(Post $post): bool
    {
        if ($post->cover) {
            $this->deleteFile($post->cover);
        }
        return $this->postRepository->delete($post);
    }
}
