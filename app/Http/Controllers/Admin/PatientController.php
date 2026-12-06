<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\RiskScorer;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct(private RiskScorer $scorer) {}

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
        $scorer = $this->scorer;
        $patients->getCollection()->transform(function ($p) use ($scorer) {
            [$level, $score] = $scorer->score($p->blood_pressure, $p->sugar_level, $p->bmi);
            $p->risk_level = $level;
            $p->risk_score = $score;
            return $p;
        });

        return view('admin.patients.index', compact('patients', 'search'));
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
        $patient = Patient::findOrFail($id);

        // Use existing DB value as fallback when field is empty (partial update)
        $name           = trim($request->input('name', ''))           ?: $patient->name;
        $email          = trim($request->input('email', ''));
        $age            = trim($request->input('age', ''))            ?: $patient->age;
        $gender         = trim($request->input('gender', ''))         ?: $patient->gender;
        $disease_type   = trim($request->input('disease_type', ''))   ?: $patient->disease_type;
        $blood_pressure = trim($request->input('blood_pressure', '')) ?: $patient->blood_pressure;
        $sugar_level    = trim($request->input('sugar_level', ''))    ?: $patient->sugar_level;
        $bmi            = trim($request->input('bmi', ''))            ?: $patient->bmi;

        // Validate only what was actually sent or resolved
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

        // Optional fields — keep existing if empty
        $phone           = trim($request->input('phone', ''))           ?: $patient->phone;
        $address         = trim($request->input('address', ''))         ?: $patient->address;
        $medical_history = trim($request->input('medical_history', '')) ?: $patient->medical_history;
        $last_visit_raw  = trim($request->input('last_visit_at', ''));
        $last_visit_at   = $last_visit_raw !== '' ? $last_visit_raw : ($patient->last_visit_at ? $patient->last_visit_at->format('Y-m-d') : null);

        // Handle profile picture upload
        $profile_picture = $patient->profile_picture;
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file    = $request->file('profile_picture');
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
                return back()->withInput()->with('error', 'Profile picture must be JPG, PNG, GIF, or WEBP.');
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return back()->withInput()->with('error', 'Profile picture must not exceed 2 MB.');
            }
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
            'email'           => $email ?: $patient->email,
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
