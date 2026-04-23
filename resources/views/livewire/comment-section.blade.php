<div id="comments" class="mt-16">

    {{-- ── Section Header ─────────────────────────────── --}}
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

        {{-- Sort options --}}
        @if($this->totalCount > 0)
        <div class="flex gap-1">
            @foreach(['latest' => 'Latest', 'oldest' => 'Oldest', 'popular' => 'Popular'] as $key => $label)
            <button
                wire:click="changeSort('{{ $key }}')"
                class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-all
                       {{ $sortBy === $key
                           ? 'bg-ink text-cream border-ink'
                           : 'border-black/12 text-gray-400 hover:border-ink hover:text-ink' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>
        @endif
    </div>

    {{-- ── Flash Messages ──────────────────────────────── --}}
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

    {{-- ── Comment Form ─────────────────────────────────── --}}
    <div class="bg-white border border-black/10 rounded-2xl p-6 mb-8">
        <h3 class="text-sm font-bold text-ink mb-4">
            {{ Auth::check() ? 'Leave a comment' : 'Join the discussion' }}
        </h3>

        {{-- Guest fields (not logged in) --}}
        @guest
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">Your Name <span class="text-red-400">*</span></label>
                <input
                    wire:model="guestName"
                    type="text"
                    placeholder="Sarah Chen"
                    class="form-input @error('guestName') border-red-400 @enderror"
                >
                @error('guestName')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label">Email <span class="text-gray-400 font-normal normal-case">(optional)</span></label>
                <input
                    wire:model="guestEmail"
                    type="email"
                    placeholder="sarah@example.com"
                    class="form-input @error('guestEmail') border-red-400 @enderror"
                >
                @error('guestEmail')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        @endguest

        {{-- Logged in user header --}}
        @auth
        <div class="flex items-center gap-3 mb-4">
            <div class="avatar flex-shrink-0">
                {{ Auth::user()->initials }}
            </div>
            <div>
                <p class="text-sm font-semibold text-ink">
                    {{ Auth::user()->name }}
                </p>
                <p class="text-xs text-gray-400">
                    Commenting as yourself
                </p>
            </div>
        </div>
        @endauth

        {{-- Comment textarea --}}
        <div class="relative">
            <textarea
                wire:model="body"
                rows="4"
                placeholder="Share your thoughts…"
                maxlength="1000"
                class="form-textarea w-full resize-none
                       @error('body') border-red-400 @enderror"
            ></textarea>

            {{-- Character count --}}
            <div class="absolute bottom-3 right-3 text-[11px] text-gray-400">
                <span x-data="{ len: 0 }"
                      x-init="$watch('$wire.body', v => len = v.length)">
                    <span x-text="len"></span>/1000
                </span>
            </div>
        </div>

        @error('body')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror

        {{-- Submit row --}}
        <div class="flex items-center justify-between mt-4">
            <p class="text-xs text-gray-400">
                @guest
                    Your comment will be reviewed before publishing.
                @else
                    Be kind and constructive.
                @endguest
            </p>

            <button
                wire:click="submit"
                wire:loading.attr="disabled"
                class="btn-primary text-sm py-2 px-6 flex items-center gap-2"
            >
                {{-- Loading spinner --}}
                <svg wire:loading wire:target="submit"
                     class="animate-spin w-4 h-4"
                     fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>

                <span wire:loading.remove wire:target="submit">
                    Post Comment
                </span>
                <span wire:loading wire:target="submit">
                    Posting…
                </span>
            </button>
        </div>
    </div>

    {{-- ── Comments List ────────────────────────────────── --}}
    {{-- Loading state --}}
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

    {{-- Comments --}}
    <div wire:loading.remove wire:target="changeSort">
        @forelse($this->comments as $comment)
            {{-- Top-level comment --}}
            @livewire('comment-item',
                ['comment' => $comment, 'post' => $post, 'depth' => 0],
                key('comment-' . $comment->id)
            )
        @empty
            {{-- Empty state --}}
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

    {{-- ── Pagination / Load More ───────────────────────── --}}
    @if($this->comments->hasMorePages())
    <div class="text-center mt-6">
        <button
            wire:click="loadMore"
            wire:loading.attr="disabled"
            class="btn-outline text-sm py-2.5 px-8 flex items-center
                   gap-2 mx-auto">
            <svg wire:loading wire:target="loadMore"
                 class="animate-spin w-4 h-4"
                 fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
            <span wire:loading.remove wire:target="loadMore">
                Load more comments
                ({{ $this->comments->total() - $this->comments->lastItem() }} remaining)
            </span>
            <span wire:loading wire:target="loadMore">Loading…</span>
        </button>
    </div>
    @endif

</div>
