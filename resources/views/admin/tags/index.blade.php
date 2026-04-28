@extends('layouts.admin')

@section('title', 'Tags')
@section('page-title', 'Tags')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-5">

    {{-- Tags table --}}
    <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

        <div class="px-5 py-3 bg-[#fafaf8] border-b border-black/8">
            <p class="text-xs text-gray-400">
                {{ $tags->total() }} tags total
            </p>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Tag</th>
                    <th>Slug</th>
                    <th>Color</th>
                    <th>Posts</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tags as $tag)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            @if($tag->color)
                            <span class="w-3 h-3 rounded-full flex-shrink-0"
                                  style="background: {{ $tag->color }}">
                            </span>
                            @endif
                            <span class="text-sm font-semibold text-ink">
                                {{ $tag->name }}
                            </span>
                        </div>
                    </td>
                    <td class="text-xs font-mono text-gray-400">
                        {{ $tag->slug }}
                    </td>
                    <td>
                        @if($tag->color)
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 rounded border border-black/10"
                                 style="background: {{ $tag->color }}">
                            </div>
                            <span class="text-xs font-mono text-gray-400">
                                {{ $tag->color }}
                            </span>
                        </div>
                        @else
                        <span class="text-xs text-gray-300">—</span>
                        @endif
                    </td>
                    <td class="text-sm font-semibold text-ink">
                        {{ $tag->posts_count }}
                    </td>
                    <td>
                        @can('delete tags')
                        <form method="POST"
                              action="{{ route('admin.tags.destroy', $tag) }}"
                              onsubmit="return confirm('Delete tag {{ $tag->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold
                                           border border-red-200 text-red-500
                                           hover:bg-red-50 transition-colors">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-gray-400 text-sm">
                        <div class="text-4xl mb-2">🏷</div>
                        <p>No tags yet. Create your first tag →</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($tags->hasPages())
        <div class="px-5 py-3 border-t border-black/8 bg-[#fafaf8]">
            {{ $tags->withQueryString()->links() }}
        </div>
        @endif
    </div>

    {{-- Create tag form --}}
    @can('create tags')
    <div>
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-4">Create New Tag</h3>

            @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200
                         text-green-700 text-sm">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200
                         text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.tags.store') }}">
            @csrf

            <div class="space-y-3">
                <div>
                    <label class="form-label">Tag Name *</label>
                    <input name="name" type="text"
                           value="{{ old('name') }}"
                           required
                           placeholder="e.g. Laravel, Design, AI"
                           class="form-input @error('name') error @enderror">
                </div>

                <div>
                    <label class="form-label">Color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color"
                               id="tag-color-picker"
                               value="{{ old('color', '#c9883a') }}"
                               class="w-10 h-10 rounded-lg border border-black/12
                                       cursor-pointer p-1">
                        <input type="text"
                               id="tag-color-hex"
                               value="{{ old('color', '#c9883a') }}"
                               class="form-input flex-1 font-mono text-sm"
                               placeholder="#c9883a"
                               oninput="syncTagColor(this.value)">
                    </div>
                </div>

                {{-- Color presets --}}
                <div>
                    <p class="text-[11px] text-gray-400 mb-2">Quick colors:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach([
                            '#ef3b2d','#777bb4','#f7df1e','#3178c6',
                            '#42b883','#38bdf8','#264de4','#2496ed',
                            '#f05032','#dc382d','#c9883a','#20c997',
                        ] as $color)
                        <button type="button"
                                onclick="setTagColor('{{ $color }}')"
                                style="background: {{ $color }}"
                                class="w-6 h-6 rounded-full border-2 border-transparent
                                        hover:border-ink transition-all">
                        </button>
                        @endforeach
                    </div>
                </div>

                <button type="submit"
                        class="btn-primary w-full justify-center py-2.5 text-sm">
                    + Create Tag
                </button>
            </div>
            </form>
        </div>

        {{-- Popular tags cloud --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5 mt-4">
            <h3 class="text-sm font-bold text-ink mb-3">Tag Cloud</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($tags->take(20) as $tag)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5
                              rounded-full text-xs font-medium text-white
                              cursor-default"
                      style="background: {{ $tag->color ?? '#6b7c6e' }}">
                    {{ $tag->name }}
                    <span class="opacity-70">({{ $tag->posts_count }})</span>
                </span>
                @endforeach
            </div>
        </div>
    </div>
    @endcan
</div>

@endsection

@push('scripts')
<script>
const tagPicker = document.getElementById('tag-color-picker');
const tagHex    = document.getElementById('tag-color-hex');

tagPicker?.addEventListener('input', () => {
    tagHex.value = tagPicker.value;
});

function syncTagColor(hex) {
    if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
        tagPicker.value = hex;
    }
}

function setTagColor(color) {
    tagPicker.value = color;
    tagHex.value    = color;
}
</script>
@endpush
