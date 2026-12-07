<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    protected $fillable = [
        'user_id', 'type', 'name', 'organisation_name', 'email', 'phone', 'country', 'locale', 'is_anonymous',
    ];

    protected function casts(): array
    {
        return ['is_anonymous' => 'boolean'];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function displayName(): string
    {
        if ($this->is_anonymous) {
            return 'Anonymous';
        }

        return $this->type === 'organisation' && $this->organisation_name
            ? $this->organisation_name
            : $this->name;
    }
}
