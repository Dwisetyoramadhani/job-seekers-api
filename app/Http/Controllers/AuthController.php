<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\TryCatch;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $validate = $request->validate([
                'email' => 'required',
                'password' => 'required'
            ]);
            $user = User::where('email', $validate['email'])->first();

            if (!$user || !Hash::check($validate['password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email or password',
                ], 401);
            }

            $token = $user->createToken('api')->plainTextToken;

            return response()->json([
                'success' => 'true',
                'message' => 'login success',
                'data' => [
                    'token' => $token,
                    'user' => $user
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    public function me()
    {
        try {
            $me = auth()->user();
            if (!$me) {
                return response()->json([
                    'success' => 'false',
                    'message' => 'User not found',
                ]);
            }
            return response()->json([
                'success' => 'true',
                'data' => $me
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    public function logout()
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => 'false',
                    'message' => 'User not found',
                ]);
            }
            $user->currentAccessToken()->delete();
            return response()->json([
                'success' => 'true',
                'message' => 'Logged out successfully'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
}
