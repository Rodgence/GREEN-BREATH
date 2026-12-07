<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VolunteerOpportunity extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'description'];

    protected $fillable = ['title', 'description', 'project_id', 'location', 'commitment', 'slots', 'is_open'];

    protected function casts(): array
    {
        return ['title' => 'array', 'description' => 'array', 'is_open' => 'boolean'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(VolunteerAssignment::class, 'opportunity_id');
    }
}
