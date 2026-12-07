<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasTranslations;

    protected array $translatable = ['description'];

    protected $fillable = [
        'name', 'slug', 'logo', 'description', 'website', 'category', 'is_public', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['description' => 'array', 'is_public' => 'boolean'];
    }
}
