@extends('layouts.admin')

@section('title', 'Roles')
@section('page-title', 'Role Management')

@section('topbar-actions')
    @can('create roles')
    <a href="{{ route('admin.roles.create') }}" class="btn-primary text-sm py-2 px-4">
        + New Role
    </a>
    @endcan
@endsection

@section('content')

{{-- Success / Error messages --}}
@if(session('success'))
<div class="mb-5 px-4 py-3 rounded-xl bg-green-50 border border-green-200
            text-green-700 text-sm flex items-center gap-2">
    <span>✓</span> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200
            text-red-700 text-sm">
    {{ session('error') }}
</div>
@endif

{{-- Roles Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

    @foreach($roles as $role)
    <div class="bg-white border border-black/10 rounded-2xl p-5">

        {{-- Role header --}}
        <div class="flex items-start justify-between mb-4">
            <div>
                {{-- Role name --}}
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-display text-lg font-bold text-ink capitalize">
                        {{ $role->name }}
                    </span>

                    {{-- Protected badge --}}
                    @if(in_array($role->name, ['owner','admin','reader']))
                    <span class="text-[10px] font-semibold bg-cream-mid
                                 text-gray-500 px-2 py-0.5 rounded-full">
                        Protected
                    </span>
                    @endif
                </div>

                {{-- User count --}}
                <p class="text-xs text-gray-400">
                    {{ $role->users_count }}
                    {{ Str::plural('user', $role->users_count) }}
                    assigned
                </p>
            </div>

            {{-- Actions --}}
            <div class="flex gap-1">
                @can('edit roles')
                @unless(in_array($role->name, ['owner']))
                <a href="{{ route('admin.roles.edit', $role) }}"
                   class="w-8 h-8 rounded-lg border border-black/10 flex
                           items-center justify-center text-gray-400
                           hover:border-ink hover:text-ink transition-colors">
                    <svg width="13" height="13" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2
                                 h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15
                                 l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </a>
                @endunless
                @endcan

                @can('delete roles')
                @unless(in_array($role->name, ['owner','admin','reader']))
                <form method="POST"
                      action="{{ route('admin.roles.destroy', $role) }}"
                      onsubmit="return confirm('Delete {{ $role->name }} role?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-8 h-8 rounded-lg border border-black/10 flex
                                    items-center justify-center text-gray-400
                                    hover:border-red-400 hover:text-red-500
                                    transition-colors">
                        <svg width="13" height="13" fill="none"
                             stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                        </svg>
                    </button>
                </form>
                @endunless
                @endcan
            </div>
        </div>

        {{-- Permissions count by group --}}
        <div class="space-y-2 mb-4">
            @php
                $rolePerms = $role->permissions->pluck('name');
                $groups    = \App\Enums\Permission::grouped();
            @endphp

            @foreach($groups as $groupName => $groupPerms)
            @php
                $groupPermValues = collect($groupPerms)->map->value;
                $count = $rolePerms->intersect($groupPermValues)->count();
                $total = count($groupPerms);
            @endphp
            @if($count > 0)
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">{{ $groupName }}</span>
                <div class="flex items-center gap-2">
                    {{-- Mini progress --}}
                    <div class="w-16 h-1 bg-cream-mid rounded-full">
                        <div class="h-1 bg-amber rounded-full"
                             style="width: {{ round(($count/$total)*100) }}%">
                        </div>
                    </div>
                    <span class="text-[11px] font-medium text-gray-400">
                        {{ $count }}/{{ $total }}
                    </span>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        {{-- Total permissions --}}
        <div class="pt-3 border-t border-black/8 flex justify-between items-center">
            <span class="text-xs text-gray-400">Total permissions</span>
            <span class="text-sm font-bold text-ink">
                {{ $role->permissions->count() }}
            </span>
        </div>
    </div>
    @endforeach
</div>



{{-- Role Capabilities reference card --}}
<div class="bg-white border border-black/10 rounded-2xl overflow-hidden mt-5">
    <div class="px-5 py-4 border-b border-black/8 bg-[#fafaf8]">
        <h2 class="text-sm font-bold text-ink">Role Access Matrix</h2>
        <p class="text-xs text-gray-400 mt-0.5">
            What each role can do in the system
        </p>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table text-center">
            <thead>
                <tr>
                    <th class="text-left">Capability</th>
                    @foreach(['owner','admin','editor','author','moderator','reader'] as $r)
                    <th class="capitalize">{{ $r }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['Access Dashboard',       [1,1,1,1,1,0]],
                    ['View All Posts',         [1,1,1,0,1,0]],
                    ['Create Posts',           [1,1,1,1,0,0]],
                    ['Edit Own Posts',         [1,1,1,1,0,0]],
                    ['Edit Any Post',          [1,1,1,0,0,0]],
                    ['Delete Own Posts',       [1,1,1,1,0,0]],
                    ['Delete Any Post',        [1,1,0,0,0,0]],
                    ['Publish Posts',          [1,1,1,0,0,0]],
                    ['Manage Categories',      [1,1,1,0,0,0]],
                    ['Manage Tags',            [1,1,1,0,0,0]],
                    ['Manage Users',           [1,1,0,0,0,0]],
                    ['Manage Roles',           [1,0,0,0,0,0]],
                    ['Approve Comments',       [1,1,1,0,1,0]],
                    ['View Reports',           [1,1,0,0,0,0]],
                    ['View Analytics',         [1,1,0,0,0,0]],
                    ['Edit Settings',          [1,1,0,0,0,0]],
                ] as [$cap, $access])
                <tr>
                    <td class="text-left text-sm font-medium text-gray-700">
                        {{ $cap }}
                    </td>
                    @foreach($access as $has)
                    <td>
                        @if($has)
                        <span class="text-green-500 text-base">✓</span>
                        @else
                        <span class="text-gray-200 text-base">—</span>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
