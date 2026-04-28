<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      data-theme="{{ \App\Models\Setting::get('theme_mode', 'light') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Dynamic site name from settings --}}
    @php
        $siteName    = \App\Models\Setting::get('site_name', config('app.name', 'Inkwell'));
        $siteDesc    = \App\Models\Setting::get('site_description', '');
        $themeColor  = \App\Models\Setting::get('theme_color', '#c9883a');
        $themeMode   = \App\Models\Setting::get('theme_mode', 'light');
        $analyticsId = \App\Models\Setting::get('analytics_id', '');
    @endphp

    <title>@yield('title', $siteName) — {{ $siteName }}</title>
    <meta name="description" content="@yield('description', $siteDesc)">

    {{-- Favicon --}}
    @if(\App\Models\Setting::get('site_favicon'))
    <link rel="icon" type="image/png"
          href="{{ \Storage::disk('public')->url(\App\Models\Setting::get('site_favicon')) }}">
    @endif

    {{-- In <head> --}}
    @if(\App\Models\Setting::isEnabled('seo_sitemap'))
        <link rel="sitemap" type="application/xml" href="{{ route('sitemap.index') }}">
    @endif

    {{-- Brand color CSS variable --}}
    <style>
        :root {
            --color-amber: {{ $themeColor }};
            --color-amber-light: {{ $themeColor }}cc;
            --color-amber-pale: {{ $themeColor }}18;
        }

        /* Dark mode support */
        @if($themeMode === 'dark')
        html[data-theme="dark"] body {
            background: #0d0d0d;
            color: #f5f0e8;
        }
        @elseif($themeMode === 'system')
        @media (prefers-color-scheme: dark) {
            html[data-theme="system"] body {
                background: #0d0d0d;
                color: #f5f0e8;
            }
        }
        @endif
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    {{-- Google Analytics --}}
    @if(!empty($_settings['analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $_settings['analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $_settings['analytics_id'] }}');
        </script>
    @endif
</head>
<body>

{{-- Maintenance mode notice for non-admins --}}
@if(\App\Models\Setting::get('maintenance_mode') === '1' && !optional(auth()->user())->isAdmin())
<div class="fixed inset-0 z-[9999] bg-ink flex items-center justify-center text-center p-8">
    <div>
        <div class="text-6xl mb-6">🔧</div>
        <h1 class="font-display text-3xl font-bold text-cream mb-3">
            Under Maintenance
        </h1>
        <p class="text-cream/60 max-w-sm">
            {{ \App\Models\Setting::get('maintenance_message',
                "We'll be back shortly!") }}
        </p>
    </div>
</div>
@endif

{{-- ── Navbar ──────────────────────────────────────────────── --}}
<nav class="sticky top-0 z-50 bg-cream/95 backdrop-blur-md
             border-b border-black/8">
    <div class="max-w-[1100px] mx-auto px-6 md:px-8">
        <div class="flex items-center justify-between h-14">

            {{-- Logo (from settings) --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                @if(\App\Models\Setting::get('site_logo'))
                <img src="{{ \Storage::disk('public')->url(\App\Models\Setting::get('site_logo')) }}"
                     alt="{{ $siteName }}" class="h-8 object-contain">
                @else
                <div class="w-8 h-8 rounded-lg bg-amber flex items-center
                             justify-center font-display font-bold text-white text-sm">
                    {{ strtoupper(substr($siteName, 0, 1)) }}
                </div>
                <span class="font-display text-lg font-bold text-ink tracking-tight">
                    {{ $siteName }}
                </span>
                @endif
            </a>

            {{-- Desktop nav --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                           {{ active_route('home')
                               ? 'bg-ink text-cream'
                               : 'text-gray-500 hover:text-ink hover:bg-cream-mid' }}">
                    Home
                </a>
                <a href="{{ route('posts.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                           {{ active_route('posts.*')
                               ? 'bg-ink text-cream'
                               : 'text-gray-500 hover:text-ink hover:bg-cream-mid' }}">
                    Articles
                </a>
            </div>

            {{-- Right side --}}
            <div class="flex items-center gap-2">

                {{-- Notification bell --}}
                @auth
                @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                <a href="{{ route('notifications.index') }}"
                   class="relative w-9 h-9 rounded-lg flex items-center justify-center
                           text-gray-500 hover:bg-cream-mid hover:text-ink
                           transition-colors">
                    <svg width="16" height="16" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if($unread > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full
                                  bg-red-500 text-white text-[9px] font-bold
                                  flex items-center justify-center">
                        {{ $unread > 9 ? '9+' : $unread }}
                    </span>
                    @endif
                </a>
                @endauth

                {{-- User menu --}}
                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-2 px-2 py-1 rounded-xl
                                    hover:bg-cream-mid transition-colors">
                        @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar_url }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-7 h-7 rounded-full object-cover">
                        @else
                        <div class="w-7 h-7 rounded-full bg-amber flex items-center
                                     justify-center text-[10px] font-bold text-white">
                            {{ auth()->user()->initials }}
                        </div>
                        @endif
                        <span class="text-sm font-medium text-ink hidden sm:block">
                            {{ auth()->user()->name }}
                        </span>
                        <svg width="12" height="12" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24"
                             class="text-gray-400"
                             :class="open ? 'rotate-180' : ''"
                             style="transition: transform 0.2s">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 top-full mt-2 w-52 bg-white
                                 border border-black/10 rounded-2xl shadow-xl
                                 overflow-hidden z-50"
                         style="display:none">

                        {{-- User info --}}
                        <div class="px-4 py-3 border-b border-black/8 bg-[#fafaf8]">
                            <p class="text-sm font-semibold text-ink">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-gray-400 capitalize">
                                {{ auth()->user()->role_label }}
                            </p>
                        </div>

                        <div class="py-1">
                            <a href="{{ route('profile.show', auth()->user()->id) }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm
                                       text-gray-600 hover:bg-cream-mid transition-colors">
                                <svg width="14" height="14" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                My Profile
                            </a>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm
                                       text-gray-600 hover:bg-cream-mid transition-colors">
                                <svg width="14" height="14" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2
                                             h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15
                                             l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Edit Profile
                            </a>

                            <a href="{{ route('bookmarks.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm
                                       text-gray-600 hover:bg-cream-mid transition-colors">
                                <svg width="14" height="14" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10
                                             a2 2 0 0 1 2 2z"/>
                                </svg>
                                Bookmarks
                            </a>

                            @if(auth()->user()->canAccessDashboard())
                            <div class="border-t border-black/8 my-1"></div>
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm
                                       text-amber font-medium hover:bg-amber-pale
                                       transition-colors">
                                <svg width="14" height="14" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                                </svg>
                                Admin Panel
                            </a>
                            @endif

                            <div class="border-t border-black/8 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-2.5
                                               text-sm text-red-500 hover:bg-red-50
                                               transition-colors text-left">
                                    <svg width="14" height="14" fill="none"
                                         stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" y1="12" x2="9" y2="12"/>
                                    </svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @else
                <a href="{{ route('login') }}"
                   class="text-sm font-medium text-gray-500
                           hover:text-ink transition-colors">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="btn-primary text-sm py-2 px-4">
                    Get Started
                </a>
                @endauth

                {{-- Social links from settings --}}
                @php $twitter = \App\Models\Setting::get('social_twitter'); @endphp
                @if($twitter)
                <a href="{{ $twitter }}" target="_blank" rel="noopener"
                   class="w-8 h-8 rounded-lg flex items-center justify-center
                           text-gray-400 hover:text-ink hover:bg-cream-mid
                           transition-colors">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17
                                 l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08
                                 l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                </a>
                @endif
            </div>
        </div>
    </div>
</nav>

{{-- Toast notification --}}
<div id="toast" class="toast">
    <svg width="14" height="14" fill="none" stroke="currentColor"
         stroke-width="2.5" viewBox="0 0 24 24">
        <polyline points="20 6 9 17 4 12"/>
    </svg>
    <span id="toast-msg"></span>
</div>

{{-- Page content --}}
<div id="page-content">
    @yield('content')
</div>

{{-- Footer --}}
<footer class="bg-ink text-cream/50 py-12 mt-16">
    <div class="max-w-[1100px] mx-auto px-6 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    @if(\App\Models\Setting::get('site_logo'))
                    <img src="{{ \Storage::disk('public')->url(\App\Models\Setting::get('site_logo')) }}"
                         alt="{{ $siteName }}" class="h-7 object-contain">
                    @else
                    <div class="w-8 h-8 rounded-lg bg-amber flex items-center
                                 justify-center font-display font-bold text-white text-sm">
                        {{ strtoupper(substr($siteName, 0, 1)) }}
                    </div>
                    <span class="font-display text-lg font-bold text-cream">
                        {{ $siteName }}
                    </span>
                    @endif
                </div>
                @if($siteDesc)
                <p class="text-sm leading-relaxed text-cream/40">
                    {{ $siteDesc }}
                </p>
                @endif
            </div>

            {{-- Quick links --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-cream/30 mb-3">
                    Navigation
                </h4>
                <div class="space-y-2">
                    @foreach([
                        [route('home'), 'Home'],
                        [route('posts.index'), 'Articles'],
                        [route('register'), 'Sign Up'],
                    ] as [$url, $label])
                    <a href="{{ $url }}"
                       class="block text-sm hover:text-cream transition-colors">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Social links from settings --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-cream/30 mb-3">
                    Connect
                </h4>
                <div class="flex flex-wrap gap-3">
                    @foreach([
                        ['social_twitter',   '𝕏', 'Twitter'],
                        ['social_github',    '⌘', 'GitHub'],
                        ['social_linkedin',  'in', 'LinkedIn'],
                        ['social_instagram', '📸', 'Instagram'],
                    ] as [$key, $icon, $label])
                    @php $url = \App\Models\Setting::get($key); @endphp
                    @if($url)
                    <a href="{{ $url }}" target="_blank" rel="noopener"
                       class="text-sm hover:text-cream transition-colors"
                       title="{{ $label }}">
                        {{ $label }}
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row
                     items-center justify-between gap-3">
            <p class="text-xs text-cream/30">
                © {{ date('Y') }} {{ $siteName }}. All rights reserved.
            </p>
            @if(\App\Models\Setting::get('site_email'))
            <a href="mailto:{{ \App\Models\Setting::get('site_email') }}"
               class="text-xs text-cream/30 hover:text-cream/60 transition-colors">
                {{ \App\Models\Setting::get('site_email') }}
            </a>
            @endif
        </div>
    </div>
</footer>

@livewireScripts
@stack('scripts')

<script>
function showToast(message, duration = 3000) {
    const toast = document.getElementById('toast');
    const msg   = document.getElementById('toast-msg');
    if (!toast || !msg) return;
    msg.textContent = message;
    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove('show'), duration);
}
</script>
</body>
</html>
