@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('topbar-actions')
    @can('create', \App\Models\Category::class)
    <a href="{{ route('admin.categories.create') }}"
       class="btn-primary text-xs py-2 px-4">
        + New Category
    </a>
    @endcan
@endsection

@section('content')

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">

    {{-- Toolbar --}}
    <div class="flex items-center justify-between px-5 py-3
                 bg-[#fafaf8] border-b border-black/8">
        <p class="text-xs text-gray-400">
            {{ $categories->total() }} categories total
        </p>
    </div>

    {{-- Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th>Category</th>
                <th>Parent</th>
                <th>Posts</th>
                <th>Color</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                             style="background: {{ $category->color ?? '#c9883a' }}">
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-ink">
                                {{ $category->name }}
                            </p>
                            <p class="text-xs text-gray-400">
                                /{{ $category->slug }}
                            </p>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="text-sm text-gray-500">
                        {{ $category->parent?->name ?? '—' }}
                    </span>
                </td>
                <td>
                    <span class="text-sm font-semibold text-ink">
                        {{ $category->posts_count }}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded border border-black/10"
                             style="background: {{ $category->color ?? '#f5f0e8' }}">
                        </div>
                        <span class="text-xs font-mono text-gray-400">
                            {{ $category->color ?? 'none' }}
                        </span>
                    </div>
                </td>
                <td>
                    <div class="flex gap-1.5">
                        @can('update', $category)
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-semibold
                                   bg-ink text-cream hover:bg-ink/80 transition-colors">
                            Edit
                        </a>
                        @endcan

                        @can('delete', $category)
                        <form method="POST"
                              action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Delete {{ $category->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold
                                           border border-red-200 text-red-500
                                           hover:bg-red-50 transition-colors">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-12 text-gray-400">
                    <div class="text-4xl mb-3">📂</div>
                    <p>No categories yet.</p>
                    <a href="{{ route('admin.categories.create') }}"
                       class="btn-primary text-xs py-2 px-5 mt-3 inline-flex">
                        Create first category
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($categories->hasPages())
    <div class="px-5 py-3 border-t border-black/8 bg-[#fafaf8]">
        {{ $categories->links() }}
    </div>
    @endif
</div>

@endsection
