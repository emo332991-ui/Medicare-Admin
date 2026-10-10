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
     * Calculate risk level based on blood pressure, sugar level, and BMI.
     */
    public function predict(float $bp, float $sugar, float $bmi): string
    {
        return $this->score($bp, $sugar, $bmi)[0];
    }

    /**
     * Returns [string $level, int $numericScore].
     */
    private function score(float $bp, float $sugar, float $bmi): array
    {
        $s = 0;

        if ($bp < 120)       $s += 10;
        elseif ($bp < 140)   $s += 25;
        elseif ($bp < 160)   $s += 40;
        else                 $s += 60;

        if ($sugar < 100)    $s += 10;
        elseif ($sugar < 150)$s += 25;
        elseif ($sugar < 200)$s += 40;
        else                 $s += 60;

        if ($bmi < 25)       $s += 10;
        elseif ($bmi < 30)   $s += 25;
        elseif ($bmi < 35)   $s += 40;
        else                 $s += 60;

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
                (float) $r->blood_pressure,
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
            (float) $patient->blood_pressure,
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
