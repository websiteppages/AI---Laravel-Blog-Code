<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inkwell') — Professional Blog</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

     @livewireStyles  {{-- ← head-ல் --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-cream min-h-screen">

{{-- ── NAVIGATION ──────────────────────────────────── --}}
<nav class="nav">
    <div class="nav-inner">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="nav-logo">
            Ink<span>well</span>
        </a>

        {{-- Links --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}"
               class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('posts.index') }}"
               class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}">Articles</a>
            <a href="#" class="nav-link">Topics</a>
            <a href="#" class="nav-link">Writers</a>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            {{-- Notification bell --}}
            {{-- @auth
            <a href="{{ route('notifications.index') }}"
               class="relative w-9 h-9 rounded-full flex items-center justify-center
                      bg-cream-mid border border-black/10 hover:bg-cream-deep transition-colors">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-amber text-white
                             text-[9px] font-bold flex items-center justify-center border-2 border-cream">3</span>
            </a>
            @endauth --}}

            @guest
                <a href="{{ route('login') }}" class="btn-outline text-sm py-2 px-4">Sign in</a>
                <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-4">Get Started</a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="btn-primary text-sm py-2 px-4">Dashboard →</a>
                <div class="avatar" title="{{ auth()->user()->name }}">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            @endguest
        </div>
    </div>
</nav>

{{-- ── PAGE CONTENT ─────────────────────────────────── --}}
<main>
    @yield('content')
</main>

{{-- ── FOOTER ──────────────────────────────────────── --}}
<footer class="bg-ink text-cream pt-16 pb-8 mt-20">
    <div class="max-w-[1200px] mx-auto px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">

            {{-- Brand --}}
            <div class="col-span-1 md:col-span-2">
                <div class="nav-logo mb-4" style="color: var(--color-cream)">Ink<span>well</span></div>
                <p class="text-sm text-white/50 leading-7 max-w-sm">
                    A home for thoughtful writing on design, technology, and the human experience of building things that matter.
                </p>
            </div>

            <div>
                <div class="text-[11px] font-semibold tracking-widest uppercase text-white/30 mb-4">Explore</div>
                <div class="flex flex-col gap-2">
                    @foreach(['Articles','Topics','Writers','Newsletter'] as $link)
                        <a href="#" class="text-sm text-white/60 hover:text-white transition-colors">{{ $link }}</a>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="text-[11px] font-semibold tracking-widest uppercase text-white/30 mb-4">Company</div>
                <div class="flex flex-col gap-2">
                    @foreach(['About','Careers','Privacy','Terms'] as $link)
                        <a href="#" class="text-sm text-white/60 hover:text-white transition-colors">{{ $link }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-white/30">© {{ date('Y') }} Inkwell. Built with Laravel & Tailwind CSS.</p>
            <p class="text-xs text-white/30">Crafted with care.</p>
        </div>
    </div>
</footer>

{{-- Toast --}}
<div id="toast" class="toast">
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toast-msg"></span>
</div>


 @livewireScripts  {{-- ← body close-க்கு முன் --}}

@stack('scripts')
</body>
</html>
