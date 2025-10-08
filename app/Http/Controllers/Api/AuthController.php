<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Handle login request from Flutter app
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials are incorrect.',
            ], 401);
        }

        // Check if user is a leader or admin (only they can use the app)
        if (!$user->hasRole(['admin', 'leader'])) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Only leaders and admins can use this app.',
            ], 403);
        }

        // Create token using Laravel's built-in token generation
        $token = hash('sha256', Str::random(80));
        
        // Store token in database (you might want to create a tokens table)
        // For now, we'll use a simple approach
        $user->remember_token = $token;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(),
                'department' => $user->department ?? null,
            ],
        ]);
    }

    /**
     * Handle logout request from Flutter app
     */
    public function logout(Request $request)
    {
        try {
            // Delete the current access token
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
            ], 500);
        }
    }

    /**
     * Get authenticated user details
     */
    public function user(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(),
                'department' => $user->department ?? null,
            ],
        ]);
    }

    /**
     * Verify token validity
     */
    public function verifyToken(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Token is valid',
            'user' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->getRoleNames()->first(),
                'department' => $request->user()->department ?? null,
            ],
        ]);
    }
}