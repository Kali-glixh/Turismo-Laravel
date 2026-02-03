<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $table = 'photo';

    protected $fillable = [
        'idvacation',
        'path',
    ];

    public function vacation(): BelongsTo
    {
        return $this->belongsTo(Vacation::class, 'idvacation');
    }
}
