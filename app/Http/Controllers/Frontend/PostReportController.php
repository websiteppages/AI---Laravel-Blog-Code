<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ReportReason;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Frontend\PostReportService;
use Illuminate\Http\Request;

class PostReportController extends Controller
{
    public function __construct(
        protected PostReportService $reportService
    ) {}

    public function show(Post $post)
    {
        if (auth()->check() &&
            $this->reportService->hasUserReported($post->id, auth()->id())) {
            return response()->json([
                'already_reported' => true,
                'message'          => 'You have already reported this post.',
            ]);
        }

        return response()->json([
            'reasons' => collect(ReportReason::cases())->map(fn($r) => [
                'value' => $r->value,
                'label' => $r->label(),
                'icon'  => $r->icon(),
            ]),
        ]);
    }

    public function store(Request $request, Post $post)
    {
        $request->validate([
            'reason'         => ['required', 'in:' . implode(',',
                array_column(ReportReason::cases(), 'value'))],
            'description'    => ['nullable', 'string', 'max:500'],
            'reporter_email' => ['nullable', 'email', 'max:100'],
        ]);

        if (auth()->check() &&
            $this->reportService->hasUserReported($post->id, auth()->id())) {
            return response()->json([
                'error' => 'You have already reported this post.',
            ], 422);
        }

        $this->reportService->submit($post, $request);

        return response()->json([
            'success' => true,
            'message' => 'Report submitted. Thank you for helping keep our community safe.',
        ]);
    }
}
