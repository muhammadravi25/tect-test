<?php

namespace App\Http\Controllers\Admin;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelRoute extends Model
{
    protected $fillable = [
        'destination_id',
        'departure_time',
        'departure_date',
        'vehicle_id',
        'status'
    ];
}
