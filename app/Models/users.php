<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;

class users extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function expenses()
    {
        return $this->hasMany(expenses::class);
    }
    public function budgets()
    {
        return $this->hasMany(budgets::class);
    }
    public function goals()
    {
        return $this->hasMany(goals::class);
    }

}
