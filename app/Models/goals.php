<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class goals extends Model
{
    //
    protected $fillable = [
        'name',
        'type',
        'target_amount',
        'target_date',
    ];
    public function user()
    {
        return $this->belongsTo(users::class);
    }
}
