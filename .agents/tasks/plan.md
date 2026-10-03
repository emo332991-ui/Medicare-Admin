# MediCare Laravel — Implementation Plan

**Generated from:** `.agents/review/findings.md`  
**Order:** HIGH (H1–H5) → MEDIUM (M1–M7, M10) → LOW (L1–L9, L11)  
**Migration rule:** Create ALL migration files first (H3, M10, L2), then run `php artisan migrate` once at the end of the migration group.

---

## HIGH PRIORITY

---

- [ ] **H1 — Remove plaintext password fallback**

  Remove the `|| ($pass === $user->password)` branch so login only uses `Hash::check()`.

  **File:** `app/Http/Controllers/AuthController.php` — `login()` method, line ~57

  **Exact change:**
  ```php
  // BEFORE
  $valid = Hash::check($pass, $user->password) || ($pass === $user->password);

  // AFTER
  $valid = Hash::check($pass, $user->password);
  ```

  **Verify:** Load the login page in a browser; confirm a correct bcrypt-hashed password still logs in, and a raw plaintext attempt with a mismatched hash is rejected (gets "Incorrect password."). No migration needed.

---

- [ ] **H2 — Add rate limiting to all auth routes**

  Wrap the eight POST auth routes in a `throttle` middleware. Use named route groups to avoid repeating middleware.

  **File:** `routes/web.php`

  **Exact change — add `->middleware('throttle:X,Y')` to each POST route:**

  | Route | Middleware |
  |---|---|
  | `POST /login` | `throttle:5,1` |
  | `POST /otp/verify` | `throttle:10,1` |
  | `POST /otp/resend` | `throttle:3,10` |
  | `POST /register` | `throttle:5,1` |
  | `POST /register/verify` | `throttle:10,1` |
  | `POST /register/resend` | `throttle:3,10` |
  | `POST /forgot-password` | `throttle:5,1` |
  | `POST /forgot-password/verify` | `throttle:10,1` |
  | `POST /forgot-password/resend` | `throttle:3,10` |

  Implementation pattern — replace the individual POST route definitions like this:
  ```php
  Route::post('/login',   [AuthController::class, 'login'])->middleware('throttle:5,1');
  Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify.post')->middleware('throttle:10,1');
  Route::post('/otp/resend', [OtpController::class, 'resend'])->name('otp.resend')->middleware('throttle:3,10');
  // ... same pattern for register and password reset POST routes
  ```

  Note: `throttle:5,1` means 5 attempts per 1 minute per IP. Laravel's built-in `ThrottleRequests` middleware is already registered; no extra config needed.

  **Verify:** Submit the login form 6 times rapidly with wrong credentials; the 6th attempt should return HTTP 429 Too Many Requests with a "Too Many Attempts." message.

---

- [ ] **H3 — Add FK constraints + indexes to study_patients (NEW migration)**

  Create a NEW migration file. Do NOT edit the original `2024_01_01_000004_create_study_patients_table.php`.

  **File to create:** `database/migrations/2025_01_01_000001_add_fk_to_study_patients_table.php`

  **Migration content:**
  ```php
  <?php
  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void
      {
          Schema::table('study_patients', function (Blueprint $table) {
              $table->index('patient_id');
              $table->index('study_id');
              $table->foreign('patient_id')->references('id')->on('patients')->cascadeOnDelete();
              $table->foreign('study_id')->references('id')->on('studies')->cascadeOnDelete();
          });
      }

      public function down(): void
      {
          Schema::table('study_patients', function (Blueprint $table) {
              $table->dropForeign(['patient_id']);
              $table->dropForeign(['study_id']);
              $table->dropIndex(['patient_id']);
              $table->dropIndex(['study_id']);
          });
      }
  };
  ```

  **Dependency:** Run `php artisan migrate` AFTER all migration files are created (see migration batch at end of plan).

  **Verify:** After migrating, run `php artisan tinker` and check `DB::select("SHOW CREATE TABLE study_patients")` — the output should show `FOREIGN KEY (patient_id)` and `FOREIGN KEY (study_id)`.

---

- [ ] **H4 — Server-side file validation on CSV import**

  Add Laravel validation at the very start of the `import()` method, before the `hasFile()` check.

  **File:** `app/Http/Controllers/Admin/UploadController.php` — `import()` method

  **Exact change — insert as the first statement in `import()`:**
  ```php
  $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:10240']);
  ```

  This replaces the manual `if (!$request->hasFile('csv_file'))` check — keep the `validate()` call and remove the old manual check, since `validate()` handles the "required" case automatically and redirects back with `$errors` on failure.

  Actually, keep both for belt-and-suspenders: add `validate()` first, then the existing `hasFile` check can remain as a secondary guard.

  The updated start of `import()`:
  ```php
  public function import(Request $request)
  {
      $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:10240']);

      if (!$request->hasFile('csv_file')) {
          return back()->with('error', 'Please select a CSV file.');
      }
      // ... rest unchanged
  ```

  **Verify:** In the admin uploads UI, upload a `.php` file renamed to `.csv`. The request should bounce back with a validation error "The csv file must be a file of type: csv, txt."

---

- [ ] **H5 — Fix XSS in AI dashboard bar chart**

  Replace `addslashes()` string injection with `json_encode()` for the bar chart labels (patient names) and numeric data arrays.

  **File:** `resources/views/admin/csv/index.blade.php`

  The only unsafe injection in this view is the bar chart `labels` line. Locate this block in the `@push('scripts')` section:
  ```blade
  labels:[{!! $rows->map(fn($r)=>'"'.addslashes($r->name).'"')->implode(',') !!}],
  ```
  Replace with:
  ```blade
  labels:{!! json_encode($rows->pluck('name')->toArray()) !!},
  ```

  Also replace the two numeric data arrays to use `json_encode` for consistency and safety:
  ```blade
  // BEFORE
  data:[{!! $rows->pluck('blood_pressure')->implode(',') !!}]
  data:[{!! $rows->pluck('sugar_level')->implode(',') !!}]

  // AFTER
  data:{!! json_encode($rows->pluck('blood_pressure')->toArray()) !!}
  data:{!! json_encode($rows->pluck('sugar_level')->toArray()) !!}
  ```

  The disease pie chart already uses `json_encode()` — leave it untouched.

  **Verify:** Add a patient with the name `Test"XSS\nBreak` via the admin CRUD, then load `/admin/csv`. The bar chart should render correctly without JS errors in the browser console.

---

## MEDIUM PRIORITY

---

- [ ] **M1 — Researcher model: extend Authenticatable**

  Replace the base `Model` with `Illuminate\Foundation\Auth\User as Authenticatable`. Remove the dead `AuthenticatableContract` import. Add `HasFactory` and `Notifiable` traits.

  **File:** `app/Models/Researcher.php`

  **Exact replacement:**
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Foundation\Auth\User as Authenticatable;
  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Notifications\Notifiable;

  class Researcher extends Authenticatable
  {
      use HasFactory, Notifiable;

      protected $table = 'researchers';

      protected $fillable = [
          'name',
          'email',
          'password',
          'role',
          'remember_token',
          'otp',
          'otp_expires_at',
      ];

      protected $hidden = ['password', 'remember_token', 'otp'];

      protected $casts = [
          'otp_expires_at' => 'datetime',
      ];
  }
  ```

  **Verify:** Run `php artisan route:list` (no errors). Test login flow in browser — still works. No DB change needed.

---

- [ ] **M2 — OTP expiry checked before code match**

  Reorder the two checks in `OtpController::verify()` so expiry is tested first.

  **File:** `app/Http/Controllers/OtpController.php` — `verify()` method

  **Exact change — swap the two `if` blocks:**
  ```php
  // BEFORE (wrong order)
  if ($user->otp !== $code) {
      return back()->with('error', 'Invalid OTP code. Please try again.');
  }
  if (now()->isAfter($user->otp_expires_at)) {
      return back()->with('error', 'OTP has expired. Please request a new one.');
  }

  // AFTER (correct order — expiry first)
  if (now()->isAfter($user->otp_expires_at)) {
      return back()->with('error', 'OTP has expired. Please request a new one.');
  }
  if ($user->otp !== $code) {
      return back()->with('error', 'Invalid OTP code. Please try again.');
  }
  ```

  **Verify:** Manually set a researcher's `otp_expires_at` to a past time in the DB, then submit any 6-digit code on the OTP page — expect "OTP has expired" not "Invalid OTP code."

---

- [ ] **M3 — Remember-me cookie: use config('session.secure') for secure flag**

  **File:** `app/Http/Controllers/OtpController.php` — `verify()` method, cookie creation line

  **Exact change:**
  ```php
  // BEFORE
  $cookie = Cookie::make('remember_token', $token, 60 * 24 * 30, '/', null, false, true);

  // AFTER
  $cookie = Cookie::make('remember_token', $token, 60 * 24 * 30, '/', null, config('session.secure'), true);
  ```

  `config('session.secure')` returns `false` in local dev (HTTP) and `true` in production (HTTPS) automatically based on `SESSION_SECURE_COOKIE` in `.env`.

  **Verify:** In `.env`, set `SESSION_SECURE_COOKIE=false`. Log in with Remember Me — cookie should be set. In production with `SESSION_SECURE_COOKIE=true`, the cookie would carry the Secure flag. No DB change.

---

- [ ] **M4 — AdminMiddleware: re-validate session against DB**

  Add a DB lookup to confirm the session email still belongs to an admin researcher.

  **File:** `app/Http/Middleware/AdminMiddleware.php`

  **Full replacement:**
  ```php
  <?php

  namespace App\Http\Middleware;

  use App\Models\Researcher;
  use Closure;
  use Illuminate\Http\Request;

  class AdminMiddleware
  {
      public function handle(Request $request, Closure $next)
      {
          $email = session('admin_login');

          if (!$email) {
              session(['message_login' => 'Login First']);
              return redirect()->route('login');
          }

          $admin = Researcher::where('email', $email)->where('role', 'admin')->first();

          if (!$admin) {
              $request->session()->flush();
              return redirect()->route('login')->with('error', 'Session expired. Please log in again.');
          }

          return $next($request);
      }
  }
  ```

  **Verify:** With an active admin session, delete the researcher record from the DB, then navigate to `/admin/dashboard` — should redirect to login with "Session expired." message.

---

- [ ] **M5 — ResearcherMiddleware: also accept admin session**

  An admin logged in via `admin_login` session should be allowed through the `researcher` middleware (e.g., to visit the home page).

  **File:** `app/Http/Middleware/ResearcherMiddleware.php`

  **Exact change:**
  ```php
  // BEFORE
  if (!session('user_login')) {

  // AFTER
  if (!session('user_login') && !session('admin_login')) {
  ```

  Also update the session flash message for consistency:
  ```php
  // Keep:
  session(['message_login' => 'Login First']);
  ```

  **Verify:** Log in as an admin, then navigate to `/` (the home route). Previously got a login redirect; now should see the home page.

---

- [ ] **M6 — Raise minimum password length from 5 to 8 everywhere**

  This affects 3 controllers and 3 views. Make all changes in one pass.

  **Files and exact changes:**

  **1. `app/Http/Controllers/AuthController.php`**
  - In `login()`: `strlen($pass) < 5` → `strlen($pass) < 8` and error message → `'Password must be at least 8 characters.'`
  - In `register()`: `strlen($pass) < 5` → `strlen($pass) < 8` and error message → `'Password must be at least 8 characters.'`

  **2. `app/Http/Controllers/PasswordResetController.php`**
  - In `updatePassword()`: `strlen($pass) < 5` → `strlen($pass) < 8` and error message → `'Password must be at least 8 characters.'`

  **3. `app/Http/Controllers/Admin/ResearcherController.php`**
  - In `store()` and `update()`: `strlen($password) < 5` → `strlen($password) < 8` and error message → `'Password must be at least 8 characters.'`

  **4. `resources/views/auth/register.blade.php`**
  - Placeholder: `"Password (min 5 chars)"` → `"Password (min 8 chars)"`
  - JS validation: `pass.value.trim().length<5` → `pass.value.trim().length<8`
  - JS error text: `'Minimum 5 characters.'` → `'Minimum 8 characters.'`

  **5. `resources/views/auth/password-reset-otp.blade.php`**
  - Placeholder: `"New password (min 5 chars)"` → `"New password (min 8 chars)"`
  - JS validation: `pass.value.trim().length < 5` → `pass.value.trim().length < 8`
  - JS error text: `'Minimum 5 characters.'` → `'Minimum 8 characters.'`

  **6. `resources/views/auth/login.blade.php`**
  - JS validation: `pass.value.trim().length<5` → `pass.value.trim().length<8`
  - JS error text: `'Password must be at least 5 characters.'` → `'Password must be at least 8 characters.'`

  **Verify:** Try registering with a 6-character password — server returns "Password must be at least 8 characters." Try with an 8-character password — proceeds to OTP step.

---

- [ ] **M7 — StudyPatient: validate FK existence + change inputs to dropdowns**

  Two parts: (A) controller FK existence checks, (B) replace raw number inputs with `<select>` dropdowns in both create and edit views.

  **Part A — `app/Http/Controllers/Admin/StudyPatientController.php`**

  Add `use App\Models\Patient;` and `use App\Models\Study;` at the top.

  In `create()` — pass lists to view:
  ```php
  public function create()
  {
      $patients = Patient::orderBy('name')->get(['id', 'name']);
      $studies  = Study::orderBy('title')->get(['id', 'title']);
      return view('admin.study_patients.create', compact('patients', 'studies'));
  }
  ```

  In `store()` — add existence checks after numeric validation:
  ```php
  if (!Patient::find($patient_id)) {
      return back()->withInput()->with('error', 'Selected patient does not exist.');
  }
  if (!Study::find($study_id)) {
      return back()->withInput()->with('error', 'Selected study does not exist.');
  }
  ```

  In `edit()` — pass lists to view:
  ```php
  public function edit($id)
  {
      $record   = StudyPatient::findOrFail($id);
      $patients = Patient::orderBy('name')->get(['id', 'name']);
      $studies  = Study::orderBy('title')->get(['id', 'title']);
      return view('admin.study_patients.edit', compact('record', 'patients', 'studies'));
  }
  ```

  In `update()` — same existence checks as `store()` above.

  **Part B — Views**

  **`resources/views/admin/study_patients/create.blade.php`** — replace the two `<input type="number">` with `<select>`:
  ```blade
  <div class="col-md-6">
    <label>Patient <span style="color:#f87171">*</span></label>
    <select class="form-control" name="patient_id">
      <option value="">— Select Patient —</option>
      @foreach($patients as $p)
        <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
          #{{ $p->id }} — {{ $p->name }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="col-md-6">
    <label>Study <span style="color:#f87171">*</span></label>
    <select class="form-control" name="study_id">
      <option value="">— Select Study —</option>
      @foreach($studies as $s)
        <option value="{{ $s->id }}" {{ old('study_id') == $s->id ? 'selected' : '' }}>
          #{{ $s->id }} — {{ $s->title }}
        </option>
      @endforeach
    </select>
  </div>
  ```

  **`resources/views/admin/study_patients/edit.blade.php`** — same replacement, but use `$record->patient_id` / `$record->study_id` for pre-selection:
  ```blade
  {{ old('patient_id', $record->patient_id) == $p->id ? 'selected' : '' }}
  {{ old('study_id', $record->study_id) == $s->id ? 'selected' : '' }}
  ```

  **Verify:** Navigate to `/admin/study-patients/create` — both fields should be dropdown selects populated with real patient/study names. Submit with valid selections — record created. Try submitting with a non-existent ID via direct POST — returns "Selected patient does not exist."

---

- [ ] **M10 — Add created_by_id FK to studies (NEW migration)**

  Create a NEW migration. Do NOT edit the original studies migration.

  **File to create:** `database/migrations/2025_01_01_000002_add_created_by_id_to_studies_table.php`

  **Migration content:**
  ```php
  <?php
  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void
      {
          Schema::table('studies', function (Blueprint $table) {
              $table->unsignedBigInteger('created_by_id')->nullable()->after('created_by');
              $table->foreign('created_by_id')->references('id')->on('researchers')->nullOnDelete();
          });
      }

      public function down(): void
      {
          Schema::table('studies', function (Blueprint $table) {
              $table->dropForeign(['created_by_id']);
              $table->dropColumn('created_by_id');
          });
      }
  };
  ```

  Keep the old `created_by` string column — do not remove it.

  **Model — `app/Models/Study.php`:** Add `'created_by_id'` to `$fillable`.

  **Controller — `app/Http/Controllers/Admin/StudyController.php`:**

  In `store()`, after building the Study data, also set `created_by_id` from the session email:
  ```php
  use App\Models\Researcher;

  // In store():
  $researcher = Researcher::where('email', session('admin_login'))->first();
  Study::create([
      'title'          => $title,
      'description'    => $description,
      'created_by'     => $created_by,
      'created_by_id'  => $researcher?->id,
  ]);
  ```

  Same pattern in `update()` — set `created_by_id` alongside `created_by`.

  **Dependency:** Run `php artisan migrate` AFTER all migration files are created.

  **Verify:** Create a new study as an admin. Check the `studies` table in the DB — `created_by_id` should be populated with the researcher's numeric ID.

---

## LOW PRIORITY

---

- [ ] **L1 — Remove unused User model**

  First update `config/auth.php` to remove the `User` model reference. Then delete the file.

  **File 1: `config/auth.php`**

  Change the provider model reference:
  ```php
  // BEFORE
  use App\Models\User;
  // ...
  'model' => env('AUTH_MODEL', User::class),

  // AFTER
  use App\Models\Researcher;
  // ...
  'model' => env('AUTH_MODEL', Researcher::class),
  ```

  **File 2: `app/Models/User.php`** — delete the file entirely.

  **Verify:** Run `php artisan config:clear && php artisan route:list` — no errors. No references to `App\Models\User` remain (grep the codebase to confirm).

---

- [ ] **L2 — Remove redundant uploaded_at column (NEW migration)**

  Create a NEW migration. Do NOT edit the original uploads migration.

  **File to create:** `database/migrations/2025_01_01_000003_remove_uploaded_at_from_uploads_table.php`

  **Migration content:**
  ```php
  <?php
  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void
      {
          Schema::table('uploads', function (Blueprint $table) {
              $table->dropColumn('uploaded_at');
          });
      }

      public function down(): void
      {
          Schema::table('uploads', function (Blueprint $table) {
              $table->timestamp('uploaded_at')->nullable()->after('uploaded_by');
          });
      }
  };
  ```

  **Model — `app/Models/Upload.php`:** Remove `'uploaded_at'` from `$fillable`.

  **Controller — `app/Http/Controllers/Admin/UploadController.php`:** In `import()`, remove the `'uploaded_at' => now()` line from the `Upload::create()` call — timestamps handles `created_at` automatically.

  **View — `resources/views/admin/uploads/index.blade.php`:** Change the Date column from `$u->uploaded_at` to `$u->created_at`:
  ```blade
  {{-- BEFORE --}}
  {{ $u->uploaded_at ? \Carbon\Carbon::parse($u->uploaded_at)->format('d M Y, h:i A') : '—' }}

  {{-- AFTER --}}
  {{ $u->created_at ? $u->created_at->format('d M Y, h:i A') : '—' }}
  ```
  (No need for `Carbon::parse()` since `created_at` is already a Carbon instance via Eloquent's automatic timestamp casting.)

  **Dependency:** Run `php artisan migrate` AFTER all migration files are created.

  **Verify:** After migrating, upload a CSV — the date column in the uploads list should show the correct `created_at` timestamp. `DESCRIBE uploads` should no longer show `uploaded_at`.

---

- [ ] **L3 — Remove duplicate openDelModal from admin-style partial**

  The `openDelModal()` function is defined in the partial AND overridden by every individual view. The partial's version sets `delConfirmBtn.href` (wrong), while each view's version sets `deleteForm.action` (correct). Remove the dead copy from the partial.

  **File:** `resources/views/admin/partials/admin-style.blade.php`

  Remove the entire `<script>` block from this partial — specifically, remove the `openDelModal` and `closeDelModal` function definitions and the `DOMContentLoaded` event listener that contains the overlay click-dismiss logic.

  Wait — the `DOMContentLoaded` listener also contains the auto-hide timer for flash messages, which IS needed globally. Split the removal carefully:

  - **Remove:** `function openDelModal(id, name, url) { ... }` — the whole function body.
  - **Keep:** `function closeDelModal() { ... }` — needed by the Cancel buttons.
  - **Keep:** The `DOMContentLoaded` block that attaches the overlay click-dismiss and the auto-hide timer.

  After removal, the `<script>` block in the partial should contain ONLY:
  ```js
  function closeDelModal() {
    document.getElementById('delOverlay').classList.remove('active');
  }
  document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('delOverlay');
    if (overlay) overlay.addEventListener('click', function(e) { if(e.target===this) closeDelModal(); });
    setTimeout(()=>document.querySelectorAll('.auto-hide').forEach(e=>e.style.display='none'), 3500);
  });
  ```

  Each individual view keeps its own `openDelModal` (the correct form-submit version).

  **Verify:** Load `/admin/patients` — click Delete on a row — modal opens and "Delete" button submits the form correctly. No JS errors in console.

---

- [ ] **L4 — Fix dead # links on home page**

  **File:** `resources/views/home/index.blade.php`

  Three CTAs link to `#`. Update them:

  | Button | Old href | New href |
  |---|---|---|
  | "Explore Platform" | `#` | `{{route('login')}}` |
  | "Learn More" | `#` | `#features` (smooth-scroll to features section; also add `id="features"` to the features `<section>`) |
  | "Start Now" | `#` | `{{route('register')}}` |

  For the "Learn More" → `#features` anchor, add `id="features"` to the features section tag:
  ```blade
  {{-- BEFORE --}}
  <section class="section">
    <div class="container">
      <div class="section-title">
        <span>CORE FEATURES</span>

  {{-- AFTER --}}
  <section class="section" id="features">
  ```

  Also add `scroll-behavior: smooth;` to the `html` element in the page's `<style>` block (or globally in `app.blade.php`). In `home/index.blade.php` the `*` reset already handles most, so add to the body/html directly in the `<style>`:
  ```css
  html { scroll-behavior: smooth; }
  ```

  **Verify:** Click "Explore Platform" → lands on `/login`. Click "Start Now" → lands on `/register`. Click "Learn More" → page scrolls smoothly to the features section.

---

- [ ] **L5 — Real stats on home page**

  **File 1: `app/Http/Controllers/HomeController.php`**

  Add model imports and pass real counts:
  ```php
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
  ```

  **File 2: `resources/views/home/index.blade.php`** — stats section

  Replace the four hardcoded stat boxes:
  ```blade
  {{-- BEFORE --}}
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>120+</h2><p>Patients</p></div></div>
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>25+</h2><p>Doctors</p></div></div>
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>18+</h2><p>Medical Studies</p></div></div>
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>24/7</h2><p>Medical Support</p></div></div>

  {{-- AFTER --}}
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>{{ $patientCount }}</h2><p>Patients</p></div></div>
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>{{ $researcherCount }}</h2><p>Researchers</p></div></div>
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>{{ $studyCount }}</h2><p>Medical Studies</p></div></div>
  <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>24/7</h2><p>Medical Support</p></div></div>
  ```
  (Keep the "24/7 Medical Support" box as-is — that's not a DB count.)

  **Verify:** Navigate to `/` (home page) — the patient, researcher, and study counts should match the values shown in the admin dashboard.

---

- [ ] **L6 — Replace Unsplash images with local placeholders**

  **File:** `resources/views/home/index.blade.php`

  **Hero background** — Already uses a CSS `linear-gradient` + Unsplash URL in the `.hero` style. Replace the Unsplash URL in the `background:` property with just the gradient (the `url(...)` part):
  ```css
  /* BEFORE */
  .hero{...background:linear-gradient(to right,rgba(15,23,42,.95),rgba(15,23,42,.75)),url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=2070');background-size:cover;background-position:center;...}

  /* AFTER */
  .hero{...background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 50%,#0f172a 100%);...}
  /* Remove background-size and background-position — no longer needed for pure gradient */
  ```

  **Team member images** — Three `<img>` tags loading from `images.unsplash.com`. Replace each with a `placehold.co` placeholder:
  ```blade
  {{-- Doctor 1 --}}
  <img src="https://placehold.co/400x380?text=Dr.+Ahmed" alt="Dr. Ahmed Hassan">

  {{-- Doctor 2 --}}
  <img src="https://placehold.co/400x380?text=Dr.+Sara" alt="Dr. Sara Ali">

  {{-- Doctor 3 --}}
  <img src="https://placehold.co/400x380?text=Dr.+Mohamed" alt="Dr. Mohamed Adel">
  ```

  **Verify:** Load the home page with browser DevTools Network tab open — no requests to `images.unsplash.com` should appear. Hero section still displays. Team cards show placeholder images.

---

- [ ] **L7 — Add search to patients, researchers, and studies admin tables**

  Three controllers + three views.

  **Controller changes — add `Request $request` parameter to `index()` and filter query:**

  **`app/Http/Controllers/Admin/PatientController.php` — `index()`:**
  ```php
  public function index(Request $request)
  {
      $search  = $request->input('search', '');
      $query   = Patient::query();
      if ($search !== '') {
          $query->where(function($q) use ($search) {
              $q->where('name', 'like', "%{$search}%")
                ->orWhere('disease_type', 'like', "%{$search}%");
          });
      }
      $patients = $query->orderByDesc('id')->paginate(10)->withQueryString();
      return view('admin.patients.index', compact('patients', 'search'));
  }
  ```

  **`app/Http/Controllers/Admin/ResearcherController.php` — `index()`:**
  ```php
  public function index(Request $request)
  {
      $search  = $request->input('search', '');
      $query   = Researcher::query();
      if ($search !== '') {
          $query->where(function($q) use ($search) {
              $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
          });
      }
      $researchers = $query->orderByDesc('id')->paginate(10)->withQueryString();
      return view('admin.researchers.index', compact('researchers', 'search'));
  }
  ```

  **`app/Http/Controllers/Admin/StudyController.php` — `index()`:**
  ```php
  public function index(Request $request)
  {
      $search  = $request->input('search', '');
      $query   = Study::query();
      if ($search !== '') {
          $query->where(function($q) use ($search) {
              $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
          });
      }
      $studies = $query->orderByDesc('id')->paginate(10)->withQueryString();
      return view('admin.studies.index', compact('studies', 'search'));
  }
  ```

  **View changes — add a search form above each table (after the `main-box` div opens and alerts):**

  For all three views, add this block between the page title row and the `table-box` div:
  ```blade
  <div class="table-box p-3 mb-3">
    <form method="GET" action="{{ request()->url() }}" class="row g-2 align-items-center">
      <div class="col-md-9">
        <input type="text" name="search" class="form-control" value="{{ $search }}"
               placeholder="Search...">
      </div>
      <div class="col-md-2">
        <button class="btn btn-teal w-100 py-3"><i class="fas fa-search me-1"></i>Search</button>
      </div>
      @if($search)
      <div class="col-md-1">
        <a href="{{ request()->url() }}" class="btn btn-secondary w-100 py-3"><i class="fas fa-times"></i></a>
      </div>
      @endif
    </form>
  </div>
  ```

  Adjust placeholder text per view: `"Search patients..."` / `"Search researchers..."` / `"Search studies..."`.

  **Verify:** Navigate to `/admin/patients`. Type a patient name in the search box — table filters to matching rows. Pagination links preserve the `?search=` query string. Clear search returns full list.

---

- [ ] **L8 — Fix misleading dashboard percentage bars**

  Replace percentage-of-total progress bars with absolute count bars scaled to 100% each, labelled by record count.

  **File 1: `app/Http/Controllers/Admin/DashboardController.php`**

  Remove the percentage calculation block entirely. The view already receives the raw counts (`$patientCount`, etc.) — those are all we need. Remove `$total`, `$pPatients`, `$pResearchers`, `$pStudies`, `$pStudyPatients`, `$pUploads` and their calculations. Update the `compact()` call to only pass the counts:
  ```php
  return view('admin.dashboard', compact(
      'patientCount', 'researchCount', 'studyCount', 'studyPatientCount', 'uploadCount'
  ));
  ```

  **File 2: `resources/views/admin/dashboard.blade.php`**

  Replace the `stats-box` section. Instead of percentage bars, show each entity with a full-width bar (always `width:100%`) and the actual count as the label. Update the doughnut chart too — use raw counts instead of percentages.

  Replace the `stats-box` div:
  ```blade
  <div class="stats-box">
    <h2 class="stats-title">System Records</h2>
    <div class="stat-item">
      <h6><span>Patients</span><span>{{ $patientCount }} records</span></h6>
      <div class="progress"><div class="progress-bar bg-primary" style="width:100%"></div></div>
    </div>
    <div class="stat-item">
      <h6><span>Researchers</span><span>{{ $researchCount }} records</span></h6>
      <div class="progress"><div class="progress-bar bg-success" style="width:100%"></div></div>
    </div>
    <div class="stat-item">
      <h6><span>Studies</span><span>{{ $studyCount }} records</span></h6>
      <div class="progress"><div class="progress-bar bg-warning" style="width:100%"></div></div>
    </div>
    <div class="stat-item">
      <h6><span>Study Patients</span><span>{{ $studyPatientCount }} records</span></h6>
      <div class="progress"><div class="progress-bar bg-danger" style="width:100%"></div></div>
    </div>
    <div class="stat-item mb-0">
      <h6><span>Uploads</span><span>{{ $uploadCount }} records</span></h6>
      <div class="progress"><div class="progress-bar bg-info" style="width:100%"></div></div>
    </div>
  </div>
  ```

  Update the doughnut chart data to use raw counts (not percentages):
  ```blade
  {{-- In @push('scripts') -- pieChart data line --}}
  data:[{{ $patientCount }},{{ $researchCount }},{{ $studyCount }},{{ $studyPatientCount }},{{ $uploadCount }}],
  ```

  **Verify:** Navigate to `/admin/dashboard`. The "System Records" section should show "X records" labels with full-width bars. The doughnut chart proportions should reflect actual entity ratios.

---

- [ ] **L9 — Split password-reset-otp.blade.php into two views**

  Split the dual-step view into two standalone views. The `PasswordResetController` methods already return specific `$step` values — just update the `view()` calls.

  **Step 1 — Create `resources/views/auth/password-reset-verify.blade.php`**

  Copy the OTP-entry section from `password-reset-otp.blade.php` (the `@if($step === 'otp')` branch, everything from `<div class="icon-box">` to the `resend-area` and `back-link`). This file should be a complete standalone HTML page (include `<!DOCTYPE html>`, `<head>`, CSS, the JS for OTP digits + timer, and Bootstrap script). Remove all `@if/$step` conditionals.

  **Step 2 — Create `resources/views/auth/password-reset-new.blade.php`**

  Copy the password-entry section (the `@else` branch, the `icon-box`, password form, JS for `togglePass`, `checkStrength`, and form validation). Again: complete standalone HTML page, no `@if` conditionals.

  **Step 3 — Update `app/Http/Controllers/PasswordResetController.php`**

  - `showOtp()`: change `return view('auth.password-reset-otp', ['step' => 'otp'])` to `return view('auth.password-reset-verify')`
  - `showNewPassword()`: change `return view('auth.password-reset-otp', ['step' => 'password'])` to `return view('auth.password-reset-new')`

  **Step 4 — Keep or delete `auth/password-reset-otp.blade.php`**

  Delete the original combined file after verifying the new views work.

  **Verify:** Click "Forgot Password," enter an email, submit — lands on OTP entry page (`password-reset-verify.blade.php`). Enter correct OTP — lands on new password page (`password-reset-new.blade.php`). Set new password — redirects to login with success message.

---

- [ ] **L11 — Limit CsvController query to prevent memory exhaustion**

  **File:** `app/Http/Controllers/Admin/CsvController.php` — `index()` method

  Find the line:
  ```php
  $rows = $query->get();
  ```
  Replace with:
  ```php
  $rows = $query->limit(500)->get();
  ```

  This caps the in-memory patient collection at 500 rows. The filter (search + disease) still applies; the limit is applied after all WHERE conditions.

  **Verify:** With the limit in place, load `/admin/csv` — page renders as before. If there are fewer than 500 patients in the DB, the result is identical to before.

---

## Migration Batch — Run AFTER all migration files are created

Once H3, M10, and L2 migration files all exist, run:

```bash
php artisan migrate
```

Expected output: 3 new migrations run:
- `2025_01_01_000001_add_fk_to_study_patients_table`
- `2025_01_01_000002_add_created_by_id_to_studies_table`
- `2025_01_01_000003_remove_uploaded_at_from_uploads_table`

If the DB already has rows in `study_patients` that reference non-existent patient/study IDs, the FK migration (H3) will fail. Pre-check with:
```sql
SELECT * FROM study_patients WHERE patient_id NOT IN (SELECT id FROM patients);
SELECT * FROM study_patients WHERE study_id NOT IN (SELECT id FROM studies);
```
Delete or fix any orphan rows before running the FK migration.

---

## Summary Table

| Item | Files Changed | Type |
|---|---|---|
| H1 | `AuthController.php` | Security |
| H2 | `routes/web.php` | Security |
| H3 | new migration | Security / DB |
| H4 | `UploadController.php` | Security |
| H5 | `admin/csv/index.blade.php` | Security |
| M1 | `Researcher.php` | Model |
| M2 | `OtpController.php` | Bug fix |
| M3 | `OtpController.php` | Security |
| M4 | `AdminMiddleware.php` | Security |
| M5 | `ResearcherMiddleware.php` | Bug fix |
| M6 | 3 controllers + 3 views | Validation |
| M7 | `StudyPatientController.php` + 2 views | Bug fix |
| M10 | new migration + `Study.php` + `StudyController.php` | DB / Feature |
| L1 | `config/auth.php` + delete `User.php` | Cleanup |
| L2 | new migration + `Upload.php` + `UploadController.php` + uploads view | Cleanup |
| L3 | `admin-style.blade.php` | Cleanup |
| L4 | `home/index.blade.php` | UX |
| L5 | `HomeController.php` + `home/index.blade.php` | Feature |
| L6 | `home/index.blade.php` | Privacy / Reliability |
| L7 | 3 controllers + 3 views | Feature |
| L8 | `DashboardController.php` + `dashboard.blade.php` | UX |
| L9 | 2 new views + `PasswordResetController.php` | Maintainability |
| L11 | `CsvController.php` | Performance |
