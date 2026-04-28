<?php

namespace App\Services\Backend;

use App\Actions\Post\CreatePost;
use App\Actions\Post\UpdatePost;
use App\Enums\PostStatus;
use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PostService
{
    use UploadTrait;

    public function __construct(
        protected PostRepositoryInterface $postRepository,
        protected CreatePost             $createPost,
        protected UpdatePost             $updatePost,
    ) {}

    public function getPaginatedPosts(array $filters = []): LengthAwarePaginator
    {
        return $this->postRepository->paginate($filters, 15);
    }

    public function createFromRequest(Request $request, int $userId): Post
    {
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $this->uploadFile(
                $request->file('cover'),
                'posts/covers'
            );
        }

        $status = $this->resolveStatus($request);

        $data = [
            'user_id'      => $userId,
            'category_id'  => $request->input('category_id'),
            'title'        => $request->input('title'),
            'slug'         => $this->resolveSlug($request->input('slug'), $request->input('title')),
            'excerpt'      => $request->input('excerpt'),
            'content'      => $request->input('content'),
            'cover_image'  => $coverPath,
            'status'       => $status,
            'is_featured'  => $request->boolean('is_featured'),
            'published_at' => $this->resolvePublishedAt($status, $request),
            'reading_time' => $this->calculateReadingTime($request->input('content', '')),
        ];

        $tagIds = array_filter((array) $request->input('tag_ids', []));

        return $this->createPost->execute($data, $tagIds);
    }

    public function updateFromRequest(Request $request, Post $post): Post
    {
        $coverPath = $post->cover_image;

        if ($request->hasFile('cover')) {
            $coverPath = $this->replaceFile(
                $request->file('cover'),
                $post->cover_image,
                'posts/covers'
            );
        }

        $status = $this->resolveStatus($request, $post->status->value);

        $data = [
            'category_id'  => $request->input('category_id'),
            'title'        => $request->input('title'),
            'slug'         => $this->resolveSlug(
                $request->input('slug'),
                $request->input('title'),
                $post->id
            ),
            'excerpt'      => $request->input('excerpt'),
            'content'      => $request->input('content'),
            'cover_image'  => $coverPath,
            'status'       => $status,
            'is_featured'  => $request->boolean('is_featured'),
            'published_at' => $this->resolvePublishedAt($status, $request, $post->published_at),
            'reading_time' => $this->calculateReadingTime($request->input('content', '')),
        ];

        $tagIds = array_filter((array) $request->input('tag_ids', []));

        return $this->updatePost->execute($post, $data, $tagIds);
    }

    public function delete(Post $post): bool
    {
        if ($post->cover_image) {
            $this->deleteFile($post->cover_image);
        }
        return $this->postRepository->delete($post);
    }

    // ── Private helpers ────────────────────────────────────

    private function resolveStatus(
        Request $request,
        string  $currentStatus = 'draft'
    ): string {
        $action = $request->input('action', '');

        if ($action === 'publish') {
            return PostStatus::Published->value;
        }

        $status = $request->input('status', $currentStatus);

        return in_array($status, PostStatus::values())
            ? $status
            : PostStatus::Draft->value;
    }

    private function resolveSlug(
        ?string $slug,
        ?string $title,
        ?int    $excludeId = null
    ): string {
        $base = $slug ? Str::slug($slug) : Str::slug($title ?? '');
        $base = $base ?: Str::random(8);

        // Ensure uniqueness
        $unique = $base;
        $count  = 1;

        while (
            \App\Models\Post::where('slug', $unique)
                ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $unique = "{$base}-{$count}";
            $count++;
        }

        return $unique;
    }

    private function resolvePublishedAt(
        string   $status,
        Request  $request,
        mixed    $existingDate = null
    ): mixed {
        if ($status === PostStatus::Published->value) {
            return $existingDate ?? now();
        }

        if ($status === PostStatus::Scheduled->value
            && $request->filled('published_at')) {
            return \Carbon\Carbon::parse($request->input('published_at'));
        }

        return $existingDate;
    }

    private function calculateReadingTime(string $content): int
    {
        $words = str_word_count(strip_tags($content));
        return max(1, (int) ceil($words / 200));
    }
}
