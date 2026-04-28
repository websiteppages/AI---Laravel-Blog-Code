<?php

namespace App\Enums;

enum NotificationType: string
{
    case PostLiked     = 'post_liked';
    case PostCommented = 'post_commented';
    case PostPublished = 'post_published';
    case NewFollower   = 'new_follower';
    case CommentReply  = 'comment_reply';
    case PostFeatured  = 'post_featured';
    case WeeklyDigest  = 'weekly_digest';
    case SystemAlert   = 'system_alert';

    public function icon(): string
    {
        return match($this) {
            self::PostLiked     => '❤️',
            self::PostCommented => '💬',
            self::PostPublished => '✨',
            self::NewFollower   => '👤',
            self::CommentReply  => '↩️',
            self::PostFeatured  => '⭑',
            self::WeeklyDigest  => '📊',
            self::SystemAlert   => '🔔',
        };
    }

    public function label(): string
    {
        return match($this) {
            self::PostLiked     => 'Post Liked',
            self::PostCommented => 'New Comment',
            self::PostPublished => 'Post Published',
            self::NewFollower   => 'New Follower',
            self::CommentReply  => 'Comment Reply',
            self::PostFeatured  => 'Post Featured',
            self::WeeklyDigest  => 'Weekly Digest',
            self::SystemAlert   => 'System Alert',
        };
    }

    public function bgClass(): string
    {
        return match($this) {
            self::PostLiked     => 'bg-red-50',
            self::PostCommented => 'bg-blue-50',
            self::PostPublished => 'bg-amber-pale',
            self::NewFollower   => 'bg-green-50',
            self::CommentReply  => 'bg-purple-50',
            self::PostFeatured  => 'bg-yellow-50',
            self::WeeklyDigest  => 'bg-gray-50',
            self::SystemAlert   => 'bg-orange-50',
        };
    }
}
