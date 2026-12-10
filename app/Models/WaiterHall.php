<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaiterHall extends Model
{
    protected $fillable = ['user_id', 'restaurant_id', 'hall'];

    public function user()       { return $this->belongsTo(User::class); }
    public function restaurant() { return $this->belongsTo(Restaurant::class); }
}
