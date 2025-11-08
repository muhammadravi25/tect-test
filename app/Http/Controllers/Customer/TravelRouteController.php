<?php

namespace App\Http\Controllers\Customer;

use Exception;
use App\Models\TravelRoute;
use App\Enums\StatusTravelRouteEnum;
use App\Http\Controllers\Controller;

class TravelRouteController extends Controller
{
    public function index()
    {
        $travelDocuments =  TravelRoute::where('status', StatusTravelRouteEnum::Tersedia->value)->get();
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $travelDocuments], 200);
    }

    public function formApply(TravelRoute $travelRoute)
    {
        try {
            return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $travelRoute], 200);
        } catch (Exception $th) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan!'], 404);
        }
    }
}
