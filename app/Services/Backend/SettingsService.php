<?php

namespace App\Services\Backend;

use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\PermissionRegistrar;

class SettingsService
{
    // Checkbox setting keys
    private const CHECKBOX_KEYS = [
        'show_reading_time', 'show_views_count', 'show_likes_count',
        'show_author_bio', 'show_related_posts', 'show_social_share',
        'comments_enabled', 'comments_moderation', 'allow_guest_comments',
        'notify_on_comment', 'close_old_comments', 'show_comment_count',
        'seo_open_graph', 'seo_twitter_card', 'seo_schema', 'seo_sitemap',
        'maintenance_mode',
    ];

    private const SKIP_KEYS = [
        '_token', '_method', 'site_logo', 'site_favicon',
    ];

    public function __construct(
        protected SettingRepositoryInterface $settingRepository
    ) {}

    public function getAllSettings(): array
    {
        return $this->settingRepository->allAsArray();
    }

    public function updateFromRequest(Request $request): void
    {
        // 1. Handle checkbox fields
        foreach (self::CHECKBOX_KEYS as $key) {
            $this->settingRepository->set(
                $key,
                $request->has($key) ? '1' : '0'
            );
        }

        // 2. Handle file uploads
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')
                            ->store('settings', 'public');
            $this->settingRepository->set('site_logo', $path);
        }

        if ($request->hasFile('site_favicon')) {
            $path = $request->file('site_favicon')
                            ->store('settings', 'public');
            $this->settingRepository->set('site_favicon', $path);
        }

        // 3. Handle all other text/select fields
        $skipKeys = array_merge(self::CHECKBOX_KEYS, self::SKIP_KEYS);

        $textSettings = collect($request->all())
            ->except($skipKeys)
            ->filter(fn($v) => !is_array($v) && $v !== null)
            ->toArray();

        $this->settingRepository->setMany($textSettings);
    }

    public function clearCache(string $type = 'all'): string
    {
        match($type) {
            'config'      => Artisan::call('config:clear'),
            'views'       => Artisan::call('view:clear'),
            'permissions' => app(PermissionRegistrar::class)
                                ->forgetCachedPermissions(),
            'settings'    => $this->settingRepository->clearCache(),
            default       => (function () {
                Artisan::call('cache:clear');
                Artisan::call('config:clear');
                Artisan::call('view:clear');
                $this->settingRepository->clearCache();
                app(PermissionRegistrar::class)->forgetCachedPermissions();
            })(),
        };

        return ucfirst($type) . ' cache cleared successfully!';
    }
}
