<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecurringCommitment extends Model
{
    protected $fillable = [
        'donation_id', 'donor_id', 'campaign_id', 'amount', 'currency', 'frequency',
        'next_charge_at', 'status', 'provider_token',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'next_charge_at' => 'date'];
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }
}
