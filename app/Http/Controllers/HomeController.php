<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Researcher;
use App\Models\Study;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index', [
            'patientCount'    => Patient::count(),
            'researcherCount' => Researcher::count(),
            'studyCount'      => Study::count(),
        ]);
    }
}
