<?php

namespace App\Services\Frontend;

use App\Models\Post;
use App\Repositories\Contracts\PostReportRepositoryInterface;
use Illuminate\Http\Request;

class PostReportService
{
    public function __construct(
        protected PostReportRepositoryInterface $reportRepository
    ) {}

    public function hasUserReported(int $postId, ?int $userId): bool
    {
        if (!$userId) return false;
        return $this->reportRepository->existsForUser($postId, $userId);
    }

    public function submit(Post $post, Request $request): void
    {
        $this->reportRepository->create([
            'post_id'        => $post->id,
            'user_id'        => auth()->id(),
            'reason'         => $request->input('reason'),
            'description'    => $request->input('description'),
            'status'         => 'pending',
            'reporter_email' => auth()->check()
                ? auth()->user()->email
                : $request->input('reporter_email'),
            'reporter_ip'    => $request->ip(),
        ]);
    }
}
