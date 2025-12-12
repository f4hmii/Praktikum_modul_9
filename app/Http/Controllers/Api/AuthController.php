<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Method Register [cite: 71]
    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|confirmed|min:6',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Input is not valid',  
                'errors' => $e->errors(),
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return response()->json([
            'message' => 'Registration success',
        ], 201);
    }

    // Method Login [cite: 72]
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Input is not valid',
                'errors' => $e->errors(),
            ], 422);
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            // Membuat token
            $token = $user->createToken('api_token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'message' => 'Login success',
            ], 200);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Method Logout [cite: 73]
    public function logout(Request $request)
    {
        $user = $request->user();
        // Menghapus token yang sedang digunakan
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out. Token deleted.'], 200);
    }
}