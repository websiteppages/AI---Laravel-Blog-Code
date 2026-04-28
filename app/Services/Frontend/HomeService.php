<?php

namespace App\Services\Frontend;

use App\Repositories\Contracts\HomeRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeService
{
    public function __construct(
        protected HomeRepositoryInterface    $homeRepository,
        protected SettingRepositoryInterface $settingRepository,
    ) {}

    public function getFeaturedPosts(): Collection
    {
        return $this->homeRepository->getFeaturedPosts(3);
    }

    public function getLatestPosts(): LengthAwarePaginator
    {
        $perPage = (int) $this->settingRepository->get('posts_per_page', 9);
        $sort    = $this->settingRepository->get('posts_sort', 'latest');

        return $this->homeRepository->getLatestPosts($perPage, $sort);
    }

    public function getCategories(): Collection
    {
        return $this->homeRepository->getCategoriesWithCount(8);
    }

    public function getPopularTags(): Collection
    {
        return $this->homeRepository->getPopularTags(15);
    }
}
