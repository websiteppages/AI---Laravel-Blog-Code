<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\HomeService;

class HomeController extends Controller
{
    public function __construct(
        protected HomeService $homeService
    ) {}

    public function index()
    {
        return view('home', [
            'featuredPosts' => $this->homeService->getFeaturedPosts(),
            'posts'         => $this->homeService->getLatestPosts(),
            'categories'    => $this->homeService->getCategories(),
            'popularTags'   => $this->homeService->getPopularTags(),
        ]);
    }
}
