@extends('layouts.app')

@section('title', $post->title)

{{-- ── SEO Meta Tags ──────────────────────────────────────── --}}
@push('head')
<meta name="description"
      content="{{ $post->excerpt ?? excerpt($post->content, 160) }}">
<meta name="author" content="{{ $post->author?->name }}">

{{-- Open Graph --}}
<meta property="og:type"        content="article">
<meta property="og:title"       content="{{ $post->title }}">
<meta property="og:description"
      content="{{ $post->excerpt ?? excerpt($post->content, 160) }}">
<meta property="og:url"         content="{{ request()->url() }}">

@if($post->cover_image)
<meta property="og:image" content="{{ $post->cover_url }}">
@endif

{{-- Twitter Card --}}
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="{{ $post->title }}">
<meta name="twitter:description"
      content="{{ $post->excerpt ?? excerpt($post->content, 160) }}">

@if($post->cover_image)
<meta name="twitter:image" content="{{ $post->cover_url }}">
@endif

{{-- Article Schema JSON-LD --}}
{{-- PHP array → json_encode → @context, @type safely escape ஆகும் --}}
@php
    $schema = [
        '@context'      => 'https://schema.org',
        '@type'         => 'Article',
        'headline'      => $post->title,
        'description'   => $post->excerpt
                            ?? excerpt($post->content, 160),
        'url'           => request()->url(),
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified'  => $post->updated_at->toIso8601String(),
        'author'        => [
            '@type' => 'Person',
            'name'  => $post->author?->name ?? 'Inkwell',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name'  => config('app.name', 'Inkwell'),
        ],
    ];

    // Cover image இருந்தால் சேர்க்கவும்
    if ($post->cover_image) {
        $schema['image'] = [
            '@type' => 'ImageObject',
            'url'   => $post->cover_url,
        ];
    }
@endphp

<script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>

<style>
    /* ── Reading Progress Bar ───────────────────────── */
    #reading-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        background: linear-gradient(
            90deg,
            var(--color-amber),
            var(--color-amber-light)
        );
        z-index: 999;
        width: 0%;
        transition: width 0.1s linear;
    }

    /* ── Post Content Typography ────────────────────── */
    .post-content p {
        font-size: 17px;
        line-height: 1.9;
        color: #3a3a3a;
        margin-bottom: 1.75rem;
        font-family: var(--font-body);
    }

    .post-content h2 {
        font-family: var(--font-display);
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -0.025em;
        color: var(--color-ink);
        margin: 3rem 0 1.25rem;
        line-height: 1.2;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--color-cream-mid);
    }

    .post-content h3 {
        font-family: var(--font-display);
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--color-ink);
        margin: 2.25rem 0 0.875rem;
        letter-spacing: -0.02em;
        line-height: 1.3;
    }

    .post-content h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--color-ink);
        margin: 1.75rem 0 0.5rem;
        letter-spacing: 0.01em;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    .post-content a {
        color: var(--color-amber);
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color 0.15s;
    }
    .post-content a:hover { color: #b57830; }

    .post-content blockquote {
        border-left: 4px solid var(--color-amber);
        margin: 2.5rem 0;
        padding: 1rem 0 1rem 2rem;
        background: var(--color-amber-pale);
        border-radius: 0 12px 12px 0;
    }
    .post-content blockquote p {
        font-family: var(--font-display);
        font-style: italic;
        font-size: 1.2rem;
        color: var(--color-ink);
        margin-bottom: 0;
        line-height: 1.6;
    }
    .post-content blockquote cite {
        display: block;
        font-size: 0.8rem;
        color: var(--color-amber);
        font-style: normal;
        font-weight: 600;
        margin-top: 0.5rem;
        letter-spacing: 0.03em;
    }

    .post-content ul,
    .post-content ol {
        margin: 1.5rem 0 1.75rem 1.5rem;
        space-y: 0.5rem;
    }
    .post-content ul { list-style: disc; }
    .post-content ol { list-style: decimal; }
    .post-content li {
        font-size: 17px;
        line-height: 1.8;
        color: #3a3a3a;
        margin-bottom: 0.5rem;
        padding-left: 0.25rem;
    }

    .post-content code {
        background: var(--color-cream-mid);
        border: 1px solid rgba(13,13,13,0.12);
        border-radius: 5px;
        padding: 2px 7px;
        font-size: 14px;
        font-family: 'Courier New', 'Fira Code', monospace;
        color: #c0392b;
    }

    .post-content pre {
        background: var(--color-ink);
        border-radius: 14px;
        padding: 1.75rem;
        margin: 2rem 0;
        overflow-x: auto;
        position: relative;
    }
    .post-content pre code {
        background: none;
        border: none;
        color: var(--color-amber-light);
        font-size: 14px;
        padding: 0;
        line-height: 1.75;
    }

    /* Copy button for code blocks */
    .post-content pre .copy-btn {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.15);
        color: rgba(255,255,255,0.6);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        cursor: pointer;
        font-family: var(--font-body);
        transition: all 0.15s;
    }
    .post-content pre .copy-btn:hover {
        background: rgba(255,255,255,0.2);
        color: #fff;
    }

    .post-content hr {
        border: none;
        border-top: 2px solid var(--color-cream-mid);
        margin: 3rem 0;
    }

    .post-content img {
        width: 100%;
        border-radius: 14px;
        margin: 2rem 0;
    }

    .post-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 2rem 0;
        font-size: 14px;
    }
    .post-content th {
        background: var(--color-ink);
        color: var(--color-cream);
        padding: 10px 14px;
        text-align: left;
        font-weight: 600;
        font-size: 12px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .post-content td {
        padding: 10px 14px;
        border-bottom: 1px solid var(--color-cream-mid);
        color: #3a3a3a;
    }
    .post-content tr:last-child td { border-bottom: none; }
    .post-content tr:hover td { background: var(--color-cream-mid); }

    /* ── Sticky TOC ─────────────────────────────────── */
    .toc-link {
        display: block;
        font-size: 13px;
        color: #7a7a7a;
        padding: 5px 0 5px 12px;
        border-left: 2px solid transparent;
        transition: all 0.15s;
        line-height: 1.4;
        text-decoration: none;
    }
    .toc-link:hover { color: var(--color-ink); border-left-color: var(--color-cream-deep); }
    .toc-link.active { color: var(--color-amber); border-left-color: var(--color-amber); font-weight: 600; }
    .toc-link.h3 { padding-left: 24px; font-size: 12px; }

    /* ── Like button animation ──────────────────────── */
    @keyframes heartPop {
        0%   { transform: scale(1); }
        50%  { transform: scale(1.35); }
        100% { transform: scale(1); }
    }
    .heart-pop { animation: heartPop 0.35s ease; }

    /* ── Share tooltip ──────────────────────────────── */
    .share-tooltip {
        position: absolute;
        bottom: calc(100% + 8px);
        left: 50%;
        transform: translateX(-50%);
        background: var(--color-ink);
        color: var(--color-cream);
        font-size: 11px;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 6px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.2s;
    }
    .share-tooltip.show { opacity: 1; }

    /* ── Floating action bar ────────────────────────── */
    .floating-bar {
        position: fixed;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        background: var(--color-ink);
        border-radius: 9999px;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 8px 32px rgba(13,13,13,0.25);
        z-index: 50;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }
    .floating-bar.hidden-bar {
        transform: translateX(-50%) translateY(80px);
        opacity: 0;
        pointer-events: none;
    }
    .floating-action {
        display: flex;
        align-items: center;
        gap: 6px;
        color: rgba(245,240,232,0.7);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        background: none;
        border: none;
        transition: color 0.15s;
        font-family: var(--font-body);
    }
    .floating-action:hover { color: var(--color-cream); }
    .floating-action.liked  { color: #f87171; }
    .floating-divider {
        width: 1px;
        height: 18px;
        background: rgba(245,240,232,0.15);
    }

    /* ── Author card ────────────────────────────────── */
    .author-card-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--color-amber), #e8704a);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')

{{-- Reading progress bar --}}
<div id="reading-progress"></div>

{{-- ════════════════════════════════════════════════════════
     BREADCRUMB + BACK
     ════════════════════════════════════════════════════════ --}}
<div class="max-w-[1100px] mx-auto px-6 md:px-8 pt-6">
    <div class="flex items-center gap-2 text-xs text-gray-400">
        <a href="{{ route('home') }}"
           class="hover:text-ink transition-colors">Home</a>
        <span>›</span>
        @if($post->category)
        <a href="{{ route('home', ['category_id' => $post->category->id]) }}"
           class="hover:text-ink transition-colors">
            {{ $post->category->name }}
        </a>
        <span>›</span>
        @endif
        <span class="text-gray-600 line-clamp-1 max-w-xs">
            {{ $post->title }}
        </span>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════
     HERO — Title, Meta, Cover
     ════════════════════════════════════════════════════════ --}}
<article>
<div class="max-w-[800px] mx-auto px-6 md:px-8 pt-8 pb-6">

    {{-- Category + Featured badge --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">
        @if($post->category)
        <a href="{{ route('home', ['category_id' => $post->category->id]) }}"
           class="cat-pill
               {{ match(strtolower($post->category->slug ?? '')) {
                   'design'     => 'cat-design',
                   'technology','tech' => 'cat-tech',
                   'code','coding','engineering' => 'cat-code',
                   'career'     => 'cat-career',
                   default      => 'cat-product',
               } }}">
            {{ $post->category->name }}
        </a>
        @endif

        @if($post->is_featured)
        <span class="inline-flex items-center gap-1 text-[10px] font-bold
                     tracking-widest uppercase bg-amber text-white
                     px-3 py-1 rounded-full">
            ⭑ Featured
        </span>
        @endif
    </div>

    {{-- Title --}}
    <h1 class="font-display text-3xl md:text-4xl lg:text-5xl font-bold
                tracking-tight text-ink leading-[1.12] mb-5">
        {{ $post->title }}
    </h1>

    {{-- Excerpt / subtitle --}}
    @if($post->excerpt)
    <p class="text-lg md:text-xl text-gray-500 leading-relaxed mb-7
               font-light max-w-[680px]">
        {{ $post->excerpt }}
    </p>
    @endif

    {{-- Author + Meta row --}}
    <div class="flex flex-col sm:flex-row sm:items-center gap-4
                 pb-7 border-b border-black/10">

        {{-- Author --}}
        <div class="flex items-center gap-3 flex-1">

            {{-- Avatar --}}
            @if($post->author?->avatar)
            <img src="{{ $post->author->avatar_url }}"
                 alt="{{ $post->author->name }}"
                 class="w-11 h-11 rounded-full object-cover flex-shrink-0
                         ring-2 ring-cream-mid">
            @else
            <div class="w-11 h-11 rounded-full bg-gradient-to-br
                         from-amber to-orange-400 flex items-center
                         justify-center text-sm font-bold text-white
                         flex-shrink-0">
                {{ $post->author?->initials ?? 'IN' }}
            </div>
            @endif

            <div>
                <div class="text-sm font-semibold text-ink flex items-center gap-2">
                    {{ $post->author?->name ?? 'Inkwell' }}
                    {{-- Author role badge --}}
                    @if($post->author?->hasRole('editor'))
                    <span class="text-[9px] font-bold bg-blue-50 text-blue-600
                                  px-1.5 py-0.5 rounded uppercase tracking-wide">
                        Editor
                    </span>
                    @endif
                </div>
                <div class="flex items-center gap-1.5 text-xs text-gray-400 mt-0.5">
                    <time datetime="{{ $post->published_at?->toIso8601String() }}">
                        {{ $post->published_at?->format('F j, Y') }}
                    </time>
                </div>
            </div>
        </div>

        {{-- ── Post Stats — controlled by settings ─────────────── --}}
        <div class="flex items-center gap-4 text-xs text-gray-400">

            {{-- Reading time --}}
            @if($_settings['show_reading_time'] ?? true)
            <div class="flex items-center gap-1.5">
                <svg width="13" height="13" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                <span>{{ $post->reading_time }} min read</span>
            </div>
            @endif

            {{-- Views --}}
            @if($_settings['show_views_count'] ?? true)
            <div class="flex items-center gap-1.5">
                <svg width="13" height="13" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <span>{{ format_number($post->views_count) }} views</span>
            </div>
            @endif

            {{-- Likes count --}}
            @if($_settings['show_likes_count'] ?? true)
            <div class="flex items-center gap-1.5">
                <svg width="13" height="13" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                            a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78
                            1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <span id="likes-display">
                    {{ format_number($post->likes_count) }} likes
                </span>
            </div>
            @endif

            {{-- Comment count --}}
            @if($_settings['show_comment_count'] ?? true)
            <div class="flex items-center gap-1.5">
                <svg width="13" height="13" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span>{{ $post->approvedComments()->count() }} comments</span>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Cover Image ──────────────────────────────────────── --}}
@if($post->cover_image)
<div class="max-w-[1000px] mx-auto px-6 md:px-8 mb-0">
    <div class="rounded-2xl overflow-hidden"
         style="aspect-ratio: 16/7">
        <img src="{{ $post->cover_url }}"
             alt="{{ $post->title }}"
             class="w-full h-full object-cover"
             loading="eager">
    </div>
</div>
@else
{{-- Gradient fallback --}}
<div class="max-w-[1000px] mx-auto px-6 md:px-8 mb-0">
    <div class="rounded-2xl overflow-hidden relative post-img-gradient-1"
         style="aspect-ratio: 16/7">
        <div class="absolute inset-0 flex items-center justify-center
                    font-display text-[10rem] font-bold italic
                    text-white/10 select-none pointer-events-none">
            {{ strtoupper(substr($post->title, 0, 1)) }}
        </div>
    </div>
</div>
@endif


{{-- ════════════════════════════════════════════════════════
     CONTENT AREA — Article + Sidebar
     ════════════════════════════════════════════════════════ --}}
<div class="max-w-[1100px] mx-auto px-6 md:px-8 py-12">
    <div class="grid grid-cols-1 xl:grid-cols-[1fr_260px] gap-12 items-start">

        {{-- ── LEFT: Article Body ───────────────────────────── --}}
        <div>

            {{-- Post content --}}
            <div class="post-content" id="post-content">
                {!! $post->content !!}
            </div>

            {{-- ── Tags ──────────────────────────────────────── --}}
            @if($post->tags->isNotEmpty())
            <div class="flex flex-wrap gap-2 mt-10 pt-8
                         border-t border-black/10">
                <span class="text-xs font-semibold text-gray-400
                              uppercase tracking-wider self-center mr-1">
                    Topics:
                </span>
                @foreach($post->tags as $tag)
                <a href="{{ route('home', ['search' => $tag->name]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5
                           rounded-full text-xs font-medium border
                           border-black/12 text-gray-600
                           hover:border-ink hover:text-ink transition-all">
                    @if($tag->color)
                    <span class="w-2 h-2 rounded-full flex-shrink-0"
                          style="background: {{ $tag->color }}"></span>
                    @endif
                    {{ $tag->name }}
                </a>
                @endforeach
            </div>
            @endif

            {{-- ── Engagement Actions ────────────────────────── --}}
            <div class="flex flex-wrap items-center gap-3 mt-8 pt-8
                         border-t border-black/10">

                {{-- Like button --}}
                <button
                    id="like-btn"
                    onclick="toggleLike()"
                    data-liked="{{ auth()->check() && $post->likes()->where('user_id', auth()->id())->exists() ? 'true' : 'false' }}"
                    data-post-id="{{ $post->id }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5
                           rounded-full border text-sm font-semibold
                           transition-all duration-200
                           {{ auth()->check() && $post->likes()->where('user_id', auth()->id())->exists()
                               ? 'bg-red-50 border-red-200 text-red-500'
                               : 'border-black/12 text-gray-500 hover:border-red-200 hover:text-red-500 hover:bg-red-50' }}">
                    <svg id="heart-icon" width="16" height="16"
                         fill="{{ auth()->check() && $post->likes()->where('user_id', auth()->id())->exists() ? 'currentColor' : 'none' }}"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67
                                 l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78
                                 l1.06 1.06L12 21.23l7.78-7.78
                                 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span id="like-count">{{ format_number($post->likes_count) }}</span>
                    <span>{{ $post->likes_count === 1 ? 'Like' : 'Likes' }}</span>
                </button>

                {{-- Comment scroll --}}
                <a href="#comments"
                   class="inline-flex items-center gap-2 px-5 py-2.5
                           rounded-full border border-black/12 text-sm
                           font-medium text-gray-500
                           hover:border-ink hover:text-ink transition-all">
                    <svg width="15" height="15" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2
                                 h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    {{ $post->approvedComments()->count() }} Comments
                </a>

                {{-- Copy link --}}
                <div class="relative">
                    <button
                        onclick="copyLink(this)"
                        class="inline-flex items-center gap-2 px-5 py-2.5
                               rounded-full border border-black/12 text-sm
                               font-medium text-gray-500
                               hover:border-ink hover:text-ink transition-all">
                        <svg width="15" height="15" fill="none"
                             stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        Copy Link
                    </button>
                    <div class="share-tooltip" id="copy-tooltip">
                        Copied!
                    </div>
                </div>

                {{-- Save / Bookmark --}}
                @auth
                <button
                    id="save-btn"
                    onclick="toggleSave(this)"
                    class="inline-flex items-center gap-2 px-5 py-2.5
                           rounded-full border border-black/12 text-sm
                           font-medium text-gray-500
                           hover:border-amber hover:text-amber transition-all">
                    <svg width="15" height="15" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10
                                 a2 2 0 0 1 2 2z"/>
                    </svg>
                    Save
                </button>
                @endauth

                {{-- Share --}}
                @if($_settings['show_social_share'] ?? true)
                <div class="ml-auto flex items-center gap-2">
                    <span class="text-xs text-gray-400 font-medium">Share:</span>

                    {{-- Twitter/X --}}
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->url()) }}"
                       target="_blank" rel="noopener"
                       class="w-8 h-8 rounded-full border border-black/12 flex
                               items-center justify-center text-gray-400
                               hover:border-ink hover:text-ink transition-all">
                        <svg width="13" height="13" fill="currentColor"
                             viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>

                    {{-- LinkedIn --}}
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                       target="_blank" rel="noopener"
                       class="w-8 h-8 rounded-full border border-black/12 flex
                               items-center justify-center text-gray-400
                               hover:border-blue-500 hover:text-blue-600 transition-all">
                        <svg width="13" height="13" fill="currentColor"
                             viewBox="0 0 24 24">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/>
                            <circle cx="4" cy="4" r="2"/>
                        </svg>
                    </a>
                </div>
                @endif




                {{-- Report Post --}}
                <div class="relative ml-auto">
                    <button onclick="openReportModal({{ $post->id }})"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-full
                                    border border-black/10 text-xs text-gray-400
                                    hover:border-red-300 hover:text-red-500 transition-all">
                        <svg width="12" height="12" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/>
                            <line x1="4" y1="22" x2="4" y2="15"/>
                        </svg>
                        Report
                    </button>
                </div>

                {{-- Report Modal --}}
                <div id="report-modal"
                    class="fixed inset-0 z-[999] bg-black/50 backdrop-blur-sm
                            flex items-center justify-center p-4 hidden">
                    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl"
                        onclick.stop>

                        <div class="flex items-center justify-between p-5 border-b border-black/8">
                            <h3 class="font-display text-lg font-bold text-ink">
                                🚩 Report Post
                            </h3>
                            <button onclick="closeReportModal()"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center
                                            text-gray-400 hover:bg-cream-mid transition-colors">
                                <svg width="14" height="14" fill="none" stroke="currentColor"
                                    stroke-width="2.5" viewBox="0 0 24 24">
                                    <path d="M18 6L6 18M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div id="report-content" class="p-5">
                            <div class="text-center py-8">
                                <div class="animate-spin w-6 h-6 border-2 border-amber
                                            border-t-transparent rounded-full mx-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Author Bio Card ───────────────────────────── --}}
           @if(($_settings['show_author_bio'] ?? true) && $post->author)
            <div class="bg-cream-mid border border-black/10 rounded-2xl
                         p-6 mt-10 flex gap-5">

                {{-- Avatar --}}
                @if($post->author->avatar)
                <img src="{{ $post->author->avatar_url }}"
                     alt="{{ $post->author->name }}"
                     class="author-card-avatar object-cover">
                @else
                <div class="author-card-avatar">
                    {{ $post->author->initials }}
                </div>
                @endif

                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3 flex-wrap">
                        <div>
                            <p class="text-[11px] font-semibold text-gray-400
                                       uppercase tracking-widest mb-1">
                                Written by
                            </p>
                            <h3 class="font-display text-xl font-bold text-ink">
                                {{ $post->author->name }}
                            </h3>
                        </div>
                        <a href="{{ route('home', ['search' => $post->author->name]) }}"
                           class="btn-outline text-xs py-1.5 px-4 flex-shrink-0">
                            View posts →
                        </a>
                    </div>

                    @if($post->author->bio)
                    <p class="text-sm text-gray-500 leading-relaxed mt-3">
                        {{ $post->author->bio }}
                    </p>
                    @endif

                    {{-- Author stats --}}
                    <div class="flex gap-5 mt-4 pt-4 border-t border-black/10">
                        @php
                            $authorPostCount = $post->author->publishedPosts()->count();
                            $authorViews     = $post->author->publishedPosts()->sum('views_count');
                        @endphp
                        <div>
                            <div class="font-display text-lg font-bold text-ink">
                                {{ $authorPostCount }}
                            </div>
                            <div class="text-[11px] text-gray-400 uppercase tracking-wide">
                                {{ Str::plural('Article', $authorPostCount) }}
                            </div>
                        </div>
                        <div>
                            <div class="font-display text-lg font-bold text-ink">
                                {{ format_number($authorViews) }}
                            </div>
                            <div class="text-[11px] text-gray-400 uppercase tracking-wide">
                                Total Reads
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- ════════════════════════════════════════════════
                 COMMENTS SECTION — Livewire
                 ════════════════════════════════════════════════ --}}
            <div class="mt-16 pt-12 border-t-2 border-cream-mid">
                @livewire('comment-section', ['post' => $post])
            </div>
        </div>


        {{-- ── RIGHT: Sidebar ──────────────────────────────── --}}
        <aside class="hidden xl:block space-y-6"
               style="position: sticky; top: 80px;">

            {{-- ── Table of Contents ───────────────────────── --}}
            <div class="bg-white border border-black/10 rounded-2xl p-5"
                 id="toc-widget">
                <h3 class="text-xs font-bold text-gray-400 uppercase
                            tracking-widest mb-4">
                    Contents
                </h3>
                <nav id="toc-nav" class="space-y-0.5">
                    {{-- Populated by JS --}}
                    <p class="text-sm text-gray-400">Loading…</p>
                </nav>
            </div>

            {{-- ── Post Info ────────────────────────────────── --}}
            <div class="bg-white border border-black/10 rounded-2xl p-5">
                <h3 class="text-xs font-bold text-gray-400 uppercase
                            tracking-widest mb-4">
                    Post Info
                </h3>
                <div class="space-y-3">
                    @if($post->category)
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">Category</span>
                        <a href="{{ route('home', ['category_id' => $post->category->id]) }}"
                           class="text-xs font-medium text-amber hover:underline">
                            {{ $post->category->name }}
                        </a>
                    </div>
                    @endif

                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">Published</span>
                        <span class="text-xs font-medium text-ink">
                            {{ $post->published_at?->format('M j, Y') }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">Reading time</span>
                        <span class="text-xs font-medium text-ink">
                            {{ $post->reading_time }} min
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">Views</span>
                        <span class="text-xs font-medium text-ink">
                            {{ format_number($post->views_count) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">Likes</span>
                        <span class="text-xs font-medium text-ink">
                            {{ format_number($post->likes_count) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- ── Related Posts ────────────────────────────── --}}
            @if($_settings['show_related_posts'] ?? true)
            {{-- @if($related->isNotEmpty()) --}}
            <div class="bg-white border border-black/10 rounded-2xl p-5">
                <h3 class="text-xs font-bold text-gray-400 uppercase
                            tracking-widest mb-4">
                    Related Posts
                </h3>
                <div class="space-y-4">
                    @foreach($related as $relPost)
                    <a href="{{ route('posts.show', $relPost->slug) }}"
                       class="flex gap-3 group">

                        {{-- Thumbnail --}}
                        <div class="w-16 h-12 rounded-lg overflow-hidden flex-shrink-0">
                            @if($relPost->cover_image)
                            <img src="{{ $relPost->cover_url }}"
                                 alt="{{ $relPost->title }}"
                                 class="w-full h-full object-cover
                                         group-hover:scale-105 transition-transform duration-300">
                            @else
                            <div class="w-full h-full post-img-gradient-{{
                                ($loop->index % 6) + 1
                            }}"></div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-ink
                                       leading-snug line-clamp-2
                                       group-hover:text-amber transition-colors">
                                {{ $relPost->title }}
                            </p>
                            <p class="text-[11px] text-gray-400 mt-1">
                                {{ $relPost->reading_time }} min read
                            </p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ── Newsletter CTA ──────────────────────────── --}}
            <div class="bg-ink rounded-2xl p-5 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10"
                     style="background: repeating-linear-gradient(
                         -45deg,transparent,transparent 20px,
                         rgba(201,136,58,0.3) 20px,rgba(201,136,58,0.3) 21px
                     )">
                </div>
                <div class="relative z-10">
                    <div class="text-amber text-xl mb-3">✉️</div>
                    <h3 class="font-display text-cream text-base font-bold
                                mb-2 leading-snug">
                        Enjoyed this post?
                    </h3>
                    <p class="text-cream/55 text-xs leading-relaxed mb-4">
                        Get more articles like this delivered weekly.
                    </p>
                    <input type="email"
                           placeholder="your@email.com"
                           class="w-full px-3 py-2 rounded-lg text-sm
                                  bg-white/10 border border-white/15
                                  text-cream placeholder:text-cream/40
                                  outline-none focus:border-amber mb-2">
                    <button class="btn-amber w-full justify-center py-2 text-xs">
                        Subscribe free
                    </button>
                </div>
            </div>
        </aside>
    </div>
</div>
</article>


{{-- ════════════════════════════════════════════════════════
     MORE FROM THIS AUTHOR
     ════════════════════════════════════════════════════════ --}}
@if($related->isNotEmpty())
<section class="bg-ink py-16 mt-4">
    <div class="max-w-[1100px] mx-auto px-6 md:px-8">

        <div class="flex items-center justify-between mb-8">
            <h2 class="font-display text-2xl font-bold text-cream
                        tracking-tight">
                More to Read
            </h2>
            <a href="{{ route('posts.index') }}"
               class="text-sm text-amber font-medium hover:underline
                       flex items-center gap-1">
                Browse all
                <svg width="13" height="13" fill="none"
                     stroke="currentColor" stroke-width="2.5"
                     viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($related as $relPost)
            <a href="{{ route('posts.show', $relPost->slug) }}"
               class="bg-white/[0.06] border border-white/10 rounded-2xl
                       overflow-hidden group hover:bg-white/10
                       transition-colors block">

                {{-- Cover --}}
                <div class="aspect-video relative overflow-hidden">
                    @if($relPost->cover_image)
                    <img src="{{ $relPost->cover_url }}"
                         alt="{{ $relPost->title }}"
                         class="w-full h-full object-cover
                                 group-hover:scale-105 transition-transform duration-500"
                         loading="lazy">
                    @else
                    <div class="w-full h-full
                                post-img-gradient-{{ ($loop->index % 6) + 1 }}">
                        <div class="absolute inset-0 flex items-center justify-center
                                    font-display text-5xl font-bold italic
                                    text-white/15 select-none">
                            {{ strtoupper(substr($relPost->title, 0, 1)) }}
                        </div>
                    </div>
                    @endif

                    @if($relPost->category)
                    <div class="absolute bottom-3 left-3">
                        <span class="text-[10px] font-bold px-2 py-1
                                      rounded-full text-white"
                              style="background: {{ $relPost->category->color ?? 'rgba(201,136,58,0.8)' }}">
                            {{ $relPost->category->name }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Body --}}
                <div class="p-5">
                    <h3 class="font-display text-cream font-semibold
                                leading-snug mb-3 line-clamp-2
                                group-hover:text-amber-light transition-colors">
                        {{ $relPost->title }}
                    </h3>

                    @if($relPost->excerpt)
                    <p class="text-sm text-white/45 leading-relaxed
                               mb-4 line-clamp-2">
                        {{ $relPost->excerpt }}
                    </p>
                    @endif

                    <div class="flex items-center gap-2 pt-3
                                 border-t border-white/10">
                        <div class="w-5 h-5 rounded-full bg-amber flex
                                     items-center justify-center text-[8px]
                                     font-bold text-white flex-shrink-0">
                            {{ $relPost->author?->initials ?? 'IN' }}
                        </div>
                        <span class="text-xs text-white/40">
                            {{ $relPost->author?->name }}
                            · {{ $relPost->reading_time }} min
                            · {{ format_number($relPost->views_count) }} views
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- ════════════════════════════════════════════════════════
     FLOATING ACTION BAR
     ════════════════════════════════════════════════════════ --}}
<div class="floating-bar hidden-bar" id="floating-bar">

    {{-- Like --}}
    <button class="floating-action" id="float-like" onclick="toggleLike()">
        <svg width="15" height="15" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                     a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78
                     1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
        <span id="float-like-count">{{ format_number($post->likes_count) }}</span>
    </button>

    <div class="floating-divider"></div>

    {{-- Comment --}}
    <a href="#comments" class="floating-action">
        <svg width="15" height="15" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        {{ $post->approvedComments()->count() }}
    </a>

    <div class="floating-divider"></div>

    {{-- Share --}}
    <button class="floating-action" onclick="copyLink(this)">
        <svg width="15" height="15" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/>
            <circle cx="18" cy="19" r="3"/>
            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
        </svg>
        Share
    </button>

    <div class="floating-divider"></div>

    {{-- Scroll to top --}}
    <button class="floating-action" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <svg width="15" height="15" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <polyline points="18 15 12 9 6 15"/>
        </svg>
        Top
    </button>
</div>





@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── Reading progress bar ────────────────────────────────
    const progressBar = document.getElementById('reading-progress');
    const floatingBar = document.getElementById('floating-bar');
    const content     = document.getElementById('post-content');

    window.addEventListener('scroll', () => {
        if (!content) return;
        const contentTop    = content.offsetTop;
        const contentHeight = content.offsetHeight;
        const scrolled      = window.scrollY - contentTop;
        const total         = contentHeight - window.innerHeight;
        const pct           = Math.min(100, Math.max(0, (scrolled / total) * 100));

        if (progressBar) progressBar.style.width = pct + '%';

        if (floatingBar) {
            pct > 20
                ? floatingBar.classList.remove('hidden-bar')
                : floatingBar.classList.add('hidden-bar');
        }
    }, { passive: true });

    // ── TOC generator ──────────────────────────────────────
    const tocNav    = document.getElementById('toc-nav');
    const tocWidget = document.getElementById('toc-widget');

    if (tocNav && content) {
        const headings = content.querySelectorAll('h2, h3');

        if (headings.length === 0) {
            tocWidget?.remove();
        } else {
            tocNav.innerHTML = '';
            headings.forEach((h, i) => {
                if (!h.id) h.id = 'heading-' + i;

                const link       = document.createElement('a');
                link.href        = '#' + h.id;
                link.textContent = h.textContent;
                link.className   = 'toc-link' + (h.tagName === 'H3' ? ' h3' : '');

                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.getElementById(h.id)?.scrollIntoView({
                        behavior: 'smooth', block: 'start',
                    });
                });

                tocNav.appendChild(link);
            });

            // Active heading highlight
            const tocLinks = tocNav.querySelectorAll('.toc-link');
            const headingObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        tocLinks.forEach(l => l.classList.remove('active'));
                        tocNav.querySelector(`a[href="#${entry.target.id}"]`)
                              ?.classList.add('active');
                    }
                });
            }, { rootMargin: '-20% 0% -70% 0%', threshold: 0 });

            headings.forEach(h => headingObserver.observe(h));
        }
    }

    // ── Code block copy buttons ─────────────────────────────
    document.querySelectorAll('.post-content pre').forEach(pre => {
        const btn       = document.createElement('button');
        btn.className   = 'copy-btn';
        btn.textContent = 'Copy';
        btn.addEventListener('click', async () => {
            const code = pre.querySelector('code')?.textContent ?? '';
            try {
                await navigator.clipboard.writeText(code);
                btn.textContent = 'Copied!';
                setTimeout(() => btn.textContent = 'Copy', 2000);
            } catch {
                btn.textContent = 'Failed';
            }
        });
        pre.style.position = 'relative';
        pre.appendChild(btn);
    });
});

// ── Post Like Toggle ─────────────────────────────────────────
async function toggleLike() {
    const btn        = document.getElementById('like-btn');
    const floatBtn   = document.getElementById('float-like');
    const heartIcon  = document.getElementById('heart-icon');
    const countEl    = document.getElementById('like-count');
    const floatCount = document.getElementById('float-like-count');
    const isLiked    = btn?.dataset.liked === 'true';

    // Guest → redirect login
    @guest
    window.location.href = '{{ route("login") }}';
    return;
    @endguest

    // Optimistic UI update
    const newLiked = !isLiked;
    if (btn) btn.dataset.liked = newLiked ? 'true' : 'false';

    try {
        const response = await fetch('{{ route("posts.like", $post) }}', {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                )?.content ?? '',
                'Accept'      : 'application/json',
                'Content-Type': 'application/json',
            },
        });

        if (!response.ok) {
            if (response.status === 401) {
                window.location.href = '{{ route("login") }}';
                return;
            }
            throw new Error('Like request failed');
        }

        const json = await response.json();

        // Update counts
        const newCount = formatNumber(json.likes_count);
        if (countEl)    countEl.textContent = newCount;
        if (floatCount) floatCount.textContent = newCount;

        // Update heart icon
        if (heartIcon) {
            heartIcon.setAttribute('fill', json.liked ? 'currentColor' : 'none');
        }

        // Heart pop animation
        heartIcon?.classList.add('heart-pop');
        setTimeout(() => heartIcon?.classList.remove('heart-pop'), 400);

        // Update button styles
        if (json.liked) {
            btn?.classList.add('bg-red-50', 'border-red-200', 'text-red-500');
            btn?.classList.remove('border-black/12', 'text-gray-500');
            floatBtn?.classList.add('liked');
        } else {
            btn?.classList.remove('bg-red-50', 'border-red-200', 'text-red-500');
            btn?.classList.add('border-black/12', 'text-gray-500');
            floatBtn?.classList.remove('liked');
        }

    } catch (error) {
        // Revert optimistic update
        if (btn) btn.dataset.liked = isLiked ? 'true' : 'false';
        console.error('Like failed:', error);
        showToast('Failed to update like. Please try again.');
    }
}

// ── Bookmark Toggle ──────────────────────────────────────────
async function toggleSave(btn) {
    @guest
    window.location.href = '{{ route("login") }}';
    return;
    @endguest

    const isSaved    = btn.dataset.saved === 'true';
    const icon       = btn.querySelector('svg');
    const textSpan   = btn.querySelector('span');
    const newSaved   = !isSaved;

    // Optimistic UI
    btn.dataset.saved = newSaved ? 'true' : 'false';

    try {
        const response = await fetch('{{ route("posts.bookmark", $post) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                )?.content ?? '',
                'Accept': 'application/json',
            },
        });

        if (!response.ok) throw new Error('Bookmark request failed');

        const json = await response.json();

        // Update UI
        if (json.bookmarked) {
            btn.classList.add('bg-amber-pale', 'border-amber', 'text-amber');
            btn.classList.remove('border-black/12', 'text-gray-500');
            icon?.setAttribute('fill', 'currentColor');
            if (textSpan) textSpan.textContent = 'Saved';
            showToast('📌 Article saved to reading list');
        } else {
            btn.classList.remove('bg-amber-pale', 'border-amber', 'text-amber');
            btn.classList.add('border-black/12', 'text-gray-500');
            icon?.setAttribute('fill', 'none');
            if (textSpan) textSpan.textContent = 'Save';
            showToast('Removed from reading list');
        }

    } catch (error) {
        // Revert
        btn.dataset.saved = isSaved ? 'true' : 'false';
        console.error('Bookmark failed:', error);
        showToast('Failed to save. Please try again.');
    }
}

// ── Copy link ────────────────────────────────────────────────
async function copyLink() {
    try {
        await navigator.clipboard.writeText(window.location.href);
        const tooltip = document.getElementById('copy-tooltip');
        if (tooltip) {
            tooltip.classList.add('show');
            setTimeout(() => tooltip.classList.remove('show'), 2500);
        }
        showToast('🔗 Link copied to clipboard');
    } catch {
        showToast('Could not copy link');
    }
}

// ── Toast ────────────────────────────────────────────────────
function showToast(message) {
    const toast = document.getElementById('toast');
    const msg   = document.getElementById('toast-msg');
    if (!toast || !msg) return;
    msg.textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// ── Number formatter ─────────────────────────────────────────
function formatNumber(n) {
    if (n >= 1_000_000) return (n / 1_000_000).toFixed(1) + 'M';
    if (n >= 1_000)     return (n / 1_000).toFixed(1) + 'k';
    return String(n);
}


// ── Report Modal ──────────────────────────────────────────────
async function openReportModal(postId) {
    document.getElementById('report-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    try {
        const res = await fetch(`/posts/${postId}/report`, {
            headers: { 'Accept': 'application/json' },
        });
        const json = await res.json();

        if (json.already_reported) {
            document.getElementById('report-content').innerHTML = `
                <div class="text-center py-8">
                    <div class="text-4xl mb-3">✅</div>
                    <p class="font-semibold text-ink">Already Reported</p>
                    <p class="text-sm text-gray-400 mt-1">
                        You have already reported this post. We'll review it shortly.
                    </p>
                    <button onclick="closeReportModal()"
                            class="btn-outline text-sm py-2 px-6 mt-4 inline-flex">
                        Close
                    </button>
                </div>`;
            return;
        }

        // Build form
        const reasons = json.reasons.map(r => `
            <label class="flex items-center gap-3 p-3 rounded-xl border
                           border-black/10 cursor-pointer hover:border-red-300
                           transition-all has-[:checked]:border-red-400
                           has-[:checked]:bg-red-50">
                <input type="radio" name="reason" value="${r.value}"
                       class="accent-red-500 flex-shrink-0" required>
                <span class="text-sm font-medium text-ink">
                    ${r.icon} ${r.label}
                </span>
            </label>
        `).join('');

        document.getElementById('report-content').innerHTML = `
            <form id="report-form" onsubmit="submitReport(event, ${postId})">
                <p class="text-sm text-gray-500 mb-4">
                    Help us understand the issue with this post.
                    We review all reports carefully.
                </p>

                <div class="space-y-2 mb-4">
                    ${reasons}
                </div>

                <div class="mb-4">
                    <label class="form-label">Additional details (optional)</label>
                    <textarea name="description"
                              rows="3"
                              class="form-textarea resize-none text-sm"
                              placeholder="Provide more context about the issue…"></textarea>
                </div>

                @guest
                <div class="mb-4">
                    <label class="form-label">Your email (optional)</label>
                    <input type="email" name="reporter_email"
                           class="form-input text-sm"
                           placeholder="we'll notify you of the outcome">
                </div>
                @endguest

                <div class="flex gap-3">
                    <button type="submit"
                            id="report-submit-btn"
                            class="btn-primary flex-1 justify-center py-2.5
                                   text-sm bg-red-600 hover:bg-red-700">
                        🚩 Submit Report
                    </button>
                    <button type="button" onclick="closeReportModal()"
                            class="btn-outline py-2.5 px-5 text-sm">
                        Cancel
                    </button>
                </div>
            </form>`;

    } catch (e) {
        document.getElementById('report-content').innerHTML = `
            <div class="text-center py-8">
                <p class="text-red-500 text-sm">Failed to load. Please try again.</p>
                <button onclick="closeReportModal()"
                        class="btn-outline text-sm py-2 px-6 mt-3 inline-flex">
                    Close
                </button>
            </div>`;
    }
}

async function submitReport(e, postId) {
    e.preventDefault();
    const form   = document.getElementById('report-form');
    const btn    = document.getElementById('report-submit-btn');
    const data   = new FormData(form);

    btn.disabled    = true;
    btn.textContent = 'Submitting…';

    try {
        const res = await fetch(`/posts/${postId}/report`, {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept'      : 'application/json',
            },
            body: data,
        });

        const json = await res.json();

        if (!res.ok) {
            btn.disabled    = false;
            btn.textContent = '🚩 Submit Report';
            showToast(json.error || 'Failed to submit report.');
            return;
        }

        document.getElementById('report-content').innerHTML = `
            <div class="text-center py-8">
                <div class="text-5xl mb-4">✅</div>
                <h3 class="font-display text-xl font-bold text-ink mb-2">
                    Report Submitted
                </h3>
                <p class="text-sm text-gray-400 max-w-xs mx-auto">
                    ${json.message}
                </p>
                <button onclick="closeReportModal()"
                        class="btn-primary text-sm py-2 px-8 mt-5 inline-flex">
                    Done
                </button>
            </div>`;

    } catch (err) {
        btn.disabled    = false;
        btn.textContent = '🚩 Submit Report';
        showToast('Network error. Please try again.');
    }
}

function closeReportModal() {
    document.getElementById('report-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

// Close on backdrop click
document.getElementById('report-modal')?.addEventListener('click', function(e) {
    if (e.target === this) closeReportModal();
});

// Close on Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeReportModal();
});
</script>
@endpush
