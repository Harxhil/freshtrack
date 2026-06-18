<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailVerificationController extends Controller
{
    /**
     * Show verify email page
     */
    public function show()
    {
        return view('auth.verify-email');
    }

    /**
     * Verify email using code
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required'
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect()->route('dashboard');
        }

        if ($user->email_verification_code === $request->code) {
            $user->email_verified_at = now();
            $user->email_verification_code = null;
            $user->save();

            return redirect()->route('dashboard')
                ->with('success', 'Email verified successfully!');
        }

        return back()->withErrors([
            'code' => 'Invalid verification code'
        ]);
    }
}
