<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory, HasSlug;

    // ── Schema-க்கு exactly match ─────────────────────────
    // categories: id, parent_id, name, slug, description,
    //             color, timestamps
    // ⚠️ is_active இல்லை — schema-ல் இல்லை
    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'color',
    ];

    // HasSlug trait → 'name' column-இல் இருந்து slug
    public function slugSource(): string
    {
        return 'name';
    }

    // ── Relations ─────────────────────────────────────────

    // Self-referencing: categories.parent_id → categories.id
    // Technology > Laravel, Technology > Vue என்று hierarchy
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Parent category-ன் children
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // All posts in this category
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'category_id');
    }

    // Only published posts count-க்கு
    public function publishedPosts(): HasMany
    {
        return $this->hasMany(Post::class, 'category_id')
                    ->where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    // ── Scopes ────────────────────────────────────────────

    // Top-level categories only (parent_id = NULL)
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    // Children of a specific parent
    public function scopeChildrenOf($query, int $parentId)
    {
        return $query->where('parent_id', $parentId);
    }

    // ── Accessors ─────────────────────────────────────────

    // #c9883a → CSS hex color
    public function getColorStyleAttribute(): string
    {
        return $this->color ?? '#c9883a';
    }

    public function isTopLevel(): bool
    {
        return is_null($this->parent_id);
    }

    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }
}
