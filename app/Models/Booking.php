<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'travel_route_id',
        'seat_id',
        'user_id',
        'proof_of_transfer',
        'status'
    ];
}
