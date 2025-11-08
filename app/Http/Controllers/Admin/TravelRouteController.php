<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTravelRouteEnum;
use App\Models\TravelRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use TheSeer\Tokenizer\Exception;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TravelRouteController extends Controller
{
    public function index()
    {
        $travelRoutes = TravelRoute::all();
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $travelRoutes], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'destination_id'  => 'required|integer|exists:destinations,id',
            'departure_time' => 'required',
            'departure_date' => 'required',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'status' => ['required', Rule::in(StatusTravelRouteEnum::cases())]
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            TravelRoute::create($validatedData);

            return response()->json(['status' => true, 'message' => 'Jadwal tujuan telah ditambahkan!'], 201);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Jadwal tujuan gagal ditambahkan!'], 500);
        }
    }

    public function update(Request $request, TravelRoute $travelRoute)
    {
        $validator = Validator::make($request->all(), [
            'destination_id'  => 'required|integer|exists:destinations,id',
            'departure_time' => 'required',
            'departure_date' => 'required',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'status' => ['required', Rule::in(StatusTravelRouteEnum::cases())]
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            $travelRoute->update($validatedData);
            return response()->json(['status' => true, 'message' => 'Jadwal tujuan telah diubah!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Jadwal tujuan gagal diubah!'], 500);
        }
    }
    
    public function destroy(TravelRoute $travelRoute)
    {
        try {
            $travelRoute->delete();
            return response()->json(['status' => true, 'message' => 'Jadwal tujuan telah dihapus!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Jadwal tujuan gagal dihapus!'], 500);
        }
    }
}
