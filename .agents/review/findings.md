# MediCare Laravel — Comprehensive Review Findings

**Reviewed:** All routes, controllers, models, middleware, migrations, views, mail, and .env  
**Date:** 2025

---

## Executive Summary

The MediCare Laravel project is a functional medical research platform with a custom OTP-based authentication system, admin CRUD panels, CSV patient import, and a simple AI risk dashboard. The auth flow (login → OTP, register → email OTP, forgot password → OTP reset) is implemented and working in principle. However, there are **7 high-priority security issues**, **6 medium-priority bugs and design gaps**, and **9 low-priority quality improvements** that should be addressed before production use.

---

## 1. Security Issues (HIGH PRIORITY)

### 1.1 Plain-text Password Fallback in Login (`AuthController::login`)

**File:** `app/Http/Controllers/AuthController.php` — line 57

```php
$valid = Hash::check($pass, $user->password) || ($pass === $user->password);
```

This allows login with a **plaintext password** if it happens to match the stored string. Any user whose password was stored in plaintext (e.g., seeded without hashing) can log in without going through bcrypt. This is a critical credential bypass. It should be `Hash::check()` only, with no `||` fallback.

---

### 1.2 OTP Stored in Plaintext on the User Model (Login OTP)

**File:** `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/OtpController.php`, `app/Models/Researcher.php`

Login OTP is stored directly in the `researchers.otp` column (plaintext string). `OtpController::verify()` compares `$user->otp !== $code` as a plain string comparison. If the `researchers` table is ever exposed (e.g., database dump, SQL injection), all active login OTPs are readable. The `register` and `password_reset` OTPs (via `OtpCode` model) are correctly stored without hashing, which is acceptable for short-lived codes, but the login OTP on the user record is an inconsistency. At minimum it should be treated identically to `OtpCode` — store in the `otp_codes` table, verify with `OtpCode::verify()`.

---

### 1.3 No Rate Limiting on OTP, Login, or Password-Reset Routes

**File:** `routes/web.php`

None of the following routes have rate limiting:
- `POST /login` — brute-force password attacks
- `POST /otp/verify` — OTP brute-force (6 digits = 1,000,000 combinations, unconstrained attempts)
- `POST /otp/resend` — OTP flood / email abuse
- `POST /forgot-password` — email enumeration (even though the response is generic, rate limiting still prevents abuse)
- `POST /forgot-password/verify` — OTP brute-force on password reset
- `POST /forgot-password/resend` — email flood
- `POST /register/verify` — OTP brute-force

Laravel's built-in `throttle` middleware should be applied. Example: `throttle:5,1` on login, `throttle:10,1` on OTP verify, `throttle:3,10` on resend.

---

### 1.4 Session Fixation — Missing `session()->regenerate()` After Failed Operations

**File:** `app/Http/Controllers/AuthController.php`

`$request->session()->regenerate()` is called on successful OTP verify inside `OtpController`, but the session is **not** invalidated when a user logs out of the OTP page by clicking "Back to Login" or when the session expires organically. This is correct for the logout path (flush is called), but there is no protection against a pre-authentication session fixation attack where an attacker sets a known session ID before the victim logs in.

---

### 1.5 Remember Token Cookie Not Marked `secure` in Production

**File:** `app/Http/Controllers/OtpController.php` — line 61

```php
$cookie = Cookie::make('remember_token', $token, 60 * 24 * 30, '/', null, false, true);
```

The fifth parameter (`$secure`) is hardcoded to `false`. In production over HTTPS the cookie will be transmitted over HTTP as well. It should be `app()->isProduction()` or `config('session.secure')` to tie it to the environment.

---

### 1.6 No CSRF Protection on the CSV Import Upload

**File:** `resources/views/admin/uploads/index.blade.php`

The upload form does include `@csrf`, so Laravel CSRF is active. **This item is clear.** However, the CSV import has **no file type validation beyond the MIME from `fgetcsv()`** — a malicious `.php` file named `.csv` is rejected by `fgetcsv`, but there is no server-side check of the actual MIME type or extension. Add: `$request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:10240'])`.

---

### 1.7 `APP_DEBUG=true` in Production Configuration

**File:** `.env`

```
APP_DEBUG=true
APP_ENV=local
```

These settings are fine for development but expose full stack traces to the browser in production. They must be `APP_DEBUG=false` / `APP_ENV=production` before deployment. The `.env` file also contains the **Gmail app password in plaintext** (`MAIL_PASSWORD="uqxmifctiwgoumto"`). The `.env` should never be committed to version control.

---

## 2. Bugs & Logic Errors (MEDIUM PRIORITY)

### 2.1 `openDelModal` Function Conflict — Duplicate Definitions Across Views

**Files:** `admin.partials.admin-style.blade.php` (defines `openDelModal`), every index view (`patients/index`, `studies/index`, `researchers/index`, `study_patients/index`, `uploads/index`)

`admin-style.blade.php` defines `openDelModal(id, name, url)` in its `<script>` block and uses `document.getElementById('delConfirmBtn').href = url`, **but** the individual views also define their own `openDelModal` that sets `document.getElementById('deleteForm').action = url`. Both are injected on the same page. The local definition overrides the partial's version, which means `delConfirmBtn` is never updated in the views that use the delete-via-form approach. In `patients/index.blade.php` there is an `id="delConfirmBtn"` anchor that calls `submitDelete(event)` on click — the partial's version would try to set `.href` on this, while the local script correctly sets the form action. Result: the partial's `openDelModal` is dead code but can cause subtle bugs if the partial version runs first on a page that doesn't re-define the function.

**Fix:** Remove the `openDelModal` from `admin-style.blade.php` and standardise the delete pattern across all views (form-submit approach is better than `<a href>` for DELETE).

---

### 2.2 `StudyPatient` Create/Edit Accepts Raw Numeric IDs — No Existence Check

**File:** `app/Http/Controllers/Admin/StudyPatientController.php`

```php
if (!is_numeric($patient_id) || !is_numeric($study_id)) { ... }
StudyPatient::create(['patient_id' => $patient_id, 'study_id' => $study_id]);
```

There is no check that the given `patient_id` and `study_id` actually exist. Inserting a non-existent foreign key will either silently succeed (no FK constraints in migration) or throw a DB error the user sees. The form also uses a raw number input, not a dropdown. The migration for `study_patients` has no foreign key constraints:

```php
$table->unsignedBigInteger('patient_id');
$table->unsignedBigInteger('study_id');
// No ->foreign('patient_id')->references('id')->on('patients')
```

---

### 2.3 `OtpCode::generate()` Deletes All Previous Codes Including Unexpired Ones

**File:** `app/Models/OtpCode.php`

```php
static::where('email', $email)->where('type', $type)->delete();
```

This is intentional to prevent reuse, which is correct. However, it means a malicious actor can repeatedly call "Resend Code" to invalidate the user's current code before they enter it. The `resend` endpoints have no rate limiting (see 1.3), so an attacker who knows a target's email can continuously invalidate their reset codes. This combined with the lack of rate limiting is a **denial-of-service** attack on the password-reset flow.

---

### 2.4 Dashboard Percentage Calculation Is Misleading

**File:** `app/Http/Controllers/Admin/DashboardController.php`

The progress bars show "percentage of each entity type out of the total of all entities combined." This is not a meaningful metric — e.g., if there are 100 patients and 1 researcher, patients show 99%, researcher shows 1%. These numbers tell admins nothing useful. A better metric would be growth trends or absolute counts only.

---

### 2.5 AI Risk Dashboard (`CsvController`) Loads All Patients Into Memory Without Pagination

**File:** `app/Http/Controllers/Admin/CsvController.php`

```php
$rows = $query->get(); // ALL matching patients
```

With a large dataset this will cause a memory exhaustion error. The AI dashboard should use `->paginate()` or at minimum `->limit(500)`.

---

### 2.6 CSV Bar Chart Injects Unsanitised Patient Names Directly Into JavaScript

**File:** `resources/views/admin/csv/index.blade.php`

```blade
labels:[{!! $rows->map(fn($r)=>'"'.addslashes($r->name).'"')->implode(',') !!}],
```

`addslashes()` is not a proper JS string escaper. A patient name containing `\n`, `\u0022`, or other JS-breaking sequences could break the chart or enable XSS. Use `json_encode()` instead:

```blade
labels:{!! json_encode($rows->pluck('name')->toArray()) !!},
```

---

## 3. Code Quality Issues (MEDIUM PRIORITY)

### 3.1 Validation Logic Duplicated in Every Controller (Store + Update)

**Files:** `PatientController`, `StudyController`, `ResearcherController`, `StudyPatientController`

Every `store()` and `update()` method contains hand-written validation logic (empty checks, numeric checks, strlen). Laravel's `Request::validate()` or Form Request classes would reduce this to a few lines and provide automatic error bag handling via `$errors->first()` in views. Currently error messages are set as a single session flash `'error'`, meaning only one error is shown at a time, and the user must re-submit to see the next error.

---

### 3.2 `Researcher` Model Does Not Implement `Authenticatable` Contract

**File:** `app/Models/Researcher.php`

```php
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
class Researcher extends Model
```

The `AuthenticatableContract` interface is imported but **never implemented** (`implements AuthenticatableContract` is missing). The class uses `Model`, not `Illuminate\Foundation\Auth\User as Authenticatable`. This means the model doesn't fulfill the contract despite advertising it. This is misleading and may cause issues if any Laravel Auth guard or third-party package attempts to use it.

---

### 3.3 `User` Model Is Unused

**File:** `app/Models/User.php`

The default `User` model exists but is never referenced by any controller, migration, or route. The application uses `Researcher` for all authentication. This is dead code that could confuse future developers.

---

### 3.4 `Upload` Model Has Redundant `uploaded_at` + `timestamps`

**File:** `app/Models/Upload.php`, `database/migrations/2024_01_01_000005_create_uploads_table.php`

The migration creates both `uploaded_at` (explicit timestamp) and `timestamps()` (which adds `created_at` + `updated_at`). `uploaded_at` is redundant with `created_at`. The view displays `uploaded_at` which is set correctly, but the model has a dead extra column. Remove `uploaded_at` and use `created_at`.

---

### 3.5 Password Minimum Length Too Low (5 Characters)

**Files:** `AuthController`, `PasswordResetController`, `RegisterOtpController`, `ResearcherController`, login/register/password-reset views

The minimum password length is 5 characters throughout. NIST SP 800-63B recommends a minimum of 8 characters for user-chosen passwords. Both server-side validation and JS client-side validation enforce 5. This should be 8 minimum.

---

### 3.6 `Study::created_by` Is a Free-Text String, Not a Foreign Key

**File:** `app/Models/Study.php`, `database/migrations/2024_01_01_000003_create_studies_table.php`

`created_by` stores an arbitrary string (the admin's email or name). If a researcher is renamed or deleted, this field becomes stale. It should be `created_by` as `unsignedBigInteger` referencing `researchers.id`.

---

## 4. Auth System Review

### 4.1 Login → OTP Flow

**Verdict: Functional with issues**

- Password check has the plaintext fallback bug (§1.1).
- OTP is stored on the `researchers` table directly (§1.2), not in `otp_codes`.
- OTP expiry check is correct: `now()->isAfter($user->otp_expires_at)`.
- **Bug:** Expiry is checked **after** the OTP match check. A correct OTP that has expired returns "Invalid OTP code" (wrong message) instead of "OTP has expired." The checks should be reordered.
- Remember-me cookie is secure in logic but `$secure=false` is hardcoded (§1.5).
- Session is regenerated on successful login — correct.

### 4.2 Register → OTP Email → Account Creation Flow

**Verdict: Well implemented**

- Pending registration data stored in session — correct (user not created until verified).
- Race condition guard (double email check before create) — correct.
- `OtpCode::markUsed()` called before `Researcher::create()` — correct order.
- No rate limiting on resend (§1.3).

### 4.3 Forgot Password → OTP → New Password Flow

**Verdict: Well implemented with minor gaps**

- User enumeration protection: always redirects regardless of whether email exists — correct.
- Session gates (`password_reset_email`, `password_reset_verified`) prevent skipping steps — correct.
- `password_reset_verified` session is cleared after password update — correct.
- No rate limiting on resend (§1.3).

---

## 5. Middleware Review

### 5.1 `ResearcherMiddleware`

```php
if (!session('user_login')) { return redirect()->route('login'); }
```

- Protects only `GET /` (home route). If more researcher-only routes are added later, they would need to be placed inside the `middleware('researcher')` group explicitly.
- Does not check `admin_login` — an admin visiting `/` is redirected to login. **Bug:** Admin cannot access the researcher home page even if they have both sessions. The middleware should accept either `user_login` or `admin_login`, or the home route should be in both groups.

### 5.2 `AdminMiddleware`

```php
if (!session('admin_login')) { return redirect()->route('login'); }
```

- Covers all `/admin/*` routes — correct.
- No CSRF bypass risk since all mutating routes use `@csrf` in forms.
- There is no check that the `admin_login` session still corresponds to a valid user in the DB. If the `researchers` record is deleted while the admin is logged in, the session is stale but still grants admin access until expiry (120 min default). Should check `Researcher::where('email', session('admin_login'))->where('role', 'admin')->exists()` or at least cache the ID.

---

## 6. Database & Models Review

| Issue | Severity |
|---|---|
| No foreign keys in `study_patients` migration | HIGH |
| `OtpCode` index only covers `(email, type)`, not `(email, type, used, expires_at)` | MEDIUM |
| No soft deletes on `patients` or `researchers` | MEDIUM |
| `Researcher` doesn't implement `Authenticatable` contract | MEDIUM |
| `User` model unused | LOW |
| `uploaded_at` redundant with `created_at` in `uploads` | LOW |
| `studies.created_by` is a freetext string not a FK | MEDIUM |
| No indexes on `researchers.email` beyond the `unique` constraint (fine) | OK |
| No index on `study_patients.patient_id` or `study_patients.study_id` | MEDIUM |

---

## 7. Views Review

### 7.1 Home Page Has Dead "Explore Platform" and "Learn More" Buttons

**File:** `resources/views/home/index.blade.php`

```html
<a href="#" class="btn btn-custom btn-primary-custom">Explore Platform</a>
<a href="#" class="btn btn-custom btn-outline-custom">Learn More</a>
<a href="#" class="btn btn-custom btn-primary-custom mt-4">Start Now</a>
```

All three CTAs link to `#`. These should link to real routes or be removed.

### 7.2 Home Page Has Hardcoded Fake Statistics

```html
<h2>120+</h2><p>Patients</p>
<h2>25+</h2><p>Doctors</p>
```

These are static placeholders. They should either pull from the DB (like the admin dashboard) or be honestly labelled as aspirational.

### 7.3 Home Page Has External Unsplash Images (Privacy / Availability Risk)

Team profile photos and hero background load from `images.unsplash.com`. These will fail if the CDN is unavailable, may log user IPs to Unsplash, and could change without notice.

### 7.4 `app.blade.php` Layout Has Fixed Navbar Without Content Padding

**File:** `resources/views/layouts/app.blade.php`

The navbar uses `fixed-top`, but `@yield('content')` starts immediately below without a `padding-top`. The hero section in `home/index.blade.php` uses `min-height:100vh` which visually hides this, but any other page using `layouts.app` (if one is added) would have content hidden under the navbar.

### 7.5 Error Flash Messages for Admin CRUD Use Inconsistent Keys

Some controllers use `'message'` for success (e.g., `PatientController`) and others use `'error'` for errors. The views only check `session('message')` for success and `session('error')` for errors — this is consistent. However, `StudyPatientController::destroy` returns `'message'` ("Record deleted.") without "successfully" — minor inconsistency.

### 7.6 No Search/Filter on Patients, Studies, or Researchers Admin Tables

Unlike the AI Dashboard which has search and filter, the main admin CRUD tables (patients, researchers, studies) have no search bar. With large datasets, these tables are unnavigable with pagination alone.

### 7.7 `password-reset-otp.blade.php` — Single View for Two Distinct Steps

**File:** `resources/views/auth/password-reset-otp.blade.php`

Both the OTP entry step and the new-password step are rendered by the same view file, differentiated by `$step`. This makes the JS section complex (Blade `@if` blocks inside `<script>` tags). The OTP JS counter does not reset when transitioning from OTP step to password step (not a runtime issue since they're separate page loads, but the shared file is confusing). Splitting into two views would improve maintainability.

---

## 8. Prioritised Improvement Recommendations

### HIGH Priority

| # | Issue | Fix |
|---|---|---|
| H1 | Plaintext password fallback in login | Remove the `|| ($pass === $user->password)` fallback — `Hash::check()` only |
| H2 | No rate limiting on auth routes | Add `throttle` middleware to all OTP, login, register, and password-reset endpoints |
| H3 | No FK constraints on `study_patients` | Add `->foreign('patient_id')->references('id')->on('patients')->cascadeOnDelete()` and same for `study_id` |
| H4 | CSV import has no server-side file validation | Add `$request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:10240'])` |
| H5 | XSS in AI dashboard chart labels | Replace `addslashes()` with `json_encode()` for all JS data injections |

### MEDIUM Priority

| # | Issue | Fix |
|---|---|---|
| M1 | `Researcher` doesn't implement `Authenticatable` | Either add `implements AuthenticatableContract` + required methods, or extend `Illuminate\Foundation\Auth\User` |
| M2 | OTP expiry checked after code match (wrong error message) | In `OtpController::verify()`, check expiry before code match |
| M3 | Remember-me cookie `$secure=false` hardcoded | Use `config('session.secure')` |
| M4 | Admin session not re-validated against DB | Add DB existence check in `AdminMiddleware` |
| M5 | `ResearcherMiddleware` blocks admins from researcher routes | Also accept `admin_login` session |
| M6 | Validation logic duplicated in controllers | Introduce Form Request classes (`StorePatientRequest`, etc.) |
| M7 | `StudyPatient` create/edit doesn't validate FK existence | Validate that `patient_id` and `study_id` exist in their respective tables |
| M8 | No index on `study_patients.patient_id` and `.study_id` | Add indexes in migration |
| M9 | Password minimum 5 characters | Raise to 8 across all controllers and views |
| M10 | `studies.created_by` is freetext | Change to `unsignedBigInteger` FK to `researchers.id` |

### LOW Priority

| # | Issue | Fix |
|---|---|---|
| L1 | `User` model is unused dead code | Delete or repurpose it |
| L2 | `uploaded_at` column redundant with `created_at` | Remove `uploaded_at`, use `created_at` |
| L3 | `openDelModal` defined twice (partial + per-page) | Centralise in partial, remove from individual views |
| L4 | Home page CTA buttons link to `#` | Link to real routes or remove |
| L5 | Hardcoded fake statistics on home page | Pull from DB or remove |
| L6 | External Unsplash images for team/hero | Host images locally or use placeholder service |
| L7 | No search on patients/researchers/studies tables | Add search input to CRUD index views |
| L8 | Dashboard percentage bars are misleading | Replace with meaningful metrics or trend data |
| L9 | `password-reset-otp.blade.php` dual-step view | Split into two separate blade views |
| L10 | `APP_DEBUG=true` in `.env` | Document requirement to set `false` in production; add to deployment checklist |
| L11 | CsvController loads all patients into memory | Use `->paginate()` or `->limit()` to cap memory use |

---

## 9. What Is Working Well

- OTP email design is polished and includes context-sensitive subject lines and body copy.
- Register flow correctly defers user creation until email is verified (session holds pending data).
- Forgot-password flow correctly prevents user enumeration.
- Admin CRUD views are consistent, use a shared `admin-style` partial, and have working delete modals.
- `OtpCode` model is clean: `generate()`, `verify()`, `markUsed()` are well-factored.
- Middleware registration in `bootstrap/app.php` using Laravel 11 style is correct.
- CSRF tokens are present on all forms.
- Remember-me token uses `bin2hex(random_bytes(32))` — secure random generation.
- Pagination is implemented on all CRUD index pages.

---

## 10. Files Reviewed

| File | Status |
|---|---|
| `routes/web.php` | Reviewed — no broken routes found |
| `app/Http/Controllers/AuthController.php` | Issues: §1.1, §1.2 |
| `app/Http/Controllers/OtpController.php` | Issues: §1.2, §4.1 (order bug) |
| `app/Http/Controllers/RegisterOtpController.php` | OK |
| `app/Http/Controllers/PasswordResetController.php` | OK |
| `app/Http/Controllers/HomeController.php` | OK |
| `app/Http/Controllers/Admin/DashboardController.php` | Issue: §2.4 |
| `app/Http/Controllers/Admin/PatientController.php` | Issue: §3.1 |
| `app/Http/Controllers/Admin/ResearcherController.php` | Issue: §3.1 |
| `app/Http/Controllers/Admin/StudyController.php` | Issue: §3.1, §3.6 |
| `app/Http/Controllers/Admin/StudyPatientController.php` | Issues: §2.2, §3.1 |
| `app/Http/Controllers/Admin/UploadController.php` | Issue: §1.6 |
| `app/Http/Controllers/Admin/CsvController.php` | Issues: §2.5, §2.6 |
| `app/Http/Middleware/AdminMiddleware.php` | Issues: §5.2 |
| `app/Http/Middleware/ResearcherMiddleware.php` | Issue: §5.1 |
| `app/Models/Researcher.php` | Issues: §3.2 |
| `app/Models/OtpCode.php` | Note: §2.3 |
| `app/Models/User.php` | Issue: §3.3 (unused) |
| `app/Models/Study.php` | Issue: §3.6 |
| `app/Models/Upload.php` | Issue: §3.4 |
| `app/Models/Patient.php` | OK |
| `app/Models/StudyPatient.php` | OK — relationships correct |
| `app/Mail/OtpMail.php` | OK |
| `resources/views/emails/otp.blade.php` | OK |
| `resources/views/auth/*.blade.php` | Issues: §7.7 |
| `resources/views/home/index.blade.php` | Issues: §7.1–§7.3 |
| `resources/views/layouts/*.blade.php` | Issue: §7.4 |
| `resources/views/admin/csv/index.blade.php` | Issue: §2.6 |
| `resources/views/admin/partials/admin-style.blade.php` | Issue: §2.1 |
| `database/migrations/*.php` | Issues: §H3, §M8 |
| `.env` | Issue: §1.7 — `APP_DEBUG=true`, credentials in file |
| `bootstrap/app.php` | OK — middleware aliases registered correctly |
