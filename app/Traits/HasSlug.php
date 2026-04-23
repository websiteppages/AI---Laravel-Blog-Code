<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug(
                    $model->{$model->slugSource()}
                );
            }
        });

        static::updating(function ($model) {
            // Slug source (title/name) மாறினால் மட்டும் slug update
            if ($model->isDirty($model->slugSource())) {
                $model->slug = $model->generateUniqueSlug(
                    $model->{$model->slugSource()},
                    $model->id
                );
            }
        });
    }

    // Override in model if source column is not 'title'
    public function slugSource(): string
    {
        return 'title';
    }

    public function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base    = Str::slug($value);
        $slug    = $base;
        $counter = 1;

        while ($this->slugExists($slug, $ignoreId)) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    protected function slugExists(string $slug, ?int $ignoreId): bool
    {
        $query = static::where('slug', $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    // Route model binding → /posts/{slug}
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
