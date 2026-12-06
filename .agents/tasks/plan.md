# Implementation Plan — Admin UI Audit & AI Automation Enhancements

## Context

- **Project**: MediCare Laravel (d:\Xampp\htdocs\MediCare_Laravel)
- **Stack**: Laravel 13, PHP 8.4, Bootstrap 5, Chart.js 4, dark/light theme via `data-theme` attribute
- **Styling convention**: Inline styles + shared `admin-style.blade.php` partial; no Vite/npm build step — pure CDN assets
- **Scoring convention in CsvController**: `predict(bp, sugar, bmi)` uses additive bands (10/25/40/60 per metric); max 180. Plan task uses a *different* formula (the task spec one: 15/30/45/60 bands). Both reach max 180 and the same 4 thresholds (≤40 Low, 41-80 Medium, 81-120 High, >120 Critical). The plan spec formula is used **only** in PatientController; CsvController stays untouched.
- **patient_visits table**: confirmed to exist and all migrations are `Ran`. The 500-error the user saw was transient.
- **Profile fields** (`phone`, `address`, `profile_picture`): already in `researchers` `$fillable` and DB (migration `2026_10_09` ran). The `show.blade.php` simply never renders them.

---

## Items

- [ ] 1. **Add Risk column to `patients/index` table — controller + view**

  `PatientController::index()` currently paginates and passes `$patients` with no risk data. Add an inline `calculateRisk(patient)` helper closure inside `index()` that scores BP (systolic only, extracted with `(int) $p->blood_pressure`), sugar, and BMI using the task-spec bands (15/30/45/60), sums them, then maps to Low/Medium/High/Critical. Map the collection to attach `risk_level` and `risk_score` to each patient object **after** paginating — do this on `$patients->getCollection()`, so pagination metadata stays intact. Pass the augmented paginator back unchanged; the view reads `$p->risk_level`.

  In `patients/index.blade.php`, add a `<th>Risk</th>` header between Disease and Actions (colspan on the empty-state row goes from 6 → 7). In each `<tr>`, render a `<span class="badge-risk c-{{ strtolower($p->risk_level) }}">` badge identical in style to the one in `csv/index.blade.php` (classes `badge-risk`, `c-low`, `c-medium`, `c-high`, `c-critical` are already defined in that partial or inline — copy the same CSS block into a `<style>` tag at the top of `index.blade.php`).

  **Files**:
  - `app/Http/Controllers/Admin/PatientController.php`
  - `resources/views/admin/patients/index.blade.php`

  **Verify**: `php artisan serve` → browse `/admin/patients` — each row shows a coloured Risk badge; pagination still works; search still works.

---

- [ ] 2. **Fix `researchers/show.blade.php` to display phone, address, profile_picture**

  The `Researcher` model already has `phone`, `address`, `profile_picture` in `$fillable` (confirmed). The show view only renders ID, Name, Email, Role, Created At. Extend the details table with:
  - Phone — `<a href="tel:…">` if set, else `—`
  - Address — `nl2br(e(…))` if set, else `—`
  - Profile Picture — if set, render `<img src="{{ asset('storage/'.$researcher->profile_picture) }}" style="max-height:120px;border-radius:12px;">` wrapped in an `<a target="_blank">`, else `—`

  **Files**:
  - `resources/views/admin/researchers/show.blade.php`

  **Verify**: Browse `/admin/researchers/{id}` — the three new rows appear (even if values are `—`).

---

- [ ] 3. **Add Phone column to `researchers/index.blade.php`**

  Add `<th>Phone</th>` between Email and Role. In each `<tr>`, render `{{ $r->phone ?: '—' }}`. Update the `colspan` on the empty-state row from 5 → 6. No controller changes needed; `$researchers` already loads all columns.

  **Files**:
  - `resources/views/admin/researchers/index.blade.php`

  **Verify**: Browse `/admin/researchers` — Phone column appears; existing search/pagination unaffected.

---

- [ ] 4. **Enhance `csv/index.blade.php` — Part A: Risk Score Breakdown card + Print/Export button**

  Insert two new UI elements in the header area of the AI Medical Dashboard, right after the existing `<h2>` / back-button row and before the four stat cards:

  **A — Risk Score Breakdown card** (informational, no JS needed):
  A horizontal card (`table-box p-3 mb-4`) titled "How Risk is Scored" with a 4-column grid showing each level's badge, point threshold, and plain-English description:
  - 🟢 Low (≤ 40 pts): Normal vitals — no immediate concern
  - 🟡 Medium (41–80 pts): Borderline — monitor closely
  - 🔴 High (81–120 pts): Elevated risk — follow up soon
  - ⚠️ Critical (> 120 pts): Immediate attention needed

  **B — Print / Export button** in the header `d-flex` row:
  Add `<button onclick="window.print()" class="btn btn-secondary px-3 py-2" style="font-size:13px;"><i class="fas fa-print me-2"></i>Print / Export</button>` next to the existing "Manage Patients" button.

  **Files**:
  - `resources/views/admin/csv/index.blade.php`

  **Verify**: Browse `/admin/ai` — breakdown card and print button render; `window.print()` opens browser print dialog.

---

- [ ] 5. **Enhance `csv/index.blade.php` — Part B: Top Critical Patients alert section**

  Insert a "Top Critical Patients" section between the filter form block and the main patients table. This section is only rendered when there are Critical-risk patients in `$rows`.

  In `CsvController::index()`, after the risk-filter step, compute `$criticalRows = $rows->filter(fn($r) => $r->risk_level === 'Critical')->take(5)->values()` and pass it to the view.

  In the view, render a red alert box (`background: rgba(239,68,68,.08); border: 1px solid rgba(239,68,68,.3); border-radius:16px; padding: 20px;`) with a heading "⚠️ Critical Patients — Immediate Attention Required" and a compact table (Patient Name, BP, Sugar, BMI, and a Notify button reusing the existing `openNotifyModal()` JS call). The Notify button passes the same parameters as the main table's Notify buttons.

  **Files**:
  - `app/Http/Controllers/Admin/CsvController.php`
  - `resources/views/admin/csv/index.blade.php`

  **Verify**: With at least one Critical patient in the DB, browse `/admin/ai` — the red alert section appears above the main table with those patients listed and functional Notify buttons.

---

- [ ] 6. **Enhance `csv/index.blade.php` — Part C: AI Score progress bar column in main table**

  **CsvController**: Extend `predict()` to also return the numeric score, or add a separate `score(bp, sugar, bmi): int` private method. Change `index()` to also set `$r->risk_score` (0–180) on each mapped patient alongside `$r->risk_level`. The existing risk-level logic must not change.

  **View**: In the main `<table>` thead, add `<th>AI Score</th>` between BMI and Risk Level (colspan on empty-state goes 9 → 10). In each `<tr>`, render:
  ```html
  <td style="min-width:130px">
    <div style="font-size:11px;color:#94a3b8;margin-bottom:4px;">{{ $r->risk_score }} / 180</div>
    <div style="background:rgba(255,255,255,.08);border-radius:50px;height:8px;overflow:hidden;">
      <div style="width:{{ round($r->risk_score/180*100) }}%;height:100%;border-radius:50px;
                  background: <color-matching-risk-level>"></div>
    </div>
  </td>
  ```
  Color the bar with the same palette: `#10b981` Low, `#f59e0b` Medium, `#3b82f6` High, `#ef4444` Critical. Use a `@php $barColor = match($r->risk_level){...} @endphp` before the `<tr>`.

  **Files**:
  - `app/Http/Controllers/Admin/CsvController.php`
  - `resources/views/admin/csv/index.blade.php`

  **Verify**: Browse `/admin/ai` — each patient row shows a numeric score and a colour-coded progress bar; risk badges unchanged; filter and search still work.

---

- [ ] 7. **Final smoke-test across all admin pages**

  Run the app and verify no regressions:
  - `/admin/dashboard` — stat cards, charts, recent patients, recent visits all load (DashboardController was not changed)
  - `/admin/patients` — Risk badge column (item 1)
  - `/admin/patients/{id}` — show page with tabs loads (no change, confirming visits table is live)
  - `/admin/researchers` — Phone column (item 3)
  - `/admin/researchers/{id}` — phone/address/profile_picture rows (item 2)
  - `/admin/studies` — unchanged, loads correctly
  - `/admin/study-patients` — unchanged, loads correctly
  - `/admin/uploads` — unchanged, loads correctly
  - `/admin/ai` — breakdown card, print button, critical alert, score column (items 4-6)

  **Command**: `php artisan serve` then visit each URL above.

  **Expected**: HTTP 200 on all pages, no Blade compilation errors, no missing-variable exceptions.
