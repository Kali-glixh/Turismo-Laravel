<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $table = 'reservation';

    protected $fillable = [
        'iduser',
        'idvacation',
        'start_date',
        'end_date',
        'people',
        'notes',
        'total_price',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'iduser');
    }

    public function vacation(): BelongsTo
    {
        return $this->belongsTo(Vacation::class, 'idvacation');
    }
}
