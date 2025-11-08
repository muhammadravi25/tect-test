<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusSeatEnum;
use Exception;
use App\Models\Seat;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SeatController extends Controller
{
    public function index(Vehicle $vehicle)
    {
        $seats = [];
        if ($vehicle) {
            $seats = Seat::where('vehicle_id', $vehicle->id)->get();
        } else {
            $seats = Seat::all();
        }
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $seats], 200);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'number'  => 'required|string|max:255',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'status' => ['required', Rule::in(StatusSeatEnum::cases())]
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            Seat::create($validatedData);

            return response()->json(['status' => true, 'message' => 'Kursi telah ditambahkan!'], 201);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Kursi gagal ditambahkan!'], 500);
        }
    }

    public function update(Request $request, Seat $seat)
    {
        $validator = Validator::make($request->all(), [
            'number'  => 'required|string|max:255',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'status' => ['required', Rule::in(StatusSeatEnum::cases())]
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            $seat->update($validatedData);
            return response()->json(['status' => true, 'message' => 'Kursi telah diubah!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Kursi gagal diubah!'], 500);
        }
    }

    public function destroy(Seat $seat)
    {
        try {
            $seat->delete();
            return response()->json(['status' => true, 'message' => 'Kursi telah dihapus!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Kursi gagal dihapus!'], 500);
        }
    }
}
