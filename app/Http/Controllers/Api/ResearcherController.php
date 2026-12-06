<?php

namespace App\Http\Controllers\Api;

use App\Models\Researcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResearcherController extends ApiController
{
    /**
     * GET /api/researchers
     * Query params: search, per_page
     * Admin only
     */
    public function index(Request $request)
    {
        $search  = trim($request->input('search', ''));
        $perPage = max(1, min((int) $request->input('per_page', 15), 100));

        $query = Researcher::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $researchers = $query->select(['id', 'name', 'email', 'role', 'created_at'])
                             ->orderByDesc('id')
                             ->paginate($perPage);

        return $this->success([
            'researchers' => $researchers->items(),
            'pagination'  => [
                'total'        => $researchers->total(),
                'per_page'     => $researchers->perPage(),
                'current_page' => $researchers->currentPage(),
                'last_page'    => $researchers->lastPage(),
            ],
        ]);
    }

    /**
     * POST /api/researchers
     * Body: name*, email*, password*, role* (admin|researcher)
     * Admin only
     */
    public function store(Request $request)
    {
        $errors = [];

        $name     = trim($request->input('name', ''));
        $email    = trim($request->input('email', ''));
        $password = trim($request->input('password', ''));
        $role     = trim($request->input('role', ''));

        if ($name === '')     $errors['name']     = 'Name is required.';
        if ($email === '')    $errors['email']    = 'Email is required.';
        if ($password === '') $errors['password'] = 'Password is required.';
        if ($role === '')     $errors['role']     = 'Role is required.';

        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }
        if ($password !== '' && strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }
        if ($role !== '' && ! in_array($role, ['admin', 'researcher'], true)) {
            $errors['role'] = 'Role must be admin or researcher.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        if (Researcher::where('email', $email)->exists()) {
            return $this->error('Validation failed.', 422, ['email' => 'This email is already registered.']);
        }

        $researcher = Researcher::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'role'     => $role,
        ]);

        return $this->success([
            'researcher' => $researcher->only(['id', 'name', 'email', 'role', 'created_at']),
        ], 'Researcher created successfully.', 201);
    }

    /**
     * GET /api/researchers/{id}
     * Admin only
     */
    public function show($id)
    {
        $researcher = Researcher::select(['id', 'name', 'email', 'role', 'created_at'])->find($id);

        if (! $researcher) {
            return $this->notFound('Researcher not found.');
        }

        return $this->success(['researcher' => $researcher]);
    }

    /**
     * PUT /api/researchers/{id}
     * Body: name*, email*, role*, password (optional)
     * Admin only
     */
    public function update(Request $request, $id)
    {
        $researcher = Researcher::find($id);

        if (! $researcher) {
            return $this->notFound('Researcher not found.');
        }

        $errors = [];

        $name     = trim($request->input('name', ''));
        $email    = trim($request->input('email', ''));
        $password = trim($request->input('password', ''));
        $role     = trim($request->input('role', ''));

        if ($name === '')  $errors['name']  = 'Name is required.';
        if ($email === '') $errors['email'] = 'Email is required.';
        if ($role === '')  $errors['role']  = 'Role is required.';

        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }
        if ($password !== '' && strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }
        if ($role !== '' && ! in_array($role, ['admin', 'researcher'], true)) {
            $errors['role'] = 'Role must be admin or researcher.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        $data = ['name' => $name, 'email' => $email, 'role' => $role];
        if ($password !== '') {
            $data['password'] = Hash::make($password);
        }

        $researcher->update($data);

        return $this->success([
            'researcher' => $researcher->fresh(['id', 'name', 'email', 'role', 'created_at']),
        ], 'Researcher updated successfully.');
    }

    /**
     * DELETE /api/researchers/{id}
     * Admin only
     */
    public function destroy(Request $request, $id)
    {
        $researcher = Researcher::find($id);

        if (! $researcher) {
            return $this->notFound('Researcher not found.');
        }

        // Prevent self-deletion
        if ($request->user()?->id === $researcher->id) {
            return $this->error('You cannot delete your own account.', 403);
        }

        $researcher->tokens()->delete();
        $researcher->delete();

        return $this->success(null, 'Researcher deleted successfully.');
    }
}
