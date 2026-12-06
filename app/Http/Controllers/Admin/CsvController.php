<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PatientNotificationMail;
use App\Models\Patient;
use App\Services\RiskScorer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CsvController extends Controller
{
    public function __construct(private RiskScorer $scorer) {}

    /**
     * Public helper — return just the risk level string.
     * Kept for any code that still calls predict() directly.
     */
    public function predict(string $bp, float $sugar, float $bmi): string
    {
        return $this->scorer->level($bp, $sugar, $bmi);
    }

    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $disease = $request->input('disease', '');
        $risk    = $request->input('risk', '');

        // ── Unfiltered scoring pass (for stat cards, charts, and critical alert) ──
        // Chunked to avoid loading the whole table into memory at once.
        $low = $medium = $high = $critical = 0;
        $allRows = collect();

        Patient::query()->chunk(200, function ($chunk) use (
            &$low, &$medium, &$high, &$critical, &$allRows
        ) {
            foreach ($chunk as $r) {
                [$level, $numScore] = $this->scorer->score(
                    $r->blood_pressure,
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
                $allRows->push($r);
            }
        });

        // ── Critical alert: always sourced from unfiltered full set ──────────
        $criticalRows = $allRows
            ->filter(fn($r) => $r->risk_level === 'Critical')
            ->take(5)
            ->values();

        // ── Disease breakdown for bar chart (DB-level, no cap) ────────────
        $diseases = Patient::select('disease_type', DB::raw('COUNT(*) as c'))
            ->groupBy('disease_type')
            ->pluck('c', 'disease_type');

        $allDiseases = Patient::distinct()->pluck('disease_type');

        // ── Apply search / disease / risk filters to the display rows ────────
        $rows = $allRows;

        if ($search !== '') {
            $rows = $rows->filter(fn($r) => stripos($r->name, $search) !== false);
        }
        if ($disease !== '') {
            $rows = $rows->filter(fn($r) => $r->disease_type === $disease);
        }
        if ($risk !== '') {
            $rows = $rows->filter(fn($r) => $r->risk_level === $risk);
        }
        $rows = $rows->values();

        // ── If filters are active and criticalRows exists, note context ───────
        $filtersActive = ($search !== '' || $disease !== '' || $risk !== '');

        return view('admin.csv.index', compact(
            'rows', 'search', 'disease', 'risk', 'allDiseases',
            'low', 'medium', 'high', 'critical', 'diseases',
            'criticalRows', 'filtersActive'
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

        $riskLevel = $this->scorer->level(
            (string) $patient->blood_pressure,
            (float) $patient->sugar_level,
            (float) $patient->bmi
        );

        $senderName = Auth::user() ? Auth::user()->name : 'MediCare Team';

        Mail::to($patient->email)->send(
            new PatientNotificationMail($patient, $riskLevel, $message, $senderName)
        );

        $riskEmoji = match ($riskLevel) {
            'Critical' => '🚨',
            'High'     => '🔴',
            'Medium'   => '🟡',
            default    => '🟢',
        };

        return back()->with('success', "📧 Notification sent to {$patient->name} ({$patient->email}) — {$riskEmoji} {$riskLevel} Risk");
    }
}
