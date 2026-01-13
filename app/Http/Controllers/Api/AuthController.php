<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // validate request
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $otp = rand(1000, 9999);
        // Cache OTP for 5 minutes
        Cache::put('otp_' . $user->id, $otp, now()->addMinutes(5));
        Mail::to($user->email)->send(new OtpMail($otp));
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['message' => 'User registered successfully, OTP sent to email', 'user' => $user, 'auth_token' => $token], 201);
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Check OTP from cache
        $cachedOtp = Cache::get('otp_' . $user->id);
        if (!$cachedOtp || $cachedOtp != $request->otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 400);
        }

        // OTP verified
        $user->email_verified_at = now();
        $user->save();

        // Remove OTP from cache
        Cache::forget('otp_' . $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully'
        ]);
    }


    public function login(Request $request)
    {
        // 1. validate request
        $data = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        // 2. check user
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check(($data['password']), $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        if (!$user->email_verified_at) {
            return response()->json([
                'success' => false,
                'message' => 'Please verify your email first'
            ], 403);
        }

        // Delete old tokens (optional security)
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['message' => 'Login successful', 'user' => $user, 'auth_token' => $token], 200);
    }
    // forgetPassword
    public function forgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $otp = rand(1000, 9999);
        // Cache OTP for 5 minutes
        Cache::put('otp_' . $user->id, $otp, now()->addMinutes(5));
        Mail::to($user->email)->send(new OtpMail($otp));

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to your email'
        ]);
    }
    // resetPassword
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Check OTP from cache
        $cachedOtp = Cache::get('otp_' . $user->id);
        if (!$cachedOtp || $cachedOtp != $request->otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 400);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Remove OTP from cache
        Cache::forget('otp_' . $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
    }
    // changePassword
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 400);
        }
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully'], 200);
    }
}
