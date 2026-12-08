<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class budgets extends Model
{
    //
    protected $fillable = [
        'budget_code',
        'start_date',
        'end_date',
        'amount',
        'status',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(users::class);      
    }
    public function budgetItems()
    {
        return $this->hasMany(budgetitems::class);
    }
}
