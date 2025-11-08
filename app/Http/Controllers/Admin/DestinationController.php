<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Destination;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DestinationController extends Controller
{

    public function index()
    {
        $destinations = Destination::all();
        return response()->json(['status' => true, 'message' => 'Data berhasil ditemukan!', 'data' =>  $destinations], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'district/city'  => 'required|string|max:255',
            'province' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            Destination::create($validatedData);

            return response()->json(['status' => true, 'message' => 'Destinasi telah ditambahkan!'], 201);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Destinasi gagal ditambahkan!'], 500);
        }
    }

    public function update(Request $request, Destination $destination)
    {
        $validator = Validator::make($request->all(), [
            'district/city'  => 'required|string|max:255',
            'province' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            $destination->update($validatedData);
            return response()->json(['status' => true, 'message' => 'Destinasi telah diubah!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Destinasi gagal diubah!'], 500);
        }
    }

    public function destroy(Destination $destination)
    {
        try {
            $destination->delete();
            return response()->json(['status' => true, 'message' => 'Destinasi telah dihapus!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Destinasi gagal dihapus!'], 500);
        }
    }
}
