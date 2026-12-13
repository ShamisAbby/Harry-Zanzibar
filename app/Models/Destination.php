<?php

namespace App\Models;

use App\Support\ContentStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A place on Zanzibar / in Tanzania (Nungwi, Stone Town, …) with its own
 * page on the website (/reiseziele/{slug}) and a list of tours that visit it.
 */
class Destination extends Model
{
    protected $fillable = [
        'name', 'slug', 'tagline', 'intro', 'description', 'image',
        'is_active', 'show_on_home', 'order', 'meta_title', 'meta_description',
    ];

    protected static function booted(): void
    {
        // Tell search engines (IndexNow) about the changed page; reordering alone does not count
        $ping = function (Destination $d) {
            if ($d->exists && ! $d->wasRecentlyCreated && ! $d->wasChanged(array_diff($d->getFillable(), ['order']))) {
                return;
            }
            $urls = [route('destinations.show', $d->slug), route('destinations.index')];
            if ($d->wasChanged('slug') && $d->getOriginal('slug')) {
                $urls[] = route('destinations.show', $d->getOriginal('slug'));
            }
            \App\Support\Seo::notify($urls);
        };
        static::saved($ping);
        static::deleted($ping);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'order' => 'integer',
        ];
    }

    /** False until the destinations migration has run on this server. */
    public static function ready(): bool
    {
        static $ready = null;

        return $ready ??= \Illuminate\Support\Facades\Schema::hasTable('destinations');
    }

    public function tours(): BelongsToMany
    {
        return $this->belongsToMany(Tour::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /** Image URL: media upload, storage path or a bundled public asset. */
    public function getImageUrlAttribute(): string
    {
        return ContentStore::url($this->image);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
