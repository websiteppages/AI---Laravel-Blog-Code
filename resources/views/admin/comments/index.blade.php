@extends('layouts.admin')

@section('title', 'Comments')
@section('page-title', 'Comment Management')

@section('page-badge')
@if($pending > 0)
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full
              text-[10px] font-bold bg-red-100 text-red-600">
    {{ $pending }} pending
</span>
@endif
@endsection

@section('content')

{{-- Filters --}}
<form method="GET" id="filter-form">
<div class="flex flex-wrap gap-2 items-center mb-5">

    {{-- Status tabs --}}
    <div class="flex bg-white border border-black/10 rounded-xl overflow-hidden">
        @foreach([
            [''         , 'All',      \App\Models\Comment::count()],
            ['pending'  , 'Pending',  $pending],
            ['approved' , 'Approved', \App\Models\Comment::where('is_approved',true)->count()],
        ] as [$val, $label, $count])
        <a href="{{ route('admin.comments.index', array_merge(request()->except(['status','page']), $val ? ['status' => $val] : [])) }}"
           class="px-4 py-2 text-xs font-semibold transition-colors flex items-center gap-1.5
                  {{ request('status', '') === $val
                      ? 'bg-ink text-cream'
                      : 'text-gray-400 hover:text-ink hover:bg-cream-mid' }}">
            {{ $label }}
            <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold
                          {{ request('status', '') === $val ? 'bg-white/20' : 'bg-cream-mid text-gray-500' }}">
                {{ $count }}
            </span>
        </a>
        @endforeach
    </div>

    {{-- Search --}}
    <div class="flex items-center gap-2 bg-white border border-black/10
                 rounded-xl px-3 py-2 flex-1 max-w-xs">
        <svg width="13" height="13" fill="none" stroke="currentColor"
             stroke-width="2" class="text-gray-400 flex-shrink-0" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <path d="M21 21l-4.35-4.35"/>
        </svg>
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Search comments…"
               class="text-sm bg-transparent border-none outline-none flex-1
                       placeholder:text-gray-400"
               onchange="this.form.submit()">
    </div>

    @if(request()->hasAny(['status','search']))
    <a href="{{ route('admin.comments.index') }}"
       class="btn-outline text-xs py-2 px-3">
        Clear filters
    </a>
    @endif
</div>
</form>

{{-- Bulk action form --}}
<form method="POST" action="{{ route('admin.comments.bulk') }}" id="bulk-form">
@csrf

{{-- Bulk toolbar --}}
<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

    <div class="flex items-center justify-between px-5 py-3
                 bg-[#fafaf8] border-b border-black/8">
        <div class="flex items-center gap-3">
            <input type="checkbox" id="select-all"
                   class="w-4 h-4 rounded accent-amber cursor-pointer"
                   onchange="toggleAll(this)">
            <label for="select-all"
                   class="text-xs font-medium text-gray-500 cursor-pointer select-none">
                <span id="select-label">Select all</span>
            </label>
        </div>

        <div class="flex items-center gap-2" id="bulk-actions" style="display:none!important">
            <span class="text-xs text-gray-400">
                <span id="selected-count">0</span> selected
            </span>
            <button type="button" onclick="bulkApprove()"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold
                           bg-green-500 text-white hover:bg-green-600 transition-colors">
                ✓ Approve
            </button>
            <button type="button" onclick="bulkReject()"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold
                           bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors">
                ✗ Reject
            </button>
            <button type="button" onclick="bulkDelete()"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold
                           border border-red-200 text-red-500 hover:bg-red-50 transition-colors">
                Delete
            </button>
        </div>

        <input type="hidden" name="action" id="bulk-action-input">
    </div>

    {{-- Comment rows --}}
    <div class="divide-y divide-black/[0.04]">

        @forelse($comments as $comment)
        <div class="flex gap-3 px-5 py-4 hover:bg-[#fafaf8] transition-colors
                     {{ !$comment->is_approved ? 'bg-amber-pale/20' : '' }}"
             id="comment-row-{{ $comment->id }}">

            {{-- Checkbox --}}
            <input type="checkbox"
                   name="comment_ids[]"
                   value="{{ $comment->id }}"
                   class="comment-check w-4 h-4 rounded accent-amber
                          cursor-pointer flex-shrink-0 mt-1"
                   onchange="updateBulkBar()">

            {{-- Avatar --}}
            @if($comment->user?->avatar)
            <img src="{{ $comment->user->avatar_url }}"
                 alt="{{ $comment->author_name }}"
                 class="w-9 h-9 rounded-full object-cover flex-shrink-0">
            @else
            <div class="w-9 h-9 rounded-full flex-shrink-0 flex items-center
                         justify-center text-sm font-bold text-white bg-amber">
                {{ strtoupper(substr($comment->author_name, 0, 1)) }}
            </div>
            @endif

            {{-- Content --}}
            <div class="flex-1 min-w-0">

                {{-- Header --}}
                <div class="flex items-center flex-wrap gap-2 mb-1.5">
                    <span class="text-sm font-semibold text-ink">
                        {{ $comment->author_name }}
                    </span>

                    {{-- Status badge --}}
                    <span id="status-badge-{{ $comment->id }}"
                          class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                  {{ $comment->is_approved
                                      ? 'bg-green-50 text-green-700'
                                      : 'bg-amber-pale text-amber' }}">
                        {{ $comment->is_approved ? '✓ Approved' : '⏳ Pending' }}
                    </span>

                    @if($comment->parent_id)
                    <span class="text-[10px] bg-blue-50 text-blue-600
                                  px-2 py-0.5 rounded-full font-medium">
                        ↩ Reply
                    </span>
                    @endif

                    @if(!$comment->user_id)
                    <span class="text-[10px] bg-cream-mid text-gray-500
                                  px-2 py-0.5 rounded-full font-medium">
                        Guest
                    </span>
                    @endif

                    <span class="text-xs text-gray-400 ml-auto">
                        {{ time_ago($comment->created_at) }}
                    </span>
                </div>

                {{-- Body --}}
                <p class="text-sm text-gray-700 leading-relaxed mb-2 line-clamp-2">
                    {{ $comment->body }}
                </p>

                {{-- Meta --}}
                <div class="flex items-center gap-3 text-xs text-gray-400 flex-wrap">
                    <span>On:</span>
                    <a href="{{ route('posts.show', $comment->post?->slug ?? '#') }}"
                       target="_blank"
                       class="text-amber hover:underline font-medium max-w-[200px] truncate">
                        {{ $comment->post?->title ?? 'Deleted post' }}
                    </a>
                    <span>·</span>
                    <span>👍 {{ $comment->likes_count }}</span>
                    <span>👎 {{ $comment->dislikes_count }}</span>

                    @if($comment->guest_email)
                    <span>· {{ $comment->guest_email }}</span>
                    @endif
                </div>
            </div>

            {{-- Action buttons --}}
            <div class="flex flex-col gap-1.5 flex-shrink-0">

                {{-- Approve / Reject toggle --}}
                @if(!$comment->is_approved)
                <button type="button"
                        onclick="approveComment({{ $comment->id }}, this)"
                        data-comment-id="{{ $comment->id }}"
                        class="approve-btn px-3 py-1.5 rounded-lg text-xs
                               font-semibold bg-green-500 text-white
                               hover:bg-green-600 transition-colors whitespace-nowrap">
                    ✓ Approve
                </button>
                @else
                <button type="button"
                        onclick="rejectComment({{ $comment->id }}, this)"
                        data-comment-id="{{ $comment->id }}"
                        class="reject-btn px-3 py-1.5 rounded-lg text-xs
                               font-semibold bg-gray-100 text-gray-600
                               hover:bg-gray-200 transition-colors whitespace-nowrap">
                    ✗ Reject
                </button>
                @endif

                {{-- Delete --}}
                <button type="button"
                        onclick="deleteComment({{ $comment->id }}, this)"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold
                               border border-red-200 text-red-500
                               hover:bg-red-50 transition-colors whitespace-nowrap">
                    Delete
                </button>
            </div>
        </div>

        @empty

        <div class="px-5 py-20 text-center">
            <div class="text-5xl mb-4">
                {{ request('status') === 'pending' ? '🎉' : '💬' }}
            </div>
            <h3 class="font-display text-lg font-semibold text-ink mb-2">
                @if(request('status') === 'pending')
                    All caught up! No pending comments.
                @else
                    No comments found.
                @endif
            </h3>
            <p class="text-sm text-gray-400">
                @if(request()->hasAny(['status','search']))
                    Try adjusting your filters.
                @endif
            </p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($comments->hasPages())
    <div class="px-5 py-3 border-t border-black/8 bg-[#fafaf8]
                 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Showing {{ $comments->firstItem() }}–{{ $comments->lastItem() }}
            of {{ $comments->total() }}
        </p>
        {{ $comments->withQueryString()->links() }}
    </div>
    @endif
</div>

</form>
@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// ── Approve single comment (AJAX) ─────────────────────────────
async function approveComment(id, btn) {
    btn.disabled    = true;
    btn.textContent = '…';

    try {
        const res = await fetch(`/admin/comments/${id}/approve`, {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept'      : 'application/json',
            },
        });

        if (!res.ok) throw new Error('Failed');

        // Update badge
        const badge = document.getElementById(`status-badge-${id}`);
        if (badge) {
            badge.textContent = '✓ Approved';
            badge.className   = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-green-50 text-green-700';
        }

        // Swap button to Reject
        btn.textContent = '✗ Reject';
        btn.className   = btn.className
            .replace('bg-green-500 text-white hover:bg-green-600', '')
            .trim() + ' bg-gray-100 text-gray-600 hover:bg-gray-200';
        btn.onclick = () => rejectComment(id, btn);

        // Remove pending highlight
        document.getElementById(`comment-row-${id}`)
                ?.classList.remove('bg-amber-pale/20');

        showToast('✓ Comment approved');

    } catch (e) {
        btn.disabled    = false;
        btn.textContent = '✓ Approve';
        showToast('Failed to approve. Please try again.');
    }
}

// ── Reject single comment (AJAX) ──────────────────────────────
async function rejectComment(id, btn) {
    btn.disabled    = true;
    btn.textContent = '…';

    try {
        const res = await fetch(`/admin/comments/${id}/reject`, {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept'      : 'application/json',
            },
        });

        if (!res.ok) throw new Error('Failed');

        // Update badge
        const badge = document.getElementById(`status-badge-${id}`);
        if (badge) {
            badge.textContent = '⏳ Pending';
            badge.className   = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-pale text-amber';
        }

        // Swap button to Approve
        btn.textContent = '✓ Approve';
        btn.className   = btn.className
            .replace('bg-gray-100 text-gray-600 hover:bg-gray-200', '')
            .trim() + ' bg-green-500 text-white hover:bg-green-600';
        btn.onclick = () => approveComment(id, btn);

        // Add pending highlight
        document.getElementById(`comment-row-${id}`)
                ?.classList.add('bg-amber-pale/20');

        showToast('Comment rejected');

    } catch (e) {
        btn.disabled    = false;
        btn.textContent = '✗ Reject';
        showToast('Failed to reject. Please try again.');
    }
}

// ── Delete single comment (AJAX) ──────────────────────────────
async function deleteComment(id, btn) {
    if (!confirm('Delete this comment permanently?')) return;

    btn.disabled    = true;
    btn.textContent = '…';

    try {
        const res = await fetch(`/admin/comments/${id}`, {
            method : 'DELETE',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept'      : 'application/json',
            },
        });

        if (!res.ok) throw new Error('Failed');

        // Animate out
        const row = document.getElementById(`comment-row-${id}`);
        if (row) {
            row.style.transition = 'opacity 0.3s, transform 0.3s';
            row.style.opacity    = '0';
            row.style.transform  = 'translateX(-10px)';
            setTimeout(() => row.remove(), 300);
        }

        showToast('Comment deleted');

    } catch (e) {
        btn.disabled    = false;
        btn.textContent = 'Delete';
        showToast('Failed to delete.');
    }
}

// ── Select all ────────────────────────────────────────────────
function toggleAll(checkbox) {
    document.querySelectorAll('.comment-check')
            .forEach(c => c.checked = checkbox.checked);
    updateBulkBar();
    document.getElementById('select-label').textContent =
        checkbox.checked ? 'Deselect all' : 'Select all';
}

// ── Bulk bar visibility ────────────────────────────────────────
function updateBulkBar() {
    const checked = document.querySelectorAll('.comment-check:checked');
    const bar     = document.getElementById('bulk-actions');
    const count   = document.getElementById('selected-count');

    if (checked.length > 0) {
        bar.style.removeProperty('display');
        bar.style.display = 'flex';
        count.textContent = checked.length;
    } else {
        bar.style.display = 'none!important';
        bar.style.setProperty('display', 'none', 'important');
    }
}

// ── Bulk submit helpers ───────────────────────────────────────
function bulkSubmit(action) {
    const checked = document.querySelectorAll('.comment-check:checked');
    if (checked.length === 0) {
        alert('Please select at least one comment.');
        return;
    }
    if (action === 'delete' &&
        !confirm(`Delete ${checked.length} comment(s)?`)) return;

    document.getElementById('bulk-action-input').value = action;
    document.getElementById('bulk-form').submit();
}

function bulkApprove() { bulkSubmit('approve'); }
function bulkReject()  { bulkSubmit('reject'); }
function bulkDelete()  { bulkSubmit('delete'); }
</script>
@endpush
