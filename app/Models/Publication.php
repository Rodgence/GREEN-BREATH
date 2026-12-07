<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    protected array $translatable = ['title', 'description'];

    protected $fillable = [
        'slug', 'title', 'description', 'file_path', 'cover_image', 'type',
        'published_at', 'downloads', 'is_public',
    ];

    protected function casts(): array
    {
        return ['title' => 'array', 'description' => 'array', 'published_at' => 'date', 'is_public' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
