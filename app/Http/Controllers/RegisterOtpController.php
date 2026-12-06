<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\Researcher;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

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

        $digits = $request->input('digits', []);
        $code   = implode('', array_map('trim', (array) $digits));

        if (strlen($code) !== 6 || !ctype_digit($code)) {
            return back()->with('error', 'Please enter the complete 6-digit verification code.');
        }

        $email     = $pending['email'];
        $otpRecord = OtpCode::verify($email, $code, 'register');

        if (!$otpRecord) {
            return back()->with('error', 'Invalid or expired code. Please request a new one.');
        }

        if (Researcher::where('email', $email)->exists()) {
            // Clean up temp picture if any
            if (!empty($pending['temp_picture'])) {
                Storage::disk('public')->delete($pending['temp_picture']);
            }
            session()->forget('pending_register');
            return redirect()->route('register')
                ->with('error', 'This email was already registered. Please log in.');
        }

        $otpRecord->markUsed();

        // Move temp profile picture to permanent location (if uploaded)
        $profilePicture = null;
        if (!empty($pending['temp_picture'])) {
            $tempPath = $pending['temp_picture'];
            if (Storage::disk('public')->exists($tempPath)) {
                $ext         = pathinfo($tempPath, PATHINFO_EXTENSION);
                $finalPath   = 'profiles/' . uniqid('pic_', true) . '.' . $ext;
                Storage::disk('public')->move($tempPath, $finalPath);
                $profilePicture = $finalPath;
            }
        }

        $researcher = Researcher::create([
            'name'            => $pending['name'],
            'email'           => $email,
            'password'        => Hash::make($pending['password']),
            'role'            => 'researcher',
            'phone'           => $pending['phone'] ?? null,
            'address'         => $pending['address'] ?? null,
            'profile_picture' => $profilePicture,
        ]);

        session()->forget('pending_register');

        // Log the new researcher in automatically
        Auth::login($researcher);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Account created successfully! Welcome to MediCare.');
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
