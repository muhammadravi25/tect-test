<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelDocument extends Model
{
    protected $fillable = [
        'travel_route_id',
        'driver',
    ];
}
