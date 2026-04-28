@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

<div class="max-w-[700px] mx-auto px-6 pt-10 pb-24">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink mb-1">
                Notifications
            </h1>
            <p class="text-sm text-gray-400">
                {{ $unreadCount }} unread
                · {{ $notifications->total() }} total
            </p>
        </div>

        @if($unreadCount > 0)
        <button id="mark-all-btn"
                onclick="markAllRead()"
                class="btn-outline text-xs py-2 px-4">
            ✓ Mark all read
        </button>
        @endif
    </div>

    {{-- Tabs --}}
    <div class="flex gap-0 border-b border-black/10 mb-5">
        @foreach([
            ['' , 'All',      $notifications->total()],
            ['unread','Unread', $unreadCount],
        ] as [$type, $label, $count])
        <a href="{{ route('notifications.index', $type ? ['type' => $type] : []) }}"
           class="px-5 py-2.5 text-sm font-medium border-b-2 -mb-px transition-colors
                  {{ request('type', '') === $type
                      ? 'border-amber text-ink'
                      : 'border-transparent text-gray-400 hover:text-gray-600' }}">
            {{ $label }}
            <span class="ml-1.5 text-[10px] font-bold px-1.5 py-0.5 rounded-full
                          {{ request('type','') === $type
                              ? 'bg-amber text-white'
                              : 'bg-cream-mid text-gray-500' }}">
                {{ $count }}
            </span>
        </a>
        @endforeach
    </div>

    {{-- List --}}
    <div class="space-y-1" id="notification-list">

        @forelse($notifications as $notif)
        @php
            $type = \App\Enums\NotificationType::tryFrom($notif->data['type'] ?? '');
            $isUnread = is_null($notif->read_at);
        @endphp

        <div id="notif-{{ $notif->id }}"
             class="flex gap-4 p-4 rounded-xl cursor-pointer transition-all
                     {{ $isUnread
                         ? 'bg-amber-pale border border-amber/20'
                         : 'hover:bg-cream-mid border border-transparent' }}"
             onclick="markRead('{{ $notif->id }}', '{{ $notif->data['url'] ?? '' }}')">

            {{-- Icon --}}
            <div class="w-10 h-10 rounded-full flex items-center justify-center
                         flex-shrink-0 text-base {{ $type?->bgClass() ?? 'bg-cream-mid' }}">
                {{ $type?->icon() ?? '🔔' }}
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-ink">
                    {{ $notif->data['title'] ?? 'Notification' }}
                </p>
                @if(!empty($notif->data['message']))
                <p class="text-sm text-gray-500 mt-0.5 line-clamp-2">
                    {{ $notif->data['message'] }}
                </p>
                @endif
                <p class="text-[11px] text-gray-400 mt-1.5">
                    {{ time_ago($notif->created_at) }}
                </p>
            </div>

            {{-- Unread dot --}}
            @if($isUnread)
            <div class="w-2 h-2 rounded-full bg-amber flex-shrink-0 mt-2"></div>
            @endif
        </div>

        @empty
        <div class="text-center py-16">
            <div class="text-5xl mb-4">🔔</div>
            <h3 class="font-display text-xl font-semibold text-ink mb-2">
                All caught up!
            </h3>
            <p class="text-sm text-gray-400">
                No notifications yet. Start engaging with content!
            </p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($notifications->hasPages())
    <div class="mt-6 text-center">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;

async function markRead(id, url) {
    const el = document.getElementById(`notif-${id}`);

    try {
        await fetch(`/notifications/${id}/read`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
        });

        // Update UI
        el?.classList.remove(
            'bg-amber-pale', 'border-amber/20'
        );
        el?.classList.add(
            'hover:bg-cream-mid', 'border-transparent'
        );
        el?.querySelector('.w-2.h-2.bg-amber')?.remove();

    } catch(e) {}

    if (url && url !== '') window.location.href = url;
}

async function markAllRead() {
    try {
        await fetch('{{ route("notifications.read-all") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
        });

        document.querySelectorAll('[id^="notif-"]').forEach(el => {
            el.classList.remove('bg-amber-pale', 'border-amber/20');
            el.classList.add('hover:bg-cream-mid', 'border-transparent');
            el.querySelector('.w-2.h-2.bg-amber')?.remove();
        });

        document.getElementById('mark-all-btn')?.remove();
        showToast('✓ All notifications marked as read');
    } catch(e) {}
}
</script>
@endpush
