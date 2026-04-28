@extends('layouts.admin')

@section('title', 'Posts')
@section('page-title', 'Posts')

@section('topbar-actions')
    @can('create', \App\Models\Post::class)
    <a href="{{ route('admin.posts.create') }}"
       class="btn-primary text-xs py-2 px-4">
        + New Post
    </a>
    @endcan
@endsection

@section('content')

{{-- Toolbar --}}
<form method="GET" class="flex flex-wrap gap-2 items-center mb-5">
    <div class="flex items-center gap-2 bg-white border border-black/10
                 rounded-xl px-3 py-2 flex-1 max-w-xs">
        <svg width="13" height="13" fill="none" stroke="currentColor"
             stroke-width="2" class="text-gray-400" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <path d="M21 21l-4.35-4.35"/>
        </svg>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search posts…"
               class="text-sm bg-transparent border-none outline-none flex-1">
    </div>

    <select name="status" onchange="this.form.submit()"
            class="form-select text-sm py-2" style="width:auto">
        <option value="">All Status</option>
        @foreach(\App\Enums\PostStatus::cases() as $s)
        <option value="{{ $s->value }}"
                {{ request('status') === $s->value ? 'selected' : '' }}>
            {{ $s->label() }}
        </option>
        @endforeach
    </select>

    @can('edit any post')
    <select name="category_id" onchange="this.form.submit()"
            class="form-select text-sm py-2" style="width:auto">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}"
                {{ request('category_id') == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
        @endforeach
    </select>
    @endcan

    @if(request()->hasAny(['search','status','category_id']))
    <a href="{{route('admin.posts.index')}}" class="btn-outline text-xs py-2 px-3">
        Clear
    </a>
    @endif
</form>

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

    <div class="px-5 py-3 bg-[#fafaf8] border-b border-black/8 flex
                 items-center justify-between">
        <p class="text-xs text-gray-400">
            {{ $posts->total() }} posts
            @if(!auth()->user()->hasPermissionTo('edit any post'))
            · Showing your posts only
            @endif
        </p>
        <div class="flex gap-2 text-xs text-gray-400">
            @foreach(\App\Enums\PostStatus::cases() as $s)
            <span class="status-pill {{ $s->badgeClass() }}">
                {{ \App\Models\Post::where('status', $s->value)
                    ->when(!auth()->user()->hasPermissionTo('edit any post'),
                        fn($q) => $q->where('user_id', auth()->id()))
                    ->count() }}
                {{ $s->label() }}
            </span>
            @endforeach
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Post</th>
                <th>Author</th>
                <th>Status</th>
                <th>Category</th>
                <th>Stats</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                {{-- Title --}}
                <td style="max-width: 280px">
                    <div class="flex items-center gap-3">
                        {{-- Thumbnail --}}
                        <div class="w-12 h-9 rounded-lg overflow-hidden
                                     flex-shrink-0 bg-cream-mid">
                            @if($post->cover_image)
                            <img src="{{ $post->cover_url }}" alt=""
                                 class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center
                                         justify-center text-lg">
                                📝
                            </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink
                                       line-clamp-1">
                                {{ $post->title }}
                            </p>
                            @if($post->is_featured)
                            <span class="text-[10px] font-bold text-amber">
                                ⭑ Featured
                            </span>
                            @endif
                        </div>
                    </div>
                </td>

                {{-- Author --}}
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-amber flex items-center
                                     justify-center text-[9px] font-bold text-white
                                     flex-shrink-0">
                            {{ $post->author?->initials }}
                        </div>
                        <span class="text-xs text-gray-500 truncate max-w-[80px]">
                            {{ $post->author?->name }}
                        </span>
                        {{-- Ownership badge --}}
                        @if($post->user_id === auth()->id())
                        <span class="text-[9px] bg-green-50 text-green-600
                                      px-1.5 py-0.5 rounded-full font-semibold">
                            You
                        </span>
                        @endif
                    </div>
                </td>

                {{-- Status --}}
                <td>
                    <span class="status-pill {{ $post->status->badgeClass() }}">
                        {{ $post->status->label() }}
                    </span>
                </td>

                {{-- Category --}}
                <td>
                    @if($post->category)
                    <span class="inline-flex items-center gap-1.5 text-xs
                                  font-medium text-gray-600">
                        <span class="w-2 h-2 rounded-full flex-shrink-0"
                              style="background:{{ $post->category->color ?? '#c9883a' }}">
                        </span>
                        {{ $post->category->name }}
                    </span>
                    @else
                    <span class="text-xs text-gray-300">—</span>
                    @endif
                </td>

                {{-- Stats --}}
                <td>
                    <div class="text-xs text-gray-400 space-y-0.5">
                        <div class="flex items-center gap-1">
                            <svg width="10" height="10" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            {{ format_number($post->views_count) }}
                        </div>
                        <div class="flex items-center gap-1">
                            <svg width="10" height="10" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67
                                         l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78
                                         l1.06 1.06L12 21.23l7.78-7.78
                                         1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            {{ format_number($post->likes_count) }}
                        </div>
                    </div>
                </td>

                {{-- Date --}}
                <td class="text-xs text-gray-400">
                    {{ $post->published_at
                        ? $post->published_at->format('M j, Y')
                        : $post->created_at->format('M j, Y') }}
                </td>

                {{-- Actions --}}
                <td>
                    <div class="flex items-center gap-1.5">
                        {{-- View --}}
                        @if($post->isPublished())
                        <a href="{{ route('posts.show', $post->slug) }}"
                           target="_blank"
                           title="View post"
                           class="w-7 h-7 rounded-lg border border-black/10 flex
                                   items-center justify-center text-gray-400
                                   hover:border-ink hover:text-ink transition-colors">
                            <svg width="12" height="12" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </a>
                        @endif

                        {{-- Edit — use canEditPost helper --}}
                        @if(auth()->user()->canEditPost($post))
                        <a href="{{ route('admin.posts.edit', $post) }}"
                           title="Edit post"
                           class="w-7 h-7 rounded-lg bg-ink flex items-center
                                   justify-center text-cream hover:bg-ink/80
                                   transition-colors">
                            <svg width="12" height="12" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2
                                         h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15
                                         l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </a>
                        @endif

                        {{-- Delete — use canDeletePost helper --}}
                        @if(auth()->user()->canDeletePost($post))
                        <form method="POST"
                              action="{{ route('admin.posts.destroy', $post) }}"
                              onsubmit="return confirm('Delete this post?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    title="Delete post"
                                    class="w-7 h-7 rounded-lg border border-red-200
                                            flex items-center justify-center
                                            text-red-400 hover:bg-red-50
                                            transition-colors">
                                <svg width="12" height="12" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                </svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-16 text-gray-400">
                    <div class="text-5xl mb-3">📝</div>
                    <p class="text-sm font-medium mb-4">No posts found.</p>
                    @can('create', \App\Models\Post::class)
                    <a href="{{ route('admin.posts.create') }}"
                       class="btn-primary text-sm py-2 px-6 inline-flex">
                        + Create First Post
                    </a>
                    @endcan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($posts->hasPages())
    <div class="px-5 py-3 border-t border-black/8 bg-[#fafaf8]
                 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Showing {{ $posts->firstItem() }}–{{ $posts->lastItem() }}
            of {{ $posts->total() }} posts
        </p>
        {{ $posts->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
