<div id="comments" class="mt-16">

    {{-- ── Header ─────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="font-display text-2xl font-bold text-ink tracking-tight">
                Comments
            </h2>
            <p class="text-sm text-gray-400 mt-1">
                {{ $this->totalCount }}
                {{ Str::plural('comment', $this->totalCount) }}
            </p>
        </div>

        {{-- Sort --}}
        @if($this->totalCount > 0 && $commentsEnabled)
        <div class="flex gap-1">
            @foreach(['latest' => 'Latest', 'oldest' => 'Oldest', 'popular' => 'Popular'] as $key => $label)
            <button wire:click="changeSort('{{ $key }}')"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium border
                           transition-all
                           {{ $sortBy === $key
                               ? 'bg-ink text-cream border-ink'
                               : 'border-black/12 text-gray-400 hover:border-ink hover:text-ink' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>
        @endif
    </div>

    {{-- ── Flash Messages ──────────────────────────────────── --}}
    @if(session('comment_success'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-green-50 border border-green-200
                 text-green-700 text-sm flex items-center gap-2"
         x-data x-init="setTimeout(() => $el.remove(), 4000)">
        <svg width="14" height="14" fill="none" stroke="currentColor"
             stroke-width="2.5" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        {{ session('comment_success') }}
    </div>
    @endif

    @if(session('comment_pending'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-amber-pale border border-amber/30
                 text-amber text-sm flex items-center gap-2">
        <svg width="14" height="14" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
        </svg>
        {{ session('comment_pending') }}
    </div>
    @endif

    {{-- ── Comments disabled notice ────────────────────────── --}}
    @if(!$commentsEnabled)
    <div class="bg-cream-mid border border-black/10 rounded-2xl p-8 text-center">
        <div class="text-4xl mb-3">🔒</div>
        <h3 class="font-display text-lg font-semibold text-ink mb-1">
            Comments Disabled
        </h3>
        <p class="text-sm text-gray-400">
            Comments are currently disabled for this site.
        </p>
    </div>

    @else

    {{-- ── Comment Form ─────────────────────────────────────── --}}
    @if($this->canComment())
    <div class="bg-white border border-black/10 rounded-2xl p-6 mb-8">
        <h3 class="text-sm font-bold text-ink mb-4">
            {{ Auth::check() ? 'Leave a comment' : 'Join the discussion' }}
        </h3>

        {{-- Guest notice --}}
        @guest
        @if($allowGuestComments)
        <div class="mb-4 px-4 py-3 rounded-xl bg-amber-pale border border-amber/25
                     text-amber text-xs flex items-center gap-2">
            <svg width="12" height="12" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
            You're commenting as a guest.
            <a href="{{ route('login') }}" class="underline font-semibold">Login</a>
            for faster commenting.
        </div>
        @endif
        @endguest

        {{-- Guest fields --}}
        @guest
        @if($allowGuestComments)
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div>
                <label class="form-label">Your Name *</label>
                <input wire:model="guestName" type="text"
                       placeholder="Sarah Chen"
                       class="form-input @error('guestName') border-red-400 @enderror">
                @error('guestName')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label">
                    Email
                    <span class="text-gray-400 font-normal normal-case">(optional)</span>
                </label>
                <input wire:model="guestEmail" type="email"
                       placeholder="sarah@example.com"
                       class="form-input">
            </div>
        </div>
        @endif
        @endguest

        {{-- Logged-in user avatar --}}
        @auth
        <div class="flex items-center gap-3 mb-4">
            <div class="w-9 h-9 rounded-full bg-amber flex items-center
                         justify-center text-sm font-bold text-white flex-shrink-0">
                {{ Auth::user()->initials }}
            </div>
            <div>
                <p class="text-sm font-semibold text-ink">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-400">
                    @if($requireModeration)
                    Comment requires moderation
                    @else
                    Commenting as yourself · auto-approved
                    @endif
                </p>
            </div>
        </div>
        @endauth

        {{-- Textarea --}}
        <div class="relative">
            <textarea wire:model="body" rows="4"
                      placeholder="Share your thoughts…"
                      maxlength="1000"
                      class="form-textarea w-full resize-none
                             @error('body') border-red-400 @enderror">
            </textarea>
            <div class="absolute bottom-3 right-3 text-[11px] text-gray-400"
                 x-data="{ len: 0 }"
                 x-init="$watch('$wire.body', v => len = v.length)">
                <span x-text="len"></span>/1000
            </div>
        </div>

        @error('body')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror

        <div class="flex items-center justify-between mt-4">
            <p class="text-xs text-gray-400">
                @if($requireModeration)
                Your comment will be reviewed before publishing.
                @else
                Comments are published instantly.
                @endif
            </p>

            <button wire:click="submit"
                    wire:loading.attr="disabled"
                    class="btn-primary text-sm py-2 px-6 flex items-center gap-2">
                <svg wire:loading wire:target="submit"
                     class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                <span wire:loading.remove wire:target="submit">Post Comment</span>
                <span wire:loading wire:target="submit">Posting…</span>
            </button>
        </div>
    </div>

    @elseif(!Auth::check())
    {{-- Login prompt --}}
    <div class="bg-white border border-black/10 rounded-2xl p-8 mb-8 text-center">
        <div class="text-4xl mb-3">✍️</div>
        <h3 class="font-display text-lg font-semibold text-ink mb-2">
            Join the discussion
        </h3>
        <p class="text-sm text-gray-400 mb-5">
            Login to leave a comment on this post.
        </p>
        <div class="flex gap-3 justify-center">
            <a href="{{ route('login') }}" class="btn-primary text-sm py-2 px-6">
                Login
            </a>
            <a href="{{ route('register') }}" class="btn-outline text-sm py-2 px-6">
                Create Account
            </a>
        </div>
    </div>
    @endif

    {{-- ── Loading skeleton ────────────────────────────────── --}}
    <div wire:loading.block wire:target="changeSort,loadMore">
        @foreach(range(1,3) as $_)
        <div class="bg-white border border-black/10 rounded-2xl p-5 mb-4 animate-pulse">
            <div class="flex gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-cream-mid flex-shrink-0"></div>
                <div class="flex-1">
                    <div class="h-3 bg-cream-mid rounded w-1/4 mb-2"></div>
                    <div class="h-2 bg-cream-mid rounded w-1/6"></div>
                </div>
            </div>
            <div class="space-y-2">
                <div class="h-3 bg-cream-mid rounded w-full"></div>
                <div class="h-3 bg-cream-mid rounded w-3/4"></div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Comment list ─────────────────────────────────────── --}}
    <div wire:loading.remove wire:target="changeSort">
        @forelse($this->comments as $comment)
        @livewire('comment-item',
            ['comment' => $comment, 'post' => $post, 'depth' => 0],
            key('comment-' . $comment->id)
        )
        @empty
        <div class="text-center py-16 bg-cream-mid rounded-2xl
                     border border-dashed border-cream-deep">
            <div class="text-5xl mb-4">💬</div>
            <h3 class="font-display text-lg font-semibold text-ink mb-2">
                No comments yet
            </h3>
            <p class="text-sm text-gray-400">
                Be the first to share your thoughts!
            </p>
        </div>
        @endforelse
    </div>

    {{-- ── Load more ────────────────────────────────────────── --}}
    @if($this->comments->hasMorePages())
    <div class="text-center mt-6">
        <button wire:click="loadMore"
                wire:loading.attr="disabled"
                class="btn-outline text-sm py-2.5 px-8 flex items-center gap-2 mx-auto">
            <svg wire:loading wire:target="loadMore"
                 class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
            <span wire:loading.remove wire:target="loadMore">
                Load more
                ({{ $this->comments->total() - $this->comments->lastItem() }} remaining)
            </span>
            <span wire:loading wire:target="loadMore">Loading…</span>
        </button>
    </div>
    @endif

    @endif {{-- commentsEnabled --}}
</div>
