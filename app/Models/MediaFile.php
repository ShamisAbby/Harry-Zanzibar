<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaFile extends Model
{
    protected $fillable = [
        'name',
        'file_path',
        'mime_type',
        'size',
        'disk',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->file_path);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function getExtensionAttribute(): string
    {
        return strtoupper(pathinfo($this->file_path, PATHINFO_EXTENSION));
    }

    /** [width, height] read from the file header, or null (SVG, PDF, missing file). */
    public function getDimensionsAttribute(): ?array
    {
        if (! $this->is_image || $this->mime_type === 'image/svg+xml') {
            return null;
        }

        $full = Storage::disk($this->disk ?: 'public')->path($this->file_path);
        $info = is_file($full) ? @getimagesize($full) : false;

        return $info ? [$info[0], $info[1]] : null;
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->size;

        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }
}
