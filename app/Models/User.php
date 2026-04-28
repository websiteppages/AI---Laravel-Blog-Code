<?php

namespace App\Models;

use App\Enums\UserRole;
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
        'name', 'email', 'password', 'bio', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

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

    public function postLikes(): HasMany
    {
        return $this->hasMany(PostLike::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    // ── Accessors ──────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? Storage::disk('public')->url($this->avatar)
            : 'https://ui-avatars.com/api/?name='
              . urlencode($this->name)
              . '&background=c9883a&color=fff&bold=true';
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn($p) => strtoupper($p[0]))
            ->implode('');
    }

    public function getRoleLabelAttribute(): string
    {
        $role = $this->getRoleNames()->first();
        return UserRole::tryFrom($role)?->label() ?? ucfirst($role ?? 'Reader');
    }

    // ── Role helpers ───────────────────────────────────────

    public function isOwner(): bool
    {
        return $this->hasRole(UserRole::Owner->value);
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole([UserRole::Owner->value, UserRole::Admin->value]);
    }

    public function isEditor(): bool
    {
        return $this->hasRole(UserRole::Editor->value);
    }

    public function isAuthor(): bool
    {
        return $this->hasRole(UserRole::Author->value);
    }

    public function canManagePosts(): bool
    {
        return $this->hasAnyPermission([
            'view posts', 'create posts', 'edit posts',
        ]);
    }

    public function canManageAnyPost(): bool
    {
        return $this->hasPermissionTo('edit any post');
    }

    public function canAccessDashboard(): bool
    {
        return $this->hasPermissionTo('access dashboard');
    }

    // ── Post ownership helpers ─────────────────────────────

    public function ownsPost(Post $post): bool
    {
        return $this->id === $post->user_id;
    }

    public function canEditPost(Post $post): bool
    {
        return $this->ownsPost($post)
            ? $this->hasPermissionTo('edit posts')
            : $this->hasPermissionTo('edit any post');
    }

    public function canDeletePost(Post $post): bool
    {
        return $this->ownsPost($post)
            ? $this->hasPermissionTo('delete posts')
            : $this->hasPermissionTo('delete any post');
    }

    // ── Stat helpers ───────────────────────────────────────

    public function hasLikedPost(int $postId): bool
    {
        return $this->postLikes()->where('post_id', $postId)->exists();
    }

    public function hasBookmarked(int $postId): bool
    {
        return $this->bookmarks()->where('post_id', $postId)->exists();
    }
}
