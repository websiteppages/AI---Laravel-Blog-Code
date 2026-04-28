@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Post Reports')

@section('page-badge')
@if($pending > 0)
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full
              text-[10px] font-bold bg-red-100 text-red-600">
    {{ $pending }} pending
</span>
@endif
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-5">
    @foreach([
        ['Total',     $stats['total'],     'bg-gray-50',    'text-gray-700'],
        ['Pending',   $stats['pending'],   'bg-amber-pale', 'text-amber'],
        ['Reviewed',  $stats['reviewed'],  'bg-blue-50',    'text-blue-700'],
        ['Actioned',  $stats['actioned'],  'bg-green-50',   'text-green-700'],
        ['Dismissed', $stats['dismissed'], 'bg-gray-100',   'text-gray-500'],
    ] as [$label, $count, $bg, $color])
    <div class="bg-white border border-black/10 rounded-xl p-4 text-center">
        <div class="font-display text-2xl font-bold {{ $color }}">{{ $count }}</div>
        <div class="text-[11px] text-gray-400 mt-0.5">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="flex flex-wrap gap-2 items-center mb-5">
    <div class="flex bg-white border border-black/10 rounded-xl overflow-hidden">
        @foreach(['', 'pending', 'reviewed', 'actioned', 'dismissed'] as $s)
        <a href="{{ route('admin.reports.index', $s ? ['status' => $s] : []) }}"
           class="px-4 py-2 text-xs font-semibold transition-colors
                  {{ request('status', '') === $s
                      ? 'bg-ink text-cream'
                      : 'text-gray-400 hover:text-ink hover:bg-cream-mid' }}">
            {{ $s ? ucfirst($s) : 'All' }}
        </a>
        @endforeach
    </div>

    <select name="reason"
            onchange="window.location.href='{{ route('admin.reports.index') }}?'+new URLSearchParams({...Object.fromEntries(new URLSearchParams(location.search)),...{reason:this.value}})"
            class="form-select text-xs py-2" style="width:auto">
        <option value="">All Reasons</option>
        @foreach(\App\Enums\ReportReason::cases() as $r)
        <option value="{{ $r->value }}"
                {{ request('reason') === $r->value ? 'selected' : '' }}>
            {{ $r->icon() }} {{ $r->label() }}
        </option>
        @endforeach
    </select>

    @if(request()->hasAny(['status', 'reason']))
    <a href="{{ route('admin.reports.index') }}"
       class="btn-outline text-xs py-2 px-3">Clear</a>
    @endif
</div>

{{-- Table --}}
<form method="POST" action="{{ route('admin.reports.bulk') }}" id="bulk-form">
@csrf

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

    {{-- Bulk bar --}}
    <div class="flex items-center justify-between px-5 py-3
                 bg-[#fafaf8] border-b border-black/8">
        <div class="flex items-center gap-3">
            <input type="checkbox" id="select-all"
                   class="w-4 h-4 rounded accent-amber cursor-pointer"
                   onchange="document.querySelectorAll('.report-check')
                       .forEach(c => c.checked = this.checked);
                       updateBulkBar()">
            <label for="select-all"
                   class="text-xs font-medium text-gray-500 cursor-pointer">
                Select all
            </label>
        </div>

        <div id="bulk-bar" class="hidden items-center gap-2">
            <select name="status" class="form-select text-xs py-1.5"
                    style="width:auto">
                @foreach(\App\Enums\ReportStatus::cases() as $s)
                <option value="{{ $s->value }}">
                    Mark as {{ $s->label() }}
                </option>
                @endforeach
            </select>
            <button type="submit"
                    class="btn-primary text-xs py-1.5 px-4">
                Apply
            </button>
        </div>
    </div>

    {{-- Rows --}}
    <div class="divide-y divide-black/[0.04]">
        @forelse($reports as $report)
        <div class="flex gap-4 px-5 py-4 hover:bg-[#fafaf8] transition-colors">

            <input type="checkbox"
                   name="report_ids[]"
                   value="{{ $report->id }}"
                   class="report-check w-4 h-4 rounded accent-amber mt-1
                          cursor-pointer flex-shrink-0"
                   onchange="updateBulkBar()">

            {{-- Reason icon --}}
            <div class="w-9 h-9 rounded-xl flex-shrink-0 flex items-center
                         justify-center text-base bg-red-50">
                {{ $report->reason->icon() }}
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center flex-wrap gap-2 mb-1.5">
                    {{-- Post link --}}
                    <a href="{{ route('posts.show', $report->post?->slug ?? '#') }}"
                       target="_blank"
                       class="text-sm font-semibold text-ink hover:text-amber
                               transition-colors line-clamp-1">
                        {{ $report->post?->title ?? 'Deleted post' }}
                    </a>

                    {{-- Status badge --}}
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                  {{ $report->status->badgeClass() }}">
                        {{ $report->status->label() }}
                    </span>
                </div>

                <div class="flex items-center gap-3 flex-wrap text-xs text-gray-400 mb-2">
                    <span>{{ $report->reason->icon() }} {{ $report->reason->label() }}</span>
                    <span>·</span>
                    <span>By {{ $report->reporter_name }}</span>
                    <span>·</span>
                    <span>{{ time_ago($report->created_at) }}</span>
                    @if($report->post?->author)
                    <span>·</span>
                    <span>Author: {{ $report->post->author->name }}</span>
                    @endif
                </div>

                @if($report->description)
                <p class="text-xs text-gray-500 bg-[#f7f6f3] rounded-lg
                           px-3 py-2 line-clamp-2">
                    "{{ $report->description }}"
                </p>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex gap-1.5 flex-shrink-0">
                <a href="{{ route('admin.reports.show', $report) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold
                           bg-ink text-cream hover:bg-ink/80 transition-colors">
                    Review
                </a>
            </div>
        </div>
        @empty
        <div class="px-5 py-16 text-center">
            <div class="text-5xl mb-4">🚩</div>
            <h3 class="font-display text-lg font-semibold text-ink mb-2">
                No reports found
            </h3>
            <p class="text-sm text-gray-400">
                {{ request('status') === 'pending' ? 'All caught up!' : 'No reports match your filters.' }}
            </p>
        </div>
        @endforelse
    </div>

    @if($reports->hasPages())
    <div class="px-5 py-3 border-t border-black/8 bg-[#fafaf8]
                 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Showing {{ $reports->firstItem() }}–{{ $reports->lastItem() }}
            of {{ $reports->total() }}
        </p>
        {{ $reports->withQueryString()->links() }}
    </div>
    @endif
</div>
</form>

@endsection

@push('scripts')
<script>
function updateBulkBar() {
    const checked = document.querySelectorAll('.report-check:checked');
    const bar     = document.getElementById('bulk-bar');
    if (checked.length > 0) {
        bar.classList.remove('hidden');
        bar.classList.add('flex');
    } else {
        bar.classList.add('hidden');
        bar.classList.remove('flex');
    }
}
</script>
@endpush
