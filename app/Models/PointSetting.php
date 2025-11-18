<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class PointSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount_per_point',
        'points_rewarded',
        'updated_by',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function calculatePoints(int $amount): int
    {
        if ($this->amount_per_point <= 0) {
            return 0;
        }

        $multiplier = floor($amount / $this->amount_per_point);
        return $multiplier * $this->points_rewarded;
    }
}
