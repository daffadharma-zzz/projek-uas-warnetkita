<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function timeWallet(): HasOne
    {
        return $this->hasOne(TimeWallet::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function pcSessions(): HasMany
    {
        return $this->hasMany(PcSession::class);
    }

    public function adjustmentsMade(): HasMany
    {
        return $this->hasMany(TimeAdjustment::class, 'admin_id');
    }

    public function adjustmentsReceived(): HasMany
    {
        return $this->hasMany(TimeAdjustment::class, 'user_id');
    }
}