<?php

namespace App\Http\Controllers\Customer;

use Exception;
use App\Models\Seat;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Enums\StatusSeatEnum;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\GD\Driver;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{

    public function apply(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'travel_route_id'  => 'required|integer|exists:travel_routes,id',
            'seat_id'  => 'required|integer|exists:seats,id',
            'proof_of_transfer' => 'required|image|file|max:1024'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $validatedData = $validator->validated();
            Seat::where('id', $validatedData['seat_id'])->update(['status' => StatusSeatEnum::SudahDipesan->value]);
            if ($request->image) {
                $validated['proof_of_transfer'] = $this->uploadImage($request);
            }
            Booking::create($validatedData);
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Travel telah dipesan!'], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Travel telah dipesan!'], 500);
        }
    }

    private function uploadImage($request)
    {
        $manager = new ImageManager(new Driver());

        $image = $manager->read($request->image);
        $encodedImage = $image->toWebp(75);
        $imagePath = 'invoices/' . uniqid() . '.webp';
        Storage::disk('public')->put($imagePath, $encodedImage);

        return $imagePath;
    }
}
