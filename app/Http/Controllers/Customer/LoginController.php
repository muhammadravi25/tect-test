<?php

namespace App\Http\Controllers\Customer;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'     => 'required|string|max:255|exists:users',
            'password'     => 'required|string|max:225',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        $validatedData = $validator->validated();

        $user = User::where('username', $validatedData['username'])->first();

        if (!$user && !Hash::check($validatedData['password'], $user->password)) {
            return response()->json(['status' => false, 'message' => 'Username atau Pasword anda salah!'], 400);
        }

        try {
            $token = $user->createToken($user->name, [$user->username, $user->role]);
            return response()->json(['status' => true, 'message' => 'Login berhasil dilakukan!', 'token' => $token->plainTextToken], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Login gagal dilakukan!'], 500);
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'     => 'required|string|max:255|unique:users,username',
            'name'         => 'required|string|max:255',
            'password'     => 'required|string|max:225',
            'confirmPassword' => 'required|string|max:255|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validasi data gagal!', 'errors' => $validator->errors()], 422);
        }

        try {
            $validatedData = $validator->validated();

            User::create($validatedData);

            return response()->json(['status' => true, 'message' => 'Akun telah didaftarkan!'], 201);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Akun gagal didaftarkan!'], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->tokens()->delete();
            return response()->json(['status' => true, 'message' => 'Logout berhasil dilakukan!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Logout gagal dilakukan!'], 500);
        }
    }
}
