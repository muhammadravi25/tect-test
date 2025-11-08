<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTravelRouteEnum;
use Exception;
use Illuminate\Http\Request;
use App\Models\TravelDocument;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\TravelRoute;
use Illuminate\Support\Facades\Validator;

class TravelDocumentController extends Controller
{
    public function index()
    {
        $travelDocuments =  TravelDocument::all();
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $travelDocuments], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'travel_route_id'  => 'required|integer|exists:travel_routes,id',
            'driver' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $validatedData = $validator->validated();
            TravelRoute::where('id', $validatedData['travel_route_id'])->update(['status' => StatusTravelRouteEnum::TidakTersedia->value]);
            TravelDocument::create($validatedData);
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Surat Perjalanan telah ditambahkan!'], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Surat Perjalanan gagal ditambahkan!'], 500);
        }
    }
}
