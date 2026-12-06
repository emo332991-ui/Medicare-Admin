<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientQuickAddController extends Controller
{
    public function store(Request $request)
    {
        $name           = trim($request->input('name', ''));
        $email          = trim($request->input('email', ''));
        $age            = trim($request->input('age', ''));
        $gender         = trim($request->input('gender', ''));
        $disease_type   = trim($request->input('disease_type', ''));
        $blood_pressure = trim($request->input('blood_pressure', ''));
        $sugar_level    = trim($request->input('sugar_level', ''));
        $bmi            = trim($request->input('bmi', ''));

        // Validation
        if ($name === '' || $age === '' || $gender === '' || $disease_type === '' ||
            $blood_pressure === '' || $sugar_level === '' || $bmi === '') {
            return back()->with('add_error', 'Please fill in all required fields.')->withInput();
        }
        if (!is_numeric($age) || $age < 0 || $age > 150) {
            return back()->with('add_error', 'Age must be a valid number (0–150).')->withInput();
        }
        if (!is_numeric($bmi) || $bmi <= 0) {
            return back()->with('add_error', 'BMI must be a positive number.')->withInput();
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('add_error', 'Please enter a valid email address.')->withInput();
        }

        $phone           = trim($request->input('phone', '')) ?: null;
        $address         = trim($request->input('address', '')) ?: null;
        $medical_history = trim($request->input('medical_history', '')) ?: null;

        // Handle profile picture
        $profile_picture = null;
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file    = $request->file('profile_picture');
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
                return back()->with('add_error', 'Profile picture must be JPG, PNG, GIF, or WEBP.')->withInput();
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return back()->with('add_error', 'Profile picture must not exceed 2 MB.')->withInput();
            }
            if (!file_exists(public_path('images/patients'))) {
                mkdir(public_path('images/patients'), 0755, true);
            }
            $filename        = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/patients'), $filename);
            $profile_picture = $filename;
        }

        Patient::create([
            'name'            => $name,
            'profile_picture' => $profile_picture,
            'email'           => $email ?: null,
            'age'             => (int) $age,
            'gender'          => $gender,
            'disease_type'    => $disease_type,
            'blood_pressure'  => $blood_pressure,
            'sugar_level'     => $sugar_level,
            'bmi'             => $bmi,
            'phone'           => $phone,
            'address'         => $address,
            'medical_history' => $medical_history,
        ]);

        return back()->with('add_success', 'Patient added successfully!');
    }
}
