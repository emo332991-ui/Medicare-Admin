<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PatientNotificationMail;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CsvController extends Controller
{
    /**
     * Calculate risk level based on blood pressure string, sugar level, and BMI.
     * Accepts BP as "systolic/diastolic" string (e.g. "140/90") or a plain numeric string.
     */
    public function predict(string $bp, float $sugar, float $bmi): string
    {
        return $this->score($bp, $sugar, $bmi)[0];
    }

    /**
     * Returns [string $level, int $numericScore].
     * BP bands (systolic/diastolic), sugar, and BMI each contribute 0/15/30/45/60 pts.
     * Thresholds: ≤40 → Low, 41-80 → Medium, 81-120 → High, >120 → Critical.
     */
    private function score(string $bp, float $sugar, float $bmi): array
    {
        // Parse BP: '120/80' format or plain numeric
        $bpScore = 0;
        if (str_contains($bp, '/')) {
            [$sys, $dia] = explode('/', $bp);
            $sys = (float) $sys;
            $dia = (float) $dia;
        } else {
            $sys = (float) $bp;
            $dia = 0;
        }
        if ($sys > 180 || $dia > 110)     $bpScore = 60;
        elseif ($sys > 160 || $dia > 100) $bpScore = 45;
        elseif ($sys > 140 || $dia > 90)  $bpScore = 30;
        elseif ($sys > 120 || $dia > 80)  $bpScore = 15;

        $sugarScore = 0;
        if ($sugar > 300)      $sugarScore = 60;
        elseif ($sugar > 200)  $sugarScore = 45;
        elseif ($sugar > 140)  $sugarScore = 30;
        elseif ($sugar > 100)  $sugarScore = 15;

        $bmiScore = 0;
        if ($bmi > 40)      $bmiScore = 60;
        elseif ($bmi > 35)  $bmiScore = 45;
        elseif ($bmi > 30)  $bmiScore = 30;
        elseif ($bmi > 25)  $bmiScore = 15;

        $s = $bpScore + $sugarScore + $bmiScore;

        if ($s > 120) return ['Critical', $s];
        if ($s > 80)  return ['High',     $s];
        if ($s > 40)  return ['Medium',   $s];
        return ['Low', $s];
    }

    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $disease = $request->input('disease', '');
        $risk    = $request->input('risk', '');

        $query = Patient::query();
        if ($search !== '')  $query->where('name', 'like', "%{$search}%");
        if ($disease !== '') $query->where('disease_type', $disease);

        $rows = $query->limit(500)->get();

        $low = $medium = $high = $critical = 0;

        $rows = $rows->map(function ($r) use (&$low, &$medium, &$high, &$critical) {
            [$level, $numScore] = $this->score(
                (string) $r->blood_pressure,
                (float) $r->sugar_level,
                (float) $r->bmi
            );
            $r->risk_level = $level;
            $r->risk_score = $numScore;
            match ($level) {
                'Low'      => $low++,
                'Medium'   => $medium++,
                'High'     => $high++,
                'Critical' => $critical++,
            };
            return $r;
        });

        // Filter by risk after computation
        if ($risk !== '') {
            $rows = $rows->filter(fn($r) => $r->risk_level === $risk)->values();
        }

        // Top critical patients for the alert section (before search/filter, uses full mapped set)
        $criticalRows = $rows->filter(fn($r) => $r->risk_level === 'Critical')->take(5)->values();

        $diseases = Patient::select('disease_type', DB::raw('COUNT(*) as c'))
            ->groupBy('disease_type')
            ->pluck('c', 'disease_type');

        $allDiseases = Patient::distinct()->pluck('disease_type');

        return view('admin.csv.index', compact(
            'rows', 'search', 'disease', 'risk', 'allDiseases',
            'low', 'medium', 'high', 'critical', 'diseases', 'criticalRows'
        ));
    }

    /**
     * Send a health-status notification email to a patient.
     */
    public function sendNotification(Request $request, int $id)
    {
        $patient = Patient::findOrFail($id);

        if (empty($patient->email)) {
            return back()->with('error', "⚠️ Patient «{$patient->name}» has no email address on file.");
        }

        $message = trim($request->input('message', ''));
        if ($message === '') {
            return back()->with('error', '✏️ Please enter a message before sending.');
        }

        $riskLevel = $this->predict(
            (string) $patient->blood_pressure,
            (float) $patient->sugar_level,
            (float) $patient->bmi
        );

        $senderName = session('admin_login', 'MediCare Team');

        Mail::to($patient->email)->send(
            new PatientNotificationMail($patient, $riskLevel, $message, $senderName)
        );

        $riskEmoji = match($riskLevel) {
            'Critical' => '🚨',
            'High'     => '🔴',
            'Medium'   => '🟡',
            default    => '🟢',
        };

        return back()->with('success', "📧 Notification sent to {$patient->name} ({$patient->email}) — {$riskEmoji} {$riskLevel} Risk");
    }
}
