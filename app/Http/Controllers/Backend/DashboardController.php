<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index()
    {
        return view('admin.dashboard', [
            'stats'         => $this->dashboardService->getStats(),
            'quickStats'    => $this->dashboardService->getQuickStats(),
            'chartData'     => $this->dashboardService->getChartData(90),
            'recentPosts'   => $this->dashboardService->getRecentPosts(8),
            'recentComments'=> $this->dashboardService->getRecentComments(5),
            'topPosts'      => $this->dashboardService->getTopPosts(10),
            'categoryStats' => $this->dashboardService->getCategoryStats(),
        ]);
    }
}
