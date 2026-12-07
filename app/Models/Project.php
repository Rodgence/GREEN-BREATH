<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use Auditable, HasTranslations, SoftDeletes;

    public const STATUSES = ['planned', 'active', 'paused', 'completed', 'archived'];

    protected array $translatable = ['title', 'summary', 'description', 'objectives', 'beneficiary_description', 'funding_source'];

    protected $fillable = [
        'programme_id', 'code', 'slug', 'title', 'summary', 'description', 'objectives',
        'location', 'district', 'region', 'latitude', 'longitude', 'start_date', 'end_date',
        'status', 'manager_id', 'beneficiaries', 'beneficiary_description', 'funding_source',
        'budget', 'currency', 'image', 'gallery', 'video_url', 'is_featured', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'description' => 'array',
            'objectives' => 'array',
            'beneficiary_description' => 'array',
            'funding_source' => 'array',
            'gallery' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'published_at' => 'datetime',
            'budget' => 'decimal:2',
            'is_featured' => 'boolean',
            'beneficiaries' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class)->orderBy('sort_order');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectUpdate::class)->latest('published_at');
    }

    public function impactIndicators(): HasMany
    {
        return $this->hasMany(ImpactIndicator::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function volunteerAssignments(): HasMany
    {
        return $this->hasMany(VolunteerAssignment::class);
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('status', '!=', 'archived')
            ->where(function (Builder $query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function totalRaised(): float
    {
        return (float) Donation::query()
            ->where('status', 'confirmed')
            ->whereHas('campaign', fn ($q) => $q->where('project_id', $this->id))
            ->sum('amount');
    }

    public function progressPercent(): int
    {
        if (! $this->budget || (float) $this->budget <= 0) {
            return 0;
        }

        return (int) min(100, round($this->totalRaised() / (float) $this->budget * 100));
    }
}
