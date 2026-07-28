<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Enquiry extends Model
{
    protected $fillable = [
        'reference',
        'tour_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'preferred_date',
        'travelers_count',
        'message',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $enquiry) {
            $enquiry->reference ??= 'ENQ-'.strtoupper(Str::random(6));
        });
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
