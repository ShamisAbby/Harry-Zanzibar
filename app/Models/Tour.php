<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    use HasFactory, SoftDeletes;

    /** Refresh the cached tours menu in the website header. */
    protected static function booted(): void
    {
        $flush = function () {
            \Illuminate\Support\Facades\Cache::forget('nav.tour-menu');
            \Illuminate\Support\Facades\Cache::forget(\App\Support\GalleryContent::CACHE);
        };
        static::saved($flush);
        static::deleted($flush);

        // Tell search engines (IndexNow) about the changed page right away
        $ping = function (Tour $tour) {
            $urls = [route('tours.show', $tour->slug), route('tours.index')];
            if ($tour->wasChanged('slug') && $tour->getOriginal('slug')) {
                $urls[] = route('tours.show', $tour->getOriginal('slug'));
            }
            \App\Support\Seo::notify($urls);
        };
        static::saved($ping);
        static::deleted($ping);
    }

    /**
     * Explicit in-memory defaults so a freshly-instantiated (not-yet-persisted)
     * Tour reports 0 rather than null - Eloquent doesn't read back DB column
     * defaults into the model instance after an INSERT.
     */
    protected $attributes = [
        'rating_cache' => 0,
        'review_count_cache' => 0,
    ];

    protected $fillable = [
        'tour_category_id',
        'title',
        'slug',
        'excerpt',
        'description',
        'duration_label',
        'duration_days',
        'price_from',
        'currency',
        'highlights',
        'included',
        'excluded',
        'faqs',
        'available_days',
        'availability_note',
        'location_name',
        'latitude',
        'longitude',
        'is_featured',
        'is_active',
        'order',
        'meta_title',
        'meta_description',
        'featured_image',
        'price_hidden',
    ];

    public function destinations(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Destination::class);
    }

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'included' => 'array',
            'excluded' => 'array',
            'faqs' => 'array',
            'available_days' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price_hidden' => 'boolean',
            'price_from' => 'decimal:2',
            'rating_cache' => 'decimal:1',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    /**
     * Zanzibar excursion prices are quoted on request, never published.
     *
     * The real price depends on group size, pick-up point and the programme the
     * guest wants, so any fixed figure on the site was misleading. This is
     * enforced here rather than in the templates so that a price cannot
     * reappear through the admin panel, a seeder, an import or a view that was
     * missed: every read of `price_hidden` returns true while the kill switch
     * below is on, and `price_from` is therefore never rendered or placed in
     * structured data.
     *
     * Set `tour_prices_public` to '1' in settings to re-enable published prices
     * (for example if mainland safaris should show a from-price again).
     */
    public function getPriceHiddenAttribute($value): bool
    {
        if (! self::pricesArePublic()) {
            return true;
        }

        return (bool) $value;
    }

    /** Cached per-request so this does not hit the settings table per tour. */
    public static function pricesArePublic(): bool
    {
        static $public = null;

        if ($public === null) {
            try {
                $public = (string) Setting::get('tour_prices_public', '0') === '1';
            } catch (\Throwable $e) {
                // Settings table unavailable (e.g. during migration) - stay safe.
                $public = false;
            }
        }

        return $public;
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image) {
            return asset('storage/'.$this->featured_image);
        }

        return asset('images/placeholder-tour.jpg');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(TourGallery::class)->orderBy('order');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class, 'tour_category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(TourReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true)->latest();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    public function refreshRatingCache(): void
    {
        $approved = $this->approvedReviews()->get();
        $count = $approved->count();

        // A direct query-builder update, not update()/save(): rating_cache and
        // review_count_cache are excluded from $fillable on purpose (system-computed,
        // never admin-editable), and this also sidesteps Eloquent's dirty-tracking,
        // which could silently skip a column when a stale in-memory $this happens to
        // already hold the new value (observed when multiple review-save events for
        // the same tour fire back-to-back and race on which loaded instance saves last).
        static::whereKey($this->getKey())->update([
            'rating_cache' => $count ? round($approved->avg('rating'), 1) : 0,
            'review_count_cache' => $count,
        ]);

        $this->forceFill([
            'rating_cache' => $count ? round($approved->avg('rating'), 1) : 0,
            'review_count_cache' => $count,
        ]);
    }
}
