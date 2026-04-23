@extends('layouts.admin')

@section('title', 'All Posts')
@section('page-title', 'All Posts')

@section('topbar-actions')
    <a href="{{ route('admin.posts.create') }}" class="btn-primary text-sm py-2 px-4">+ New Post</a>
@endsection

@section('content')

{{-- Toolbar --}}
<div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between mb-5">
    <div class="flex items-center gap-2 bg-white border border-black/10 rounded-lg px-3 py-2 w-full sm:max-w-xs">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" placeholder="Search posts…"
               class="text-sm text-ink bg-transparent border-none outline-none flex-1 placeholder:text-gray-400">
    </div>
    <div class="flex gap-2">
        <select class="form-select text-sm py-2 px-3" style="width:auto">
            <option>All Status</option>
            <option>Published</option>
            <option>Draft</option>
            <option>Scheduled</option>
        </select>
        <select class="form-select text-sm py-2 px-3" style="width:auto">
            <option>All Categories</option>
            <option>Design</option>
            <option>Technology</option>
            <option>Career</option>
            <option>Product</option>
            <option>Code</option>
        </select>
    </div>
</div>

{{-- Table --}}
<div class="bg-white border border-black/10 rounded-xl overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:38%">Post</th>
                <th>Author</th>
                <th>Status</th>
                <th>Views</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @php
            $posts = [
                [1,'The Art of Thoughtful Interface Design','Design','post-img-gradient-1','SC','Sarah Chen','published','12,450','Mar 18, 2024'],
                [2,'AI-First Development: Rethinking Engineering','Technology','post-img-gradient-2','MK','Marcus Kim','published','9,870','Mar 15, 2024'],
                [3,'From Maker to Manager: IC to Lead Transition','Career','post-img-gradient-3','AL','Ama Larbi','draft','—','Mar 20, 2024'],
                [4,'Building Products That Last','Product','post-img-gradient-4','RV','Raj Verma','scheduled','—','Mar 25, 2024'],
                [5,'Writing Code Worth Reading','Code','post-img-gradient-5','PT','Priya Tan','published','5,640','Mar 10, 2024'],
            ];
            $statusClasses = [
                'published' => 'status-published',
                'draft'     => 'status-draft',
                'scheduled' => 'status-scheduled',
            ];
            $statusLabels = [
                'published' => '● Published',
                'draft'     => '○ Draft',
                'scheduled' => '◷ Scheduled',
            ];
            @endphp

            @foreach($posts as [$id, $title, $cat, $grad, $initials, $name, $status, $views, $date])
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="{{ $grad }} w-10 h-7 rounded flex-shrink-0"></div>
                        <div>
                            <p class="text-sm font-medium text-ink">{{ $title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $cat }}</p>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="avatar" style="width:24px;height:24px;font-size:9px">{{ $initials }}</div>
                        <span class="text-sm">{{ $name }}</span>
                    </div>
                </td>
                <td>
                    <span class="status-pill {{ $statusClasses[$status] }}">{{ $statusLabels[$status] }}</span>
                </td>
                <td class="text-sm font-medium">{{ $views }}</td>
                <td class="text-xs text-gray-400">{{ $date }}</td>
                <td>
                    <div class="flex gap-1.5">
                        <a href="{{ route('admin.posts.edit', $id) }}"
                           class="px-2.5 py-1 rounded text-xs font-medium bg-ink text-cream
                                  hover:bg-ink-soft transition-colors">Edit</a>
                        <a href="{{ route('posts.show', $id) }}"
                           class="px-2.5 py-1 rounded text-xs font-medium border border-black/12
                                  text-gray-500 hover:border-ink hover:text-ink transition-colors">View</a>
                        <button class="px-2.5 py-1 rounded text-xs font-medium border border-black/12
                                       text-gray-500 hover:border-red-400 hover:text-red-500 transition-colors">Delete</button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="flex items-center justify-between px-5 py-3 bg-[#f7f6f3] border-t border-black/10">
        <span class="text-xs text-gray-400">Showing 1–5 of 42 posts</span>
        <div class="flex gap-1">
            @foreach(['‹', '1', '2', '3', '…', '9', '›'] as $i => $page)
            <button class="w-8 h-8 rounded text-xs font-medium border flex items-center justify-center transition-colors
                           {{ $page === '1'
                               ? 'bg-ink text-cream border-ink'
                               : 'bg-white text-gray-500 border-black/10 hover:border-ink hover:text-ink' }}">
                {{ $page }}
            </button>
            @endforeach
        </div>
    </div>
</div>

@endsection
