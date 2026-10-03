<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\Researcher;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterOtpController extends Controller
{
    /* ─────────────── SHOW OTP FORM ─────────────── */
    public function show(Request $request)
    {
        if (!session('pending_register')) {
            return redirect()->route('register')
                ->with('error', 'Session expired. Please fill in the registration form again.');
        }

        return view('auth.register-otp');
    }

    /* ─────────────── VERIFY OTP & CREATE USER ─────────────── */
    public function verify(Request $request)
    {
        $pending = session('pending_register');

        if (!$pending) {
            return redirect()->route('register')
                ->with('error', 'Session expired. Please register again.');
        }

        // Combine 6 digit inputs into one code
        $digits = $request->input('digits', []);
        $code   = implode('', array_map('trim', (array) $digits));

        if (strlen($code) !== 6 || !ctype_digit($code)) {
            return back()->with('error', 'Please enter the complete 6-digit code.');
        }

        $email     = $pending['email'];
        $otpRecord = OtpCode::verify($email, $code, 'register');

        if (!$otpRecord) {
            return back()->with('error', 'Invalid or expired code. Please try again.');
        }

        // Double-check email not taken (race condition guard)
        if (Researcher::where('email', $email)->exists()) {
            session()->forget('pending_register');
            return redirect()->route('register')
                ->with('error', 'This email was already registered. Please log in.');
        }

        // Mark OTP as used
        $otpRecord->markUsed();

        // Create the researcher account
        Researcher::create([
            'name'     => $pending['name'],
            'email'    => $email,
            'password' => Hash::make($pending['password']),
            'role'     => 'researcher',
        ]);

        session()->forget('pending_register');

        return redirect()->route('login')
            ->with('success', 'Account created successfully! You can now log in.');
    }

    /* ─────────────── RESEND OTP ─────────────── */
    public function resend(Request $request)
    {
        $pending = session('pending_register');

        if (!$pending) {
            return redirect()->route('register')
                ->with('error', 'Session expired. Please register again.');
        }

        $otp = OtpCode::generate($pending['email'], 'register');
        Mail::to($pending['email'])->send(new OtpMail($otp->code, 'register', $pending['name']));

        return back()->with('success', 'A new code has been sent to ' . $pending['email']);
    }
}
