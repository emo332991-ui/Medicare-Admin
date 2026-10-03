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
        return view('admin.patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $name           = trim($request->input('name', ''));
        $age            = trim($request->input('age', ''));
        $gender         = trim($request->input('gender', ''));
        $disease_type   = trim($request->input('disease_type', ''));
        $blood_pressure = trim($request->input('blood_pressure', ''));
        $sugar_level    = trim($request->input('sugar_level', ''));
        $bmi            = trim($request->input('bmi', ''));

        if ($name===''||$age===''||$gender===''||$disease_type===''||
            $blood_pressure===''||$sugar_level===''||$bmi==='') {
            return back()->withInput()->with('error', 'Please fill all fields.');
        }
        if (!is_numeric($age) || $age < 0 || $age > 150) {
            return back()->withInput()->with('error', 'Age must be a valid number (0–150).');
        }
        if (!is_numeric($bmi) || $bmi <= 0) {
            return back()->withInput()->with('error', 'BMI must be a positive number.');
        }

        Patient::create([
            'name'           => $name,
            'age'            => $age,
            'gender'         => $gender,
            'disease_type'   => $disease_type,
            'blood_pressure' => $blood_pressure,
            'sugar_level'    => $sugar_level,
            'bmi'            => $bmi,
        ]);

        return redirect()->route('admin.patients.index')->with('message', 'Patient created successfully.');
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);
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
        $age            = trim($request->input('age', ''));
        $gender         = trim($request->input('gender', ''));
        $disease_type   = trim($request->input('disease_type', ''));
        $blood_pressure = trim($request->input('blood_pressure', ''));
        $sugar_level    = trim($request->input('sugar_level', ''));
        $bmi            = trim($request->input('bmi', ''));

        if ($name===''||$age===''||$gender===''||$disease_type===''||
            $blood_pressure===''||$sugar_level===''||$bmi==='') {
            return back()->withInput()->with('error', 'Please fill all fields.');
        }
        if (!is_numeric($age) || $age < 0 || $age > 150) {
            return back()->withInput()->with('error', 'Age must be a valid number (0–150).');
        }
        if (!is_numeric($bmi) || $bmi <= 0) {
            return back()->withInput()->with('error', 'BMI must be a positive number.');
        }

        $patient->update([
            'name'           => $name,
            'age'            => $age,
            'gender'         => $gender,
            'disease_type'   => $disease_type,
            'blood_pressure' => $blood_pressure,
            'sugar_level'    => $sugar_level,
            'bmi'            => $bmi,
        ]);

        return redirect()->route('admin.patients.index')->with('message', 'Patient updated successfully.');
    }

    public function destroy($id)
    {
        Patient::findOrFail($id)->delete();
        return redirect()->route('admin.patients.index')->with('message', 'Patient deleted successfully.');
    }
}
