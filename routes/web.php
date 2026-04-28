<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\PostLikeController;
use App\Http\Controllers\Frontend\BookmarkController;
use App\Http\Controllers\Frontend\CommentLikeController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\PostController as BackendPostController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\TagController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\CommentController as BackendCommentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Backend\AnalyticsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Frontend\PostReportController;
use App\Http\Controllers\Backend\ReportController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
    require __DIR__ . '/auth.php';


    /*
|--------------------------------------------------------------------------
| Sitemap Routes (Public)
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml',            [SitemapController::class, 'index'])
     ->name('sitemap.index');
Route::get('/sitemap-posts.xml',      [SitemapController::class, 'posts'])
     ->name('sitemap.posts');
Route::get('/sitemap-categories.xml', [SitemapController::class, 'categories'])
     ->name('sitemap.categories');
Route::get('/sitemap-tags.xml',       [SitemapController::class, 'tags'])
     ->name('sitemap.tags');


/*
|--------------------------------------------------------------------------
| Frontend (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('articles')->name('posts.')->group(function () {
    Route::get('/',            [PostController::class, 'index'])->name('index');
    Route::get('/{post:slug}', [PostController::class, 'show'])->name('show');
});

// Public profiles
Route::get('/authors/{user}', [ProfileController::class, 'show'])->name('profile.show');

/*
|--------------------------------------------------------------------------
| Auth Required (Frontend)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Notifications
    Route::get('/notifications',
        [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read',
        [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all',
        [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Profile
    Route::get('/profile/edit',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',        [ProfileController::class, 'update'])->name('profile.update');

    // Bookmarks
    Route::get('/bookmarks',
        [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/posts/{post}/bookmark',
        [BookmarkController::class, 'toggle'])->name('posts.bookmark');

    // Likes
    Route::post('/posts/{post}/like',
        [PostLikeController::class, 'toggle'])->name('posts.like');
    Route::post('/comments/{comment}/react',
        [CommentLikeController::class, 'toggle'])->name('comments.react');
});

// ── Frontend — Post Reports ────────────────────────────────
Route::prefix('posts/{post}')->name('posts.')->group(function () {
    Route::get('/report',  [PostReportController::class, 'show'])
         ->name('report.show');
    Route::post('/report', [PostReportController::class, 'store'])
         ->name('report.store');
});

/*
|--------------------------------------------------------------------------
| Admin / Backend
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
         ->name('dashboard')
         ->middleware('permission:access dashboard');

    Route::resource('posts', BackendPostController::class)
         ->names('posts')
         ->middleware('permission:view posts');

    Route::resource('categories', CategoryController::class)
         ->names('categories')
         ->middleware('permission:view categories');

    Route::resource('tags', TagController::class)
         ->names('tags')
         ->only(['index', 'store', 'destroy'])
         ->middleware('permission:view tags');

    Route::resource('users', UserController::class)
         ->names('users')
         ->middleware('permission:view users');

    Route::resource('roles', RoleController::class)
         ->names('roles')
         ->middleware('permission:view roles');

         // ── Backend — Reports Management ──────────────────────────
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/',
                [ReportController::class, 'index'])
                ->name('index')
                ->middleware('permission:view reports');
            Route::get('/{report}',
                [ReportController::class, 'show'])
                ->name('show')
                ->middleware('permission:view reports');
            Route::patch('/{report}',
                [ReportController::class, 'update'])
                ->name('update')
                ->middleware('permission:view reports');
            Route::delete('/{report}',
                [ReportController::class, 'destroy'])
                ->name('destroy')
                ->middleware('permission:view reports');
            Route::post('/bulk',
                [ReportController::class, 'bulkUpdate'])
                ->name('bulk')
                ->middleware('permission:view reports');
        });
    // Comments
    Route::prefix('comments')->name('comments.')->middleware('permission:view comments')
         ->group(function () {
        Route::get('/', [BackendCommentController::class, 'index'])->name('index');
        Route::post('/{comment}/approve', [BackendCommentController::class, 'approve'])
             ->name('approve')->withoutMiddleware('permission:view comments')
             ->middleware('permission:approve comments');
        Route::post('/{comment}/reject', [BackendCommentController::class, 'reject'])
             ->name('reject')->withoutMiddleware('permission:view comments')
             ->middleware('permission:approve comments');
        Route::post('/bulk', [BackendCommentController::class, 'bulkAction'])
             ->name('bulk')->withoutMiddleware('permission:view comments')
             ->middleware('permission:approve comments');
        Route::delete('/{comment}', [BackendCommentController::class, 'destroy'])
             ->name('destroy')->withoutMiddleware('permission:view comments')
             ->middleware('permission:delete comments');
    });

    // Analytics
    Route::get('analytics', [AnalyticsController::class, 'index'])
         ->name('analytics')
         ->middleware('permission:view analytics');

    // Settings
    Route::get('settings',  [SettingsController::class, 'index'])
         ->name('settings')
         ->middleware('permission:view settings');
    Route::post('settings', [SettingsController::class, 'update'])
         ->name('settings.update')
         ->middleware('permission:edit settings');
    Route::post('settings/cache', function () {
        $type = request('type', 'all');
        match($type) {
            'config'      => \Artisan::call('config:clear'),
            'views'       => \Artisan::call('view:clear'),
            'permissions' => app(\Spatie\Permission\PermissionRegistrar::class)
                                ->forgetCachedPermissions(),
            default       => (function () {
                \Artisan::call('cache:clear');
                \Artisan::call('config:clear');
                \Artisan::call('view:clear');
                app(\Spatie\Permission\PermissionRegistrar::class)
                    ->forgetCachedPermissions();
            })(),
        };
        return response()->json(['message' => ucfirst($type) . ' cache cleared!']);
    })->name('settings.cache')->middleware('permission:edit settings');
});
