<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share settings globally with ALL views
        View::composer('*', function ($view) {
            try {
                $view->with('_settings', [
                    'site_name'         => Setting::get('site_name', config('app.name')),
                    'site_description'  => Setting::get('site_description', ''),
                    'site_email'        => Setting::get('site_email', ''),
                    'site_logo'         => Setting::get('site_logo'),
                    'site_favicon'      => Setting::get('site_favicon'),
                    'theme_mode'        => Setting::get('theme_mode', 'light'),
                    'theme_color'       => Setting::get('theme_color', '#c9883a'),

                    // Posts
                    'posts_per_page'    => Setting::get('posts_per_page', 9),
                    'show_reading_time' => Setting::get('show_reading_time', '1') === '1',
                    'show_views_count'  => Setting::get('show_views_count', '1') === '1',
                    'show_likes_count'  => Setting::get('show_likes_count', '1') === '1',
                    'show_author_bio'   => Setting::get('show_author_bio', '1') === '1',
                    'show_related_posts'=> Setting::get('show_related_posts', '1') === '1',
                    'show_social_share' => Setting::get('show_social_share', '1') === '1',
                    'show_comment_count'=> Setting::get('show_comment_count', '1') === '1',

                    // Comments
                    'comments_enabled'     => Setting::get('comments_enabled', '1') === '1',
                    'comments_moderation'  => Setting::get('comments_moderation', '1') === '1',
                    'allow_guest_comments' => Setting::get('allow_guest_comments', '0') === '1',

                    // Social
                    'social_twitter'    => Setting::get('social_twitter'),
                    'social_github'     => Setting::get('social_github'),
                    'social_linkedin'   => Setting::get('social_linkedin'),
                    'social_instagram'  => Setting::get('social_instagram'),
                    'social_facebook'   => Setting::get('social_facebook'),
                    'social_youtube'    => Setting::get('social_youtube'),

                    // SEO
                    'analytics_id'      => Setting::get('analytics_id'),
                    'seo_open_graph'    => Setting::get('seo_open_graph', '1') === '1',
                    'seo_twitter_card'  => Setting::get('seo_twitter_card', '1') === '1',
                    'seo_schema'        => Setting::get('seo_schema', '1') === '1',

                    // Maintenance
                    'maintenance_mode'    => Setting::get('maintenance_mode', '0') === '1',
                    'maintenance_message' => Setting::get('maintenance_message'),
                ]);
            } catch (\Exception $e) {
                // DB not ready — provide defaults
                $view->with('_settings', []);
            }
        });
    }
}
