<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\Researcher;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    /* ─────────────── SHOW LOGIN ─────────────── */
    public function showLogin(Request $request)
    {
        // Remember Me: restore session from cookie
        if (!session('user_login') && !session('admin_login')) {
            $token = $request->cookie('remember_token');
            if ($token) {
                $user = Researcher::where('remember_token', $token)->first();
                if ($user) {
                    $request->session()->regenerate();
                    if ($user->role === 'admin') {
                        session(['admin_login' => $user->email]);
                        return redirect()->route('admin.dashboard');
                    } else {
                        session(['user_login' => $user->email]);
                        return redirect()->route('home');
                    }
                }
            }
        }

        return view('auth.login');
    }

    /* ─────────────── LOGIN ─────────────── */
    public function login(Request $request)
    {
        $email    = trim($request->input('email', ''));
        $pass     = trim($request->input('pass', ''));
        $remember = $request->boolean('remember');

        if ($email === '' && $pass === '') {
            return back()->withInput()->with('error', 'Please fill in all fields.');
        }
        if ($email === '') {
            return back()->withInput()->with('error', 'Please enter your Email.');
        }
        if ($pass === '') {
            return back()->withInput()->with('error', 'Please enter your Password.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Enter a valid email address.');
        }
        if (strlen($pass) < 8) {
            return back()->withInput()->with('error', 'Password must be at least 8 characters.');
        }

        $user = Researcher::where('email', $email)->first();

        if (!$user) {
            return back()->withInput()->with('error', 'No account found with that email.');
        }

        $valid = Hash::check($pass, $user->password);

        if (!$valid) {
            return back()->withInput()->with('error', 'Incorrect password.');
        }

        // Generate OTP for login
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->otp            = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        session([
            'otp_user_id' => $user->id,
            'otp_remember' => $remember,
        ]);

        Mail::to($user->email)->send(new OtpMail($otp, 'login', $user->name));

        return redirect()->route('otp.verify');
    }

    /* ─────────────── SHOW REGISTER ─────────────── */
    public function showRegister()
    {
        return view('auth.register');
    }

    /* ─────────────── REGISTER (step 1 — send OTP) ─────────────── */
    public function register(Request $request)
    {
        $name  = trim($request->input('name', ''));
        $email = trim($request->input('email', ''));
        $pass  = trim($request->input('pass', ''));
        $cpass = trim($request->input('cpass', ''));

        if (empty($name) || empty($email) || empty($pass) || empty($cpass)) {
            return back()->withInput()->with('error', 'Please fill in all fields.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Enter a valid email address.');
        }
        if (strlen($name) < 2) {
            return back()->withInput()->with('error', 'Name must be at least 2 characters.');
        }
        if (strlen($pass) < 8) {
            return back()->withInput()->with('error', 'Password must be at least 8 characters.');
        }
        if ($pass !== $cpass) {
            return back()->withInput()->with('error', 'Passwords do not match.');
        }
        if (Researcher::where('email', $email)->exists()) {
            return back()->withInput()->with('error', 'Email is already registered.');
        }

        // Store pending registration data in session (user not created yet)
        session([
            'pending_register' => [
                'name'     => $name,
                'email'    => $email,
                'password' => $pass, // plain — will be hashed on confirm
            ],
        ]);

        // Generate OTP and send email
        $otp = OtpCode::generate($email, 'register');
        Mail::to($email)->send(new OtpMail($otp->code, 'register', $name));

        return redirect()->route('register.otp')
            ->with('success', 'A 6-digit verification code has been sent to ' . $email);
    }

    /* ─────────────── LOGOUT ─────────────── */
    public function logout(Request $request)
    {
        $request->session()->flush();
        $cookie = Cookie::forget('remember_token');
        return redirect()->route('login')->withCookie($cookie);
    }
}
