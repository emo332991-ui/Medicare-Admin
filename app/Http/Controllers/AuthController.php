<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\Researcher;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    /* ─────────────── SHOW LOGIN ─────────────── */
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home');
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
            return back()->withInput()->with('error', 'Please fill in your email and password.');
        }
        if ($email === '') {
            return back()->withInput()->with('error', 'Email address is required.');
        }
        if ($pass === '') {
            return back()->withInput()->with('error', 'Password is required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Please enter a valid email address.');
        }
        if (strlen($pass) < 6) {
            return back()->withInput()->with('error', 'Password must be at least 6 characters.');
        }

        // Auth::attempt handles password check + session + remember me cookie
        if (!Auth::attempt(['email' => $email, 'password' => $pass], $remember)) {
            $user = Researcher::where('email', $email)->first();
            if (!$user) {
                return back()->withInput()->with('error', 'No account found with that email address.');
            }
            return back()->withInput()->with('error', 'Incorrect password. Please try again.');
        }

        $request->session()->regenerate();

        return redirect()->route('home');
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
            return back()->withInput()->with('error', 'Please fill in all required fields.');
        }
        if (strlen($name) < 2) {
            return back()->withInput()->with('error', 'Name must be at least 2 characters.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Please enter a valid email address.');
        }
        if (strlen($pass) < 6) {
            return back()->withInput()->with('error', 'Password must be at least 6 characters.');
        }
        if ($pass !== $cpass) {
            return back()->withInput()->with('error', 'Passwords do not match. Please try again.');
        }
        if (Researcher::where('email', $email)->exists()) {
            return back()->withInput()->with('error', 'This email is already registered. Please log in.');
        }

        // Optional fields
        $phone   = trim($request->input('phone', ''));
        $address = trim($request->input('address', ''));

        if ($phone !== '' && strlen($phone) > 20) {
            return back()->withInput()->with('error', 'Phone number must not exceed 20 characters.');
        }
        if ($address !== '' && strlen($address) > 255) {
            return back()->withInput()->with('error', 'Address must not exceed 255 characters.');
        }

        // Handle optional profile picture — store temporarily until OTP is verified
        $tempPicturePath = null;
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file    = $request->file('profile_picture');
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
                return back()->withInput()->with('error', 'Profile picture must be a JPG, PNG, GIF, or WEBP image.');
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return back()->withInput()->with('error', 'Profile picture must not exceed 2MB.');
            }
            $tempPicturePath = $file->store('temp', 'public');
        }

        session([
            'pending_register' => [
                'name'         => $name,
                'email'        => $email,
                'password'     => $pass,
                'phone'        => $phone ?: null,
                'address'      => $address ?: null,
                'temp_picture' => $tempPicturePath,
            ],
        ]);

        $otp = OtpCode::generate($email, 'register');
        Mail::to($email)->send(new OtpMail($otp->code, 'register', $name));

        return redirect()->route('register.otp')
            ->with('success', 'A 6-digit verification code has been sent to ' . $email);
    }

    /* ─────────────── LOGOUT ─────────────── */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
