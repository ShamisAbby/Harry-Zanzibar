<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        // Tell search engines (IndexNow) about the changed post right away
        $ping = function (BlogPost $post) {
            $urls = [route('blog.show', $post->slug), route('blog.index')];
            if ($post->wasChanged('slug') && $post->getOriginal('slug')) {
                $urls[] = route('blog.show', $post->getOriginal('slug'));
            }
            \App\Support\Seo::notify($urls);
        };
        static::saved($ping);
        static::deleted($ping);
    }

    protected $fillable = [
        'blog_category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'faqs',
        'reading_minutes',
        'is_published',
        'published_at',
        'meta_title',
        'meta_description',
        'featured_image',
    ];

    protected function casts(): array
    {
        return [
            'faqs' => 'array',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image) {
            return asset('storage/'.$this->featured_image);
        }

        return asset('images/placeholder-blog.jpg');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where('published_at', '<=', now());
    }
}
