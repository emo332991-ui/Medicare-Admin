<?php

namespace App\Http\Controllers\Api;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends ApiController
{
    /**
     * GET /api/patients
     * Query params: search, per_page (default 15)
     */
    public function index(Request $request)
    {
        $search   = trim($request->input('search', ''));
        $perPage  = (int) $request->input('per_page', 15);
        $perPage  = max(1, min($perPage, 100));

        $query = Patient::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('disease_type', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderByDesc('id')->paginate($perPage);

        return $this->success([
            'patients'   => $patients->items(),
            'pagination' => [
                'total'        => $patients->total(),
                'per_page'     => $patients->perPage(),
                'current_page' => $patients->currentPage(),
                'last_page'    => $patients->lastPage(),
            ],
        ]);
    }

    /**
     * POST /api/patients
     * Body: name*, email, age*, gender*, disease_type*, blood_pressure*, sugar_level*, bmi*,
     *       phone, address, medical_history, last_visit_at
     */
    public function store(Request $request)
    {
        $errors = [];

        $name           = trim($request->input('name', ''));
        $email          = trim($request->input('email', ''));
        $age            = trim($request->input('age', ''));
        $gender         = trim($request->input('gender', ''));
        $disease_type   = trim($request->input('disease_type', ''));
        $blood_pressure = trim($request->input('blood_pressure', ''));
        $sugar_level    = trim($request->input('sugar_level', ''));
        $bmi            = trim($request->input('bmi', ''));

        if ($name === '')           $errors['name']           = 'Name is required.';
        if ($age === '')            $errors['age']            = 'Age is required.';
        if ($gender === '')         $errors['gender']         = 'Gender is required.';
        if ($disease_type === '')   $errors['disease_type']   = 'Disease type is required.';
        if ($blood_pressure === '') $errors['blood_pressure'] = 'Blood pressure is required.';
        if ($sugar_level === '')    $errors['sugar_level']    = 'Sugar level is required.';
        if ($bmi === '')            $errors['bmi']            = 'BMI is required.';

        if ($age !== '' && (! is_numeric($age) || $age < 0 || $age > 150)) {
            $errors['age'] = 'Age must be a valid number (0–150).';
        }
        if ($bmi !== '' && (! is_numeric($bmi) || $bmi <= 0)) {
            $errors['bmi'] = 'BMI must be a positive number.';
        }
        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        $phone           = trim($request->input('phone', '')) ?: null;
        $address         = trim($request->input('address', '')) ?: null;
        $medical_history = trim($request->input('medical_history', '')) ?: null;
        $last_visit_at   = trim($request->input('last_visit_at', '')) ?: null;

        $patient = Patient::create([
            'name'           => $name,
            'email'          => $email ?: null,
            'age'            => $age,
            'gender'         => $gender,
            'disease_type'   => $disease_type,
            'blood_pressure' => $blood_pressure,
            'sugar_level'    => $sugar_level,
            'bmi'            => $bmi,
            'phone'          => $phone,
            'address'        => $address,
            'medical_history'=> $medical_history,
            'last_visit_at'  => $last_visit_at,
        ]);

        return $this->success(['patient' => $patient], 'Patient created successfully.', 201);
    }

    /**
     * GET /api/patients/{id}
     */
    public function show($id)
    {
        $patient = Patient::with(['notes.researcher', 'visits.researcher', 'scans.researcher'])
                          ->find($id);

        if (! $patient) {
            return $this->notFound('Patient not found.');
        }

        return $this->success(['patient' => $patient]);
    }

    /**
     * PUT /api/patients/{id}
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);

        if (! $patient) {
            return $this->notFound('Patient not found.');
        }

        $errors = [];

        $name           = trim($request->input('name', ''));
        $email          = trim($request->input('email', ''));
        $age            = trim($request->input('age', ''));
        $gender         = trim($request->input('gender', ''));
        $disease_type   = trim($request->input('disease_type', ''));
        $blood_pressure = trim($request->input('blood_pressure', ''));
        $sugar_level    = trim($request->input('sugar_level', ''));
        $bmi            = trim($request->input('bmi', ''));

        if ($name === '')           $errors['name']           = 'Name is required.';
        if ($age === '')            $errors['age']            = 'Age is required.';
        if ($gender === '')         $errors['gender']         = 'Gender is required.';
        if ($disease_type === '')   $errors['disease_type']   = 'Disease type is required.';
        if ($blood_pressure === '') $errors['blood_pressure'] = 'Blood pressure is required.';
        if ($sugar_level === '')    $errors['sugar_level']    = 'Sugar level is required.';
        if ($bmi === '')            $errors['bmi']            = 'BMI is required.';

        if ($age !== '' && (! is_numeric($age) || $age < 0 || $age > 150)) {
            $errors['age'] = 'Age must be a valid number (0–150).';
        }
        if ($bmi !== '' && (! is_numeric($bmi) || $bmi <= 0)) {
            $errors['bmi'] = 'BMI must be a positive number.';
        }
        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        $phone           = trim($request->input('phone', '')) ?: null;
        $address         = trim($request->input('address', '')) ?: null;
        $medical_history = trim($request->input('medical_history', '')) ?: null;
        $last_visit_at   = trim($request->input('last_visit_at', '')) ?: null;

        $patient->update([
            'name'           => $name,
            'email'          => $email ?: null,
            'age'            => $age,
            'gender'         => $gender,
            'disease_type'   => $disease_type,
            'blood_pressure' => $blood_pressure,
            'sugar_level'    => $sugar_level,
            'bmi'            => $bmi,
            'phone'          => $phone,
            'address'        => $address,
            'medical_history'=> $medical_history,
            'last_visit_at'  => $last_visit_at,
        ]);

        return $this->success(['patient' => $patient->fresh()], 'Patient updated successfully.');
    }

    /**
     * DELETE /api/patients/{id}
     * Admin only
     */
    public function destroy($id)
    {
        $patient = Patient::find($id);

        if (! $patient) {
            return $this->notFound('Patient not found.');
        }

        $patient->delete();

        return $this->success(null, 'Patient deleted successfully.');
    }
}
