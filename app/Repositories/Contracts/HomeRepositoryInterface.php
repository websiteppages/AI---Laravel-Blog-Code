<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface HomeRepositoryInterface
{
    //ஏன் Interface தேவை?
    //HomeController இந்த Interface-ஐ மட்டுமே பார்க்கும். Database மாறினாலும் (MySQL → MongoDB) Controller-ல் ஒரு வரிகூட மாற வேண்டியதில்லை. Concrete class (Implementation) மட்டும் மாறும்.


    /**
     * Hero section-க்கு featured posts.
     * Most viewed published posts.
     * is_featured = true AND published
     */
    public function getFeaturedPosts(int $limit = 3): Collection;

    /**
     * Homepage post grid — paginated.
     */

    public function getLatestPosts(int $perPage = 10): LengthAwarePaginator;

    // ─────────────────────────────────────────────────────────────

    /**
     * Category filter செய்தால் இந்த method call ஆகும்.
     */

    public function getPostsByCategory(int $categoryId, int $perPage = 9): LengthAwarePaginator;

    // ─────────────────────────────────────────────────────────────

    /**
     * Search bar இருந்தால் இந்த method.
     */

    public function searchPosts(string $term, int $perPage = 9): LengthAwarePaginator;

    // ─────────────────────────────────────────────────────────────

    /**
     * Sidebar-ல் "Popular Posts" section.
     */

    public function getPopularPosts(int $limit = 5): Collection;

    // ─────────────────────────────────────────────────────────────

    /**
     * Navbar / filter pills-க்கு categories + post count.
     */

    public function getCategoriesWithCount(): Collection;
}
