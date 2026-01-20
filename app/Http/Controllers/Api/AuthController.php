<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'mobile' => 'required',
            'password' => 'required'
        ]);

//        return response()->json([
//            'status' => true,
//            'user' => $request->all()
//        ]);

        if (!Auth::attempt($request->only('mobile', 'password'))) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $user = Auth::user();

        // 🔥 IMPORTANT: update login tracking
        $user->update([
            'last_login_at' => now(),
            'is_online'     => true,
        ]);

        // Delete old tokens (optional but recommended)
        $user->tokens()->delete();
        $token = $user->createToken('agent-token')->plainTextToken;

        return response()->json([
            'status' => true,
            'token' => $token,
            'token_type' => 'bearer',
            'user' => $user
        ]);
    }


    public function logout(Request $request)
    {
        $user = $request->user();

        // delete current token only
        $request->user()->currentAccessToken()->delete();

        // if no active tokens left → offline
        if ($user->tokens()->count() === 0) {
            $user->update(['is_online' => false]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }


}
