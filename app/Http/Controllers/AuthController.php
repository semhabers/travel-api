<?php

namespace App\Http\Controllers;

use App\Models\User;
use Faker\Core\Uuid;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum', ['except' => ['Login', 'Register']]);
    }

    public function Login(Request $request): JsonResponse{
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)){
            $user = Auth::user();

            return response()->json([
                'user' => $user,
                'auth' => [
                    'token' => $user->createToken('ApiToken')->plainTextToken,
                    'type' => 'bearer'
                ]
            ], 200);
        }

        return response()->json([], 401);
    }

    public function Register(Request $request): JsonResponse{
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6'
        ]);

        $user = new User([
            'id' => Str::uuid(),
            'email' => $request->email,
            'name' => $request->name,
            'password' => Hash::make($request->password)
        ]);

        $user->save();

        return response()->json(['user' => $user], 200);
    }

    public function Logout(): JsonResponse
    {
        Auth::user()->tokens()->delete();
        return response()->json([], 200);
    }

    public function Refresh(): JsonResponse
    {
        return response()->json([
            'user' => Auth::user(),
            'authorisation' => [
                'token' => Auth::refresh(),
                'type' => 'bearer',
            ]
        ], 200);
    }
}
