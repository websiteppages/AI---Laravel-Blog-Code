<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — Inkwell</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream min-h-screen">

{{-- Decorative hatching background --}}
<div class="fixed inset-0 pointer-events-none"
     style="background: repeating-linear-gradient(-45deg,transparent,transparent 28px,rgba(201,136,58,0.05) 28px,rgba(201,136,58,0.05) 29px);">
</div>

<div class="relative min-h-screen flex flex-col">

    {{-- Nav --}}
    <div class="flex items-center justify-between px-8 py-5">
        <a href="{{ route('home') }}" class="nav-logo">Ink<span>well</span></a>
        <div class="text-sm text-gray-500">
            @yield('nav-alt-text')
        </div>
    </div>

    {{-- Main --}}
    <div class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-[460px]">
            @yield('content')
        </div>
    </div>

    {{-- Footer --}}
    <div class="text-center pb-8 text-xs text-gray-400">
        © {{ date('Y') }} Inkwell · <a href="#" class="hover:text-gray-600">Privacy</a> · <a href="#" class="hover:text-gray-600">Terms</a>
    </div>
</div>

</body>
</html>
