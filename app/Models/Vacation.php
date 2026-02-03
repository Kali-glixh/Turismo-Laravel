<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacation extends Model
{
    protected $table = 'vacation';

    protected $fillable = [
        'title',
        'description',
        'price',
        'country',
        'idtype',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'idtype');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class, 'idvacation');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'idvacation');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'idvacation');
    }
}
