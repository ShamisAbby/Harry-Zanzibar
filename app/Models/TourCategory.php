<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourCategory extends Model
{
    use HasFactory;

    /** Refresh the cached tours menu in the website header. */
    protected static function booted(): void
    {
        $flush = fn () => \Illuminate\Support\Facades\Cache::forget('nav.tour-menu');
        static::saved($flush);
        static::deleted($flush);
    }

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'order',
    ];

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }
}
