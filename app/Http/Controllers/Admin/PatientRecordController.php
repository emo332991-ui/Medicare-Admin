<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientNote;
use App\Models\PatientVisit;
use App\Models\PatientScan;
use App\Models\Researcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientRecordController extends Controller
{
    private function getCurrentResearcher(): ?Researcher
    {
        $email = session('admin_login') ?? session('user_login');
        return $email ? Researcher::where('email', $email)->first() : null;
    }

    private function redirectToShow($patientId): \Illuminate\Http\RedirectResponse
    {
        if (session('admin_login')) {
            return redirect()->route('admin.patients.show', $patientId);
        }
        return redirect()->route('researcher.patients.show', $patientId);
    }

    // ─── Notes ───────────────────────────────────────────────────────────────

    public function storeNote(Request $request, $id)
    {
        Patient::findOrFail($id);

        $note = trim($request->input('note', ''));
        if ($note === '') {
            return back()->withInput()->with('error', 'Note text is required.');
        }

        $type  = $request->input('note_type', 'observation');
        $types = ['observation', 'diagnosis', 'treatment', 'follow_up'];
        if (! in_array($type, $types, true)) {
            $type = 'observation';
        }

        $researcher = $this->getCurrentResearcher();

        PatientNote::create([
            'patient_id'    => $id,
            'researcher_id' => $researcher ? $researcher->id : null,
            'note'          => $note,
            'note_type'     => $type,
        ]);

        return $this->redirectToShow($id)->with('message', 'Note added successfully.');
    }

    public function destroyNote(Request $request, $id, $nid)
    {
        $note = PatientNote::where('id', $nid)->where('patient_id', $id)->firstOrFail();
        $note->delete();

        return $this->redirectToShow($id)->with('message', 'Note deleted successfully.');
    }

    // ─── Visits ──────────────────────────────────────────────────────────────

    public function storeVisit(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $visited_at = trim($request->input('visited_at', ''));
        if ($visited_at === '' || ! strtotime($visited_at)) {
            return back()->withInput()->with('error', 'A valid visit date is required.');
        }

        $chief_complaint = trim($request->input('chief_complaint', '')) ?: null;
        $diagnosis       = trim($request->input('diagnosis', '')) ?: null;
        $prescription    = trim($request->input('prescription', '')) ?: null;
        $next_visit_raw  = trim($request->input('next_visit', ''));
        $next_visit      = ($next_visit_raw !== '' && strtotime($next_visit_raw)) ? $next_visit_raw : null;

        $researcher = $this->getCurrentResearcher();

        PatientVisit::create([
            'patient_id'      => $id,
            'researcher_id'   => $researcher ? $researcher->id : null,
            'visited_at'      => $visited_at,
            'chief_complaint' => $chief_complaint,
            'diagnosis'       => $diagnosis,
            'prescription'    => $prescription,
            'next_visit'      => $next_visit,
        ]);

        // Update last_visit_at if this visit is more recent
        if (! $patient->last_visit_at || strtotime($visited_at) > $patient->last_visit_at->timestamp) {
            $patient->last_visit_at = $visited_at;
            $patient->save();
        }

        return $this->redirectToShow($id)->with('message', 'Visit recorded successfully.');
    }

    public function destroyVisit(Request $request, $id, $vid)
    {
        $visit = PatientVisit::where('id', $vid)->where('patient_id', $id)->firstOrFail();
        $visit->delete();

        return $this->redirectToShow($id)->with('message', 'Visit deleted successfully.');
    }

    // ─── Scans ───────────────────────────────────────────────────────────────

    public function storeScan(Request $request, $id)
    {
        Patient::findOrFail($id);

        if (! $request->hasFile('scan_file') || ! $request->file('scan_file')->isValid()) {
            return back()->withInput()->with('error', 'Please upload a valid file.');
        }

        $file    = $request->file('scan_file');
        $allowed = ['jpeg', 'jpg', 'png', 'pdf', 'gif'];
        $ext     = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, $allowed, true)) {
            return back()->withInput()->with('error', 'File type not allowed. Allowed: JPEG, JPG, PNG, PDF, GIF.');
        }
        if ($file->getSize() > 10240 * 1024) {
            return back()->withInput()->with('error', 'File size must not exceed 10 MB.');
        }

        $fileType  = $request->input('file_type', 'other');
        $fileTypes = ['xray', 'lab', 'scan', 'report', 'other'];
        if (! in_array($fileType, $fileTypes, true)) {
            $fileType = 'other';
        }

        $description = trim($request->input('description', ''));
        $description = $description !== '' ? substr($description, 0, 255) : null;

        $filePath = Storage::disk('public')->putFile('patient-records/' . $id, $file);
        $fileName = $file->getClientOriginalName();

        $researcher = $this->getCurrentResearcher();

        PatientScan::create([
            'patient_id'    => $id,
            'researcher_id' => $researcher ? $researcher->id : null,
            'file_path'     => $filePath,
            'file_name'     => $fileName,
            'file_type'     => $fileType,
            'description'   => $description,
        ]);

        return $this->redirectToShow($id)->with('message', 'File uploaded successfully.');
    }

    public function destroyScan(Request $request, $id, $sid)
    {
        $scan = PatientScan::where('id', $sid)->where('patient_id', $id)->firstOrFail();

        Storage::disk('public')->delete($scan->file_path);
        $scan->delete();

        return $this->redirectToShow($id)->with('message', 'File deleted successfully.');
    }
}
