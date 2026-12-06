<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PatientRecordController;
use App\Http\Controllers\Api\ResearcherController;
use App\Http\Controllers\Api\StudyController;
use App\Http\Controllers\Api\StudyPatientController;

/*
|--------------------------------------------------------------------------
| MediCare API Routes
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api (set by bootstrap/app.php withRouting).
|
| Authentication: Laravel Sanctum token-based.
|   - POST /api/auth/login  → returns Bearer token
|   - All protected routes require: Authorization: Bearer {token}
|
| Abilities / Roles:
|   - 'researcher' ability → any logged-in researcher or admin
|   - 'admin' ability     → admin only (enforced by api.admin middleware)
|
*/

/* ══════════════════════════════════════
   PUBLIC — no token required
══════════════════════════════════════ */
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

/* ══════════════════════════════════════
   PROTECTED — any authenticated user
   (admin OR researcher)
══════════════════════════════════════ */
Route::middleware('auth:sanctum')->group(function () {

    // ── Auth ────────────────────────────────────────────────────────────────
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me',      [AuthController::class, 'me']);

    // ── Patients — read + create open to all; update/delete admin only ──────
    Route::get('/patients',       [PatientController::class, 'index']);
    Route::get('/patients/{id}',  [PatientController::class, 'show']);
    Route::post('/patients',      [PatientController::class, 'store'])->middleware('api.admin');
    Route::put('/patients/{id}',  [PatientController::class, 'update'])->middleware('api.admin');
    Route::delete('/patients/{id}', [PatientController::class, 'destroy'])->middleware('api.admin');

    // ── Patient Notes ────────────────────────────────────────────────────────
    Route::get('/patients/{id}/notes',            [PatientRecordController::class, 'indexNotes']);
    Route::post('/patients/{id}/notes',           [PatientRecordController::class, 'storeNote']);
    Route::delete('/patients/{id}/notes/{nid}',   [PatientRecordController::class, 'destroyNote']);

    // ── Patient Visits ───────────────────────────────────────────────────────
    Route::get('/patients/{id}/visits',           [PatientRecordController::class, 'indexVisits']);
    Route::post('/patients/{id}/visits',          [PatientRecordController::class, 'storeVisit']);
    Route::delete('/patients/{id}/visits/{vid}',  [PatientRecordController::class, 'destroyVisit']);

    // ── Patient Scans ────────────────────────────────────────────────────────
    Route::get('/patients/{id}/scans',            [PatientRecordController::class, 'indexScans']);
    Route::post('/patients/{id}/scans',           [PatientRecordController::class, 'storeScan']);
    Route::delete('/patients/{id}/scans/{sid}',   [PatientRecordController::class, 'destroyScan']);

    // ── Studies — read open to all; write admin only ─────────────────────────
    Route::get('/studies',        [StudyController::class, 'index']);
    Route::get('/studies/{id}',   [StudyController::class, 'show']);
    Route::post('/studies',       [StudyController::class, 'store'])->middleware('api.admin');
    Route::put('/studies/{id}',   [StudyController::class, 'update'])->middleware('api.admin');
    Route::delete('/studies/{id}',[StudyController::class, 'destroy'])->middleware('api.admin');

    // ── Study-Patients — read open to all; write admin only ──────────────────
    Route::get('/study-patients',        [StudyPatientController::class, 'index']);
    Route::get('/study-patients/{id}',   [StudyPatientController::class, 'show']);
    Route::post('/study-patients',       [StudyPatientController::class, 'store'])->middleware('api.admin');
    Route::put('/study-patients/{id}',   [StudyPatientController::class, 'update'])->middleware('api.admin');
    Route::delete('/study-patients/{id}',[StudyPatientController::class, 'destroy'])->middleware('api.admin');

    // ── Researchers — admin only ─────────────────────────────────────────────
    Route::middleware('api.admin')->group(function () {
        Route::get('/researchers',          [ResearcherController::class, 'index']);
        Route::post('/researchers',         [ResearcherController::class, 'store']);
        Route::get('/researchers/{id}',     [ResearcherController::class, 'show']);
        Route::put('/researchers/{id}',     [ResearcherController::class, 'update']);
        Route::delete('/researchers/{id}',  [ResearcherController::class, 'destroy']);
    });
});
