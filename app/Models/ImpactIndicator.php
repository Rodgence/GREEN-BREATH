<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactIndicator extends Model
{
    use HasTranslations;

    protected array $translatable = ['name', 'notes'];

    protected $fillable = [
        'project_id', 'programme_id', 'name', 'unit', 'target_value', 'achieved_value',
        'is_verified', 'verified_at', 'verified_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'notes' => 'array',
            'target_value' => 'decimal:2',
            'achieved_value' => 'decimal:2',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
