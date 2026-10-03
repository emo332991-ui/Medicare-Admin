<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CsvController extends Controller
{
    private function predict($bp, $sugar, $bmi): string
    {
        $score = 0;

        if ($bp < 120)       $score += 10;
        elseif ($bp < 140)   $score += 25;
        elseif ($bp < 160)   $score += 40;
        else                 $score += 60;

        if ($sugar < 100)    $score += 10;
        elseif ($sugar < 150)$score += 25;
        elseif ($sugar < 200)$score += 40;
        else                 $score += 60;

        if ($bmi < 25)       $score += 10;
        elseif ($bmi < 30)   $score += 25;
        elseif ($bmi < 35)   $score += 40;
        else                 $score += 60;

        if ($score > 120) return 'Critical';
        if ($score > 80)  return 'High';
        if ($score > 40)  return 'Medium';
        return 'Low';
    }

    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $disease = $request->input('disease', '');

        $query = Patient::query();
        if ($search !== '') $query->where('name', 'like', "%{$search}%");
        if ($disease !== '') $query->where('disease_type', $disease);

        $rows = $query->limit(500)->get();

        $low = $medium = $high = $critical = 0;

        $rows = $rows->map(function ($r) use (&$low, &$medium, &$high, &$critical) {
            $level = $this->predict(
                (float) $r->blood_pressure,
                (float) $r->sugar_level,
                (float) $r->bmi
            );
            $r->risk_level = $level;
            match ($level) {
                'Low'      => $low++,
                'Medium'   => $medium++,
                'High'     => $high++,
                'Critical' => $critical++,
            };
            return $r;
        });

        $diseases = Patient::select('disease_type', DB::raw('COUNT(*) as c'))
            ->groupBy('disease_type')
            ->pluck('c', 'disease_type');

        $allDiseases = Patient::distinct()->pluck('disease_type');

        return view('admin.csv.index', compact(
            'rows', 'search', 'disease', 'allDiseases',
            'low', 'medium', 'high', 'critical', 'diseases'
        ));
    }
}
