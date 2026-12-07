<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Programme extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    protected array $translatable = ['title', 'tagline', 'description', 'objectives', 'activities', 'outcomes', 'meta_title', 'meta_description'];

    protected $fillable = [
        'slug', 'title', 'tagline', 'description', 'objectives', 'activities', 'outcomes',
        'icon', 'image', 'color', 'meta_title', 'meta_description', 'status', 'sort_order', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'tagline' => 'array',
            'description' => 'array',
            'objectives' => 'array',
            'activities' => 'array',
            'outcomes' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function impactIndicators(): HasMany
    {
        return $this->hasMany(ImpactIndicator::class);
    }
}
