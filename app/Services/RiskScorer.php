<?php

namespace App\Services;

/**
 * Shared risk-scoring service used by both CsvController and PatientController.
 *
 * Scoring bands (each metric contributes 0 / 15 / 30 / 45 / 60 pts, max 180):
 *   BP systolic/diastolic:  >120/80 → 15, >140/90 → 30, >160/100 → 45, >180/110 → 60
 *   Sugar (mg/dL):          >100 → 15,    >140 → 30,     >200 → 45,     >300 → 60
 *   BMI:                    >25 → 15,     >30 → 30,       >35 → 45,     >40 → 60
 *
 * Thresholds:  ≤ 40 → Low | 41–80 → Medium | 81–120 → High | > 120 → Critical
 */
class RiskScorer
{
    /**
     * Calculate risk level and numeric score.
     *
     * @param  string|float|int  $bp     Blood pressure as '120/80' or a plain numeric (systolic only).
     * @param  float|int         $sugar  Blood sugar level in mg/dL.
     * @param  float|int         $bmi    Body Mass Index.
     * @return array{0: string, 1: int}  [riskLevel, numericScore]
     */
    public function score(mixed $bp, mixed $sugar, mixed $bmi): array
    {
        // ── Blood Pressure ──────────────────────────────────────────────────
        $bpScore = 0;
        $bpStr   = (string) $bp;
        if (str_contains($bpStr, '/')) {
            [$sys, $dia] = explode('/', $bpStr);
            $sys = (float) $sys;
            $dia = (float) $dia;
        } else {
            $sys = (float) $bpStr;
            $dia = 0;
        }
        if ($sys > 180 || $dia > 110)     $bpScore = 60;
        elseif ($sys > 160 || $dia > 100) $bpScore = 45;
        elseif ($sys > 140 || $dia > 90)  $bpScore = 30;
        elseif ($sys > 120 || $dia > 80)  $bpScore = 15;

        // ── Sugar ────────────────────────────────────────────────────────────
        $sugarScore = 0;
        $sugar      = (float) $sugar;
        if ($sugar > 300)      $sugarScore = 60;
        elseif ($sugar > 200)  $sugarScore = 45;
        elseif ($sugar > 140)  $sugarScore = 30;
        elseif ($sugar > 100)  $sugarScore = 15;

        // ── BMI ──────────────────────────────────────────────────────────────
        $bmiScore = 0;
        $bmi      = (float) $bmi;
        if ($bmi > 40)      $bmiScore = 60;
        elseif ($bmi > 35)  $bmiScore = 45;
        elseif ($bmi > 30)  $bmiScore = 30;
        elseif ($bmi > 25)  $bmiScore = 15;

        $total = $bpScore + $sugarScore + $bmiScore;

        if ($total > 120) return ['Critical', $total];
        if ($total > 80)  return ['High',     $total];
        if ($total > 40)  return ['Medium',   $total];
        return ['Low', $total];
    }

    /**
     * Return only the risk level string.
     */
    public function level(mixed $bp, mixed $sugar, mixed $bmi): string
    {
        return $this->score($bp, $sugar, $bmi)[0];
    }
}
