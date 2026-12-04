<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
    ];

    public function contacts(){return $this->hasMany(Contacts::class);}
    public function orders(){return $this->hasMany(Order::class);}
}
