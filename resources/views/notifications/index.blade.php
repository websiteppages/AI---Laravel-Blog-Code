@extends('layouts.app')
@section('content')

<div class="max-w-[700px] mx-auto px-6 py-12">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold text-ink">
                Notifications
            </h1>
            <p class="text-sm text-gray-400 mt-1">
                {{ auth()->user()->unreadNotifications()->count() }} unread
            </p>
        </div>

        @if(auth()->user()->unreadNotifications()->count() > 0)
        <button
            id="mark-all-read"
            class="btn-outline text-sm py-2 px-4">
            Mark all read
        </button>
        @endif
    </div>

    {{-- List --}}
    <div class="space-y-1" id="notification-list">

        @forelse($notifications as $notification)
        <div
            id="notif-{{ $notification->id }}"
            class="notif-item {{ is_null($notification->read_at) ? 'unread' : '' }}
                   flex gap-4 p-4 rounded-xl cursor-pointer"
            onclick="markRead('{{ $notification->id }}',
                     '{{ $notification->data['url'] ?? '#' }}')"
        >
            {{-- Icon --}}
            <div class="w-10 h-10 rounded-full flex items-center justify-center
                        flex-shrink-0 text-lg
                        {{ match($notification->data['type'] ?? '') {
                            'post_liked'    => 'bg-red-50',
                            'post_commented'=> 'bg-blue-50',
                            'new_follower'  => 'bg-green-50',
                            'post_published'=> 'bg-amber-pale',
                            default         => 'bg-cream-mid',
                        } }}">
                {{ $notification->data['icon'] ?? '🔔' }}
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-ink">
                    {{ $notification->data['title'] ?? '' }}
                </p>
                <p class="text-sm text-gray-500 mt-0.5 line-clamp-2">
                    {{ $notification->data['message'] ?? '' }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ time_ago($notification->created_at) }}
                </p>
            </div>

            {{-- Unread dot --}}
            @if(is_null($notification->read_at))
            <div class="w-2 h-2 rounded-full bg-amber flex-shrink-0 mt-2"></div>
            @endif
        </div>

        @empty
        <div class="text-center py-16">
            <div class="text-5xl mb-4">🔔</div>
            <p class="text-gray-400">No notifications yet</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($notifications->hasPages())
    <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
</div>

@push('scripts')
<script>
async function markRead(id, url) {
    // Read mark செய்யவும்
    await fetch(`/notifications/${id}/read`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector(
                'meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
    });

    // Unread style remove
    document.getElementById(`notif-${id}`)
            .classList.remove('unread');

    // URL-க்கு navigate
    if (url && url !== '#') window.location.href = url;
}

// Mark all read
document.getElementById('mark-all-read')
    ?.addEventListener('click', async () => {
        await fetch('/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]').content,
            },
        });
        // எல்லா unread styles remove
        document.querySelectorAll('.notif-item.unread')
                .forEach(el => el.classList.remove('unread'));

        document.getElementById('mark-all-read').remove();
    });
</script>
@endpush

@endsection
