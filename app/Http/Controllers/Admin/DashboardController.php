<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Researcher;
use App\Models\Study;
use App\Models\StudyPatient;
use App\Models\Upload;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $patientCount      = Patient::count();
        $researchCount     = Researcher::count();
        $studyCount        = Study::count();
        $studyPatientCount = StudyPatient::count();
        $uploadCount       = Upload::count();

        // Disease types distribution
        $diseaseData = Patient::select('disease_type', DB::raw('count(*) as total'))
            ->groupBy('disease_type')
            ->orderByDesc('total')
            ->limit(8)
            ->pluck('total', 'disease_type')
            ->toArray();

        // Gender distribution
        $genderData = Patient::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->pluck('total', 'gender')
            ->toArray();

        return view('admin.dashboard', compact(
            'patientCount', 'researchCount', 'studyCount',
            'studyPatientCount', 'uploadCount',
            'diseaseData', 'genderData'
        ));
    }
}
