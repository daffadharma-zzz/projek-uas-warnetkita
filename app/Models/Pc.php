<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pc extends Model
{
    protected $fillable = [
        'pc_number',
        'name',
        'status',
        'description',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(PcSession::class);
    }
}