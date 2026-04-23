@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('topbar-actions')
    <a href="{{ route('admin.posts.create') }}"
       class="btn-primary text-sm py-2 px-4">
        + New Post
    </a>
@endsection

@push('head')
<style>
    /* ── Stat card gradient borders ─────────────────────── */
    .stat-card {
        position: relative;
        background: #fff;
        border: 1px solid rgba(13,13,13,0.08);
        border-radius: 16px;
        padding: 1.5rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 32px rgba(13,13,13,0.08);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 16px 16px 0 0;
    }
    .stat-card.amber::before { background: var(--color-amber); }
    .stat-card.blue::before  { background: #3b82f6; }
    .stat-card.green::before { background: #22c55e; }
    .stat-card.purple::before{ background: #a855f7; }

    /* ── Chart bars ─────────────────────────────────────── */
    .chart-bar-wrap {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 120px;
    }
    .chart-bar {
        flex: 1;
        border-radius: 4px 4px 0 0;
        background: var(--color-cream-mid);
        transition: background 0.2s, transform 0.1s;
        cursor: pointer;
        min-width: 0;
        position: relative;
    }
    .chart-bar:hover {
        background: var(--color-amber);
        transform: scaleY(1.05);
        transform-origin: bottom;
    }
    .chart-bar.highlight {
        background: var(--color-amber);
    }
    .chart-bar .tooltip {
        display: none;
        position: absolute;
        bottom: calc(100% + 6px);
        left: 50%;
        transform: translateX(-50%);
        background: var(--color-ink);
        color: var(--color-cream);
        font-size: 10px;
        font-weight: 600;
        padding: 3px 6px;
        border-radius: 4px;
        white-space: nowrap;
        z-index: 10;
    }
    .chart-bar:hover .tooltip { display: block; }

    /* ── Progress bars ──────────────────────────────────── */
    .progress-bar {
        height: 4px;
        background: var(--color-cream-mid);
        border-radius: 99px;
        overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        background: var(--color-amber);
        border-radius: 99px;
        transition: width 0.8s ease;
    }

    /* ── Activity dot ───────────────────────────────────── */
    .activity-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 6px;
    }

    /* ── Status badge ───────────────────────────────────── */
    .dash-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 99px;
        font-size: 10px;
        font-weight: 600;
    }

    /* ── Fade in animation ──────────────────────────────── */
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .dash-animate {
        animation: fadeSlideUp 0.4s ease both;
    }
    .dash-animate:nth-child(1) { animation-delay: 0.05s; }
    .dash-animate:nth-child(2) { animation-delay: 0.10s; }
    .dash-animate:nth-child(3) { animation-delay: 0.15s; }
    .dash-animate:nth-child(4) { animation-delay: 0.20s; }
</style>
@endpush

@section('content')
{{-- ════════════════════════════════════════════════════
     ROW 1 — STAT CARDS
     Variable: $stats (array from DashboardService)
     ════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    {{-- Total Views --}}
    <div class="stat-card amber dash-animate">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400
                           tracking-wider uppercase mb-1">
                    Total Views
                </p>
                <p class="font-display text-3xl font-bold
                           text-ink tracking-tight">
                    {{ format_number($stats['total_views']) }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-pale flex
                         items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none"
                     stroke="var(--color-amber)" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-green-600">
                {{ $stats['views_growth'] }}
            </span>
            <span class="text-xs text-gray-400">vs last month</span>
        </div>
    </div>

    {{-- Published Posts --}}
    <div class="stat-card blue dash-animate">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400
                           tracking-wider uppercase mb-1">
                    Published Posts
                </p>
                <p class="font-display text-3xl font-bold
                           text-ink tracking-tight">
                    {{ $stats['published'] }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex
                         items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none"
                     stroke="#3b82f6" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-green-600">
                +{{ $stats['published_week'] }} this week
            </span>
            <span class="text-xs text-gray-400">
                · {{ $stats['draft_count'] }} drafts
            </span>
        </div>
    </div>

    {{-- Total Users --}}
    <div class="stat-card green dash-animate">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400
                           tracking-wider uppercase mb-1">
                    Total Users
                </p>
                <p class="font-display text-3xl font-bold
                           text-ink tracking-tight">
                    {{ format_number($stats['total_users']) }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-green-50 flex
                         items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none"
                     stroke="#22c55e" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-green-600">
                +{{ $stats['new_users_month'] }}
            </span>
            <span class="text-xs text-gray-400">new this month</span>
        </div>
    </div>

    {{-- Total Likes --}}
    <div class="stat-card purple dash-animate">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400
                           tracking-wider uppercase mb-1">
                    Total Likes
                </p>
                <p class="font-display text-3xl font-bold
                           text-ink tracking-tight">
                    {{ format_number($stats['total_likes']) }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-purple-50 flex
                         items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none"
                     stroke="#a855f7" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67
                             l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78
                             l1.06 1.06L12 21.23l7.78-7.78
                             1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-orange-500">
                {{ $stats['pending_comments'] }} pending
            </span>
            <span class="text-xs text-gray-400">comments</span>
        </div>
    </div>
</div>


{{-- ════════════════════════════════════════════════════
     ROW 2 — QUICK STATUS STRIP
     Variable: $stats, $quickStats
     ════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-6">

    @php
    $quickItems = [
        [
            'label' => 'Total Posts',
            'value' => $quickStats['total_posts'],
            'icon'  => '📄',
            'bg'    => 'bg-cream-mid',
        ],
        [
            'label' => 'Featured',
            'value' => $quickStats['featured_posts'],
            'icon'  => '⭑',
            'bg'    => 'bg-amber-pale',
        ],
        [
            'label' => 'Drafts',
            'value' => $stats['draft_count'],
            'icon'  => '✏️',
            'bg'    => 'bg-gray-50',
        ],
        [
            'label' => 'Scheduled',
            'value' => $stats['scheduled_count'],
            'icon'  => '🗓',
            'bg'    => 'bg-blue-50',
        ],
        [
            'label' => 'Tags',
            'value' => $quickStats['total_tags'],
            'icon'  => '🏷',
            'bg'    => 'bg-purple-50',
        ],
        [
            'label' => 'Avg Read',
            'value' => $quickStats['avg_reading_time'] . 'm',
            'icon'  => '⏱',
            'bg'    => 'bg-green-50',
        ],
    ];
    @endphp

    @foreach($quickItems as $item)
    <div class="{{ $item['bg'] }} border border-black/8
                 rounded-xl p-3 text-center">
        <div class="text-xl mb-1">{{ $item['icon'] }}</div>
        <div class="font-display text-lg font-bold text-ink">
            {{ is_numeric($item['value'])
                ? format_number((int)$item['value'])
                : $item['value'] }}
        </div>
        <div class="text-[11px] text-gray-400 font-medium mt-0.5">
            {{ $item['label'] }}
        </div>
    </div>
    @endforeach
</div>


{{-- ════════════════════════════════════════════════════
     ROW 3 — CHART + RECENT ACTIVITY
     Variable: $chartData, $recentPosts, $recentComments
     ════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-[1fr_360px] gap-5 mb-5">

    {{-- ── Views Chart ─────────────────────────────────── --}}
    <div class="bg-white border border-black/8 rounded-2xl p-6">

        {{-- Chart header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-sm font-bold text-ink">
                    Views — Last 30 Days
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Daily view count across all posts
                </p>
            </div>
            <div class="flex gap-1">
                @foreach(['7D','30D','90D'] as $i => $range)
                <button
                    onclick="switchRange(this, {{ $i }})"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium
                           border transition-colors
                           {{ $i === 1
                               ? 'bg-ink text-cream border-ink'
                               : 'border-black/12 text-gray-400 hover:border-ink hover:text-ink' }}">
                    {{ $range }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Bar chart --}}
        <div class="chart-bar-wrap" id="chart-container">
            @php
                $maxViews = max(array_column($chartData, 'views')) ?: 1;
                // Show last 30 days
                $displayData = array_slice($chartData, -30);
            @endphp

            @foreach($displayData as $i => $day)
            <div
                class="chart-bar {{ $i === count($displayData) - 1 ? 'highlight' : '' }}"
                style="height: {{ max(4, round(($day['views'] / $maxViews) * 100)) }}%"
            >
                <div class="tooltip">
                    {{ $day['label'] }}: {{ format_number($day['views']) }}
                </div>
            </div>
            @endforeach
        </div>

        {{-- X-axis labels — show every 5th day --}}
        <div class="flex mt-2" id="chart-labels">
            @foreach($displayData as $i => $day)
            <div class="flex-1 text-center text-[9px] text-gray-400">
                {{ $i % 5 === 0 ? $day['day'] : '' }}
            </div>
            @endforeach
        </div>

        {{-- Chart summary --}}
        <div class="grid grid-cols-3 gap-4 mt-5 pt-5 border-t border-black/8">
            @php
                $totalChartViews = array_sum(array_column($displayData, 'views'));
                $avgDaily        = count($displayData) > 0
                    ? round($totalChartViews / count($displayData))
                    : 0;
                $peakDay = collect($displayData)->sortByDesc('views')->first();
            @endphp

            <div>
                <p class="text-[11px] text-gray-400 mb-1">Total (30d)</p>
                <p class="font-display text-lg font-bold text-ink">
                    {{ format_number($totalChartViews) }}
                </p>
            </div>
            <div>
                <p class="text-[11px] text-gray-400 mb-1">Daily Average</p>
                <p class="font-display text-lg font-bold text-ink">
                    {{ format_number($avgDaily) }}
                </p>
            </div>
            <div>
                <p class="text-[11px] text-gray-400 mb-1">Peak Day</p>
                <p class="font-display text-lg font-bold text-ink">
                    {{ $peakDay ? $peakDay['label'] : '—' }}
                </p>
            </div>
        </div>
    </div>

    {{-- ── Recent Activity ─────────────────────────────── --}}
    <div class="bg-white border border-black/8 rounded-2xl p-5 flex flex-col">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-ink">Recent Activity</h2>
            <button
                class="text-xs text-amber font-medium hover:underline">
                View all
            </button>
        </div>

        <div class="flex-1 space-y-0 overflow-y-auto max-h-[360px]
                     scrollbar-none">

            {{-- Recent Posts --}}
            @foreach($recentPosts as $post)
            <div class="flex gap-3 py-3 border-b border-black/[0.05]
                         last:border-0 items-start">

                {{-- Dot --}}
                <div class="activity-dot mt-1.5
                    {{ match($post->status->value ?? 'draft') {
                        'published' => 'bg-green-500',
                        'draft'     => 'bg-gray-300',
                        'scheduled' => 'bg-blue-400',
                        default     => 'bg-gray-300',
                    } }}">
                </div>

                <div class="flex-1 min-w-0">
                    {{-- Post title --}}
                    <a href="{{ route('admin.posts.edit', $post->id) }}"
                       class="text-sm font-medium text-ink hover:text-amber
                               transition-colors line-clamp-1">
                        {{ $post->title }}
                    </a>

                    <div class="flex items-center gap-2 mt-0.5">
                        {{-- Status --}}
                        <span class="dash-status
                            {{ match($post->status->value ?? 'draft') {
                                'published' => 'bg-green-50 text-green-700',
                                'draft'     => 'bg-gray-100 text-gray-500',
                                'scheduled' => 'bg-blue-50 text-blue-600',
                                default     => 'bg-gray-100 text-gray-500',
                            } }}">
                            {{ ucfirst($post->status->value ?? 'draft') }}
                        </span>
                        <span class="text-[11px] text-gray-400">
                            {{ time_ago($post->created_at) }}
                        </span>
                    </div>
                </div>

                {{-- Views --}}
                <div class="text-right flex-shrink-0">
                    <div class="text-xs font-semibold text-ink">
                        {{ format_number($post->views_count) }}
                    </div>
                    <div class="text-[10px] text-gray-400">views</div>
                </div>
            </div>
            @endforeach

            {{-- Divider --}}
            {{-- @if($recentComments->isNotEmpty())
            <div class="py-2">
                <p class="text-[10px] font-semibold text-gray-300
                            uppercase tracking-wider">
                    Recent Comments
                </p>
            </div>

            Recent Comments
            @foreach($recentComments->take(3) as $comment)
            <div class="flex gap-3 py-3 border-b border-black/[0.05]
                         last:border-0 items-start">

                <div class="activity-dot mt-1.5
                    {{ $comment->is_approved ? 'bg-amber' : 'bg-red-400' }}">
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-sm text-ink line-clamp-1">
                        <span class="font-medium">
                            {{ $comment->user?->name ?? 'Guest' }}
                        </span>
                        commented on
                        <span class="text-amber">
                            {{ $comment->post?->title }}
                        </span>
                    </p>
                    <div class="flex items-center gap-2 mt-0.5">
                        @if(!$comment->is_approved)
                        <span class="dash-status bg-red-50 text-red-600">
                            Pending
                        </span>
                        @else
                        <span class="dash-status bg-green-50 text-green-700">
                            Approved
                        </span>
                        @endif
                        <span class="text-[11px] text-gray-400">
                            {{ time_ago($comment->created_at) }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
            @endif --}}

        </div>
    </div>
</div>


{{-- ════════════════════════════════════════════════════
     ROW 4 — TOP POSTS + CATEGORY STATS
     Variable: $topPosts, $categoryStats
     ════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5 mb-5">

    {{-- ── Top Posts Table ──────────────────────────────── --}}
    <div class="bg-white border border-black/8 rounded-2xl overflow-hidden">

        <div class="px-6 py-4 border-b border-black/8 flex items-center
                     justify-between">
            <h2 class="text-sm font-bold text-ink">Top Performing Posts</h2>
            <a href="{{ route('admin.posts.index') }}"
               class="text-xs text-amber font-medium hover:underline">
                View all →
            </a>
        </div>

        <div class="divide-y divide-black/[0.05]">
            @forelse($topPosts as $rank => $post)
            <div class="flex items-center gap-4 px-6 py-4
                         hover:bg-[#fafaf8] transition-colors">

                {{-- Rank --}}
                <div class="font-display text-2xl font-bold
                             text-cream-deep w-8 text-center flex-shrink-0">
                    {{ str_pad($rank + 1, 2, '0', STR_PAD_LEFT) }}
                </div>

                {{-- Post info --}}
                <div class="flex-1 min-w-0">
                    <a href="{{ route('posts.show', $post->slug) }}"
                       target="_blank"
                       class="text-sm font-semibold text-ink hover:text-amber
                               transition-colors line-clamp-1">
                        {{ $post->title }}
                    </a>
                    <div class="flex items-center gap-2 mt-1">

                        {{-- Category --}}
                        @if($post->category)
                        <span class="text-[10px] font-semibold px-2 py-0.5
                                      rounded-full text-white"
                              style="background: {{ $post->category->color ?? '#c9883a' }}">
                            {{ $post->category->name }}
                        </span>
                        @endif

                        {{-- Author --}}
                        <span class="text-[11px] text-gray-400">
                            {{ $post->user?->name }}
                        </span>

                        {{-- Date --}}
                        <span class="text-[11px] text-gray-400">
                            · {{ time_ago($post->published_at) }}
                        </span>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="flex items-center gap-5 flex-shrink-0">

                    {{-- Views --}}
                    <div class="text-center">
                        <div class="text-sm font-bold text-ink">
                            {{ format_number($post->views_count) }}
                        </div>
                        <div class="text-[10px] text-gray-400">views</div>
                    </div>

                    {{-- Likes --}}
                    <div class="text-center">
                        <div class="text-sm font-bold text-ink">
                            {{ format_number($post->likes_count) }}
                        </div>
                        <div class="text-[10px] text-gray-400">likes</div>
                    </div>

                    {{-- Read time --}}
                    <div class="text-center hidden md:block">
                        <div class="text-sm font-bold text-ink">
                            {{ $post->reading_time }}m
                        </div>
                        <div class="text-[10px] text-gray-400">read</div>
                    </div>

                    {{-- Edit button --}}
                    <a href="{{ route('admin.posts.edit', $post->id) }}"
                       class="w-8 h-8 rounded-lg border border-black/10
                               flex items-center justify-center
                               text-gray-400 hover:border-ink hover:text-ink
                               transition-colors flex-shrink-0">
                        <svg width="13" height="13" fill="none"
                             stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2
                                     h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15
                                     l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </a>
                </div>
            </div>

            @empty
            <div class="px-6 py-12 text-center text-gray-400 text-sm">
                No published posts yet.
            </div>
            @endforelse
        </div>
    </div>

    {{-- ── Category Stats ───────────────────────────────── --}}
    <div class="bg-white border border-black/8 rounded-2xl p-5">

        <div class="flex items-center justify-between mb-5">
            <h2 class="text-sm font-bold text-ink">Posts by Category</h2>
            <a href="{{ route('admin.posts.index') }}"
               class="text-xs text-amber font-medium hover:underline">
                Filter →
            </a>
        </div>

        @php
            $maxCatCount = $categoryStats->max('posts_count') ?: 1;
        @endphp

        <div class="space-y-4">
            @forelse($categoryStats as $cat)
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <div class="flex items-center gap-2">
                        {{-- Color dot --}}
                        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                              style="background: {{ $cat->color ?? '#c9883a' }}">
                        </span>
                        <span class="text-sm font-medium text-ink">
                            {{ $cat->name }}
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold text-ink">
                            {{ $cat->published_count }}
                        </span>
                        <span class="text-xs text-gray-400">
                            / {{ $cat->posts_count }}
                        </span>
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="progress-bar">
                    <div class="progress-fill"
                         style="width: {{ round(($cat->posts_count / $maxCatCount) * 100) }}%;
                                background: {{ $cat->color ?? 'var(--color-amber)' }}">
                    </div>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">
                No categories found.
            </p>
            @endforelse
        </div>

        {{-- Category total --}}
        <div class="mt-5 pt-4 border-t border-black/8 flex justify-between">
            <span class="text-xs text-gray-400">Total categories</span>
            <span class="text-xs font-bold text-ink">
                {{ $categoryStats->count() }} active
            </span>
        </div>
    </div>
</div>


{{-- ════════════════════════════════════════════════════
     ROW 5 — QUICK ACTIONS
     ════════════════════════════════════════════════════ --}}
<div class="bg-white border border-black/8 rounded-2xl p-6">

    <h2 class="text-sm font-bold text-ink mb-4">Quick Actions</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        @php
        $actions = [
            [
                'label' => 'New Post',
                'desc'  => 'Create & publish',
                'icon'  => '✍️',
                'url'   => route('admin.posts.create'),
                'color' => 'bg-amber-pale border-amber/30 hover:bg-amber/20',
            ],
            [
                'label' => 'Manage Posts',
                'desc'  => 'Edit & review',
                'icon'  => '📋',
                'url'   => route('admin.posts.index'),
                'color' => 'bg-blue-50 border-blue-200 hover:bg-blue-100',
            ],
            [
                'label' => 'Categories',
                'desc'  => 'Organise topics',
                'icon'  => '🗂',
                'url'   => route('admin.categories.index'),
                'color' => 'bg-green-50 border-green-200 hover:bg-green-100',
            ],
            [
                'label' => 'View Site',
                'desc'  => 'Public homepage',
                'icon'  => '🌐',
                'url'   => route('home'),
                'color' => 'bg-purple-50 border-purple-200 hover:bg-purple-100',
            ],
        ];
        @endphp

        @foreach($actions as $action)
        <a href="{{ $action['url'] }}"
           class="flex items-center gap-3 p-4 rounded-xl border
                   transition-all {{ $action['color'] }}">
            <div class="text-2xl flex-shrink-0">
                {{ $action['icon'] }}
            </div>
            <div>
                <div class="text-sm font-semibold text-ink">
                    {{ $action['label'] }}
                </div>
                <div class="text-[11px] text-gray-400 mt-0.5">
                    {{ $action['desc'] }}
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>

@endsection


{{-- ── Scripts ──────────────────────────────────────────── --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── Chart range switcher ────────────────────────────────
    const allChartData = @json($chartData);

    window.switchRange = function(btn, rangeIndex) {

        // Active button style
        btn.closest('div').querySelectorAll('button').forEach(b => {
            b.className = b.className
                .replace('bg-ink text-cream border-ink', '')
                .trim();
            b.classList.add(
                'border-black/12', 'text-gray-400',
                'hover:border-ink', 'hover:text-ink'
            );
        });
        btn.classList.remove(
            'border-black/12','text-gray-400',
            'hover:border-ink','hover:text-ink'
        );
        btn.classList.add('bg-ink','text-cream','border-ink');

        // Range: 7D, 30D, 90D
        const ranges = [7, 30, 90];
        const days   = ranges[rangeIndex];

        // Slice data
        const data   = allChartData.slice(-days);
        const max    = Math.max(...data.map(d => d.views)) || 1;

        // Rebuild chart bars
        const container = document.getElementById('chart-container');
        const labels    = document.getElementById('chart-labels');

        container.innerHTML = data.map((day, i) => {
            const height  = Math.max(4, Math.round((day.views / max) * 100));
            const isLast  = i === data.length - 1;
            return `
                <div class="chart-bar ${isLast ? 'highlight' : ''}"
                     style="height: ${height}%">
                    <div class="tooltip">
                        ${day.label}: ${formatNumber(day.views)}
                    </div>
                </div>
            `;
        }).join('');

        // Rebuild labels
        const step = Math.max(1, Math.floor(days / 7));
        labels.innerHTML = data.map((day, i) => `
            <div class="flex-1 text-center text-[9px] text-gray-400">
                ${i % step === 0 ? day.day : ''}
            </div>
        `).join('');
    };

    // ── Number formatter (JS version) ──────────────────────
    function formatNumber(n) {
        if (n >= 1_000_000) return (n / 1_000_000).toFixed(1) + 'M';
        if (n >= 1_000)     return (n / 1_000).toFixed(1) + 'k';
        return String(n);
    }

    // ── Progress bars animate on scroll ────────────────────
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.progress-fill')
                    .forEach(bar => {
                        const width = bar.style.width;
                        bar.style.width = '0%';
                        setTimeout(() => bar.style.width = width, 100);
                    });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.progress-bar').forEach(bar => {
        bar.closest('div')?.querySelectorAll
            ? observer.observe(bar.closest('.space-y-4') || bar)
            : null;
    });

    // ── Auto refresh stats every 5 minutes ─────────────────
    setInterval(() => {
        // Soft refresh — reload page silently
        // Production-ல் AJAX stats fetch ஆக மாற்றலாம்
        const url = new URL(window.location);
        url.searchParams.set('_t', Date.now());
        // window.location.href = url; // Uncomment for auto-refresh
    }, 5 * 60 * 1000);
});
</script>
@endpush
