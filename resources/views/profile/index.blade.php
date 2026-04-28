@extends('layouts.app')

@section('title', $user->name . ' — Profile')

@section('content')

<div class="max-w-[1100px] mx-auto px-6 md:px-8 py-12">

    {{-- Profile Header --}}
    <div class="bg-ink rounded-2xl overflow-hidden mb-8 relative">
        {{-- Pattern --}}
        <div class="absolute inset-0 opacity-10"
             style="background: repeating-linear-gradient(
                 -45deg,transparent,transparent 20px,
                 rgba(201,136,58,0.3) 20px,rgba(201,136,58,0.3) 21px)">
        </div>

        <div class="relative z-10 p-8 flex flex-col md:flex-row gap-6 items-start">

            {{-- Avatar --}}
            @if($user->avatar)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                 class="w-24 h-24 rounded-2xl object-cover ring-4 ring-white/20 flex-shrink-0">
            @else
            <div class="w-24 h-24 rounded-2xl bg-amber flex items-center
                         justify-center text-3xl font-bold text-white flex-shrink-0">
                {{ $user->initials }}
            </div>
            @endif

            {{-- Info --}}
            <div class="flex-1">
                <div class="flex items-center gap-3 flex-wrap mb-2">
                    <h1 class="font-display text-2xl font-bold text-cream">
                        {{ $user->name }}
                    </h1>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                  bg-amber/20 text-amber-light capitalize">
                        {{ $user->role_label }}
                    </span>
                </div>
                @if($user->bio)
                <p class="text-cream/60 text-sm leading-relaxed max-w-lg">
                    {{ $user->bio }}
                </p>
                @endif

                {{-- Stats --}}
                <div class="flex gap-6 mt-4">
                    @foreach([
                        [$user->posts_count, 'Posts'],
                        [$user->published_posts_count, 'Published'],
                        [format_number($user->posts()->sum('views_count')), 'Views'],
                        [format_number($user->posts()->sum('likes_count')), 'Likes'],
                    ] as [$val, $label])
                    <div>
                        <div class="font-display text-xl font-bold text-cream">
                            {{ $val }}
                        </div>
                        <div class="text-xs text-cream/40 uppercase tracking-wider">
                            {{ $label }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Edit profile link (own profile) --}}
            @auth
            @if(auth()->id() === $user->id)
            <a href="{{ route('profile.edit') }}"
               class="btn-outline text-sm py-2 px-5
                       border-white/20 text-cream hover:bg-white/10">
                ✏️ Edit Profile
            </a>
            @endif
            @endauth
        </div>
    </div>

    {{-- Posts grid --}}
    <div>
        <h2 class="font-display text-xl font-bold text-ink mb-6">
            Articles by {{ $user->name }}
        </h2>

        @if($posts->isEmpty())
        <div class="text-center py-16 bg-cream-mid rounded-2xl border
                     border-dashed border-cream-deep">
            <div class="text-5xl mb-4">✍️</div>
            <p class="text-gray-400">No published articles yet.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <a href="{{ route('posts.show', $post->slug) }}"
               class="post-card group block">
                {{-- Cover --}}
                <div class="aspect-video relative overflow-hidden">
                    @if($post->cover_image)
                    <img src="{{ $post->cover_url }}" alt="{{ $post->title }}"
                         class="w-full h-full object-cover cover-zoom">
                    @else
                    <div class="w-full h-full post-img-gradient-{{($loop->index%6)+1}}"></div>
                    @endif
                    @if($post->category)
                    <div class="absolute bottom-3 left-3">
                        <span class="cat-pill cat-design text-[10px]">
                            {{ $post->category->name }}
                        </span>
                    </div>
                    @endif
                </div>
                {{-- Body --}}
                <div class="p-5">
                    <h3 class="font-display font-semibold text-ink leading-snug
                               text-base mb-2">
                        {{ $post->title }}
                    </h3>
                    <div class="flex items-center justify-between text-xs text-gray-400">
                        <span>{{ time_ago($post->published_at) }}</span>
                        <span>{{ $post->reading_time }} min read</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        @if($posts->hasPages())
        <div class="mt-8 text-center">
            {{ $posts->links() }}
        </div>
        @endif
        @endif
    </div>
</div>

@endsection
