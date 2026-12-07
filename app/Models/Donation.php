<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Donation extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'failed', 'cancelled', 'refunded'];

    protected $fillable = [
        'reference', 'campaign_id', 'donor_id', 'donor_name', 'donor_email', 'donor_phone',
        'is_anonymous', 'amount', 'currency', 'frequency', 'status', 'provider',
        'provider_reference', 'message', 'locale', 'receipt_number', 'confirmed_at',
        'verified_by', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'is_anonymous' => 'boolean',
            'confirmed_at' => 'datetime',
        ];
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'GB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(DonationReceipt::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function recurringCommitment(): HasOne
    {
        return $this->hasOne(RecurringCommitment::class);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function displayDonorName(): string
    {
        if ($this->is_anonymous) {
            return 'Anonymous';
        }

        return $this->donor?->displayName() ?: ($this->donor_name ?: 'Anonymous');
    }
}
