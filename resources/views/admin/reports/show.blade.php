@extends('layouts.admin')

@section('title', 'Review Report')
@section('page-title', 'Review Report')

@php $backUrl = route('admin.reports.index'); @endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5">

    {{-- Left: Report details --}}
    <div class="space-y-4">

        {{-- Report info --}}
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center
                             justify-center text-2xl">
                    {{ $report->reason->icon() }}
                </div>
                <div>
                    <h2 class="font-display text-xl font-bold text-ink">
                        {{ $report->reason->label() }}
                    </h2>
                    <p class="text-sm text-gray-400">
                        Reported {{ time_ago($report->created_at) }}
                    </p>
                </div>
                <span class="ml-auto text-xs font-bold px-3 py-1.5 rounded-full
                              {{ $report->status->badgeClass() }}">
                    {{ $report->status->label() }}
                </span>
            </div>

            {{-- Reporter info --}}
            <div class="grid grid-cols-2 gap-4 mb-5 p-4 bg-[#f7f6f3] rounded-xl">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                        Reporter
                    </p>
                    <p class="text-sm font-semibold text-ink">
                        {{ $report->reporter_name }}
                    </p>
                    @if($report->reporter_email)
                    <p class="text-xs text-gray-400">{{ $report->reporter_email }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                        IP Address
                    </p>
                    <p class="text-sm font-mono text-ink">
                        {{ $report->reporter_ip ?? '—' }}
                    </p>
                </div>
            </div>

            {{-- Description --}}
            @if($report->description)
            <div class="mb-5">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                    Reporter's Description
                </p>
                <div class="bg-[#f7f6f3] border border-black/8 rounded-xl p-4
                             text-sm text-gray-700 leading-relaxed">
                    "{{ $report->description }}"
                </div>
            </div>
            @endif

            {{-- Reported post --}}
            <div class="mb-5">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                    Reported Post
                </p>
                <div class="border border-black/10 rounded-xl overflow-hidden">
                    @if($report->post)
                    <div class="flex gap-4 p-4">
                        @if($report->post->cover_image)
                        <img src="{{ $report->post->cover_url }}"
                             alt="{{ $report->post->title }}"
                             class="w-24 h-16 object-cover rounded-lg flex-shrink-0">
                        @endif
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('posts.show', $report->post->slug) }}"
                               target="_blank"
                               class="font-semibold text-ink hover:text-amber
                                       transition-colors line-clamp-1">
                                {{ $report->post->title }}
                            </a>
                            <p class="text-xs text-gray-400 mt-1">
                                By {{ $report->post->author?->name }}
                                · {{ $report->post->status->label() }}
                                · {{ format_number($report->post->views_count) }} views
                            </p>
                            @if($report->post->excerpt)
                            <p class="text-xs text-gray-500 mt-2 line-clamp-2">
                                {{ $report->post->excerpt }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="p-4 text-sm text-gray-400 text-center">
                        Post has been deleted.
                    </div>
                    @endif
                </div>
            </div>

            {{-- Previous review --}}
            @if($report->reviewed_at)
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                <p class="text-xs font-bold text-blue-700 mb-1">
                    Previously reviewed by {{ $report->reviewer?->name }}
                    · {{ time_ago($report->reviewed_at) }}
                </p>
                @if($report->admin_notes)
                <p class="text-sm text-blue-600">{{ $report->admin_notes }}</p>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="space-y-4">

        {{-- Update status --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-4">Take Action</h3>

            <form method="POST" action="{{ route('admin.reports.update', $report) }}">
            @csrf @method('PATCH')

            <div class="space-y-3">
                <div>
                    <label class="form-label">Update Status</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach(\App\Enums\ReportStatus::cases() as $s)
                        <label class="flex items-center gap-2 p-3 rounded-xl
                                       border cursor-pointer transition-all
                                       {{ $report->status === $s ? 'border-amber bg-amber-pale' : 'border-black/10 hover:border-amber' }}">
                            <input type="radio" name="status"
                                   value="{{ $s->value }}"
                                   {{ $report->status === $s ? 'checked' : '' }}
                                   class="accent-amber">
                            <span class="text-xs font-semibold text-ink">
                                {{ $s->label() }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="form-label">Admin Notes</label>
                    <textarea name="admin_notes" rows="3"
                              class="form-textarea resize-none text-sm"
                              placeholder="Internal notes about this report…">{{ old('admin_notes', $report->admin_notes) }}</textarea>
                </div>

                @if($report->post)
                <label class="flex items-center gap-3 p-3 rounded-xl border
                               border-red-200 cursor-pointer hover:bg-red-50
                               transition-colors">
                    <input type="checkbox" name="archive_post" value="1"
                           class="w-4 h-4 rounded accent-red-500">
                    <div>
                        <p class="text-sm font-semibold text-red-700">
                            Archive post when actioning
                        </p>
                        <p class="text-[11px] text-red-400">
                            Hides the post from public view
                        </p>
                    </div>
                </label>
                @endif

                <button type="submit"
                        class="btn-primary w-full justify-center py-2.5">
                    Save Decision
                </button>
            </div>
            </form>
        </div>

        {{-- Quick actions --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-3">Quick Links</h3>
            <div class="space-y-2">
                @if($report->post)
                <a href="{{ route('posts.show', $report->post->slug) }}"
                   target="_blank"
                   class="flex items-center gap-2 text-sm text-gray-600
                           hover:text-amber transition-colors">
                    <svg width="13" height="13" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    View Post (public)
                </a>

                @can('update', $report->post)
                <a href="{{ route('admin.posts.edit', $report->post) }}"
                   class="flex items-center gap-2 text-sm text-gray-600
                           hover:text-amber transition-colors">
                    <svg width="13" height="13" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Post
                </a>
                @endcan
                @endif

                @if($report->user)
                <a href="{{ route('admin.users.show', $report->user) }}"
                   class="flex items-center gap-2 text-sm text-gray-600
                           hover:text-amber transition-colors">
                    <svg width="13" height="13" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    View Reporter Profile
                </a>
                @endif

                <form method="POST"
                      action="{{ route('admin.reports.destroy', $report) }}"
                      onsubmit="return confirm('Delete this report?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="flex items-center gap-2 text-sm text-red-500
                                    hover:text-red-700 transition-colors">
                        <svg width="13" height="13" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        </svg>
                        Delete Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
