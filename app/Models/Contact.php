<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'client_id',
        'name',
        'phone',
        'email',
        'position',
    ];

    public function client(){return $this->belongsTo(Client::class);}

}
