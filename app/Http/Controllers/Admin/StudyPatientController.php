<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Study;
use App\Models\StudyPatient;
use Illuminate\Http\Request;

class StudyPatientController extends Controller
{
    public function index()
    {
        $records = StudyPatient::with(['patient', 'study'])->orderByDesc('id')->paginate(10);
        return view('admin.study_patients.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get(['id', 'name']);
        $studies  = Study::orderBy('title')->get(['id', 'title']);
        return view('admin.study_patients.create', compact('patients', 'studies'));
    }

    public function store(Request $request)
    {
        $patient_id = trim($request->input('patient_id', ''));
        $study_id   = trim($request->input('study_id', ''));

        if ($patient_id===''||$study_id==='') {
            return back()->withInput()->with('error', 'Please fill all fields.');
        }
        if (!is_numeric($patient_id) || !is_numeric($study_id)) {
            return back()->withInput()->with('error', 'Patient ID and Study ID must be numeric.');
        }
        if (!Patient::find($patient_id)) {
            return back()->withInput()->with('error', 'Selected patient does not exist.');
        }
        if (!Study::find($study_id)) {
            return back()->withInput()->with('error', 'Selected study does not exist.');
        }

        StudyPatient::create(['patient_id' => $patient_id, 'study_id' => $study_id]);

        return redirect()->route('admin.study-patients.index')->with('message', 'Record created successfully.');
    }

    public function show($id)
    {
        $record = StudyPatient::with(['patient', 'study'])->findOrFail($id);
        return view('admin.study_patients.show', compact('record'));
    }

    public function edit($id)
    {
        $record   = StudyPatient::findOrFail($id);
        $patients = Patient::orderBy('name')->get(['id', 'name']);
        $studies  = Study::orderBy('title')->get(['id', 'title']);
        return view('admin.study_patients.edit', compact('record', 'patients', 'studies'));
    }

    public function update(Request $request, $id)
    {
        $record     = StudyPatient::findOrFail($id);
        $patient_id = trim($request->input('patient_id', ''));
        $study_id   = trim($request->input('study_id', ''));

        if ($patient_id===''||$study_id==='') {
            return back()->withInput()->with('error', 'Please fill all fields.');
        }
        if (!is_numeric($patient_id) || !is_numeric($study_id)) {
            return back()->withInput()->with('error', 'Patient ID and Study ID must be numeric.');
        }
        if (!Patient::find($patient_id)) {
            return back()->withInput()->with('error', 'Selected patient does not exist.');
        }
        if (!Study::find($study_id)) {
            return back()->withInput()->with('error', 'Selected study does not exist.');
        }

        $record->update(['patient_id' => $patient_id, 'study_id' => $study_id]);

        return redirect()->route('admin.study-patients.index')->with('message', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        StudyPatient::findOrFail($id)->delete();
        return redirect()->route('admin.study-patients.index')->with('message', 'Record deleted.');
    }
}
