<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface HomeRepositoryInterface
{
    //ஏன் Interface தேவை?
    //HomeController இந்த Interface-ஐ மட்டுமே பார்க்கும். Database மாறினாலும் (MySQL → MongoDB) Controller-ல் ஒரு வரிகூட மாற வேண்டியதில்லை. Concrete class (Implementation) மட்டும் மாறும்.


    public function getFeaturedPosts(int $limit = 3): Collection;
    public function getLatestPosts(int $perPage = 9, string $sort = 'latest'): LengthAwarePaginator;
    public function getCategoriesWithCount(int $limit = 8): Collection;
    public function getPopularTags(int $limit = 15): Collection;
}
