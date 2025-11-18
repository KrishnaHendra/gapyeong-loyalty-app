<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'title',
        'description',
        'start_at',
        'end_at',
        'is_active'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function getStatusAttribute(): string
    {
        $now = now();

        if ($this->start_at && $this->start_at->isFuture()) {
            return 'upcoming';
        }

        if ($this->end_at && $this->end_at->isPast()) {
            return 'expired';
        }

        return 'active';
    }
}
