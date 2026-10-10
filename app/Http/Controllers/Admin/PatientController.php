<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $query   = Patient::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('disease_type', 'like', "%{$search}%");
            });
        }
        $patients = $query->orderByDesc('id')->paginate(10)->withQueryString();

        // Attach risk_level and risk_score to each patient in the current page
        $patients->getCollection()->transform(function ($p) {
            [$level, $score] = $this->calculateRisk($p->blood_pressure, $p->sugar_level, $p->bmi);
            $p->risk_level = $level;
            $p->risk_score = $score;
            return $p;
        });

        return view('admin.patients.index', compact('patients', 'search'));
    }

    /**
     * Calculate risk level and score for a patient.
     * Returns [string $level, int $score].
     */
    private function calculateRisk($bp, $sugar, $bmi): array
    {
        // Parse BP: '120/80' format or numeric
        $bpScore = 0;
        if (is_string($bp) && str_contains($bp, '/')) {
            [$sys, $dia] = explode('/', $bp);
            $sys = (float) $sys;
            $dia = (float) $dia;
        } else {
            $sys = (float) $bp;
            $dia = 0;
        }
        if ($sys > 180 || $dia > 110)      $bpScore = 60;
        elseif ($sys > 160 || $dia > 100)  $bpScore = 45;
        elseif ($sys > 140 || $dia > 90)   $bpScore = 30;
        elseif ($sys > 120 || $dia > 80)   $bpScore = 15;

        $sugarScore = 0;
        $sugar = (float) $sugar;
        if ($sugar > 300)       $sugarScore = 60;
        elseif ($sugar > 200)   $sugarScore = 45;
        elseif ($sugar > 140)   $sugarScore = 30;
        elseif ($sugar > 100)   $sugarScore = 15;

        $bmiScore = 0;
        $bmi = (float) $bmi;
        if ($bmi > 40)       $bmiScore = 60;
        elseif ($bmi > 35)   $bmiScore = 45;
        elseif ($bmi > 30)   $bmiScore = 30;
        elseif ($bmi > 25)   $bmiScore = 15;

        $total = $bpScore + $sugarScore + $bmiScore;

        if ($total <= 40)  return ['Low',      $total];
        if ($total <= 80)  return ['Medium',   $total];
        if ($total <= 120) return ['High',     $total];
        return ['Critical', $total];
    }

    public function create()
    {
        return view('admin.patients.create');
    }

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

        if ($name===''||$age===''||$gender===''||$disease_type===''||
            $blood_pressure===''||$sugar_level===''||$bmi==='') {
            return back()->withInput()->with('error', 'Please fill in all required fields.');
        }
        if (!is_numeric($age) || $age < 0 || $age > 150) {
            return back()->withInput()->with('error', 'Age must be a valid number (0–150).');
        }
        if (!is_numeric($bmi) || $bmi <= 0) {
            return back()->withInput()->with('error', 'BMI must be a positive number.');
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Please enter a valid email address.');
        }

        $phone           = trim($request->input('phone', '')) ?: null;
        $address         = trim($request->input('address', '')) ?: null;
        $medical_history = trim($request->input('medical_history', '')) ?: null;
        $last_visit_at   = trim($request->input('last_visit_at', '')) ?: null;

        // Handle profile picture upload
        $profile_picture = null;
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file    = $request->file('profile_picture');
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
                return back()->withInput()->with('error', 'Profile picture must be JPG, PNG, GIF, or WEBP.');
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return back()->withInput()->with('error', 'Profile picture must not exceed 2 MB.');
            }
            $filename        = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/patients'), $filename);
            $profile_picture = $filename;
        }

        Patient::create([
            'name'            => $name,
            'profile_picture' => $profile_picture,
            'email'           => $email ?: null,
            'age'             => $age,
            'gender'          => $gender,
            'disease_type'    => $disease_type,
            'blood_pressure'  => $blood_pressure,
            'sugar_level'     => $sugar_level,
            'bmi'             => $bmi,
            'phone'           => $phone,
            'address'         => $address,
            'medical_history' => $medical_history,
            'last_visit_at'   => $last_visit_at,
        ]);

        return redirect()->route('admin.patients.index')->with('message', 'Patient created successfully.');
    }

    public function show($id)
    {
        $patient = Patient::with(['notes.researcher', 'visits.researcher', 'scans.researcher'])->findOrFail($id);
        return view('admin.patients.show', compact('patient'));
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient        = Patient::findOrFail($id);
        $name           = trim($request->input('name', ''));
        $email          = trim($request->input('email', ''));
        $age            = trim($request->input('age', ''));
        $gender         = trim($request->input('gender', ''));
        $disease_type   = trim($request->input('disease_type', ''));
        $blood_pressure = trim($request->input('blood_pressure', ''));
        $sugar_level    = trim($request->input('sugar_level', ''));
        $bmi            = trim($request->input('bmi', ''));

        if ($name===''||$age===''||$gender===''||$disease_type===''||
            $blood_pressure===''||$sugar_level===''||$bmi==='') {
            return back()->withInput()->with('error', 'Please fill in all required fields.');
        }
        if (!is_numeric($age) || $age < 0 || $age > 150) {
            return back()->withInput()->with('error', 'Age must be a valid number (0–150).');
        }
        if (!is_numeric($bmi) || $bmi <= 0) {
            return back()->withInput()->with('error', 'BMI must be a positive number.');
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Please enter a valid email address.');
        }

        $phone           = trim($request->input('phone', '')) ?: null;
        $address         = trim($request->input('address', '')) ?: null;
        $medical_history = trim($request->input('medical_history', '')) ?: null;
        $last_visit_at   = trim($request->input('last_visit_at', '')) ?: null;

        // Handle profile picture upload
        $profile_picture = $patient->profile_picture; // keep existing by default
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file    = $request->file('profile_picture');
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
                return back()->withInput()->with('error', 'Profile picture must be JPG, PNG, GIF, or WEBP.');
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return back()->withInput()->with('error', 'Profile picture must not exceed 2 MB.');
            }
            // Delete old picture if not the default
            if ($patient->profile_picture && file_exists(public_path('images/patients/' . $patient->profile_picture))) {
                unlink(public_path('images/patients/' . $patient->profile_picture));
            }
            $filename        = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/patients'), $filename);
            $profile_picture = $filename;
        }

        $patient->update([
            'name'            => $name,
            'profile_picture' => $profile_picture,
            'email'           => $email ?: null,
            'age'             => $age,
            'gender'          => $gender,
            'disease_type'    => $disease_type,
            'blood_pressure'  => $blood_pressure,
            'sugar_level'     => $sugar_level,
            'bmi'             => $bmi,
            'phone'           => $phone,
            'address'         => $address,
            'medical_history' => $medical_history,
            'last_visit_at'   => $last_visit_at,
        ]);

        return redirect()->route('admin.patients.index')->with('message', 'Patient updated successfully.');
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        // Remove profile picture file if exists
        if ($patient->profile_picture && file_exists(public_path('images/patients/' . $patient->profile_picture))) {
            unlink(public_path('images/patients/' . $patient->profile_picture));
        }
        $patient->delete();
        return redirect()->route('admin.patients.index')->with('message', 'Patient deleted successfully.');
    }
}
