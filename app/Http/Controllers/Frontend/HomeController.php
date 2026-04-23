<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\HomeService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Constructor-ல் HomeService inject செய்கிறோம்.
     *
     * Laravel automatically HomeRepositoryInterface →
     * HomeRepository-ஆக resolve செய்யும்
     * (RepositoryServiceProvider-ல் bind செய்திருப்பதால்).
     *
     * Controller-க்கு Database பற்றி எதுவும் தெரியாது.
     * அது Service-ஐ மட்டுமே நம்பும்.
     */
    public function __construct(
        protected HomeService $homeService,
    ) {}

    /**
     * GET /
     *
     * Homepage render செய்யும் ஒரே method.
     * Controller-ல் logic இல்லை — Service-க்கு delegate செய்கிறோம்.
     */
    public function index(Request $request)
    {
        // Service அனைத்து data-ஐயும் array-ல் return செய்கிறது.
        // compact() தேவையில்லை — spread operator போல் view-க்கு pass செய்கிறோம்.
        $data = $this->homeService->getHomeData($request);

        // view('home', $data) என்றால்
        // $data array-ல் உள்ள keys blade-ல் variables ஆகும்:
        // $featuredPosts, $posts, $popularPosts, $categories,
        // $activeCategoryId, $searchTerm
        return view('home', $data);
    }
}
