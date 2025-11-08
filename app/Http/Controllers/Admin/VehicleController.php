<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::all();
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $vehicles], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'heavy'         => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            Vehicle::create($validatedData);

            return response()->json(['status' => true, 'message' => 'Kendaraan telah ditambahkan!'], 201);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Kendaraan gagal ditambahkan!'], 500);
        }
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'heavy'    => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            $vehicle->update($validatedData);
            return response()->json(['status' => true, 'message' => 'Kendaraan telah diubah!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Kendaraan gagal diubah!'], 500);
        }
    }

    public function destroy(Vehicle $vehicle)
    {
        try {
            $vehicle->delete();
            return response()->json(['status' => true, 'message' => 'Kendaraan telah dihapus!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Kendaraan gagal dihapus!'], 500);
        }
    }
}
