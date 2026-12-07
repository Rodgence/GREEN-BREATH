<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationReceipt extends Model
{
    protected $fillable = ['donation_id', 'number', 'issued_at', 'emailed_at', 'pdf_path'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime', 'emailed_at' => 'datetime'];
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }
}
