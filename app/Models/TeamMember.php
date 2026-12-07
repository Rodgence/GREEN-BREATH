<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasTranslations;

    protected array $translatable = ['role', 'bio'];

    protected $fillable = [
        'name', 'role', 'bio', 'photo', 'email', 'phone', 'socials', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['role' => 'array', 'bio' => 'array', 'socials' => 'array', 'is_active' => 'boolean'];
    }
}
