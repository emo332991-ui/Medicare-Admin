<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\Researcher;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    /* ─────────────────────────────────────────────────────────────
       STEP 1 — Show "Forgot Password" form (enter email)
    ──────────────────────────────────────────────────────────────── */
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    /* ─────────────────────────────────────────────────────────────
       STEP 1 — Submit email, send OTP
    ──────────────────────────────────────────────────────────────── */
    public function sendOtp(Request $request)
    {
        $email = trim($request->input('email', ''));

        if (empty($email)) {
            return back()->withInput()->with('error', 'Please enter your email address.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Enter a valid email address.');
        }

        $user = Researcher::where('email', $email)->first();

        // Always store email and redirect — prevents user enumeration
        session(['password_reset_email' => $email]);

        if ($user) {
            $otp = OtpCode::generate($email, 'password_reset');
            Mail::to($email)->send(new OtpMail($otp->code, 'password_reset', $user->name));
        }

        return redirect()->route('password.otp')
            ->with('success', 'If an account exists for that email, a reset code has been sent.');
    }

    /* ─────────────────────────────────────────────────────────────
       STEP 2 — Show OTP verification form
    ──────────────────────────────────────────────────────────────── */
    public function showOtp(Request $request)
    {
        if (!session('password_reset_email')) {
            return redirect()->route('password.request')
                ->with('error', 'Please enter your email first.');
        }

        return view('auth.password-reset-verify');
    }

    /* ─────────────────────────────────────────────────────────────
       STEP 2 — Verify OTP
    ──────────────────────────────────────────────────────────────── */
    public function verifyOtp(Request $request)
    {
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        // Combine 6 digit inputs into one code
        $digits = $request->input('digits', []);
        $code   = implode('', array_map('trim', (array) $digits));

        if (strlen($code) !== 6 || !ctype_digit($code)) {
            return back()->with('error', 'Please enter the complete 6-digit verification code.');
        }

        $otpRecord = OtpCode::verify($email, $code, 'password_reset');

        if (!$otpRecord) {
            return back()->with('error', 'Invalid or expired code. Please request a new one.');
        }

        $otpRecord->markUsed();
        session(['password_reset_verified' => true]);

        return redirect()->route('password.new')
            ->with('success', 'Code verified! Please set your new password.');
    }

    /* ─────────────────────────────────────────────────────────────
       STEP 2 — Resend OTP
    ──────────────────────────────────────────────────────────────── */
    public function resendOtp(Request $request)
    {
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        $user = Researcher::where('email', $email)->first();

        if ($user) {
            $otp = OtpCode::generate($email, 'password_reset');
            Mail::to($email)->send(new OtpMail($otp->code, 'password_reset', $user->name));
        }

        return back()->with('success', 'A new code has been sent.');
    }

    /* ─────────────────────────────────────────────────────────────
       STEP 3 — Show "New Password" form
    ──────────────────────────────────────────────────────────────── */
    public function showNewPassword(Request $request)
    {
        if (!session('password_reset_verified')) {
            return redirect()->route('password.request')
                ->with('error', 'Please verify your code first.');
        }

        return view('auth.password-reset-new');
    }

    /* ─────────────────────────────────────────────────────────────
       STEP 3 — Save new password
    ──────────────────────────────────────────────────────────────── */
    public function updatePassword(Request $request)
    {
        if (!session('password_reset_verified')) {
            return redirect()->route('password.request')
                ->with('error', 'Please verify your code first.');
        }

        $pass  = trim($request->input('password', ''));
        $cpass = trim($request->input('password_confirmation', ''));

        if (empty($pass)) {
            return back()->with('error', 'Please enter a new password.');
        }
        if (strlen($pass) < 6) {
            return back()->with('error', 'Password must be at least 6 characters.');
        }
        if ($pass !== $cpass) {
            return back()->with('error', 'Passwords do not match. Please try again.');
        }

        $email = session('password_reset_email');
        $user  = Researcher::where('email', $email)->first();

        if (!$user) {
            session()->forget(['password_reset_email', 'password_reset_verified']);
            return redirect()->route('password.request')
                ->with('error', 'Account not found. Please start again.');
        }

        $user->password = Hash::make($pass);
        $user->save();

        session()->forget(['password_reset_email', 'password_reset_verified']);

        return redirect()->route('login')
            ->with('success', 'Password reset successfully! You can now log in.');
    }
}
