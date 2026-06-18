<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerificationCodeMail;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Show register page
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle register
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | SEND OTP
        |--------------------------------------------------------------------------
        */
        if ($request->action === 'send_otp') {

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email'
            ]);

            if (User::where('email', $request->email)->exists()) {
                return back()->withErrors([
                    'email' => 'Email already registered.'
                ]);
            }

            $otp = rand(100000, 999999);

            session([
                'email_otp' => $otp,
                'otp_expires_at' => now()->addMinutes(2),
                'register_data' => [
                    'name' => $request->name,
                    'email' => $request->email
                ]
            ]);

            Mail::to($request->email)->send(
                new EmailVerificationCodeMail($otp)
            );

            return back()->with('success', 'OTP sent to your email.');
        }

        /*
        |--------------------------------------------------------------------------
        | VERIFY OTP & REGISTER
        |--------------------------------------------------------------------------
        */
        if ($request->action === 'verify') {

            $request->validate([
                'password' => 'required|min:6|confirmed',
                'otp' => 'required'
            ]);

            if (!session()->has('email_otp')) {
                return back()->withErrors([
                    'otp' => 'Please request OTP first.'
                ]);
            }

            if (now()->greaterThan(session('otp_expires_at'))) {
                return back()->withErrors([
                    'otp' => 'OTP expired. Please resend OTP.'
                ]);
            }

            if ($request->otp != session('email_otp')) {
                return back()->withErrors([
                    'otp' => 'Invalid OTP.'
                ]);
            }

            $data = session('register_data');

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($request->password),
                'email_verified_at' => now()
            ]);

            session()->forget(['email_otp', 'otp_expires_at', 'register_data']);

            Auth::login($user);

            return redirect()->route('dashboard');
        }

        return back();
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email'
        ]);

        if (User::where('email', $request->email)->exists()) {
            return response()->json([
                'error' => 'Email already registered'
            ], 422);
        }

        $otp = rand(100000, 999999);

        session([
            'email_otp' => $otp,
            'otp_expires_at' => now()->addMinutes(2),
            'register_data' => [
                'name' => $request->name,
                'email' => $request->email
            ]
        ]);

        Mail::to($request->email)->send(
            new EmailVerificationCodeMail($otp)
        );

        return response()->json([
            'success' => 'OTP sent successfully'
        ]);
    }
}
