<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (method_exists($user, 'createToken')) {
            $token = $user->createToken('api-token')->plainTextToken;
        } else {
            $token = Str::random(60);
        }

        return (new UserResource($user))->additional(['token' => $token])->response()->setStatusCode(201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if (method_exists($user, 'createToken')) {
            $token = $user->createToken('api-token')->plainTextToken;
        } else {
            $token = Str::random(60);
        }

        return (new UserResource($user))->additional(['token' => $token]);
    }

    public function logout(Request $request)
    {
        $user = $request->user() ?? Auth::user();

        if (! $user) {
            return response()->json(['message' => 'Not authenticated'], 401);
        }

        // If using Sanctum personal access tokens
        if (method_exists($user, 'currentAccessToken') && $request->bearerToken()) {
            try {
                $current = $user->currentAccessToken();
                if ($current) {
                    $current->delete();
                }
            } catch (\Throwable $e) {
                // ignore if token model not available
            }
        }

        // If user has tokens relation (sanctum), delete tokens if needed
        if (method_exists($user, 'tokens')) {
            try {
                $user->tokens()->delete();
            } catch (\Throwable $e) {
                // ignore when tokens model not present
            }
        }

        // Logout session-based auth
        try {
            Auth::logout();
            $request->session()?->invalidate();
            $request->session()?->regenerateToken();
        } catch (\Throwable $e) {
            // ignore session issues
        }

        return response()->json(['message' => 'Logged out']);
    }
}
