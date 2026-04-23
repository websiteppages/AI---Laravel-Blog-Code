<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

// ─────────────────────────────────────────────────────────────
// format_number()
// 12450 → "12.4k" | 1200000 → "1.2M"
// Usage: format_number($post->views_count)
// ─────────────────────────────────────────────────────────────
if (!function_exists('format_number')) {
    function format_number(int|float $number): string
    {
        return match (true) {
            $number >= 1_000_000 => round($number / 1_000_000, 1) . 'M',
            $number >= 1_000     => round($number / 1_000, 1) . 'k',
            default              => (string) $number,
        };
    }
}

// ─────────────────────────────────────────────────────────────
// time_ago()
// Carbon|string → "3 hours ago" | "2 days ago"
// Usage: time_ago($post->published_at)
// ─────────────────────────────────────────────────────────────
if (!function_exists('time_ago')) {
    function time_ago(Carbon|string|null $date): string
    {
        if (is_null($date)) {
            return 'Not published';
        }

        return Carbon::parse($date)->diffForHumans();
    }
}

// ─────────────────────────────────────────────────────────────
// reading_time()
// HTML content → "8 min read"
// Usage: reading_time($post->content)
// ─────────────────────────────────────────────────────────────
if (!function_exists('reading_time')) {
    function reading_time(string $content, int $wordsPerMinute = 200): string
    {
        $wordCount = str_word_count(strip_tags($content));
        $minutes   = (int) max(1, ceil($wordCount / $wordsPerMinute));

        return "{$minutes} min read";
    }
}

// ─────────────────────────────────────────────────────────────
// excerpt()
// HTML → plain text, truncated
// Usage: excerpt($post->content, 160)
// ─────────────────────────────────────────────────────────────
if (!function_exists('excerpt')) {
    function excerpt(string $html, int $length = 160): string
    {
        return \Illuminate\Support\Str::limit(
            strip_tags($html),
            $length
        );
    }
}

// ─────────────────────────────────────────────────────────────
// storage_url()
// stored path → public URL
// Usage: storage_url($post->cover_image)
// ─────────────────────────────────────────────────────────────
if (!function_exists('storage_url')) {
    function storage_url(?string $path, string $fallback = ''): string
    {
        if (!$path) {
            return $fallback;
        }

        return Storage::disk('public')->url($path);
    }
}

// ─────────────────────────────────────────────────────────────
// initials()
// "Sarah Chen" → "SC"
// Usage: initials($user->name)
// ─────────────────────────────────────────────────────────────
if (!function_exists('initials')) {
    function initials(string $name, int $limit = 2): string
    {
        return collect(explode(' ', trim($name)))
            ->filter()
            ->take($limit)
            ->map(fn($part) => strtoupper($part[0]))
            ->implode('');
    }
}

// ─────────────────────────────────────────────────────────────
// active_route()
// Current route match → CSS class return
// Usage: active_route('home', 'active')
// ─────────────────────────────────────────────────────────────
if (!function_exists('active_route')) {
    function active_route(string|array $routes, string $class = 'active'): string
    {
        return request()->routeIs($routes) ? $class : '';
    }
}
