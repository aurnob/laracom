<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:Admin,Vendor,Customer'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        $token = JWTAuth::fromUser($user);
        $refreshToken = bin2hex(random_bytes(64));
        $user->refresh_token = $refreshToken;
        $user->save();

        return response()->json(['user' => $user, 'token' => $token, 'refresh_token' => $refreshToken]);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = JWTAuth::setToken($token)->toUser();

        $refreshToken = bin2hex(random_bytes(64));
        $user->refresh_token = $refreshToken;
        $user->save();
        return response()->json(['token' => $token, 'refresh_token' => $refreshToken]);
    }

    public function refresh(Request $request)
    {
        $user = User::where('refresh_token', $request->refresh_token)->first();
        if (!$user) return response()->json(['error' => 'Invalid refresh token'], 401);
        $token = JWTAuth::fromUser($user);
        return response()->json(['token' => $token]);
    }

    // Get current logged-in user
    public function me(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();
        return response()->json($user);
    }

    // Logout (invalidate JWT)
    public function logout(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();

        JWTAuth::invalidate(JWTAuth::getToken());

        // Also remove refresh token
        $user->refresh_token = null;
        $user->save();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
