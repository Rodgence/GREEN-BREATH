<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    protected array $translatable = ['title', 'summary', 'description', 'meta_title', 'meta_description'];

    protected $fillable = [
        'slug', 'title', 'summary', 'description', 'image', 'goal_amount', 'raised_amount',
        'currency', 'project_id', 'presets', 'starts_at', 'ends_at', 'is_active', 'is_featured',
        'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'description' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'presets' => 'array',
            'goal_amount' => 'decimal:2',
            'raised_amount' => 'decimal:2',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function confirmedDonations(): HasMany
    {
        return $this->donations()->where('status', 'confirmed');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function progressPercent(): int
    {
        $goal = (float) $this->goal_amount;

        if ($goal <= 0) {
            return 0;
        }

        return (int) min(100, round((float) $this->raised_amount / $goal * 100));
    }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->goal_amount - (float) $this->raised_amount);
    }

    public function amountPresets(): array
    {
        $presets = $this->presets;

        return is_array($presets) && $presets !== [] ? array_values($presets) : [5000, 10000, 25000, 50000, 100000];
    }
}
