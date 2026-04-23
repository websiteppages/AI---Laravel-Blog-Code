<?php

namespace App\Providers;

use App\Repositories\Contracts\HomeRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\HomeRepository;
use App\Repositories\Eloquent\PostRepository;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Interface → Concrete class binding
        // Laravel Container இதை பார்த்து,
        // HomeRepositoryInterface தேவைப்பட்டால் HomeRepository தரும்.

        $this->app->bind(HomeRepositoryInterface::class,     HomeRepository::class);
        $this->app->bind(PostRepositoryInterface::class,     PostRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(UserRepositoryInterface::class,     UserRepository::class);
    }
}
