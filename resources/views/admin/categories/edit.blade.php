@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit: ' . $category->name)

@php $backUrl = route('admin.categories.index'); @endphp

@section('topbar-actions')
    <a href="{{ route('admin.categories.index') }}"
       class="btn-outline text-xs py-2 px-4">Cancel</a>
    <button form="cat-form" type="submit"
            class="btn-primary text-xs py-2 px-4">
        Save Changes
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
<form id="cat-form" method="POST"
      action="{{ route('admin.categories.update', $category) }}">
@csrf
@method('PUT')

<div class="bg-white border border-black/10 rounded-2xl p-6 space-y-4">

    {{-- Stats --}}
    <div class="flex gap-4 p-4 bg-[#f7f6f3] rounded-xl">
        <div class="text-center flex-1">
            <div class="font-display text-2xl font-bold text-ink">
                {{ $category->posts()->count() }}
            </div>
            <div class="text-[11px] text-gray-400">Total Posts</div>
        </div>
        <div class="text-center flex-1">
            <div class="font-display text-2xl font-bold text-ink">
                {{ $category->publishedPosts()->count() }}
            </div>
            <div class="text-[11px] text-gray-400">Published</div>
        </div>
        <div class="text-center flex-1">
            <div class="font-display text-2xl font-bold text-ink">
                {{ $category->children()->count() }}
            </div>
            <div class="text-[11px] text-gray-400">Sub-categories</div>
        </div>
    </div>

    {{-- Name --}}
    <div>
        <label class="form-label">Name <span class="text-red-400">*</span></label>
        <input name="name" type="text"
               value="{{ old('name', $category->name) }}"
               required
               class="form-input @error('name') error @enderror">
        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>

    {{-- Slug --}}
    <div>
        <label class="form-label">Slug</label>
        <input name="slug" type="text"
               value="{{ old('slug', $category->slug) }}"
               class="form-input font-mono text-sm">
    </div>

    {{-- Parent --}}
    <div>
        <label class="form-label">Parent Category</label>
        <select name="parent_id" class="form-select">
            <option value="">None (top-level)</option>
            @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
                    {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                {{ $parent->name }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Description --}}
    <div>
        <label class="form-label">Description</label>
        <textarea name="description" rows="3"
                  class="form-textarea resize-none">{{ old('description', $category->description) }}</textarea>
    </div>

    {{-- Color --}}
    <div>
        <label class="form-label">Color</label>
        <div class="flex items-center gap-3">
            <input type="color" name="color"
                   id="color-picker"
                   value="{{ old('color', $category->color ?? '#c9883a') }}"
                   class="w-10 h-10 rounded-lg border border-black/12 cursor-pointer p-1">
            <input type="text" id="color-hex"
                   value="{{ old('color', $category->color ?? '#c9883a') }}"
                   class="form-input flex-1 font-mono text-sm"
                   oninput="syncColor(this.value)">
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3 pt-2">
        <button type="submit"
                class="btn-primary flex-1 justify-center py-2.5">
            Save Changes
        </button>
        @can('delete', $category)
        <button type="button"
                onclick="deleteCategory()"
                class="btn-outline py-2.5 px-5 text-red-500 border-red-200
                        hover:bg-red-50">
            Delete
        </button>
        @endcan
    </div>
</div>
</form>

@can('delete', $category)
<form id="delete-form" method="POST"
      action="{{ route('admin.categories.destroy', $category) }}">
    @csrf @method('DELETE')
</form>
@endcan
</div>

@endsection

@push('scripts')
<script>
const colorPicker = document.getElementById('color-picker');
const hexInput    = document.getElementById('color-hex');

colorPicker?.addEventListener('input', () => {
    hexInput.value = colorPicker.value;
});

function syncColor(hex) {
    if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
        colorPicker.value = hex;
    }
}

function deleteCategory() {
    if (confirm('Delete this category? Posts will not be deleted.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endpush
