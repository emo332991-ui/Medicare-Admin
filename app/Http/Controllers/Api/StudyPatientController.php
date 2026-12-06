<?php

namespace App\Http\Controllers\Api;

use App\Models\Patient;
use App\Models\Study;
use App\Models\StudyPatient;
use Illuminate\Http\Request;

class StudyPatientController extends ApiController
{
    /**
     * GET /api/study-patients
     * Query params: patient_id, study_id, per_page
     */
    public function index(Request $request)
    {
        $perPage = max(1, min((int) $request->input('per_page', 15), 100));

        $query = StudyPatient::with(['patient:id,name,disease_type', 'study:id,title']);

        if ($request->filled('patient_id')) {
            $query->where('patient_id', (int) $request->input('patient_id'));
        }
        if ($request->filled('study_id')) {
            $query->where('study_id', (int) $request->input('study_id'));
        }

        $records = $query->orderByDesc('id')->paginate($perPage);

        return $this->success([
            'study_patients' => $records->items(),
            'pagination'     => [
                'total'        => $records->total(),
                'per_page'     => $records->perPage(),
                'current_page' => $records->currentPage(),
                'last_page'    => $records->lastPage(),
            ],
        ]);
    }

    /**
     * POST /api/study-patients
     * Body: patient_id*, study_id*
     * Admin only
     */
    public function store(Request $request)
    {
        $errors = [];

        $patient_id = trim($request->input('patient_id', ''));
        $study_id   = trim($request->input('study_id', ''));

        if ($patient_id === '') $errors['patient_id'] = 'Patient ID is required.';
        if ($study_id === '')   $errors['study_id']   = 'Study ID is required.';

        if ($patient_id !== '' && ! is_numeric($patient_id)) {
            $errors['patient_id'] = 'Patient ID must be numeric.';
        }
        if ($study_id !== '' && ! is_numeric($study_id)) {
            $errors['study_id'] = 'Study ID must be numeric.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        if (! Patient::find($patient_id)) {
            return $this->error('Validation failed.', 422, ['patient_id' => 'Patient not found.']);
        }
        if (! Study::find($study_id)) {
            return $this->error('Validation failed.', 422, ['study_id' => 'Study not found.']);
        }

        // Prevent duplicate enrollment
        if (StudyPatient::where('patient_id', $patient_id)->where('study_id', $study_id)->exists()) {
            return $this->error('This patient is already enrolled in this study.', 409);
        }

        $record = StudyPatient::create([
            'patient_id' => $patient_id,
            'study_id'   => $study_id,
        ]);

        return $this->success(
            ['study_patient' => $record->load(['patient:id,name', 'study:id,title'])],
            'Patient enrolled in study successfully.',
            201
        );
    }

    /**
     * GET /api/study-patients/{id}
     */
    public function show($id)
    {
        $record = StudyPatient::with(['patient', 'study'])->find($id);

        if (! $record) {
            return $this->notFound('Study-patient record not found.');
        }

        return $this->success(['study_patient' => $record]);
    }

    /**
     * PUT /api/study-patients/{id}
     * Body: patient_id*, study_id*
     * Admin only
     */
    public function update(Request $request, $id)
    {
        $record = StudyPatient::find($id);

        if (! $record) {
            return $this->notFound('Study-patient record not found.');
        }

        $errors = [];

        $patient_id = trim($request->input('patient_id', ''));
        $study_id   = trim($request->input('study_id', ''));

        if ($patient_id === '') $errors['patient_id'] = 'Patient ID is required.';
        if ($study_id === '')   $errors['study_id']   = 'Study ID is required.';

        if ($patient_id !== '' && ! is_numeric($patient_id)) {
            $errors['patient_id'] = 'Patient ID must be numeric.';
        }
        if ($study_id !== '' && ! is_numeric($study_id)) {
            $errors['study_id'] = 'Study ID must be numeric.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        if (! Patient::find($patient_id)) {
            return $this->error('Validation failed.', 422, ['patient_id' => 'Patient not found.']);
        }
        if (! Study::find($study_id)) {
            return $this->error('Validation failed.', 422, ['study_id' => 'Study not found.']);
        }

        // Check for duplicate (excluding current record)
        $duplicate = StudyPatient::where('patient_id', $patient_id)
                                 ->where('study_id', $study_id)
                                 ->where('id', '!=', $id)
                                 ->exists();
        if ($duplicate) {
            return $this->error('This patient is already enrolled in this study.', 409);
        }

        $record->update(['patient_id' => $patient_id, 'study_id' => $study_id]);

        return $this->success(
            ['study_patient' => $record->fresh()->load(['patient:id,name', 'study:id,title'])],
            'Record updated successfully.'
        );
    }

    /**
     * DELETE /api/study-patients/{id}
     * Admin only
     */
    public function destroy($id)
    {
        $record = StudyPatient::find($id);

        if (! $record) {
            return $this->notFound('Study-patient record not found.');
        }

        $record->delete();

        return $this->success(null, 'Record deleted successfully.');
    }
}
