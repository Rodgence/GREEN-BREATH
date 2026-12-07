<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectUpdate extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'body'];

    protected $fillable = ['project_id', 'title', 'body', 'image', 'author_id', 'published_at'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'body' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
