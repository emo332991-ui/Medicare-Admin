<?php

namespace App\Http\Controllers\Api;

use App\Models\Patient;
use App\Models\PatientNote;
use App\Models\PatientVisit;
use App\Models\PatientScan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientRecordController extends ApiController
{
    // ─── Notes ───────────────────────────────────────────────────────────────

    /**
     * GET /api/patients/{id}/notes
     */
    public function indexNotes($id)
    {
        $patient = Patient::find($id);
        if (! $patient) return $this->notFound('Patient not found.');

        $notes = PatientNote::with('researcher:id,name,email')
                            ->where('patient_id', $id)
                            ->orderByDesc('created_at')
                            ->get();

        return $this->success(['notes' => $notes]);
    }

    /**
     * POST /api/patients/{id}/notes
     * Body: note*, note_type (observation|diagnosis|treatment|follow_up)
     */
    public function storeNote(Request $request, $id)
    {
        $patient = Patient::find($id);
        if (! $patient) return $this->notFound('Patient not found.');

        $note = trim($request->input('note', ''));
        if ($note === '') {
            return $this->error('Validation failed.', 422, ['note' => 'Note text is required.']);
        }

        $allowedTypes = ['observation', 'diagnosis', 'treatment', 'follow_up'];
        $type = $request->input('note_type', 'observation');
        if (! in_array($type, $allowedTypes, true)) {
            return $this->error('Validation failed.', 422, [
                'note_type' => 'Invalid note type. Allowed: ' . implode(', ', $allowedTypes),
            ]);
        }

        $created = PatientNote::create([
            'patient_id'    => $id,
            'researcher_id' => $request->user()?->id,
            'note'          => $note,
            'note_type'     => $type,
        ]);

        return $this->success(
            ['note' => $created->load('researcher:id,name,email')],
            'Note added successfully.',
            201
        );
    }

    /**
     * DELETE /api/patients/{id}/notes/{nid}
     */
    public function destroyNote($id, $nid)
    {
        $note = PatientNote::where('id', $nid)->where('patient_id', $id)->first();
        if (! $note) return $this->notFound('Note not found.');

        $note->delete();

        return $this->success(null, 'Note deleted successfully.');
    }

    // ─── Visits ──────────────────────────────────────────────────────────────

    /**
     * GET /api/patients/{id}/visits
     */
    public function indexVisits($id)
    {
        $patient = Patient::find($id);
        if (! $patient) return $this->notFound('Patient not found.');

        $visits = PatientVisit::with('researcher:id,name,email')
                              ->where('patient_id', $id)
                              ->orderByDesc('visited_at')
                              ->get();

        return $this->success(['visits' => $visits]);
    }

    /**
     * POST /api/patients/{id}/visits
     * Body: visited_at* (YYYY-MM-DD), chief_complaint, diagnosis, prescription, next_visit
     */
    public function storeVisit(Request $request, $id)
    {
        $patient = Patient::find($id);
        if (! $patient) return $this->notFound('Patient not found.');

        $visited_at = trim($request->input('visited_at', ''));
        if ($visited_at === '' || ! strtotime($visited_at)) {
            return $this->error('Validation failed.', 422, [
                'visited_at' => 'A valid visit date (YYYY-MM-DD) is required.',
            ]);
        }

        $next_visit_raw = trim($request->input('next_visit', ''));
        $next_visit     = ($next_visit_raw !== '' && strtotime($next_visit_raw)) ? $next_visit_raw : null;

        $visit = PatientVisit::create([
            'patient_id'      => $id,
            'researcher_id'   => $request->user()?->id,
            'visited_at'      => $visited_at,
            'chief_complaint' => trim($request->input('chief_complaint', '')) ?: null,
            'diagnosis'       => trim($request->input('diagnosis', '')) ?: null,
            'prescription'    => trim($request->input('prescription', '')) ?: null,
            'next_visit'      => $next_visit,
        ]);

        // Update patient last_visit_at if this visit is more recent
        if (! $patient->last_visit_at || strtotime($visited_at) > $patient->last_visit_at->timestamp) {
            $patient->last_visit_at = $visited_at;
            $patient->save();
        }

        return $this->success(
            ['visit' => $visit->load('researcher:id,name,email')],
            'Visit recorded successfully.',
            201
        );
    }

    /**
     * DELETE /api/patients/{id}/visits/{vid}
     */
    public function destroyVisit($id, $vid)
    {
        $visit = PatientVisit::where('id', $vid)->where('patient_id', $id)->first();
        if (! $visit) return $this->notFound('Visit not found.');

        $visit->delete();

        return $this->success(null, 'Visit deleted successfully.');
    }

    // ─── Scans ───────────────────────────────────────────────────────────────

    /**
     * GET /api/patients/{id}/scans
     */
    public function indexScans($id)
    {
        $patient = Patient::find($id);
        if (! $patient) return $this->notFound('Patient not found.');

        $scans = PatientScan::with('researcher:id,name,email')
                            ->where('patient_id', $id)
                            ->orderByDesc('created_at')
                            ->get()
                            ->map(function ($scan) {
                                $scan->file_url = Storage::disk('public')->url($scan->file_path);
                                return $scan;
                            });

        return $this->success(['scans' => $scans]);
    }

    /**
     * POST /api/patients/{id}/scans
     * Multipart: scan_file* (jpeg|jpg|png|pdf|gif, max 10MB), file_type, description
     */
    public function storeScan(Request $request, $id)
    {
        $patient = Patient::find($id);
        if (! $patient) return $this->notFound('Patient not found.');

        if (! $request->hasFile('scan_file') || ! $request->file('scan_file')->isValid()) {
            return $this->error('Validation failed.', 422, ['scan_file' => 'A valid file is required.']);
        }

        $file    = $request->file('scan_file');
        $allowed = ['jpeg', 'jpg', 'png', 'pdf', 'gif'];
        $ext     = strtolower($file->getClientOriginalExtension());

        if (! in_array($ext, $allowed, true)) {
            return $this->error('Validation failed.', 422, [
                'scan_file' => 'File type not allowed. Allowed: ' . implode(', ', $allowed),
            ]);
        }

        if ($file->getSize() > 10240 * 1024) {
            return $this->error('Validation failed.', 422, ['scan_file' => 'File must not exceed 10 MB.']);
        }

        $allowedTypes = ['xray', 'lab', 'scan', 'report', 'other'];
        $fileType     = $request->input('file_type', 'other');
        if (! in_array($fileType, $allowedTypes, true)) {
            $fileType = 'other';
        }

        $description = trim($request->input('description', ''));
        $description = $description !== '' ? substr($description, 0, 255) : null;

        $filePath = Storage::disk('public')->putFile('patient-records/' . $id, $file);
        $fileName = $file->getClientOriginalName();

        $scan = PatientScan::create([
            'patient_id'    => $id,
            'researcher_id' => $request->user()?->id,
            'file_path'     => $filePath,
            'file_name'     => $fileName,
            'file_type'     => $fileType,
            'description'   => $description,
        ]);

        $scan->file_url = Storage::disk('public')->url($filePath);

        return $this->success(
            ['scan' => $scan->load('researcher:id,name,email')],
            'File uploaded successfully.',
            201
        );
    }

    /**
     * DELETE /api/patients/{id}/scans/{sid}
     */
    public function destroyScan($id, $sid)
    {
        $scan = PatientScan::where('id', $sid)->where('patient_id', $id)->first();
        if (! $scan) return $this->notFound('Scan not found.');

        Storage::disk('public')->delete($scan->file_path);
        $scan->delete();

        return $this->success(null, 'File deleted successfully.');
    }
}
