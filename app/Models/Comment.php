<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'body',
        'is_approved',
        'guest_name',
        'guest_email',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    // ── Relations ──────────────────────────────────────────

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')
                    ->where('is_approved', true)
                    ->latest();
    }

    // Comment likes relation
    public function likes(): HasMany
    {
        return $this->hasMany(CommentLike::class)
                    ->where('type', 'like');
    }

    // Comment dislikes relation
    public function dislikes(): HasMany
    {
        return $this->hasMany(CommentLike::class)
                    ->where('type', 'dislike');
    }

    // All reactions
    public function reactions(): HasMany
    {
        return $this->hasMany(CommentLike::class);
    }

    // ── Scopes ─────────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    // ── Accessors ──────────────────────────────────────────

    public function getAuthorNameAttribute(): string
    {
        return $this->user?->name
            ?? $this->guest_name
            ?? 'Anonymous';
    }

    public function getLikesCountAttribute(): int
    {
        return $this->likes()->count();
    }

    public function getDislikesCountAttribute(): int
    {
        return $this->dislikes()->count();
    }

    // ── Helpers ────────────────────────────────────────────

    public function isLikedBy(?int $userId): bool
    {
        if (!$userId) return false;
        return $this->reactions()
                    ->where('user_id', $userId)
                    ->where('type', 'like')
                    ->exists();
    }

    public function isDislikedBy(?int $userId): bool
    {
        if (!$userId) return false;
        return $this->reactions()
                    ->where('user_id', $userId)
                    ->where('type', 'dislike')
                    ->exists();
    }

    public function getUserReaction(?int $userId): ?string
    {
        if (!$userId) return null;
        return $this->reactions()
                    ->where('user_id', $userId)
                    ->value('type');
    }
}
