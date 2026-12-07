<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;

class MenuItem extends Model
{
    use HasTranslations;

    protected array $translatable = ['label'];

    protected $fillable = [
        'menu_id', 'parent_id', 'label', 'url', 'route', 'target', 'sort_order', 'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'label' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order');
    }

    public function href(): string
    {
        if (filled($this->route) && Route::has($this->route)) {
            return route($this->route);
        }

        return $this->url ?: '#';
    }
}
