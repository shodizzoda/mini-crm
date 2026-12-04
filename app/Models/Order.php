<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'assigned_user_id',
        'title',
        'status',
    ];

    public function client(){return $this->belongsTo(Client::class);}
    public function user(){return $this->belongsTo(User::class, 'assigned_user_id');}
    

}
