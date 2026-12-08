<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class budgetitems extends Model
{
    //
    protected $fillable = [
        'name',
        'amount',
        'category',
        'budget_id',
    ];
    public function budget()
    {
        return $this->belongsTo(budgets::class);
    }
}
