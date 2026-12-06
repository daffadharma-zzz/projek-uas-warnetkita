<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PcSession extends Model
{
    protected $fillable = [
        'user_id',
        'pc_id',
        'started_at',
        'paused_at',
        'ended_at',
        'remaining_seconds',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'paused_at' => 'datetime',
            'ended_at' => 'datetime',
            'remaining_seconds' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pc()
    {
        return $this->belongsTo(Pc::class);
    }
}