<?php

// app/Services/Frontend/FollowService.php

namespace App\Services\Frontend;

use App\Models\User;
use App\Notifications\NewFollower;

class FollowService
{
    public function toggleFollow(User $target, User $follower): array
    {
        // Self-follow தவிர்க்கவும்
        if ($target->id === $follower->id) {
            return [
                'following' => false,
                'message'   => 'You cannot follow yourself.',
            ];
        }

        $isFollowing = $target->followers()
                              ->where('follower_id', $follower->id)
                              ->exists();

        if ($isFollowing) {
            // Unfollow
            $target->followers()->detach($follower->id);

            return [
                'following'      => false,
                'followers_count'=> $target->fresh()->followers_count,
            ];
        }

        // Follow
        $target->followers()->attach($follower->id);

        // ── Notification trigger ───────────────────────────
        // Target user-க்கு notification அனுப்பவும்
        $target->notify(new NewFollower($follower));

        return [
            'following'      => true,
            'followers_count'=> $target->fresh()->followers_count,
        ];
    }
}
