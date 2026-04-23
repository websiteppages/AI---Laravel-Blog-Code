<?php

// app/Console/Commands/SendWeeklyDigest.php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use App\Notifications\WeeklyDigest;
use Illuminate\Console\Command;

class SendWeeklyDigest extends Command
{
    // Command: php artisan digest:weekly
    protected $signature   = 'digest:weekly';
    protected $description = 'Send weekly digest email to all authors';

    public function handle(): void
    {
        $this->info('Sending weekly digest...');

        // Published posts உள்ள எல்லா authors-க்கும்
        $authors = User::whereHas('publishedPosts')->get();

        $bar = $this->output->createProgressBar($authors->count());
        $bar->start();

        foreach ($authors as $author) {

            // இந்த author-ன் last week stats
            $topPosts = Post::byUser($author->id)
                ->published()
                ->whereBetween('published_at', [
                    now()->subWeek(),
                    now(),
                ])
                ->orderByDesc('views_count')
                ->limit(5)
                ->get(['title', 'slug', 'views_count']);

            $totalViews = $topPosts->sum('views_count');

            // இந்த week புதிய followers count
            $newFollowers = $author->followers()
                ->wherePivotBetween('created_at', [
                    now()->subWeek(),
                    now(),
                ])
                ->count();

            // Notification அனுப்பவும்
            $author->notify(new WeeklyDigest(
                topPosts:     $topPosts,
                totalViews:   $totalViews,
                newFollowers: $newFollowers
            ));

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Digest sent to {$authors->count()} authors!");
    }
}
