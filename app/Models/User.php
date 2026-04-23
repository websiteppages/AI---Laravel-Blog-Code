<?php

namespace App\Models;

use App\Traits\UploadTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, UploadTrait, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Relations ──────────────────────────────────────────

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    public function publishedPosts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id')
                    ->where('status', 'published')
                    ->whereNotNull('published_at');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Post likes by user
    public function postLikes(): HasMany
    {
        return $this->hasMany(PostLike::class);
    }

    // Bookmarked posts by user
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    // Comment reactions by user
    public function commentReactions(): HasMany
    {
        return $this->hasMany(CommentLike::class);
    }

    // ── Accessors ──────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? Storage::disk('public')->url($this->avatar)
            : 'https://ui-avatars.com/api/?name='
              . urlencode($this->name)
              . '&background=c9883a&color=fff';
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn($part) => strtoupper($part[0]))
            ->implode('');
    }

    // ── Spatie Role Helpers ─────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isEditor(): bool
    {
        return $this->hasRole('editor');
    }

    public function isAuthor(): bool
    {
        return $this->hasRole('author');
    }

    public function canManagePosts(): bool
    {
        return $this->hasAnyRole(['owner','admin', 'editor', 'author']);
    }

    public function canPublish(): bool
    {
        return $this->hasAnyRole(['owner','admin', 'editor']);
    }

    public function canManageUsers(): bool
    {
        return $this->hasAnyRole(['owner','admin']);
    }

    // ── Helpers ────────────────────────────────────────────

    public function hasLikedPost(int $postId): bool
    {
        return $this->postLikes()
                    ->where('post_id', $postId)
                    ->exists();
    }

    public function hasBookmarked(int $postId): bool
    {
        return $this->bookmarks()
                    ->where('post_id', $postId)
                    ->exists();
    }
}
