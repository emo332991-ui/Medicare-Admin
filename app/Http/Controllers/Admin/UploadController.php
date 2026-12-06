<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UploadController extends Controller
{
    public function index()
    {
        $uploads = Upload::orderByDesc('id')->paginate(10);
        return view('admin.uploads.index', compact('uploads'));
    }

    public function import(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:10240']);

        if (!$request->hasFile('csv_file')) {
            return back()->with('error', 'Please select a CSV file.');
        }

        $file   = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $row    = 0;
        $imported = 0;
        $skipped  = 0;

        // Detect columns from header row
        $headers = [];

        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            $row++;

            // First row: detect header
            if ($row === 1) {
                // Check if it looks like a header (contains text)
                if (preg_match('/name|patient/i', $data[0])) {
                    $headers = array_map('strtolower', array_map('trim', $data));
                    continue;
                }
                // No header row — use positional defaults
                // name, email, disease_type, blood_pressure, sugar_level, bmi
            }

            if (count($data) < 4) {
                $skipped++;
                continue;
            }

            if ($headers) {
                // Header-based import (flexible column order)
                $col = array_flip($headers);
                $name           = trim($data[$col['name']           ?? 0] ?? '');
                $email          = trim($data[$col['email']          ?? -1] ?? '');
                $disease_type   = trim($data[$col['disease_type']   ?? $col['disease'] ?? 1] ?? '');
                $blood_pressure = trim($data[$col['blood_pressure'] ?? $col['bp']      ?? 2] ?? '');
                $sugar_level    = trim($data[$col['sugar_level']    ?? $col['sugar']   ?? 3] ?? '');
                $bmi            = trim($data[$col['bmi']            ?? 4] ?? '');
                $age            = trim($data[$col['age']            ?? -1] ?? '0');
                $gender         = trim($data[$col['gender']         ?? -1] ?? 'Unknown');
            } else {
                // Positional: name, email, disease_type, blood_pressure, sugar_level, bmi
                $name           = trim($data[0] ?? '');
                $email          = trim($data[1] ?? '');
                $disease_type   = trim($data[2] ?? '');
                $blood_pressure = trim($data[3] ?? '');
                $sugar_level    = trim($data[4] ?? '');
                $bmi            = trim($data[5] ?? '');
                $age            = '0';
                $gender         = 'Unknown';
            }

            if ($name === '' || $disease_type === '') {
                $skipped++;
                continue;
            }

            Patient::create([
                'name'           => $name,
                'email'          => $email ?: null,
                'age'            => is_numeric($age) ? (int) $age : 0,
                'gender'         => in_array($gender, ['Male', 'Female', 'Unknown']) ? $gender : 'Unknown',
                'disease_type'   => $disease_type,
                'blood_pressure' => $blood_pressure ?: null,
                'sugar_level'    => $sugar_level    ?: null,
                'bmi'            => $bmi            ?: null,
            ]);
            $imported++;
        }
        fclose($handle);

        Upload::create([
            'file_name'   => $file->getClientOriginalName(),
            'uploaded_by' => Auth::user() ? Auth::user()->name : 'Admin',
        ]);

        $msg = "CSV imported — {$imported} records added.";
        if ($skipped > 0) $msg .= " ({$skipped} rows skipped due to missing data.)";

        return redirect()->route('admin.uploads.index')->with('message', $msg);
    }

    public function destroy($id)
    {
        Upload::findOrFail($id)->delete();
        return redirect()->route('admin.uploads.index')->with('message', 'File record deleted.');
    }

    public function downloadTemplate()
    {
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="patients_template.csv"'];
        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'email', 'disease_type', 'blood_pressure', 'sugar_level', 'bmi', 'age', 'gender']);
            fputcsv($handle, ['John Doe', 'john@example.com', 'Diabetes', '130', '180', '28.5', '45', 'Male']);
            fputcsv($handle, ['Jane Smith', 'jane@example.com', 'Hypertension', '150', '110', '22.1', '38', 'Female']);
            fclose($handle);
        };
        return response()->stream($callback, 200, $headers);
    }
}
