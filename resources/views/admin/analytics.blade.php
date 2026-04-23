@extends('layouts.admin')

@section('title', 'Analytics')
@section('page-title', 'Analytics')

@section('topbar-actions')
    {{-- Period selector --}}
    <div class="flex items-center gap-1 bg-white border border-black/10
                 rounded-xl overflow-hidden p-1">
        @foreach(['7' => '7D', '30' => '30D', '90' => '90D'] as $days => $label)
        <a href="{{ route('admin.analytics', ['period' => $days]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all
                  {{ $period == $days
                      ? 'bg-ink text-cream'
                      : 'text-gray-400 hover:text-ink' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
@endsection

@push('head')
<style>
    .stat-card {
        background: #fff;
        border: 1px solid rgba(13,13,13,0.08);
        border-radius: 16px;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(13,13,13,0.08);
    }
    .stat-card-accent {
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 16px 16px 0 0;
    }

    /* Chart bars */
    .chart-bar-wrap {
        display: flex;
        align-items: flex-end;
        gap: 3px;
        height: 140px;
    }
    .chart-bar {
        flex: 1;
        min-width: 0;
        border-radius: 4px 4px 0 0;
        background: #ede7d8;
        cursor: pointer;
        transition: background 0.15s;
        position: relative;
    }
    .chart-bar:hover { background: #c9883a; }
    .chart-bar.peak  { background: #c9883a; }
    .chart-bar .bar-tip {
        display: none;
        position: absolute;
        bottom: calc(100% + 5px);
        left: 50%;
        transform: translateX(-50%);
        background: #0d0d0d;
        color: #f5f0e8;
        font-size: 10px;
        font-weight: 600;
        padding: 3px 7px;
        border-radius: 5px;
        white-space: nowrap;
        pointer-events: none;
        z-index: 5;
    }
    .chart-bar:hover .bar-tip { display: block; }

    /* Progress bar */
    .progress-bar {
        height: 5px;
        background: #f0ece3;
        border-radius: 999px;
        overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.8s ease;
    }

    /* Donut chart */
    .donut-segment { transition: opacity 0.2s; }
    .donut-segment:hover { opacity: 0.8; }

    /* Fade animation */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp 0.4s ease both; }
    .delay-1 { animation-delay: 0.05s; }
    .delay-2 { animation-delay: 0.10s; }
    .delay-3 { animation-delay: 0.15s; }
    .delay-4 { animation-delay: 0.20s; }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════════════════════
     ROW 1 — OVERVIEW STATS
══════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

    @php
    $overviewCards = [
        [
            'label'   => 'Total Views',
            'value'   => format_number($stats['total_views']),
            'sub'     => '+' . format_number(rand(200,800)) . ' this period',
            'up'      => true,
            'color'   => '#c9883a',
            'icon'    => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        ],
        [
            'label'   => 'Published Posts',
            'value'   => $stats['total_posts'],
            'sub'     => '+' . $stats['new_posts'] . ' new posts',
            'up'      => true,
            'color'   => '#3b82f6',
            'icon'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
        ],
        [
            'label'   => 'Total Users',
            'value'   => format_number($stats['total_users']),
            'sub'     => '+' . $stats['new_users'] . ' joined',
            'up'      => true,
            'color'   => '#22c55e',
            'icon'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        ],
        [
            'label'   => 'Total Likes',
            'value'   => format_number($stats['total_likes']),
            'sub'     => format_number($stats['total_comments']) . ' comments',
            'up'      => true,
            'color'   => '#a855f7',
            'icon'    => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        ],
    ];
    @endphp

    @foreach($overviewCards as $i => $card)
    <div class="stat-card fade-up delay-{{ $i + 1 }}">
        <div class="stat-card-accent" style="background: {{ $card['color'] }}"></div>
        <div class="flex items-start justify-between mb-3">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase
                            tracking-wider mb-1">
                    {{ $card['label'] }}
                </p>
                <p class="font-display text-3xl font-bold text-ink tracking-tight">
                    {{ $card['value'] }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background: {{ $card['color'] }}18">
                <svg width="17" height="17" fill="none" stroke="{{ $card['color'] }}"
                     stroke-width="2" viewBox="0 0 24 24">
                    {!! $card['icon'] !!}
                </svg>
            </div>
        </div>
        <p class="text-xs font-medium {{ $card['up'] ? 'text-green-600' : 'text-red-500' }}">
            {{ $card['sub'] }}
        </p>
    </div>
    @endforeach
</div>


{{-- ══════════════════════════════════════════════════════
     ROW 2 — VIEWS CHART + STATUS BREAKDOWN
══════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-[1fr_280px] gap-5 mb-5">

    {{-- Views Chart --}}
    <div class="bg-white border border-black/8 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-sm font-bold text-ink">Page Views</h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Last {{ $days }} days
                </p>
            </div>
            @php
                $totalPeriodViews = collect($dailyViews)->sum('views');
                $avgViews         = round($totalPeriodViews / $days);
                $maxViews         = collect($dailyViews)->max('views') ?: 1;
                $peakDay          = collect($dailyViews)->sortByDesc('views')->first();
            @endphp
            <div class="text-right">
                <div class="font-display text-xl font-bold text-ink">
                    {{ format_number($totalPeriodViews) }}
                </div>
                <div class="text-xs text-gray-400">total views</div>
            </div>
        </div>

        {{-- Bars --}}
        <div class="chart-bar-wrap mb-2">
            @foreach($dailyViews as $day)
            @php $height = max(4, round(($day['views'] / $maxViews) * 100)); @endphp
            <div class="chart-bar {{ $day['views'] === $maxViews ? 'peak' : '' }}"
                 style="height: {{ $height }}%">
                <div class="bar-tip">{{ $day['label'] }}: {{ format_number($day['views']) }}</div>
            </div>
            @endforeach
        </div>

        {{-- Labels -- show every Nth --}}
        @php $step = $days <= 7 ? 1 : ($days <= 30 ? 5 : 10); @endphp
        <div class="flex">
            @foreach($dailyViews as $i => $day)
            <div class="flex-1 text-center text-[9px] text-gray-400">
                {{ $i % $step === 0 ? $day['day'] : '' }}
            </div>
            @endforeach
        </div>

        {{-- Summary row --}}
        <div class="grid grid-cols-3 gap-4 mt-4 pt-4 border-t border-black/8">
            <div>
                <p class="text-[11px] text-gray-400 mb-0.5">Period Total</p>
                <p class="font-display text-base font-bold text-ink">
                    {{ format_number($totalPeriodViews) }}
                </p>
            </div>
            <div>
                <p class="text-[11px] text-gray-400 mb-0.5">Daily Average</p>
                <p class="font-display text-base font-bold text-ink">
                    {{ format_number($avgViews) }}
                </p>
            </div>
            <div>
                <p class="text-[11px] text-gray-400 mb-0.5">Peak Day</p>
                <p class="font-display text-base font-bold text-ink">
                    {{ $peakDay ? \Carbon\Carbon::parse($peakDay['date'])->format('d M') : '—' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Status Breakdown --}}
    <div class="bg-white border border-black/8 rounded-2xl p-5">
        <h2 class="text-sm font-bold text-ink mb-5">Post Status</h2>

        @php
            $totalAllPosts = array_sum($statusBreakdown);
            $statusColors  = [
                'published' => '#22c55e',
                'draft'     => '#9ca3af',
                'scheduled' => '#3b82f6',
                'archived'  => '#f59e0b',
            ];
        @endphp

        {{-- Donut chart --}}
        <div class="flex justify-center mb-6">
            <div class="relative">
                <svg width="140" height="140" viewBox="0 0 140 140">
                    @php
                        $radius      = 52;
                        $cx          = 70;
                        $cy          = 70;
                        $circumference = 2 * M_PI * $radius;
                        $offset      = 0;
                    @endphp

                    @foreach($statusBreakdown as $status => $count)
                    @php
                        $pct    = $totalAllPosts > 0 ? $count / $totalAllPosts : 0;
                        $dash   = $circumference * $pct;
                        $gap    = $circumference - $dash;
                    @endphp
                    <circle
                        class="donut-segment"
                        cx="{{ $cx }}"
                        cy="{{ $cy }}"
                        r="{{ $radius }}"
                        fill="none"
                        stroke="{{ $statusColors[$status] }}"
                        stroke-width="18"
                        stroke-dasharray="{{ $dash }} {{ $gap }}"
                        stroke-dashoffset="{{ -$offset }}"
                        transform="rotate(-90 {{ $cx }} {{ $cy }})"
                    />
                    @php $offset += $dash; @endphp
                    @endforeach

                    {{-- Center text --}}
                    <text x="{{ $cx }}" y="{{ $cy - 6 }}"
                          text-anchor="middle"
                          style="font-family:'Fraunces',serif;font-size:24px;font-weight:700;fill:#0d0d0d">
                        {{ $totalAllPosts }}
                    </text>
                    <text x="{{ $cx }}" y="{{ $cy + 14 }}"
                          text-anchor="middle"
                          style="font-size:10px;fill:#9a9a9a;font-family:'Plus Jakarta Sans',sans-serif">
                        total posts
                    </text>
                </svg>
            </div>
        </div>

        {{-- Legend --}}
        <div class="space-y-3">
            @foreach($statusBreakdown as $status => $count)
            @php $pct = $totalAllPosts > 0 ? round(($count / $totalAllPosts) * 100) : 0; @endphp
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                              style="background: {{ $statusColors[$status] }}">
                        </span>
                        <span class="text-sm font-medium text-ink capitalize">
                            {{ $status }}
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold text-ink">{{ $count }}</span>
                        <span class="text-xs text-gray-400 ml-1">({{ $pct }}%)</span>
                    </div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill"
                         style="width: {{ $pct }}%;
                                background: {{ $statusColors[$status] }}">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>


{{-- ══════════════════════════════════════════════════════
     ROW 3 — TOP POSTS + CATEGORIES
══════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-5 mb-5">

    {{-- Top Posts --}}
    <div class="bg-white border border-black/8 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-black/8 flex items-center justify-between">
            <h2 class="text-sm font-bold text-ink">Top Performing Posts</h2>
            <a href="{{ route('admin.posts.index') }}"
               class="text-xs text-amber font-semibold hover:underline">
                View all →
            </a>
        </div>

        <div class="divide-y divide-black/[0.04]">
            @forelse($topPosts as $rank => $post)
            <div class="flex items-center gap-4 px-5 py-3.5
                         hover:bg-[#fafaf8] transition-colors">

                {{-- Rank --}}
                <div class="font-display text-2xl font-bold text-cream-deep
                             w-7 text-center flex-shrink-0">
                    {{ $rank + 1 }}
                </div>

                {{-- Post info --}}
                <div class="flex-1 min-w-0">
                    <a href="{{ route('posts.show', $post->slug) }}"
                       target="_blank"
                       class="text-sm font-semibold text-ink hover:text-amber
                               transition-colors line-clamp-1 block">
                        {{ $post->title }}
                    </a>
                    <div class="flex items-center gap-2 mt-0.5">
                        @if($post->category)
                        <span class="text-[10px] font-semibold px-2 py-0.5
                                      rounded-full text-white"
                              style="background: {{ $post->category->color ?? '#c9883a' }}">
                            {{ $post->category->name }}
                        </span>
                        @endif
                        <span class="text-[11px] text-gray-400">
                            {{ $post->author?->name }}
                        </span>
                        <span class="text-[11px] text-gray-400">
                            · {{ time_ago($post->published_at) }}
                        </span>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="flex items-center gap-4 flex-shrink-0 text-center">
                    <div>
                        <div class="text-sm font-bold text-ink">
                            {{ format_number($post->views_count) }}
                        </div>
                        <div class="text-[10px] text-gray-400">views</div>
                    </div>
                    <div class="hidden md:block">
                        <div class="text-sm font-bold text-ink">
                            {{ format_number($post->likes_count) }}
                        </div>
                        <div class="text-[10px] text-gray-400">likes</div>
                    </div>
                    <div class="hidden md:block">
                        <div class="text-sm font-bold text-ink">
                            {{ $post->reading_time }}m
                        </div>
                        <div class="text-[10px] text-gray-400">read</div>
                    </div>
                </div>

                {{-- View bar --}}
                @php
                    $maxV = $topPosts->max('views_count') ?: 1;
                    $w    = round(($post->views_count / $maxV) * 60);
                @endphp
                <div class="w-16 h-1 bg-cream-mid rounded-full overflow-hidden
                             hidden lg:block flex-shrink-0">
                    <div class="h-1 bg-amber rounded-full"
                         style="width: {{ $w }}%"></div>
                </div>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-sm text-gray-400">
                No published posts yet.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Category stats --}}
    <div class="bg-white border border-black/8 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-sm font-bold text-ink">Posts by Category</h2>
            <a href="{{ route('admin.categories.index') }}"
               class="text-xs text-amber font-semibold hover:underline">
                Manage →
            </a>
        </div>

        @php $maxCat = $categoryStats->max('published_posts') ?: 1; @endphp

        <div class="space-y-4">
            @forelse($categoryStats as $cat)
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <div class="flex items-center gap-2">
                        @if($cat->color)
                        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                              style="background: {{ $cat->color }}"></span>
                        @endif
                        <span class="text-sm font-medium text-ink">{{ $cat->name }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold text-ink">
                            {{ $cat->published_posts }}
                        </span>
                        <span class="text-xs text-gray-400">
                            / {{ $cat->total_posts }}
                        </span>
                    </div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill"
                         style="width: {{ round(($cat->published_posts / $maxCat) * 100) }}%;
                                background: {{ $cat->color ?? '#c9883a' }}">
                    </div>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">
                No categories found.
            </p>
            @endforelse
        </div>
    </div>
</div>


{{-- ══════════════════════════════════════════════════════
     ROW 4 — TOP AUTHORS + RECENT ACTIVITY
══════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- Top Authors --}}
    <div class="bg-white border border-black/8 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-black/8">
            <h2 class="text-sm font-bold text-ink">Top Authors</h2>
        </div>
        <div class="divide-y divide-black/[0.04]">
            @forelse($topAuthors as $rank => $author)
            <div class="flex items-center gap-3 px-5 py-3.5">

                {{-- Rank --}}
                <div class="font-display text-xl font-bold text-cream-deep
                             w-6 text-center flex-shrink-0 text-sm">
                    {{ $rank + 1 }}
                </div>

                {{-- Avatar --}}
                <div class="w-9 h-9 rounded-full bg-amber flex items-center
                             justify-center text-xs font-bold text-white flex-shrink-0">
                    {{ strtoupper(substr($author->name, 0, 2)) }}
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-ink truncate">
                        {{ $author->name }}
                    </p>
                    <p class="text-[11px] text-gray-400">
                        {{ $author->published_posts_count }}
                        {{ \Illuminate\Support\Str::plural('post', $author->published_posts_count) }}
                    </p>
                </div>

                {{-- Views --}}
                <div class="text-right flex-shrink-0">
                    <div class="text-sm font-bold text-ink">
                        {{ format_number($author->posts_sum_views_count ?? 0) }}
                    </div>
                    <div class="text-[10px] text-gray-400">views</div>
                </div>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-sm text-gray-400">
                No authors yet.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Recent Posts --}}
    <div class="bg-white border border-black/8 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-black/8 flex items-center justify-between">
            <h2 class="text-sm font-bold text-ink">Recent Posts</h2>
            <a href="{{ route('admin.posts.index') }}"
               class="text-xs text-amber font-semibold hover:underline">
                View all →
            </a>
        </div>
        <div class="divide-y divide-black/[0.04]">
            @forelse($recentPosts as $post)
            <div class="flex items-start gap-3 px-5 py-3.5">

                {{-- Status dot --}}
                <div class="w-2 h-2 rounded-full flex-shrink-0 mt-1.5
                    {{ match($post->status->value) {
                        'published' => 'bg-green-500',
                        'draft'     => 'bg-gray-300',
                        'scheduled' => 'bg-blue-400',
                        'archived'  => 'bg-amber',
                        default     => 'bg-gray-300',
                    } }}">
                </div>

                <div class="flex-1 min-w-0">
                    <a href="{{ route('admin.posts.edit', $post->id) }}"
                       class="text-sm font-semibold text-ink hover:text-amber
                               transition-colors line-clamp-1 block">
                        {{ $post->title }}
                    </a>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="status-pill
                            {{ match($post->status->value) {
                                'published' => 'status-published',
                                'draft'     => 'status-draft',
                                'scheduled' => 'status-scheduled',
                                default     => 'status-draft',
                            } }}"
                            style="font-size:9px;padding:2px 7px">
                            {{ ucfirst($post->status->value) }}
                        </span>
                        <span class="text-[11px] text-gray-400">
                            {{ time_ago($post->created_at) }}
                        </span>
                    </div>
                </div>

                <div class="text-right flex-shrink-0">
                    <div class="text-xs font-bold text-ink">
                        {{ format_number($post->views_count) }}
                    </div>
                    <div class="text-[10px] text-gray-400">views</div>
                </div>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-sm text-gray-400">
                No recent posts.
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Progress bar animate on scroll
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.progress-fill').forEach(bar => {
                    const w = bar.style.width;
                    bar.style.width = '0%';
                    requestAnimationFrame(() => {
                        bar.style.transition = 'width 0.8s ease';
                        bar.style.width      = w;
                    });
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.progress-bar').forEach(el => observer.observe(el));
});
</script>
@endpush
