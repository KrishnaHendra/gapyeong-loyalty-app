<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPoint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'handled_by',
        'direction',
        'points',
        'label',
        'reference_type',
        'reference_id',
        'notes',
        'transacted_at',
    ];

    /**
     * The attributes that should be guarded.
     *
     * @var array<int, string>
     */
    protected $guarded = [
        'id',
        'net_points',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'points' => 'integer',
        'net_points' => 'integer',
        'reference_id' => 'integer',
        'transacted_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (UserPoint $record): void {
            $points = abs($record->points ?? 0);

            if (empty($record->direction)) {
                $record->direction = $points >= 0 ? 'credit' : 'debit';
            }

            if ($record->direction === 'debit') {
                $record->net_points = -$points;
            } else {
                $record->net_points = $points;
            }

            $record->points = $points;

            if (!$record->transacted_at) {
                $record->transacted_at = now();
            }
        });
    }

    /**
     * Get the user that owns the transaction.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cashier that handled the transaction.
     */
    public function handledBy()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /**
     * Scope a query to only include transactions handled by a specific cashier.
     */
    public function scopeHandledBy($query, int $userId)
    {
        return $query->where('handled_by', $userId);
    }

    /**
     * Scope a query to only include credit transactions.
     */
    public function scopeCredits($query)
    {
        return $query->where('direction', 'credit');
    }

    /**
     * Scope a query to only include debit transactions.
     */
    public function scopeDebits($query)
    {
        return $query->where('direction', 'debit');
    }

    /**
     * Get a friendly representation of the direction.
     */
    public function getDirectionLabelAttribute(): string
    {
        return $this->direction === 'credit' ? 'Penambahan' : 'Pengurangan';
    }

    /**
     * Get the signed points value.
     */
    public function getSignedPointsAttribute(): int
    {
        return $this->net_points ?? 0;
    }

    /**
     * Determine if the transaction is a credit.
     */
    public function getIsCreditAttribute(): bool
    {
        return $this->direction === 'credit';
    }

    /**
     * Determine if the transaction is a debit.
     */
    public function getIsDebitAttribute(): bool
    {
        return $this->direction === 'debit';
    }
}
