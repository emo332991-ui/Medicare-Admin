<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Upload;
use Illuminate\Http\Request;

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

        $file     = $request->file('csv_file');
        $handle   = fopen($file->getRealPath(), 'r');
        $row      = 0;
        $imported = 0;

        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            $row++;
            // Skip header row
            if ($row === 1 && preg_match('/name/i', $data[0])) continue;
            if (count($data) < 5) continue;

            $name           = trim($data[0]);
            $disease_type   = trim($data[1]);
            $blood_pressure = trim($data[2]);
            $sugar_level    = trim($data[3]);
            $bmi            = trim($data[4]);

            if ($name !== '' && $disease_type !== '') {
                Patient::create([
                    'name'           => $name,
                    'age'            => 0,
                    'gender'         => 'Unknown',
                    'disease_type'   => $disease_type,
                    'blood_pressure' => $blood_pressure,
                    'sugar_level'    => $sugar_level,
                    'bmi'            => $bmi,
                ]);
                $imported++;
            }
        }
        fclose($handle);

        Upload::create([
            'file_name'   => $file->getClientOriginalName(),
            'uploaded_by' => session('admin_login', 'Admin'),
        ]);

        return redirect()->route('admin.uploads.index')
            ->with('message', "CSV imported successfully — {$imported} records added.");
    }

    public function destroy($id)
    {
        Upload::findOrFail($id)->delete();
        return redirect()->route('admin.uploads.index')->with('message', 'File record deleted.');
    }
}
