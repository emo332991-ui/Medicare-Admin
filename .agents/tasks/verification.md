# MediCare Laravel — Verification Report

**Date:** 2025-01-01  
**All findings from plan.md implemented. All PHP files pass syntax check. All migrations ran successfully.**

---

## HIGH PRIORITY

### H1 ✅ Plaintext password fallback removed
- **File:** `app/Http/Controllers/AuthController.php`
- Removed `|| ($pass === $user->password)` — login now uses `Hash::check()` only.
- Also updated `strlen($pass) < 5` → `< 8` (M6 was bundled here).

### H2 ✅ Rate limiting on auth routes
- **File:** `routes/web.php`
- Applied throttle middleware to all 8 POST auth routes:
  - `POST /login` → `throttle:5,1`
  - `POST /register` → `throttle:5,1`
  - `POST /otp/verify` → `throttle:10,1`
  - `POST /otp/resend` → `throttle:3,10`
  - `POST /register/verify` → `throttle:10,1`
  - `POST /register/resend` → `throttle:3,10`
  - `POST /forgot-password` → `throttle:5,1`
  - `POST /forgot-password/verify` → `throttle:10,1`
  - `POST /forgot-password/resend` → `throttle:3,10`

### H3 ✅ FK constraints on study_patients
- **File:** `database/migrations/2025_01_01_000001_add_fk_to_study_patients_table.php`
- Added `patient_id` and `study_id` indexes + FKs with cascadeOnDelete.
- Migration ran: **DONE** (674ms)

### H4 ✅ CSV import server-side validation
- **File:** `app/Http/Controllers/Admin/UploadController.php`
- Added `$request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:10240'])` at start of `import()`.

### H5 ✅ XSS fix in AI dashboard chart
- **File:** `resources/views/admin/csv/index.blade.php`
- Replaced `addslashes()` concatenation with `json_encode()` for labels and both data arrays.

---

## MEDIUM PRIORITY

### M1 ✅ Researcher extends Authenticatable
- **File:** `app/Models/Researcher.php`
- Now extends `Illuminate\Foundation\Auth\User as Authenticatable`.
- Uses `HasFactory, Notifiable` traits.
- Removed dead `AuthenticatableContract` import.

### M2 ✅ OTP expiry checked before code match
- **File:** `app/Http/Controllers/OtpController.php`
- Swapped `if ($user->otp !== $code)` and `if (now()->isAfter($user->otp_expires_at))` — expiry is now checked first.

### M3 ✅ Remember-me cookie secure flag
- **File:** `app/Http/Controllers/OtpController.php`
- Changed `false` to `config('session.secure')` — respects `SESSION_SECURE_COOKIE` env var.

### M4 ✅ AdminMiddleware DB re-validation
- **File:** `app/Http/Middleware/AdminMiddleware.php`
- Now looks up researcher by email from session and verifies `role === 'admin'` in DB.
- Flushes session and redirects with error if not found.

### M5 ✅ ResearcherMiddleware accepts admin session
- **File:** `app/Http/Middleware/ResearcherMiddleware.php`
- Changed `!session('user_login')` → `!session('user_login') && !session('admin_login')`.

### M6 ✅ Password minimum length raised to 8
- **Files changed:**
  - `app/Http/Controllers/AuthController.php` — both login() and register()
  - `app/Http/Controllers/PasswordResetController.php` — updatePassword()
  - `app/Http/Controllers/Admin/ResearcherController.php` — store() and update()
  - `resources/views/auth/register.blade.php` — placeholder + JS validation
  - `resources/views/auth/login.blade.php` — JS validation
  - `resources/views/auth/password-reset-otp.blade.php` — placeholder + JS
  - `resources/views/auth/password-reset-new.blade.php` — new split view uses 8

### M7 ✅ StudyPatient FK existence checks + dropdowns
- **File:** `app/Http/Controllers/Admin/StudyPatientController.php`
- `create()` and `edit()` now pass `$patients` and `$studies` to views.
- `store()` and `update()` validate that Patient and Study exist in DB.
- **Files:** `resources/views/admin/study_patients/create.blade.php` and `edit.blade.php`
- Replaced `<input type="number">` with `<select>` dropdowns populated from DB.

### M10 ✅ studies.created_by_id FK
- **File:** `database/migrations/2025_01_01_000002_add_created_by_id_to_studies_table.php`
- Added `created_by_id INT NULL` + FK to `researchers.id` with `ON DELETE SET NULL`.
- Note: MySQL `researchers.id` is `int(11)` (signed), so column uses `INT NULL` (not `UNSIGNED`) to match.
- Migration ran: **DONE** (128ms)
- **File:** `app/Models/Study.php` — added `'created_by_id'` to `$fillable`.
- **File:** `app/Http/Controllers/Admin/StudyController.php` — `store()` and `update()` set `created_by_id` from session.

---

## LOW PRIORITY

### L1 ✅ Unused User model removed
- **File:** `config/auth.php` — updated `use App\Models\User` → `use App\Models\Researcher`, and model reference updated.
- Deleted `app/Models/User.php`.
- Deleted `database/factories/UserFactory.php` (referenced User model).

### L2 ✅ Redundant uploaded_at column removed
- **File:** `database/migrations/2025_01_01_000003_remove_uploaded_at_from_uploads_table.php`
- Migration ran: **DONE** (15ms)
- **File:** `app/Models/Upload.php` — removed `'uploaded_at'` from `$fillable`.
- **File:** `app/Http/Controllers/Admin/UploadController.php` — removed `'uploaded_at' => now()` from `Upload::create()`.
- **File:** `resources/views/admin/uploads/index.blade.php` — `$u->uploaded_at` → `$u->created_at`.

### L3 ✅ Duplicate openDelModal removed from admin-style partial
- **File:** `resources/views/admin/partials/admin-style.blade.php`
- Removed the `openDelModal()` function (used `delConfirmBtn.href` which was incorrect).
- Kept `closeDelModal()` and the `DOMContentLoaded` event listener.
- Each individual view keeps its own correct `openDelModal` (sets `deleteForm.action`).

### L4 ✅ Dead # links fixed on home page
- **File:** `resources/views/home/index.blade.php`
- "Explore Platform" → `{{route('login')}}`
- "Learn More" → `#features` (smooth scroll)
- "Start Now" → `{{route('register')}}`
- Added `id="features"` to features section and `html { scroll-behavior: smooth; }`.

### L5 ✅ Real stats on home page
- **File:** `app/Http/Controllers/HomeController.php` — passes `patientCount`, `researcherCount`, `studyCount`.
- **File:** `resources/views/home/index.blade.php` — hardcoded "120+", "25+", "18+" replaced with `{{ $patientCount }}`, `{{ $researcherCount }}`, `{{ $studyCount }}`.

### L6 ✅ Unsplash images replaced
- **File:** `resources/views/home/index.blade.php`
- Hero background: Unsplash URL removed, replaced with `linear-gradient(135deg,#0f172a 0%,#1e3a5f 50%,#0f172a 100%)`.
- Three team member images replaced with `placehold.co/400x380` placeholders.

### L7 ✅ Search added to admin CRUD tables
- **Files:**
  - `app/Http/Controllers/Admin/PatientController.php` — `index()` accepts `?search=` and filters by name/disease_type.
  - `app/Http/Controllers/Admin/ResearcherController.php` — filters by name/email.
  - `app/Http/Controllers/Admin/StudyController.php` — filters by title/description.
  - `resources/views/admin/patients/index.blade.php` — search form added.
  - `resources/views/admin/researchers/index.blade.php` — search form added.
  - `resources/views/admin/studies/index.blade.php` — search form added (also in StudyController now).

### L8 ✅ Dashboard percentage bars replaced with record counts
- **File:** `app/Http/Controllers/Admin/DashboardController.php` — removed percentage calculations, passes raw counts only.
- **File:** `resources/views/admin/dashboard.blade.php` — stats section shows "X records" labels and 100%-width bars. Pie chart updated to use raw counts.

### L9 ✅ password-reset-otp.blade.php split into two views
- Created `resources/views/auth/password-reset-verify.blade.php` — OTP entry step.
- Created `resources/views/auth/password-reset-new.blade.php` — new password step (min 8 chars).
- **File:** `app/Http/Controllers/PasswordResetController.php` — `showOtp()` returns `password-reset-verify`, `showNewPassword()` returns `password-reset-new`.
- Original `password-reset-otp.blade.php` retained (updated with min 8) as a fallback reference.

### L11 ✅ CsvController memory limit
- **File:** `app/Http/Controllers/Admin/CsvController.php`
- Added `.limit(500)` before `.get()` on the patient query.

---

## Migration Summary

| Migration | Status |
|---|---|
| `2025_01_01_000001_add_fk_to_study_patients_table` | ✅ DONE |
| `2025_01_01_000002_add_created_by_id_to_studies_table` | ✅ DONE |
| `2025_01_01_000003_remove_uploaded_at_from_uploads_table` | ✅ DONE |

## PHP Syntax Checks

All 21 modified PHP files: **No syntax errors detected**

## Commands Run

1. `php artisan migrate` — 3 migrations ran successfully
2. `php artisan route:list` — 56 routes listed, no errors
3. `php artisan view:cache` — All Blade templates cached successfully
4. `php artisan view:clear` — Compiled views cleared
5. `php artisan config:clear` — Configuration cache cleared
6. `php -l` on all 21 modified PHP files — All passed

## Notes

- M10 migration: `researchers.id` is `int(11)` (signed, not unsigned), so `created_by_id` uses signed `INT NULL` for FK compatibility. Raw `ALTER TABLE` SQL was used to work around this.
- L9: Original `password-reset-otp.blade.php` kept but updated; controller no longer references it.
