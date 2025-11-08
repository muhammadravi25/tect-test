<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Enums\StatusBookingEnum;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('status', StatusBookingEnum::Pending->value)->get();
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $bookings], 200);
    }

    public function show(Booking $booking)
    {
        try {
            $booking['url'] = asset('storage/' . $booking->proof_of_transfer);
            return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $booking], 200);
        } catch (Exception $th) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan!'], 404);
        }
    }

    public function update(Request $request, Booking $booking)
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', Rule::in(StatusBookingEnum::cases())]
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            $booking->update($validatedData);
            return response()->json(['status' => true, 'message' => 'Pemesanan telah diubah!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Pemesanan gagal diubah!'], 500);
        }
    }

    public function destroy(Booking $booking)
    {
        try {
            $booking->delete();
            return response()->json(['status' => true, 'message' => 'Pemesanan telah dihapus!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Pemesanan gagal dihapus!'], 500);
        }
    }
}
