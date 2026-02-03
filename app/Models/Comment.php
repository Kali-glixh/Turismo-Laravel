<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $table = 'comment';

    protected $fillable = ['iduser', 'idvacation', 'text'];

    public function vacation()
    {
        return $this->belongsTo(Vacation::class, 'idvacation');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser');
    }
}