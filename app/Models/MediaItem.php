<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MediaItem extends Model
{
    use HasTranslations;

    protected array $translatable = ['alt', 'caption'];

    protected $fillable = [
        'disk', 'path', 'filename', 'original_name', 'mime_type', 'size',
        'width', 'height', 'alt', 'caption', 'folder', 'album_id', 'sort_order', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'alt' => 'array',
            'caption' => 'array',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }
}
