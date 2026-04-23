@extends('layouts.app')

@section('title', config('app.name', 'Inkwell'))

{{-- ── Page-level meta tags ─────────────────────────────── --}}
@push('head')
<meta name="description" content="Explore thoughtfully crafted articles on design, technology, and the craft of building things that matter.">

<style>
    /* ── Hero diagonal pattern ──────────────────────────── */
    .hero-pattern {
        background: repeating-linear-gradient(
            -45deg,
            transparent,
            transparent 28px,
            rgba(201, 136, 58, 0.06) 28px,
            rgba(201, 136, 58, 0.06) 29px
        );
    }

    /* ── Post card hover lift ───────────────────────────── */
    .post-card-link {
        display: block;
        text-decoration: none;
        color: inherit;
    }
    .post-card-link:hover .post-card-inner {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(13, 13, 13, 0.10);
    }
    .post-card-inner {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    /* ── Featured card overlay ──────────────────────────── */
    .featured-overlay {
        background: linear-gradient(
            to top,
            rgba(13,13,13,0.88) 0%,
            rgba(13,13,13,0.40) 60%,
            transparent 100%
        );
    }

    /* ── Cover image zoom on hover ──────────────────────── */
    .cover-zoom {
        transition: transform 0.5s ease;
    }
    .post-card-link:hover .cover-zoom {
        transform: scale(1.04);
    }

    /* ── Filter pill active state ───────────────────────── */
    .filter-pill { transition: all 0.15s ease; }
    .filter-pill.active,
    .filter-pill:hover {
        background-color: var(--color-ink);
        color: var(--color-cream);
        border-color: var(--color-ink);
    }
    .filter-pill.active { pointer-events: none; }

    /* ── Skeleton loader ────────────────────────────────── */
    @keyframes shimmer {
        0%   { background-position: -600px 0; }
        100% { background-position: 600px 0; }
    }
    .skeleton {
        background: linear-gradient(90deg, #ede7d8 25%, #f5f0e8 50%, #ede7d8 75%);
        background-size: 600px 100%;
        animation: shimmer 1.4s infinite;
        border-radius: 6px;
    }

    /* ── Reading progress bar ───────────────────────────── */
    #reading-progress {
        position: fixed;
        top: var(--header-height, 64px);
        left: 0;
        height: 2px;
        background: var(--color-amber);
        z-index: 99;
        width: 0%;
        transition: width 0.1s linear;
    }

    /* ── Fade-in-up animation ───────────────────────────── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp 0.55s ease both; }
    .delay-1 { animation-delay: 0.08s; }
    .delay-2 { animation-delay: 0.16s; }
    .delay-3 { animation-delay: 0.24s; }
    .delay-4 { animation-delay: 0.32s; }

    /* ── Search input clear button ──────────────────────── */
    .search-clear { display: none; }
    #search-input:not(:placeholder-shown) ~ .search-clear { display: flex; }

    /* ── Popular post rank number ───────────────────────── */
    .rank-number {
        font-family: var(--font-display);
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-cream-deep);
        line-height: 1;
        min-width: 2rem;
        text-align: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')

{{-- ════════════════════════════════════════════════════════
     SECTION 1 — HERO
     Variables: none (static tagline)
     ════════════════════════════════════════════════════════ --}}
<section class="hero-pattern relative overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-6 md:px-8 pt-16 md:pt-24 pb-14 md:pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

            {{-- Left: Headline --}}
            <div>
                {{-- Eyebrow tag --}}
                <div class="inline-flex items-center gap-2 bg-amber-pale text-amber
                            text-[11px] font-semibold tracking-widest uppercase
                            px-3 py-1.5 rounded-full mb-6 fade-up">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber inline-block"></span>
                    Welcome to Inkwell
                </div>

                {{-- Main heading --}}
                <h1 class="font-display text-[2.8rem] md:text-[3.6rem] lg:text-[4rem]
                            font-bold leading-[1.08] tracking-[-0.03em] text-ink mb-5
                            fade-up delay-1">
                    Where
                    <em class="not-italic text-amber">Ideas</em><br>
                    Find Their Voice
                </h1>

                {{-- Sub-heading --}}
                <p class="text-base md:text-lg text-gray-500 leading-relaxed
                           mb-8 max-w-[440px] fade-up delay-2">
                    Explore thoughtfully crafted articles on design, technology,
                    and the intersection of human creativity with modern tooling.
                </p>

                {{-- CTA buttons --}}
                <div class="flex flex-wrap gap-3 fade-up delay-3">
                    <a href="#posts" class="btn-primary py-3 px-7 text-sm">
                        Start Reading
                    </a>
                    <a href="#categories"
                       class="btn-outline py-3 px-7 text-sm">
                        Browse Topics
                    </a>
                </div>

                {{-- Quick stats --}}
                <div class="flex gap-8 mt-10 pt-8 border-t border-black/10 fade-up delay-4">
                    @php
                        $statPosts = $posts->total() ?? 0;
                        $statCats  = $categories->count();
                    @endphp
                    <div>
                        <div class="font-display text-2xl font-bold text-ink">
                            {{ format_number($statPosts) }}+
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 uppercase tracking-wider font-medium">
                            Articles
                        </div>
                    </div>
                    <div>
                        <div class="font-display text-2xl font-bold text-ink">
                            {{ $statCats }}
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 uppercase tracking-wider font-medium">
                            Topics
                        </div>
                    </div>
                    <div>
                        <div class="font-display text-2xl font-bold text-ink">
                            {{ format_number($popularPosts->sum('views_count')) }}
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 uppercase tracking-wider font-medium">
                            Total Reads
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Hero visual card --}}
            <div class="hidden lg:block">
                <div class="bg-ink rounded-2xl overflow-hidden relative"
                     style="aspect-ratio: 4/3">

                    {{-- Decorative pattern inside dark card --}}
                    <div class="absolute inset-0"
                         style="background: repeating-linear-gradient(
                             -45deg, transparent, transparent 24px,
                             rgba(201,136,58,0.07) 24px, rgba(201,136,58,0.07) 25px
                         )">
                    </div>

                    {{-- Large roman numeral watermark --}}
                    <div class="absolute inset-0 flex items-center justify-center
                                font-display text-[9rem] font-bold italic
                                text-white/[0.04] select-none pointer-events-none">
                        I
                    </div>

                    {{-- Overlay card — latest featured post --}}
                    @if($featuredPosts->isNotEmpty())
                    @php $heroPost = $featuredPosts->first(); @endphp
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <div class="bg-white/[0.07] border border-white/[0.12]
                                    rounded-xl p-5 backdrop-blur-sm">

                            {{-- Category --}}
                            <div class="text-[11px] font-semibold tracking-widest
                                        uppercase text-amber-light mb-2">
                                @if($heroPost->category)
                                    {{ $heroPost->category->name }}
                                @endif
                            </div>

                            {{-- Title --}}
                            <a href="{{ route('posts.show', $heroPost->slug) }}"
                               class="font-display text-cream text-lg font-semibold
                                      leading-snug mb-3 block hover:text-amber-light
                                      transition-colors">
                                {{ $heroPost->title }}
                            </a>

                            {{-- Meta --}}
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-amber flex items-center
                                            justify-center text-[9px] font-bold text-white
                                            flex-shrink-0">
                                    {{ $heroPost->author?->initials ?? 'IN' }}
                                </div>
                                <span class="text-cream/50 text-xs">
                                    {{ $heroPost->author?->name ?? 'Inkwell' }}
                                    · {{ $heroPost->reading_time }} min read
                                    · {{ format_number($heroPost->views_count) }} views
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     SECTION 2 — FEATURED POSTS
     Variable: $featuredPosts → Collection (is_featured = true)
     Relation: author (via user_id), category, tags
     ════════════════════════════════════════════════════════ --}}
@if($featuredPosts->isNotEmpty())
<section class="max-w-[1200px] mx-auto px-6 md:px-8 py-14">

    {{-- Section header --}}
    <div class="flex items-center justify-between mb-7">
        <div>
            <h2 class="font-display text-2xl md:text-3xl font-bold
                        tracking-tight text-ink">
                Featured Articles
            </h2>
            <p class="text-sm text-gray-400 mt-1">
                Hand-picked by our editors
            </p>
        </div>
        <a href="{{ route('posts.index') }}"
           class="text-sm font-semibold text-amber hover:underline
                  flex items-center gap-1">
            View all
            <svg width="14" height="14" fill="none" stroke="currentColor"
                 stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- ── Featured grid layout ───────────────────────────
         First post → large (col-span-2)
         Rest posts → small cards
    ──────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- ── Large Featured Post (First) ──────────────── --}}
        @php $mainFeatured = $featuredPosts->first(); @endphp
        <a href="{{ route('posts.show', $mainFeatured->slug) }}"
           class="post-card-link lg:col-span-2">
            <article class="post-card-inner relative rounded-2xl overflow-hidden
                            bg-ink h-full min-h-[340px]">

                {{-- Cover image --}}
                @if($mainFeatured->cover_image)
                    <img src="{{ $mainFeatured->cover_url }}"
                         alt="{{ $mainFeatured->title }}"
                         class="absolute inset-0 w-full h-full object-cover cover-zoom">
                @else
                    {{-- Fallback gradient --}}
                    <div class="absolute inset-0 post-img-gradient-1"></div>
                    <div class="absolute inset-0 flex items-center justify-center
                                font-display text-[7rem] font-bold italic
                                text-white/10 select-none">I</div>
                @endif

                {{-- Dark overlay --}}
                <div class="featured-overlay absolute inset-0"></div>

                {{-- is_featured badge --}}
                @if($mainFeatured->is_featured)
                <div class="absolute top-4 left-4 z-10">
                    <span class="inline-flex items-center gap-1.5 bg-amber text-white
                                 text-[10px] font-bold tracking-widest uppercase
                                 px-3 py-1.5 rounded-full">
                        ⭑ Featured
                    </span>
                </div>
                @endif

                {{-- Content overlay --}}
                <div class="absolute bottom-0 left-0 right-0 p-6 z-10">

                    {{-- Category pill --}}
                    @if($mainFeatured->category)
                    <span class="inline-block text-[10px] font-semibold tracking-widest
                                 uppercase px-3 py-1 rounded-full mb-3 text-white/90"
                          style="background: {{ $mainFeatured->category->color ?? 'rgba(201,136,58,0.7)' }}">
                        {{ $mainFeatured->category->name }}
                    </span>
                    @endif

                    {{-- Title --}}
                    <h3 class="font-display text-white text-xl md:text-2xl font-bold
                                leading-snug tracking-tight mb-3">
                        {{ $mainFeatured->title }}
                    </h3>

                    {{-- Excerpt --}}
                    @if($mainFeatured->excerpt)
                    <p class="text-white/65 text-sm leading-relaxed mb-4 line-clamp-2">
                        {{ $mainFeatured->excerpt }}
                    </p>
                    @endif

                    {{-- Meta row --}}
                    <div class="flex items-center gap-3">

                        {{-- Author avatar --}}
                        @if($mainFeatured->author?->avatar)
                            <img src="{{ $mainFeatured->author->avatar_url }}"
                                 alt="{{ $mainFeatured->author->name }}"
                                 class="w-7 h-7 rounded-full object-cover border border-white/20">
                        @else
                            <div class="w-7 h-7 rounded-full bg-amber flex items-center
                                        justify-center text-[10px] font-bold text-white">
                                {{ $mainFeatured->author?->initials ?? 'IN' }}
                            </div>
                        @endif

                        <span class="text-white/55 text-xs">
                            {{ $mainFeatured->author?->name ?? 'Inkwell' }}
                        </span>
                        <span class="text-white/30 text-xs">·</span>
                        <span class="text-white/55 text-xs">
                            {{ $mainFeatured->reading_time }} min read
                        </span>
                        <span class="text-white/30 text-xs">·</span>
                        <span class="text-white/55 text-xs">
                            {{ time_ago($mainFeatured->published_at) }}
                        </span>
                    </div>
                </div>
            </article>
        </a>

        {{-- ── Smaller Featured Posts (2nd, 3rd) ────────── --}}
        <div class="flex flex-col gap-5">
            @foreach($featuredPosts->skip(1)->take(2) as $feat)
            <a href="{{ route('posts.show', $feat->slug) }}"
               class="post-card-link flex-1">
                <article class="post-card-inner bg-white border border-black/10
                                rounded-2xl overflow-hidden h-full flex flex-col">

                    {{-- Cover thumbnail --}}
                    <div class="relative overflow-hidden"
                         style="aspect-ratio: 16/8">
                        @if($feat->cover_image)
                            <img src="{{ $feat->cover_url }}"
                                 alt="{{ $feat->title }}"
                                 class="w-full h-full object-cover cover-zoom">
                        @else
                            <div class="w-full h-full
                                        {{ $loop->index === 0 ? 'post-img-gradient-2' : 'post-img-gradient-3' }}">
                            </div>
                        @endif

                        {{-- Category badge on image --}}
                        @if($feat->category)
                        <div class="absolute top-3 left-3">
                            <span class="cat-pill
                                {{ match(strtolower($feat->category->slug ?? '')) {
                                    'design'     => 'cat-design',
                                    'technology' => 'cat-tech',
                                    'code'       => 'cat-code',
                                    'career'     => 'cat-career',
                                    default      => 'cat-product',
                                } }}">
                                {{ $feat->category->name }}
                            </span>
                        </div>
                        @endif
                    </div>

                    {{-- Body --}}
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-display font-semibold text-ink leading-snug
                                   tracking-tight mb-2 text-base flex-1">
                            {{ $feat->title }}
                        </h3>

                        {{-- Meta --}}
                        <div class="flex items-center gap-2 mt-3">
                            <div class="w-5 h-5 rounded-full bg-amber flex items-center
                                        justify-center text-[8px] font-bold text-white
                                        flex-shrink-0">
                                {{ $feat->author?->initials ?? 'IN' }}
                            </div>
                            <span class="text-xs text-gray-400">
                                {{ $feat->author?->name ?? 'Inkwell' }}
                                · {{ $feat->reading_time }} min
                            </span>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach

            {{-- Placeholder if only 1 featured post --}}
            @if($featuredPosts->count() < 2)
            <div class="flex-1 bg-cream-mid rounded-2xl border border-dashed
                         border-cream-deep flex items-center justify-center p-8 text-center">
                <div>
                    <div class="text-3xl mb-2">✍️</div>
                    <p class="text-sm text-gray-400">More featured articles coming soon</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif


{{-- ════════════════════════════════════════════════════════
     SECTION 3 — FILTER BAR + SEARCH
     Variables:
       $categories        → Collection (published_posts_count)
       $activeCategoryId  → ?int
       $searchTerm        → ?string
     ════════════════════════════════════════════════════════ --}}
<section id="categories"
         class="sticky top-[var(--header-height,64px)] z-40
                bg-cream/95 backdrop-blur-sm border-b border-black/10">

    <div class="max-w-[1200px] mx-auto px-6 md:px-8 py-3">
        <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center
                    justify-between">

            {{-- ── Filter pills ──────────────────────────── --}}
            <div class="flex items-center gap-2 flex-wrap">

                {{-- "All" pill --}}
                <a href="{{ route('home') }}"
                   class="filter-pill px-4 py-1.5 rounded-full text-xs font-semibold
                           border border-black/12 text-gray-500 whitespace-nowrap
                           {{ is_null($activeCategoryId) && !$searchTerm ? 'active' : '' }}">
                    All
                </a>

                {{-- Category pills --}}
                @foreach($categories as $cat)
                <a href="{{ route('home', ['category_id' => $cat->id]) }}"
                   class="filter-pill px-4 py-1.5 rounded-full text-xs font-semibold
                           border border-black/12 text-gray-500 whitespace-nowrap
                           {{ (int)$activeCategoryId === (int)$cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                    @if($cat->published_posts_count > 0)
                        <span class="opacity-60 font-normal ml-0.5">
                            ({{ $cat->published_posts_count }})
                        </span>
                    @endif
                </a>
                @endforeach
            </div>

            {{-- ── Search form ───────────────────────────── --}}
            <form method="GET" action="{{ route('home') }}"
                  class="flex items-center gap-2 flex-shrink-0">

                {{-- Preserve active category while searching --}}
                @if($activeCategoryId)
                    <input type="hidden" name="category_id"
                           value="{{ $activeCategoryId }}">
                @endif

                <div class="relative flex items-center">
                    {{-- Search icon --}}
                    <svg class="absolute left-3 text-gray-400 pointer-events-none"
                         width="14" height="14" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>

                    {{-- Input --}}
                    <input id="search-input"
                           type="search"
                           name="search"
                           value="{{ $searchTerm }}"
                           placeholder="Search articles…"
                           autocomplete="off"
                           class="pl-8 pr-8 py-2 text-sm border border-black/12
                                  rounded-lg bg-white outline-none w-52
                                  focus:border-amber focus:ring-0
                                  placeholder:text-gray-400">

                    {{-- Clear button --}}
                    @if($searchTerm)
                    <a href="{{ route('home', $activeCategoryId ? ['category_id' => $activeCategoryId] : []) }}"
                       class="search-clear absolute right-2.5 top-1/2 -translate-y-1/2
                               text-gray-400 hover:text-ink transition-colors">
                        <svg width="12" height="12" fill="none" stroke="currentColor"
                             stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M18 6L6 18M6 6l12 12"/>
                        </svg>
                    </a>
                    @endif
                </div>

                <button type="submit"
                        class="btn-primary text-xs py-2 px-4">
                    Search
                </button>
            </form>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     SECTION 4 — MAIN CONTENT (Posts grid + Sidebar)
     Variables:
       $posts        → LengthAwarePaginator
       $popularPosts → Collection
     ════════════════════════════════════════════════════════ --}}
<section id="posts"
         class="max-w-[1200px] mx-auto px-6 md:px-8 py-12">

    <div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-12">

        {{-- ── LEFT: Post Grid ────────────────────────────── --}}
        <div>

            {{-- Search result / filter heading --}}
            @if($searchTerm || $activeCategoryId)
            <div class="flex items-center justify-between mb-7">
                <div>
                    @if($searchTerm)
                        <h2 class="font-display text-xl font-bold text-ink">
                            Results for
                            <span class="text-amber">"{{ $searchTerm }}"</span>
                        </h2>
                        <p class="text-sm text-gray-400 mt-1">
                            {{ $posts->total() }}
                            {{ Str::plural('article', $posts->total()) }} found
                        </p>
                    @elseif($activeCategoryId)
                        @php
                            $activeCategory = $categories->firstWhere('id', $activeCategoryId);
                        @endphp
                        <h2 class="font-display text-xl font-bold text-ink">
                            {{ $activeCategory?->name ?? 'Category' }}
                        </h2>
                        <p class="text-sm text-gray-400 mt-1">
                            {{ $posts->total() }}
                            {{ Str::plural('article', $posts->total()) }}
                        </p>
                    @endif
                </div>
                <a href="{{ route('home') }}"
                   class="text-xs text-gray-400 hover:text-ink transition-colors
                          flex items-center gap-1 border border-black/10 rounded-lg
                          px-3 py-1.5">
                    <svg width="12" height="12" fill="none" stroke="currentColor"
                         stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                    Clear filter
                </a>
            </div>

            @else
            {{-- Default heading --}}
            <div class="flex items-center justify-between mb-7">
                <div>
                    <h2 class="font-display text-xl font-bold text-ink">
                        Latest Articles
                    </h2>
                    <p class="text-sm text-gray-400 mt-1">
                        {{ $posts->total() }} articles published
                    </p>
                </div>
                {{-- Sort (UI only — extend with query param if needed) --}}
                <div class="text-xs text-gray-400">
                    Sorted by newest first
                </div>
            </div>
            @endif

            {{-- ── Empty state ─────────────────────────────── --}}
            @if($posts->isEmpty())
            <div class="py-20 text-center bg-cream-mid rounded-2xl
                         border border-dashed border-cream-deep">
                <div class="text-5xl mb-4">🔍</div>
                <h3 class="font-display text-xl font-semibold text-ink mb-2">
                    @if($searchTerm)
                        No results for "{{ $searchTerm }}"
                    @else
                        No articles found
                    @endif
                </h3>
                <p class="text-sm text-gray-400 mb-6">
                    @if($searchTerm)
                        Try a different keyword or browse all articles.
                    @else
                        Check back soon — new content is on the way.
                    @endif
                </p>
                <a href="{{ route('home') }}" class="btn-primary text-sm py-2.5 px-6">
                    View all articles
                </a>
            </div>

            @else

            {{-- ── Posts Grid ──────────────────────────────── --}}
            @php
                // {{-- Cover gradient fallbacks: cycles if no cover_image --}}
                $gradients = [
                    'post-img-gradient-1',
                    'post-img-gradient-2',
                    'post-img-gradient-3',
                    'post-img-gradient-4',
                    'post-img-gradient-5',
                    'post-img-gradient-6',
                ];
                $numerals = ['I','II','III','IV','V','VI','VII','VIII','IX'];

                // {{-- Category → CSS class mapping --}}
                $catClassMap = fn($slug) => match(strtolower($slug ?? '')) {
                    'design'     => 'cat-design',
                    'technology', 'tech' => 'cat-tech',
                    'code', 'coding', 'engineering' => 'cat-code',
                    'career'     => 'cat-career',
                    default      => 'cat-product',
                };
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($posts as $index => $post)
                <a href="{{ route('posts.show', $post->slug) }}"
                   class="post-card-link">
                    <article class="post-card-inner bg-white border border-black/10
                                    rounded-2xl overflow-hidden h-full flex flex-col">

                        {{-- ── Cover image ──────────────────── --}}
                        <div class="relative overflow-hidden"
                             style="aspect-ratio: 16/9">

                            @if($post->cover_image)
                                {{-- Real image from storage --}}
                                <img src="{{ $post->cover_url }}"
                                     alt="{{ $post->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover cover-zoom">
                            @else
                                {{-- Gradient fallback --}}
                                <div class="w-full h-full {{ $gradients[$index % count($gradients)] }}">
                                </div>
                                {{-- Roman numeral watermark --}}
                                <div class="absolute inset-0 flex items-center justify-center
                                            font-display text-6xl font-bold italic
                                            text-white/15 select-none pointer-events-none">
                                    {{ $numerals[$index % count($numerals)] }}
                                </div>
                            @endif

                            {{-- Featured badge --}}
                            @if($post->is_featured)
                            <div class="absolute top-3 right-3">
                                <span class="bg-amber text-white text-[9px] font-bold
                                             tracking-wider uppercase px-2 py-1 rounded-full">
                                    ⭑ Featured
                                </span>
                            </div>
                            @endif

                            {{-- Category pill over image --}}
                            @if($post->category)
                            <div class="absolute bottom-3 left-3">
                                <span class="cat-pill {{ $catClassMap($post->category->slug) }}">
                                    {{ $post->category->name }}
                                </span>
                            </div>
                            @endif
                        </div>

                        {{-- ── Card body ────────────────────── --}}
                        <div class="p-5 flex flex-col flex-1">

                            {{-- Title --}}
                            <h3 class="font-display font-semibold text-ink leading-snug
                                       tracking-tight text-[1.05rem] mb-2 flex-1
                                       group-hover:text-amber transition-colors">
                                {{ $post->title }}
                            </h3>

                            {{-- Excerpt --}}
                            @if($post->excerpt)
                            <p class="text-sm text-gray-500 leading-relaxed
                                       mb-3 line-clamp-2">
                                {{ $post->excerpt }}
                            </p>
                            @else
                            <p class="text-sm text-gray-500 leading-relaxed
                                       mb-3 line-clamp-2">
                                {{ excerpt($post->content, 120) }}
                            </p>
                            @endif

                            {{-- Tags --}}
                            @if($post->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5 mb-3">
                                @foreach($post->tags->take(3) as $tag)
                                <span class="text-[11px] font-medium px-2 py-0.5
                                             bg-cream-mid text-gray-500 rounded-full">
                                    #{{ $tag->name }}
                                </span>
                                @endforeach
                            </div>
                            @endif

                            {{-- Divider --}}
                            <div class="border-t border-black/6 pt-3 mt-auto">
                                <div class="flex items-center justify-between">

                                    {{-- Author --}}
                                    <div class="flex items-center gap-2">
                                        @if($post->author?->avatar)
                                            <img src="{{ $post->author->avatar_url }}"
                                                 alt="{{ $post->author->name }}"
                                                 class="w-6 h-6 rounded-full object-cover">
                                        @else
                                            <div class="w-6 h-6 rounded-full bg-amber
                                                        flex items-center justify-center
                                                        text-[9px] font-bold text-white
                                                        flex-shrink-0">
                                                {{ $post->author?->initials ?? 'IN' }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-xs font-medium text-ink">
                                                {{ $post->author?->name ?? 'Inkwell' }}
                                            </div>
                                            <div class="text-[11px] text-gray-400">
                                                {{ time_ago($post->published_at) }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Reading time + views --}}
                                    <div class="text-right">
                                        <div class="text-xs font-medium text-gray-500">
                                            {{ $post->reading_time }} min read
                                        </div>
                                        <div class="text-[11px] text-gray-400 flex items-center
                                                    gap-1 justify-end">
                                            <svg width="10" height="10" fill="none"
                                                 stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8
                                                         -4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            {{ format_number($post->views_count) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
                @endforeach
            </div>

            {{-- ── Pagination ───────────────────────────────── --}}
            @if($posts->hasPages())
            <div class="mt-10 flex flex-col items-center gap-4">

                {{-- Page info --}}
                <p class="text-sm text-gray-400">
                    Showing
                    <span class="font-medium text-ink">{{ $posts->firstItem() }}</span>
                    –
                    <span class="font-medium text-ink">{{ $posts->lastItem() }}</span>
                    of
                    <span class="font-medium text-ink">{{ $posts->total() }}</span>
                    articles
                </p>

                {{-- Pagination links --}}
                <div class="flex items-center gap-1">

                    {{-- Previous --}}
                    @if($posts->onFirstPage())
                        <span class="px-3 py-2 rounded-lg text-sm text-gray-300
                                     border border-black/8 cursor-not-allowed">
                            ← Prev
                        </span>
                    @else
                        <a href="{{ $posts->previousPageUrl() }}"
                           class="px-3 py-2 rounded-lg text-sm border border-black/12
                                  text-gray-500 hover:border-ink hover:text-ink
                                  transition-colors">
                            ← Prev
                        </a>
                    @endif

                    {{-- Page numbers --}}
                    @foreach($posts->getUrlRange(
                        max(1, $posts->currentPage() - 2),
                        min($posts->lastPage(), $posts->currentPage() + 2)
                    ) as $page => $url)
                        @if($page === $posts->currentPage())
                            <span class="w-9 h-9 rounded-lg text-sm font-semibold
                                         bg-ink text-cream border border-ink
                                         flex items-center justify-center">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="w-9 h-9 rounded-lg text-sm border border-black/12
                                      text-gray-500 hover:border-ink hover:text-ink
                                      flex items-center justify-center transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}"
                           class="px-3 py-2 rounded-lg text-sm border border-black/12
                                  text-gray-500 hover:border-ink hover:text-ink
                                  transition-colors">
                            Next →
                        </a>
                    @else
                        <span class="px-3 py-2 rounded-lg text-sm text-gray-300
                                     border border-black/8 cursor-not-allowed">
                            Next →
                        </span>
                    @endif
                </div>
            </div>
            @endif

            @endif {{-- end $posts->isEmpty() check --}}
        </div>


        {{-- ── RIGHT: Sidebar ──────────────────────────────── --}}
        <aside class="hidden xl:block space-y-8">

            {{-- ── Popular Posts widget ─────────────────────
                 Variable: $popularPosts → Collection
                 Columns used: title, slug, cover_image,
                               views_count, reading_time, user_id
            ──────────────────────────────────────────────────── --}}
            <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

                {{-- Widget header --}}
                <div class="px-5 py-4 border-b border-black/8
                             flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-ink">
                        Trending Now
                    </h3>
                    <span class="text-[11px] text-gray-400 font-medium
                                  uppercase tracking-wider">
                        By views
                    </span>
                </div>

                {{-- List --}}
                <div class="divide-y divide-black/[0.05]">
                    @forelse($popularPosts as $rank => $popular)
                    <a href="{{ route('posts.show', $popular->slug) }}"
                       class="flex items-start gap-4 px-5 py-4
                               hover:bg-cream-mid transition-colors block">

                        {{-- Rank number --}}
                        <div class="rank-number">
                            {{ str_pad($rank + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        {{-- Post info --}}
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-ink leading-snug
                                       line-clamp-2 mb-1.5">
                                {{ $popular->title }}
                            </h4>

                            {{-- Views bar --}}
                            @php
                                $maxViews = $popularPosts->max('views_count') ?: 1;
                                $pct      = round(($popular->views_count / $maxViews) * 100);
                            @endphp
                            <div class="w-full h-1 bg-cream-mid rounded-full mb-1.5">
                                <div class="h-1 bg-amber rounded-full transition-all"
                                     style="width: {{ $pct }}%">
                                </div>
                            </div>

                            <div class="flex items-center gap-2 text-[11px] text-gray-400">
                                <span>{{ format_number($popular->views_count) }} views</span>
                                <span>·</span>
                                <span>{{ $popular->reading_time }} min read</span>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="px-5 py-8 text-center text-sm text-gray-400">
                        No popular posts yet
                    </div>
                    @endforelse
                </div>
            </div>


            {{-- ── Categories widget ────────────────────────
                 Variable: $categories → Collection
                 with published_posts_count
            ──────────────────────────────────────────────────── --}}
            <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

                <div class="px-5 py-4 border-b border-black/8">
                    <h3 class="font-display text-base font-bold text-ink">
                        Browse Topics
                    </h3>
                </div>

                <div class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach($categories as $cat)
                        <a href="{{ route('home', ['category_id' => $cat->id]) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5
                                   rounded-full text-xs font-semibold border
                                   transition-all
                                   {{ (int)$activeCategoryId === (int)$cat->id
                                       ? 'bg-ink text-cream border-ink'
                                       : 'border-black/12 text-gray-600 hover:border-ink hover:text-ink' }}">
                            {{-- Color dot --}}
                            @if($cat->color)
                            <span class="w-2 h-2 rounded-full inline-block flex-shrink-0"
                                  style="background: {{ $cat->color }}">
                            </span>
                            @endif
                            {{ $cat->name }}
                            <span class="opacity-60 font-normal">
                                {{ $cat->published_posts_count }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>


            {{-- ── Newsletter CTA ───────────────────────────── --}}
            <div class="bg-ink rounded-2xl p-6 relative overflow-hidden">

                {{-- BG pattern --}}
                <div class="absolute inset-0 opacity-20"
                     style="background: repeating-linear-gradient(
                         -45deg,transparent,transparent 20px,
                         rgba(201,136,58,0.15) 20px,rgba(201,136,58,0.15) 21px
                     )">
                </div>

                <div class="relative z-10">
                    <div class="text-amber text-2xl mb-3">✉️</div>
                    <h3 class="font-display text-cream text-lg font-bold
                                mb-2 leading-snug">
                        Never miss an article
                    </h3>
                    <p class="text-cream/55 text-sm leading-relaxed mb-4">
                        Get the best stories delivered straight to your inbox every week.
                    </p>
                    <form class="space-y-2" action="#" method="POST">
                        @csrf
                        <input type="email"
                               placeholder="your@email.com"
                               class="w-full px-4 py-2.5 rounded-lg text-sm
                                      bg-white/10 border border-white/15
                                      text-cream placeholder:text-cream/40
                                      outline-none focus:border-amber
                                      transition-colors">
                        <button type="submit"
                                class="btn-amber w-full justify-center py-2.5 text-sm">
                            Subscribe free
                        </button>
                    </form>
                    <p class="text-cream/30 text-[11px] mt-2 text-center">
                        No spam. Unsubscribe anytime.
                    </p>
                </div>
            </div>

        </aside>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     SECTION 5 — BOTTOM CTA STRIP
     ════════════════════════════════════════════════════════ --}}
@guest
<section class="bg-cream-mid border-t border-black/10 py-16">
    <div class="max-w-[600px] mx-auto px-6 md:px-8 text-center">

        <div class="inline-flex items-center gap-2 bg-amber-pale text-amber
                     text-[11px] font-semibold tracking-widest uppercase
                     px-3 py-1.5 rounded-full mb-5">
            <span class="w-1.5 h-1.5 rounded-full bg-amber"></span>
            Join Inkwell
        </div>

        <h2 class="font-display text-3xl md:text-4xl font-bold
                    tracking-tight text-ink mb-4">
            Start writing your story
        </h2>

        <p class="text-gray-500 mb-8 leading-relaxed">
            Join thousands of writers sharing ideas on design, technology,
            and everything in between. Free to start.
        </p>

        <div class="flex flex-wrap gap-3 justify-center">
            <a href="{{ route('register') }}"
               class="btn-primary py-3 px-8 text-sm">
                Create free account →
            </a>
            <a href="{{ route('login') }}"
               class="btn-outline py-3 px-8 text-sm">
                Sign in
            </a>
        </div>
    </div>
</section>
@endguest

@endsection


{{-- ── Page-level scripts ────────────────────────────────── --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── Search input: show clear button dynamically ────────
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const clearBtn = searchInput.parentElement
                .querySelector('.search-clear');
            if (clearBtn) {
                clearBtn.style.display =
                    searchInput.value.length > 0 ? 'flex' : 'none';
            }
        });
    }

    // ── Smooth scroll for anchor links ─────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ── Lazy-load images with IntersectionObserver ─────────
    if ('IntersectionObserver' in window) {
        const imgObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    imgObserver.unobserve(img);
                }
            });
        }, { rootMargin: '100px' });

        document.querySelectorAll('img[data-src]')
            .forEach(img => imgObserver.observe(img));
    }

    // ── Post cards: keyboard accessibility ─────────────────
    document.querySelectorAll('.post-card-link').forEach(card => {
        card.setAttribute('tabindex', '0');
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') card.click();
        });
    });
});
</script>
@endpush
