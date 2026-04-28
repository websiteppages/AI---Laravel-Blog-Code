@extends('layouts.admin')

@section('title', 'Create Category')
@section('page-title', 'Create Category')

@php $backUrl = route('admin.categories.index'); @endphp

@section('topbar-actions')
    <a href="{{ route('admin.categories.index') }}"
       class="btn-outline text-xs py-2 px-4">Cancel</a>
    <button form="cat-form" type="submit"
            class="btn-primary text-xs py-2 px-4">
        Create
    </button>
@endsection

@section('content')

@if($errors->any())
<div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
    <ul class="list-disc list-inside space-y-0.5">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
</div>
@endif

<div class="max-w-xl">
<form id="cat-form" method="POST" action="{{ route('admin.categories.store') }}">
@csrf

<div class="bg-white border border-black/10 rounded-2xl p-6 space-y-4">

    {{-- Name --}}
    <div>
        <label class="form-label">Name <span class="text-red-400">*</span></label>
        <input name="name" type="text" value="{{ old('name') }}"
               required autofocus
               placeholder="e.g. Technology"
               oninput="autoSlug(this.value)"
               class="form-input @error('name') error @enderror">
        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>

    {{-- Slug --}}
    <div>
        <label class="form-label">Slug</label>
        <input name="slug" id="slug-field" type="text"
               value="{{ old('slug') }}"
               placeholder="auto-generated"
               class="form-input font-mono text-sm">
    </div>

    {{-- Parent --}}
    <div>
        <label class="form-label">Parent Category</label>
        <select name="parent_id" class="form-select">
            <option value="">None (top-level)</option>
            @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
                    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                {{ $parent->name }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Description --}}
    <div>
        <label class="form-label">Description</label>
        <textarea name="description" rows="3"
                  placeholder="Brief category description…"
                  class="form-textarea resize-none">{{ old('description') }}</textarea>
    </div>

    {{-- Color --}}
    <div>
        <label class="form-label">Color</label>
        <div class="flex items-center gap-3">
            <input type="color" name="color"
                   value="{{ old('color', '#c9883a') }}"
                   class="w-10 h-10 rounded-lg border border-black/12
                           cursor-pointer p-1">
            <input type="text" id="color-hex"
                   value="{{ old('color', '#c9883a') }}"
                   placeholder="#c9883a"
                   class="form-input flex-1 font-mono text-sm"
                   oninput="syncColor(this.value)">
        </div>
    </div>

    {{-- Submit --}}
    <div class="flex gap-3 pt-2">
        <button type="submit"
                class="btn-primary flex-1 justify-center py-2.5">
            Create Category
        </button>
        <a href="{{ route('admin.categories.index') }}"
           class="btn-outline py-2.5 px-5">
            Cancel
        </a>
    </div>
</div>
</form>
</div>

@endsection

@push('scripts')
<script>
function autoSlug(val) {
    const slug = val.toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
    document.getElementById('slug-field').value = slug;
}

const colorInput = document.querySelector('input[type="color"]');
const hexInput   = document.getElementById('color-hex');

colorInput?.addEventListener('input', () => {
    hexInput.value = colorInput.value;
});

function syncColor(hex) {
    if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
        colorInput.value = hex;
    }
}
</script>
@endpush
