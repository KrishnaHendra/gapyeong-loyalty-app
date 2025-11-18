<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone_number',
        'date_of_birth',
        'role_id',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    /**
     * Get the role associated with the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get all point transactions for the user.
     */
    public function pointTransactions(): HasMany
    {
        return $this->hasMany(UserPoint::class)->orderByDesc('transacted_at');
    }

    /**
     * Get all point transactions handled by the user as a cashier.
     */
    public function handledPointTransactions(): HasMany
    {
        return $this->hasMany(UserPoint::class, 'handled_by')->orderByDesc('transacted_at');
    }

    /**
     * Get the most recent point transactions for the user.
     */
    public function recentPointTransactions(): HasMany
    {
        return $this->pointTransactions()->latest()->limit(10);
    }

    /**
     * Get the current point balance for the user.
     */
    public function getPointBalanceAttribute(): int
    {
        if (array_key_exists('point_balance', $this->attributes)) {
            return (int) $this->attributes['point_balance'];
        }

        if ($this->relationLoaded('pointTransactions')) {
            return (int) $this->pointTransactions->sum('net_points');
        }

        return (int) $this->pointTransactions()->sum('net_points');
    }
}
