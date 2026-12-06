<?php

namespace App\Http\Controllers;

use App\Models\Researcher;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;

class OtpController extends Controller
{
    /* ─────────────── SHOW VERIFY FORM ─────────────── */
    public function show()
    {
        if (!session('otp_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.otp');
    }

    /* ─────────────── VERIFY OTP ─────────────── */
    public function verify(Request $request)
    {
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        // Combine 6 digit inputs into one code
        $digits = $request->input('digits', []);
        $code   = implode('', array_map('trim', (array) $digits));

        if (strlen($code) !== 6 || !ctype_digit($code)) {
            return back()->with('error', 'Please enter the complete 6-digit code.');
        }

        $user = Researcher::find($userId);
        if (!$user) {
            session()->forget(['otp_user_id', 'otp_remember']);
            return redirect()->route('login')->with('error', 'Session expired. Please log in again.');
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return back()->with('error', 'The code has expired. Please request a new one.');
        }

        if ($user->otp !== $code) {
            return back()->with('error', 'Invalid code. Please check and try again.');
        }

        // Clear OTP
        $user->otp            = null;
        $user->otp_expires_at = null;

        // Remember Me
        $remember = session('otp_remember', false);
        $response = null;

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $user->remember_token = $token;
            $user->save();
            $cookie = Cookie::make('remember_token', $token, 60 * 24 * 30, '/', null, config('session.secure'), true);
        } else {
            $user->save();
        }

        // Complete login
        $request->session()->regenerate();
        session()->forget(['otp_user_id', 'otp_remember']);

        if ($user->role === 'admin') {
            session(['admin_login' => $user->email]);
            $redirect = redirect()->route('admin.dashboard');
        } else {
            session(['user_login' => $user->email]);
            $redirect = redirect()->route('home');
        }

        if ($remember && isset($cookie)) {
            return $redirect->withCookie($cookie);
        }

        return $redirect;
    }

    /* ─────────────── RESEND OTP ─────────────── */
    public function resend(Request $request)
    {
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = Researcher::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->otp            = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        Mail::to($user->email)->send(new OtpMail($otp, 'login', $user->name));

        return back()->with('success', 'A new code has been sent to your email.');
    }
}
