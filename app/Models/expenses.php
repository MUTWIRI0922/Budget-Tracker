<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class expenses extends Model
{
    //
    protected $fillable = [
        'name',
        'amount',
        'date',
        'category',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(users::class);
    }
}
