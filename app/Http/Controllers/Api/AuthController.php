<?php

namespace App\Http\Controllers\Api;

use App\Models\Researcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends ApiController
{
    /**
     * POST /api/auth/login
     * Body: email, password
     * Returns: token + researcher data
     */
    public function login(Request $request)
    {
        $email    = trim($request->input('email', ''));
        $password = trim($request->input('password', ''));

        if ($email === '' || $password === '') {
            return $this->error('Email and password are required.', 422);
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->error('Invalid email format.', 422);
        }

        $researcher = Researcher::where('email', $email)->first();

        if (! $researcher || ! Hash::check($password, $researcher->password)) {
            return $this->error('Invalid credentials.', 401);
        }

        // Revoke all previous tokens for this researcher
        $researcher->tokens()->delete();

        $abilities = $researcher->role === 'admin' ? ['admin'] : ['researcher'];
        $token     = $researcher->createToken('api-token', $abilities)->plainTextToken;

        return $this->success([
            'token'      => $token,
            'token_type' => 'Bearer',
            'researcher' => $this->formatResearcher($researcher),
        ], 'Login successful.');
    }

    /**
     * POST /api/auth/logout
     * Header: Authorization: Bearer {token}
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'Logged out successfully.');
    }

    /**
     * GET /api/auth/me
     * Header: Authorization: Bearer {token}
     */
    public function me(Request $request)
    {
        return $this->success([
            'researcher' => $this->formatResearcher($request->user()),
        ]);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    private function formatResearcher(Researcher $researcher): array
    {
        return [
            'id'         => $researcher->id,
            'name'       => $researcher->name,
            'email'      => $researcher->email,
            'role'       => $researcher->role,
            'created_at' => $researcher->created_at?->toISOString(),
        ];
    }
}
