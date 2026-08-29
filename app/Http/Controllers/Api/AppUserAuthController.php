<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AppUserAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'app_user_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:app_users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = AppUser::create([
            'app_user_name' => $validated['app_user_name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'api_token' => Str::random(60),
        ]);

        return response()->json([
            'token' => $user->api_token,
            'user' => [
                'app_user_id' => $user->app_user_id,
                'app_user_name' => $user->app_user_name,
                'email' => $user->email,
            ],
        ]);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = AppUser::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user->api_token = Str::random(60);
        $user->save();

        return response()->json([
            'token' => $user->api_token,
            'user' => [
                'app_user_id' => $user->app_user_id,
                'app_user_name' => $user->app_user_name,
                'email' => $user->email,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->input('token');

        if (! $token) {
            return response()->json([
                'message' => 'Token is required',
            ], 422);
        }

        $user = AppUser::where('api_token', $token)->first();

        if (! $user) {
            return response()->json([
                'message' => 'Invalid token',
            ], 401);
        }

        $user->api_token = null;
        $user->save();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
