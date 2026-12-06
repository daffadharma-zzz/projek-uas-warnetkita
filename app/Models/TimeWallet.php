<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeWallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance_seconds',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}