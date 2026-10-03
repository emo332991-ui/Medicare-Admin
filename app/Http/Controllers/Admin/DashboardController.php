<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Researcher;
use App\Models\Study;
use App\Models\StudyPatient;
use App\Models\Upload;

class DashboardController extends Controller
{
    public function index()
    {
        $patientCount      = Patient::count();
        $researchCount     = Researcher::count();
        $studyCount        = Study::count();
        $studyPatientCount = StudyPatient::count();
        $uploadCount       = Upload::count();

        return view('admin.dashboard', compact(
            'patientCount', 'researchCount', 'studyCount', 'studyPatientCount', 'uploadCount'
        ));
    }
}
