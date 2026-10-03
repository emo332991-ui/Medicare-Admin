<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\RegisterOtpController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\ResearcherController;
use App\Http\Controllers\Admin\StudyController;
use App\Http\Controllers\Admin\StudyPatientController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\CsvController;
use App\Http\Controllers\Admin\PatientRecordController;

/* ══════════════════════════════════════
   AUTH
══════════════════════════════════════ */
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

/* ══════════════════════════════════════
   OTP (Login)
══════════════════════════════════════ */
Route::get('/otp/verify',  [OtpController::class, 'show'])->name('otp.verify');
Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify.post')->middleware('throttle:10,1');
Route::post('/otp/resend', [OtpController::class, 'resend'])->name('otp.resend')->middleware('throttle:3,10');

/* ══════════════════════════════════════
   REGISTER OTP (Email verification)
══════════════════════════════════════ */
Route::get('/register/verify',  [RegisterOtpController::class, 'show'])->name('register.otp');
Route::post('/register/verify', [RegisterOtpController::class, 'verify'])->name('register.otp.verify')->middleware('throttle:10,1');
Route::post('/register/resend', [RegisterOtpController::class, 'resend'])->name('register.otp.resend')->middleware('throttle:3,10');

/* ══════════════════════════════════════
   FORGOT PASSWORD (OTP-based)
══════════════════════════════════════ */
Route::get('/forgot-password',               [PasswordResetController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password',              [PasswordResetController::class, 'sendOtp'])->name('password.email')->middleware('throttle:5,1');
Route::get('/forgot-password/verify',        [PasswordResetController::class, 'showOtp'])->name('password.otp');
Route::post('/forgot-password/verify',       [PasswordResetController::class, 'verifyOtp'])->name('password.otp.verify')->middleware('throttle:10,1');
Route::post('/forgot-password/resend',       [PasswordResetController::class, 'resendOtp'])->name('password.otp.resend')->middleware('throttle:3,10');
Route::get('/forgot-password/new-password',  [PasswordResetController::class, 'showNewPassword'])->name('password.new');
Route::post('/forgot-password/new-password', [PasswordResetController::class, 'updatePassword'])->name('password.update');

/* ══════════════════════════════════════
   RESEARCHER (public authenticated)
══════════════════════════════════════ */
Route::middleware('researcher')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Patient record routes for researchers
    Route::get('/patients/{id}',                       [PatientController::class, 'show'])->name('researcher.patients.show');
    Route::post('/patients/{id}/notes',                [PatientRecordController::class, 'storeNote'])->name('researcher.patients.notes.store');
    Route::delete('/patients/{id}/notes/{nid}',        [PatientRecordController::class, 'destroyNote'])->name('researcher.patients.notes.destroy');
    Route::post('/patients/{id}/visits',               [PatientRecordController::class, 'storeVisit'])->name('researcher.patients.visits.store');
    Route::delete('/patients/{id}/visits/{vid}',       [PatientRecordController::class, 'destroyVisit'])->name('researcher.patients.visits.destroy');
    Route::post('/patients/{id}/scans',                [PatientRecordController::class, 'storeScan'])->name('researcher.patients.scans.store');
    Route::delete('/patients/{id}/scans/{sid}',        [PatientRecordController::class, 'destroyScan'])->name('researcher.patients.scans.destroy');
});

/* ══════════════════════════════════════
   ADMIN
══════════════════════════════════════ */
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/',          fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Patients
    Route::get('/patients',              [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create',       [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients',             [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{id}',         [PatientController::class, 'show'])->name('patients.show');
    Route::get('/patients/{id}/edit',    [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{id}',         [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{id}',      [PatientController::class, 'destroy'])->name('patients.destroy');

    // Researchers
    Route::get('/researchers',            [ResearcherController::class, 'index'])->name('researchers.index');
    Route::get('/researchers/create',     [ResearcherController::class, 'create'])->name('researchers.create');
    Route::post('/researchers',           [ResearcherController::class, 'store'])->name('researchers.store');
    Route::get('/researchers/{id}',       [ResearcherController::class, 'show'])->name('researchers.show');
    Route::get('/researchers/{id}/edit',  [ResearcherController::class, 'edit'])->name('researchers.edit');
    Route::put('/researchers/{id}',       [ResearcherController::class, 'update'])->name('researchers.update');
    Route::delete('/researchers/{id}',    [ResearcherController::class, 'destroy'])->name('researchers.destroy');

    // Studies
    Route::get('/studies',            [StudyController::class, 'index'])->name('studies.index');
    Route::get('/studies/create',     [StudyController::class, 'create'])->name('studies.create');
    Route::post('/studies',           [StudyController::class, 'store'])->name('studies.store');
    Route::get('/studies/{id}',       [StudyController::class, 'show'])->name('studies.show');
    Route::get('/studies/{id}/edit',  [StudyController::class, 'edit'])->name('studies.edit');
    Route::put('/studies/{id}',       [StudyController::class, 'update'])->name('studies.update');
    Route::delete('/studies/{id}',    [StudyController::class, 'destroy'])->name('studies.destroy');

    // Study Patients
    Route::get('/study-patients',            [StudyPatientController::class, 'index'])->name('study-patients.index');
    Route::get('/study-patients/create',     [StudyPatientController::class, 'create'])->name('study-patients.create');
    Route::post('/study-patients',           [StudyPatientController::class, 'store'])->name('study-patients.store');
    Route::get('/study-patients/{id}',       [StudyPatientController::class, 'show'])->name('study-patients.show');
    Route::get('/study-patients/{id}/edit',  [StudyPatientController::class, 'edit'])->name('study-patients.edit');
    Route::put('/study-patients/{id}',       [StudyPatientController::class, 'update'])->name('study-patients.update');
    Route::delete('/study-patients/{id}',    [StudyPatientController::class, 'destroy'])->name('study-patients.destroy');

    // Uploads
    Route::get('/uploads',           [UploadController::class, 'index'])->name('uploads.index');
    Route::get('/uploads/template',  [UploadController::class, 'downloadTemplate'])->name('uploads.template');
    Route::post('/uploads',          [UploadController::class, 'import'])->name('uploads.import');
    Route::delete('/uploads/{id}',   [UploadController::class, 'destroy'])->name('uploads.destroy');

    // CSV / AI Dashboard
    Route::get('/csv',                                    [CsvController::class, 'index'])->name('csv.index');
    Route::post('/csv/notify/{id}',                       [CsvController::class, 'sendNotification'])->name('csv.notify');

    // Patient Records (notes, visits, scans)
    Route::post('/patients/{id}/notes',          [PatientRecordController::class, 'storeNote'])->name('patients.notes.store');
    Route::delete('/patients/{id}/notes/{nid}',  [PatientRecordController::class, 'destroyNote'])->name('patients.notes.destroy');
    Route::post('/patients/{id}/visits',         [PatientRecordController::class, 'storeVisit'])->name('patients.visits.store');
    Route::delete('/patients/{id}/visits/{vid}', [PatientRecordController::class, 'destroyVisit'])->name('patients.visits.destroy');
    Route::post('/patients/{id}/scans',          [PatientRecordController::class, 'storeScan'])->name('patients.scans.store');
    Route::delete('/patients/{id}/scans/{sid}',  [PatientRecordController::class, 'destroyScan'])->name('patients.scans.destroy');
});
