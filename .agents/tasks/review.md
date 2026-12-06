# MediCare Admin Panel — AI Automation, Risk Scoring, and Profile Enhancements

The coder added an AI risk-scoring layer powered by a shared `RiskScorer` service, wired it into both `CsvController` and `PatientController`, surfaced it on the patients index as a badge and on the AI Automation page as a score bar and critical-patient alert section. Researcher show now renders a profile picture with default-avatar fallback, phone, and address. A "Recently Added Patients" section was added to the dashboard. The `patient_visits` table was not yet migrated, breaking `PatientController@show` and the dashboard.

Watch for: **confirmed** — `patient_visits` table does not exist in the database, so `PatientController@show`, `DashboardController@index` (`$visitCount`, `$recentVisits`), and any page that hits those routes throws a 500. This is a blocking regression.

**Verdict**: NEEDS_CHANGES

---

## High-level view

The `RiskScorer` service is cleanly extracted and shared — both controllers inject it via constructor without any cross-controller dependency. `CsvController` correctly returns a `[level, score]` tuple from `scorer->score()`, and `PatientController@index` attaches both attributes to the paginated collection in a single transform pass. The AI Automation page renders the score bar, Risk Score Breakdown card, Top Critical Patients section, and Print button correctly and consistently with the dark Bootstrap 5 theme.

The `patient_visits` table migration exists (`2026_11_01_000003`) but has not been run. `PatientController@show` eager-loads `visits.researcher` and `DashboardController` queries `PatientVisit::count()` and `PatientVisit::with('patient')->get()` unconditionally. Both routes are broken until `php artisan migrate` is run.

The researcher show page correctly displays profile picture (with `asset('images/default-avatar.svg')` fallback), phone as a `tel:` link, and address with `nl2br`. The researchers index has the Phone column. The dashboard has a "Recently Added Patients" section backed by `$recentPatients = Patient::orderByDesc('created_at')->limit(5)->get()`.

<details>
<summary>Issues (3)</summary>

1. **`patient_visits` table missing** — `PatientController@show` and `DashboardController@index` both hard-reference `PatientVisit` without a guard. Running `php artisan migrate` will fix it, but until then `/admin/patients/{id}` and `/admin/dashboard` return 500. Confirmed by the error trace in the request and the migration file name including a future date (`2026_11_01`).

2. **`PatientController@show` still loads `visits.researcher`** — Even after the migration runs, the show blade for patients needs to be verified to handle an empty `visits` collection gracefully, since the original error was triggered precisely by this eager-load. If the blade iterates `$patient->visits` without an `@forelse` empty state, a patient with no visits will render a blank section rather than a helpful message. Possible — needs a spot-check of `admin/patients/show.blade.php`.

3. **Dashboard `$recentVisits` block has no empty guard in the view** — The dashboard blade iterates `$recentVisits` inside a `@if($recentVisits->isEmpty())` / `@else` block, which is correct, but `DashboardController` also calls `PatientVisit::count()` and `PatientVisit::select(...)->where(...)` unconditionally, meaning both queries will 500 before the view is ever reached. Same root cause as item 1.

</details>

<details>
<summary>Details</summary>

### `patient_visits` table not migrated — two broken routes

The migration file is named `2026_11_01_000003_create_patient_visits_table.php`. Laravel runs migrations in filename order; a date in 2026 will be run after all others on a fresh `migrate`, but the error trace shows the table was never created in the current database (`medical_research_platform`). `PatientController@show` at line 80 calls `Patient::with(['notes.researcher', 'visits.researcher', 'scans.researcher'])->findOrFail($id)`. The `visits` eager-load hits `patient_visits` and throws SQLSTATE[42S02]. `DashboardController@index` makes two additional queries against `PatientVisit` (a `count()` and a `with('patient')->limit(5)->get()`), so the dashboard 500s as well.

Fix: run `php artisan migrate`. The migration schema itself looks structurally sound (has `patient_id` FK, `visited_at`, `chief_complaint`, `next_visit`).

### Risk scoring — CsvController and PatientController

`CsvController` uses `$this->scorer->score()` returning `[level, numericScore]` and assigns both to `$r->risk_level` and `$r->risk_score` per row. `PatientController@index` does the same via a `transform()` on the paginated collection. Neither imports the other; both depend only on the `RiskScorer` service. The backward-compat `predict()` shim in `CsvController` delegates to `scorer->level()`, which is correct.

The score bar on the AI Automation page divides by 180 (`$r->risk_score / 180`), which matches the scorer's theoretical maximum (3 metrics × 60 pts). The Risk Score Breakdown card correctly documents the bands (≤40 Low, 41–80 Medium, 81–120 High, >120 Critical) and matches `RiskScorer`'s threshold comparisons.

### AI Automation page — theme and layout

The page extends `layouts.admin`, includes `admin-style`, and uses the same `rgba(255,255,255,.04)` card backgrounds, `rgba(255,255,255,.08)` borders, and `#cbd5e1` / `#64748b` text palette as the rest of the admin. The Print button (`window.print()`) and the Manage Patients link are in the header action group. The notify modal uses `backdropFilter:blur(5px)` and does not conflict with the chart canvases (charts are rendered by Chart.js into named canvas IDs; no ID collision). The Top Critical Patients block is gated on `$criticalRows->isNotEmpty()` so it disappears when there are no critical patients.

The `AI Score` column in the main table renders a numeric label (`x / 180`) and a proportional progress bar with color matching the risk level. This is consistent with the badge column that follows.

### Researcher show — profile, phone, address

Profile picture branches on `$researcher->profile_picture`: when set, renders `asset('storage/' . $researcher->profile_picture)`; when null, falls back to `asset('images/default-avatar.svg')`. Phone renders as a `tel:` anchor or an em-dash. Address uses `nl2br(e($researcher->address))` — the `e()` escapes user input before `nl2br` inserts `<br>` tags, which is the correct order.

### Dashboard — Recently Added Patients

`$recentPatients` is populated by `Patient::orderByDesc('created_at')->limit(5)->get()`. The blade renders it in a table with avatar initials, disease tag, age, and join date. The empty state (`@if($recentPatients->isEmpty())`) is handled. The `$visitCount` KPI card and the Recent Patient Visits panel both depend on `PatientVisit`, which is the broken dependency noted above.

</details>

---

<details>
<summary>File map</summary>

| File | Change |
|---|---|
| `app/Services/RiskScorer.php` | New shared service — BP/sugar/BMI scoring returning `[level, score]` |
| `app/Http/Controllers/Admin/CsvController.php` | Replaced CSV import logic with in-memory scoring via `RiskScorer`; added `sendNotification` |
| `app/Http/Controllers/Admin/PatientController.php` | Injects `RiskScorer`, attaches `risk_level`/`risk_score` to paginated collection in `index`; `show` eager-loads `visits.researcher` (blocked by missing migration) |
| `app/Http/Controllers/Admin/DashboardController.php` | Adds `$visitCount`, `$recentVisits`, `$recentPatients`, `$avgBmi`, `$avgSugar` |
| `resources/views/admin/csv/index.blade.php` | Risk Breakdown card, Top Critical Patients alert, AI Score column, Print button, notify modal/toast |
| `resources/views/admin/patients/index.blade.php` | Risk badge column with color-coded `badge-risk` spans |
| `resources/views/admin/researchers/show.blade.php` | Profile picture with default-avatar fallback, phone (`tel:`), address (`nl2br`) |
| `resources/views/admin/researchers/index.blade.php` | Phone column added |
| `resources/views/admin/dashboard.blade.php` | Recently Added Patients table, Recent Visits feed, health metrics strip, eight KPI cards |
| `database/migrations/2026_11_01_000003_create_patient_visits_table.php` | Migration for `patient_visits` — **not yet run** |

Full diff: `git diff main` from `d:\Xampp\htdocs\MediCare_Laravel`

</details>
