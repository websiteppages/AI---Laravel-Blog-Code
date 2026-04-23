@extends('layouts.app')

@section('title', 'Inkwell')

@section('nav-alt-text')
    Don't have an account?
    <a href="{{ route('register') }}" class="font-semibold text-amber hover:underline ml-1">Get started →</a>
@endsection

@section('content')

<div class="auth-card animate-fade-in-up">

    {{-- Header --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-ink mb-4">
            <span class="font-display text-xl font-bold text-amber">I</span>
        </div>
        <h1 class="font-display text-3xl font-bold tracking-tight text-ink mb-2">Welcome back</h1>
        <p class="text-sm text-gray-500">Sign in to your Inkwell account</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('status') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-semibold mb-1">Please fix the following errors:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- OAuth Buttons --}}
    {{-- <div class="grid grid-cols-2 gap-3 mb-6">
        <button class="flex items-center justify-center gap-2 py-2.5 px-4
                       border border-black/12 rounded-lg text-sm font-medium
                       hover:bg-black/5 transition-colors">
            <svg width="16" height="16" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Google
        </button>
        <button class="flex items-center justify-center gap-2 py-2.5 px-4
                       border border-black/12 rounded-lg text-sm font-medium
                       hover:bg-black/5 transition-colors">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
            </svg>
            GitHub
        </button>
    </div> --}}

    {{-- Divider --}}
    <div class="relative mb-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-black/10"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="bg-white px-3 text-xs text-gray-400 font-medium uppercase tracking-wider">or continue with email</span>
        </div>
    </div>

    {{-- Form --}}

    {{ $slot }}

    {{-- <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf


        <div>
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" autocomplete="email"
                   value="{{ old('email') }}" required autofocus
                   class="form-input @error('email') border-red-400 @enderror"
                   placeholder="you@example.com">
            @error('email')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>


        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="form-label" style="margin-bottom:0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-amber font-medium hover:underline">Forgot password?</a>
                @endif
            </div>
            <div class="relative">
                <input id="password" name="password" type="password" autocomplete="current-password"
                       required
                       class="form-input @error('password') border-red-400 @enderror pr-11"
                       placeholder="Your password">
                <button type="button" onclick="togglePassword('password')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg id="eye-password" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>


        <div class="flex items-center gap-2">
            <input id="remember" name="remember" type="checkbox"
                   class="w-4 h-4 rounded border-black/20 accent-amber cursor-pointer">
            <label for="remember" class="text-sm text-gray-600 cursor-pointer select-none">
                Keep me signed in for 30 days
            </label>
        </div>


        <button type="submit" class="btn-primary w-full justify-center py-3 text-sm">
            Sign in to Inkwell
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </button>
    </form> --}}

    {{-- Register link --}}
    <p class="text-center text-sm text-gray-500 mt-6">
        New to Inkwell?
        <a href="{{ route('register') }}" class="font-semibold text-amber hover:underline">Create an account →</a>
    </p>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(id) {
    const inp = document.getElementById(id);
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>
@endpush
