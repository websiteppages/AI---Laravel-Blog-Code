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


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
    require __DIR__ . '/auth.php';



/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('articles')->name('posts.')->group(function () {
    Route::get('/',       [PostController::class, 'index'])->name('index');
    Route::get('/{post:slug}', [PostController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Auth Required — Frontend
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

    // Post Like
    Route::post('/posts/{post}/like',
        [PostLikeController::class, 'toggle'])->name('posts.like');

    // Bookmark
    Route::post('/posts/{post}/bookmark',
        [BookmarkController::class, 'toggle'])->name('posts.bookmark');
    Route::get('/bookmarks',
        [BookmarkController::class, 'index'])->name('bookmarks.index');

    // Comment React
    Route::post('/comments/{comment}/react',
        [CommentLikeController::class, 'toggle'])->name('comments.react');
});

/*
|--------------------------------------------------------------------------
| Admin / Backend Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
         ->name('dashboard')
         ->middleware('permission:access dashboard');

         // Admin group-ல்:
    Route::get('analytics', [AnalyticsController::class, 'index'])
        ->name('analytics')
        ->middleware('permission:view analytics');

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

    // Comments
    Route::prefix('comments')->name('comments.')->group(function () {
        Route::get('/',
            [BackendCommentController::class, 'index'])
            ->name('index')
            ->middleware('permission:view comments');

        Route::post('/{comment}/approve',
            [BackendCommentController::class, 'approve'])
            ->name('approve')
            ->middleware('permission:approve comments');

        Route::post('/{comment}/reject',
            [BackendCommentController::class, 'reject'])
            ->name('reject')
            ->middleware('permission:approve comments');

        Route::post('/bulk',
            [BackendCommentController::class, 'bulkAction'])
            ->name('bulk')
            ->middleware('permission:approve comments');

        Route::delete('/{comment}',
            [BackendCommentController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:delete comments');
    });
});
