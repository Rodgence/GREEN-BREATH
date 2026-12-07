<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    protected array $translatable = ['title', 'subtitle', 'excerpt', 'body', 'meta_title', 'meta_description'];

    protected $fillable = [
        'slug', 'title', 'subtitle', 'excerpt', 'body', 'template',
        'meta_title', 'meta_description', 'og_image', 'status', 'is_home',
        'published_at', 'sort_order', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'subtitle' => 'array',
            'excerpt' => 'array',
            'body' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'is_home' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function visibleSections(): HasMany
    {
        return $this->sections()->where('is_visible', true);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeHome($query)
    {
        return $query->where('is_home', true);
    }

    public function url(): string
    {
        return $this->is_home ? route('home') : route('pages.show', $this->slug);
    }
}
