<?php

namespace App\Services\Frontend;

use App\Repositories\Contracts\HomeRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeService
{
    public function __construct(
        protected HomeRepositoryInterface $homeRepository,
    ) {}

    /**
     * Homepage-க்கு தேவையான அனைத்து data-ஐயும்
     * ஒரே method-ல் திரட்டி return செய்கிறோம்.
     *
     * Controller-ல் இதை மட்டும் call செய்தால் போதும்.
     */
    public function getHomeData(Request $request): array
    {
        $categoryId = $request->integer('category_id') ?: null;
        $search     = $request->string('search')->trim()->toString() ?: null;

        return [
            // Hero section — always cached 30 minutes
            'featuredPosts' => $this->getFeaturedPosts(),

            // Main grid — filtered/search/paginated (NOT cached, dynamic)
            'posts' => $this->getPosts($categoryId, $search),

            // Sidebar popular — cached 15 min
            'popularPosts' => $this->getPopularPosts(),

            // Filter pills — cached 1 hour
            'categories' => $this->getCategories(),

            // View-ல் active filter highlight செய்ய
            'activeCategoryId' => $categoryId,
            'searchTerm'       => $search,
        ];
    }

    // ── Private helpers ──────────────────────────────────────────

    private function getFeaturedPosts()
    {
        // Cache key: 'home.featured'
        // 30 நிமிடம் cache-ல் இருக்கும்.
        // PostObserver-ல் post save/delete ஆனால் இந்த cache clear ஆகும்.
        return Cache::remember('home.featured', now()->addMinutes(30), function () {
            return $this->homeRepository->getFeaturedPosts(3);
        });
    }

    // ─────────────────────────────────────────────────────────────

    private function getPosts(?int $categoryId, ?string $search)
    {
        // '?' means "value இருக்கலாம்… இல்லையெனில் null ஆக இருக்கலாம்" - 👉 எல்லா time-லும் value வராது:
        // Dynamic data — pagination, search, filter
        // இவற்றை cache செய்யக்கூடாது (user-specific URL parameters)

        if ($search) {
            return $this->homeRepository->searchPosts($search, 9);
        }

        if ($categoryId) {
            return $this->homeRepository->getPostsByCategory($categoryId, 9);
        }

        return $this->homeRepository->getLatestPosts(9);
    }

    // ─────────────────────────────────────────────────────────────

    private function getPopularPosts()
    {
        return Cache::remember('home.popular', now()->addMinutes(15), function () {
            return $this->homeRepository->getPopularPosts(5);
        });
    }

    // ─────────────────────────────────────────────────────────────

    private function getCategories()
    {
        return Cache::remember('home.categories', now()->addHour(), function () {
            return $this->homeRepository->getCategoriesWithCount();
        });
    }
}
