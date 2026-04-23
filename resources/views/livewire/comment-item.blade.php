<div class="mb-3" id="comment-{{ $comment->id }}">

    {{-- ── Comment Card ──────────────────────────────── --}}
    <div class="bg-white border rounded-2xl p-4 md:p-5
                {{ $depth > 0
                    ? 'border-black/8 bg-[#fafaf8]'
                    : 'border-black/10' }}">

        {{-- ── Header ───────────────────────────────── --}}
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="flex items-center gap-3">

                {{-- Avatar --}}
                @if($comment->user?->avatar)
                <img src="{{ $comment->user->avatar_url }}"
                     alt="{{ $comment->author_name }}"
                     class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                @else
                <div class="w-9 h-9 rounded-full flex items-center justify-center
                             text-sm font-bold text-white flex-shrink-0
                             {{ $comment->user_id ? 'bg-amber' : 'bg-gray-300' }}">
                    {{ strtoupper(substr($comment->author_name, 0, 1)) }}
                </div>
                @endif

                <div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="text-sm font-semibold text-ink">
                            {{ $comment->author_name }}
                        </span>

                        @if($comment->user_id === $post->user_id)
                        <span class="text-[10px] font-bold bg-amber text-white
                                      px-2 py-0.5 rounded-full">
                            Author
                        </span>
                        @endif

                        @if(!$comment->user_id)
                        <span class="text-[10px] bg-cream-mid text-gray-500
                                      px-2 py-0.5 rounded-full font-medium">
                            Guest
                        </span>
                        @endif
                    </div>
                    <p class="text-[11px] text-gray-400">
                        {{ time_ago($comment->created_at) }}
                        @if($comment->updated_at->gt($comment->created_at->addMinute()))
                        · <em>edited</em>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Actions dropdown --}}
            @if($this->canEdit() || $this->canDelete())
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false"
                        class="w-7 h-7 rounded-lg flex items-center justify-center
                               text-gray-400 hover:bg-cream-mid hover:text-ink
                               transition-colors flex-shrink-0">
                    <svg width="14" height="14" fill="currentColor"
                         viewBox="0 0 24 24">
                        <circle cx="12" cy="5"  r="1.5"/>
                        <circle cx="12" cy="12" r="1.5"/>
                        <circle cx="12" cy="19" r="1.5"/>
                    </svg>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 top-8 z-20 w-32 bg-white border
                             border-black/10 rounded-xl shadow-lg overflow-hidden"
                     style="display:none">

                    @if($this->canEdit())
                    <button wire:click="startEdit"
                            @click="open = false"
                            class="w-full text-left flex items-center gap-2
                                   px-3 py-2.5 text-sm text-gray-600
                                   hover:bg-cream-mid transition-colors">
                        <svg width="13" height="13" fill="none"
                             stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2
                                     h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15
                                     l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Edit
                    </button>
                    @endif

                    @if($this->canDelete())
                    <button wire:click="confirmDelete"
                            @click="open = false"
                            class="w-full text-left flex items-center gap-2
                                   px-3 py-2.5 text-sm text-red-500
                                   hover:bg-red-50 transition-colors">
                        <svg width="13" height="13" fill="none"
                             stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        </svg>
                        Delete
                    </button>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- ── Body ──────────────────────────────────── --}}
        @if($isEditing)
        <div class="mb-3">
            <textarea wire:model="editBody"
                      rows="3"
                      class="form-textarea w-full resize-none text-sm">
            </textarea>
            @error('editBody')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
            <div class="flex gap-2 mt-2.5">
                <button wire:click="saveEdit"
                        wire:loading.attr="disabled"
                        class="btn-primary text-xs py-1.5 px-4">
                    <span wire:loading.remove wire:target="saveEdit">Save</span>
                    <span wire:loading wire:target="saveEdit">Saving…</span>
                </button>
                <button wire:click="cancelEdit"
                        class="btn-outline text-xs py-1.5 px-4">
                    Cancel
                </button>
            </div>
        </div>
        @else
        <p class="text-sm text-gray-700 leading-relaxed mb-3 whitespace-pre-line">
            {{ $comment->body }}
        </p>
        @endif

        {{-- ── Delete confirm ─────────────────────────── --}}
        @if($showDeleteConfirm)
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-3">
            <p class="text-sm text-red-700 font-semibold mb-3">
                Delete this comment permanently?
            </p>
            <div class="flex gap-2">
                <button wire:click="deleteComment"
                        wire:loading.attr="disabled"
                        class="px-4 py-1.5 rounded-lg bg-red-500 text-white
                               text-xs font-semibold hover:bg-red-600
                               transition-colors">
                    <span wire:loading.remove wire:target="deleteComment">
                        Yes, delete
                    </span>
                    <span wire:loading wire:target="deleteComment">
                        Deleting…
                    </span>
                </button>
                <button wire:click="cancelDelete"
                        class="btn-outline text-xs py-1.5 px-4">
                    Cancel
                </button>
            </div>
        </div>
        @endif

        {{-- ── Actions Row ─────────────────────────────── --}}
        <div class="flex items-center flex-wrap gap-2 pt-2.5
                     border-t border-black/6">

            {{-- Like --}}
            <button wire:click="react('like')"
                    title="Like this comment"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5
                           rounded-full text-xs font-medium border
                           transition-all
                           {{ $userReaction === 'like'
                               ? 'bg-green-50 border-green-300 text-green-600'
                               : 'border-black/10 text-gray-400 hover:border-green-300 hover:text-green-600' }}">
                <svg width="13" height="13"
                     fill="{{ $userReaction === 'like' ? 'currentColor' : 'none' }}"
                     stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0
                             2-1.7l1.38-9a2 2 0 0 0-2-2.3H14z"/>
                    <path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/>
                </svg>
                {{ $likesCount }}
            </button>

            {{-- Dislike --}}
            <button wire:click="react('dislike')"
                    title="Dislike this comment"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5
                           rounded-full text-xs font-medium border
                           transition-all
                           {{ $userReaction === 'dislike'
                               ? 'bg-red-50 border-red-300 text-red-500'
                               : 'border-black/10 text-gray-400 hover:border-red-300 hover:text-red-500' }}">
                <svg width="13" height="13"
                     fill="{{ $userReaction === 'dislike' ? 'currentColor' : 'none' }}"
                     stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2
                             1.7l-1.38 9a2 2 0 0 0 2 2.3H10z"/>
                    <path d="M17 2h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0
                             0 1-2.33 2H17"/>
                </svg>
                {{ $dislikesCount }}
            </button>

            {{-- Reply button (max depth: 2) --}}
            @if($depth < 2)
            <button wire:click="toggleReply"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5
                           rounded-full text-xs font-medium border
                           transition-all ml-1
                           {{ $showReplyForm
                               ? 'bg-amber-pale border-amber text-amber'
                               : 'border-black/10 text-gray-400 hover:border-amber hover:text-amber' }}">
                <svg width="12" height="12" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2
                             h14a2 2 0 0 1 2 2z"/>
                </svg>
                {{ $showReplyForm ? 'Cancel' : 'Reply' }}
            </button>
            @endif

            {{-- Toggle replies count --}}
            @if($this->replies->isNotEmpty())
            <button wire:click="toggleReplies"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5
                           rounded-full text-xs font-medium border
                           border-black/10 text-gray-400
                           hover:border-ink hover:text-ink
                           transition-all ml-auto">
                <svg width="12" height="12" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24"
                     class="{{ $showReplies ? 'rotate-180' : '' }}
                             transition-transform duration-200">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
                {{ $showReplies ? 'Hide' : 'Show' }}
                {{ $this->replies->count() }}
                {{ Str::plural('reply', $this->replies->count()) }}
            </button>
            @endif
        </div>

        {{-- ── Reply Form ──────────────────────────────── --}}
        @if($showReplyForm)
        <div class="mt-4 pt-4 border-t border-black/8"
             x-data
             x-init="$nextTick(() => $el.querySelector('textarea')?.focus())">

            {{-- Guest fields --}}
            @guest
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <input wire:model="replyGuestName"
                           type="text"
                           placeholder="Your name *"
                           class="form-input text-sm py-2
                                  @error('replyGuestName') border-red-400 @enderror">
                    @error('replyGuestName')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <input wire:model="replyGuestEmail"
                           type="email"
                           placeholder="Email (optional)"
                           class="form-input text-sm py-2">
                </div>
            </div>
            @endguest

            <div class="flex gap-3">

                {{-- User avatar --}}
                @auth
                <div class="w-7 h-7 rounded-full bg-amber flex items-center
                             justify-center text-[9px] font-bold text-white
                             flex-shrink-0 mt-1">
                    {{ Auth::user()->initials }}
                </div>
                @endauth

                <div class="flex-1">
                    {{-- Textarea --}}
                    <textarea wire:model="replyBody"
                              rows="3"
                              placeholder="Write a reply to {{ $comment->author_name }}…"
                              maxlength="1000"
                              class="form-textarea w-full resize-none text-sm
                                     @error('replyBody') border-red-400 @enderror">
                    </textarea>
                    @error('replyBody')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Submit + Cancel --}}
                    <div class="flex items-center gap-2 mt-2">
                        <button wire:click="submitReply"
                                wire:loading.attr="disabled"
                                class="btn-primary text-xs py-2 px-5
                                       flex items-center gap-1.5">
                            <svg wire:loading wire:target="submitReply"
                                 class="animate-spin w-3 h-3" fill="none"
                                 viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12"
                                        r="10" stroke="currentColor"
                                        stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8v8H4z"/>
                            </svg>
                            <span wire:loading.remove wire:target="submitReply">
                                Post Reply
                            </span>
                            <span wire:loading wire:target="submitReply">
                                Posting…
                            </span>
                        </button>

                        <button wire:click="toggleReply"
                                class="btn-outline text-xs py-2 px-4">
                            Cancel
                        </button>

                        {{-- Character count --}}
                        <span class="text-[11px] text-gray-400 ml-auto">
                            {{ strlen($replyBody) }}/1000
                        </span>
                    </div>

                    {{-- Guest pending notice --}}
                    @guest
                    <p class="text-[11px] text-gray-400 mt-2">
                        Your reply will be reviewed before appearing.
                    </p>
                    @endguest
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- ── Nested Replies ──────────────────────────────── --}}
    @if($this->replies->isNotEmpty() && $showReplies)
    <div class="mt-2 space-y-2 ml-6">
        @foreach($this->replies as $reply)
        @livewire(
            'comment-item',
            [
                'comment' => $reply,
                'post'    => $post,
                'depth'   => $depth + 1,
            ],
            key('reply-' . $reply->id . '-' . $reply->updated_at?->timestamp)
        )
        @endforeach
    </div>
    @endif
</div>
