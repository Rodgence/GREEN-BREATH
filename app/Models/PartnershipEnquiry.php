<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnershipEnquiry extends Model
{
    protected $fillable = [
        'organisation_name', 'contact_name', 'email', 'phone', 'type', 'message',
        'status', 'assigned_to', 'internal_notes',
    ];

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
