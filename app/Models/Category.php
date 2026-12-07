<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasTranslations;

    protected array $translatable = ['name', 'description'];

    protected $fillable = ['slug', 'name', 'description', 'type'];

    protected function casts(): array
    {
        return ['name' => 'array', 'description' => 'array'];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
