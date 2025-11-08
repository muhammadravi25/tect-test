<?php

namespace Database\Seeders;

use App\Models\Seat;
use App\Models\Vehicle;
use App\Models\Destination;
use App\Models\TravelRoute;
use App\Enums\StatusSeatEnum;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Enums\StatusTravelRouteEnum;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $data1 = Vehicle::create([
            'name' => 'Mishubishi',
            'heavy' => 1000
        ]);

        for ($i = 1; $i < 4; $i++) {
            Seat::create([
                'number' => $i,
                'vehicle_id' => $data1->id,
                'status' => StatusSeatEnum::Tersedia->value
            ]);
        }


        $data2 = Vehicle::create([
            'name' => 'Pajero',
            'heavy' => 2000
        ]);

        for ($i = 1; $i < 5; $i++) {
            Seat::create([
                'number' => $i,
                'vehicle_id' => $data2->id,
                'status' => StatusSeatEnum::Tersedia->value
            ]);
        }


        $data3 = Vehicle::create([
            'name' => 'Avanza',
            'heavy' => 3000
        ]);

        for ($i = 1; $i < 7; $i++) {
            Seat::create([
                'number' => $i,
                'vehicle_id' => $data3->id,
                'status' => StatusSeatEnum::Tersedia->value
            ]);
        }

        $destination1 = Destination::create([
            'district/city' => 'Bandung',
            'province' => 'Jawa Barat'
        ]);

        $destination2 = Destination::create([
            'district/city' => 'Semarang',
            'province' => 'Jawa Tengah'
        ]);

        $current = Carbon::now()->addDays(2);
        DB::table('travel_routes')->insert([
            'destination_id' => 1,
            'departure_time' => date('H:i:s', strtotime($current)),
            'departure_date' =>  date('Y-m-d', strtotime($current)),
            'vehicle_id' => 1,
            'status' => StatusTravelRouteEnum::Tersedia->value
        ]);

        DB::table('travel_routes')->insert([
            'destination_id' => 2,
            'departure_time' => $current->format('h:i:s'),
            'departure_date' => $current->format('Y-m-d'),
            'vehicle_id' => 2,
            'status' => StatusTravelRouteEnum::Tersedia->value
        ]);
    }
}
