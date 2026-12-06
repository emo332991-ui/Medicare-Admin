<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Researcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResearcherController extends Controller
{
    /* ── Helper: handle avatar upload ──────────────────────────────── */
    private function handleAvatar(Request $request, ?string $existing = null): ?string
    {
        if (! $request->hasFile('profile_picture') || ! $request->file('profile_picture')->isValid()) {
            return $existing; // keep old value
        }

        $file    = $request->file('profile_picture');
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (! in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
            return $existing; // silently keep old on invalid ext
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            return $existing; // silently keep old if > 2 MB
        }

        // Delete old file
        if ($existing && file_exists(public_path('images/researchers/' . $existing))) {
            @unlink(public_path('images/researchers/' . $existing));
        }

        $filename = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/researchers'), $filename);

        return $filename;
    }

    /* ── index ─────────────────────────────────────────────────────── */
    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $query   = Researcher::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $researchers = $query->orderByDesc('id')->paginate(10)->withQueryString();
        return view('admin.researchers.index', compact('researchers', 'search'));
    }

    /* ── create ────────────────────────────────────────────────────── */
    public function create()
    {
        return view('admin.researchers.create');
    }

    /* ── store ─────────────────────────────────────────────────────── */
    public function store(Request $request)
    {
        $name     = trim($request->input('name', ''));
        $email    = trim($request->input('email', ''));
        $password = trim($request->input('password', ''));
        $role     = trim($request->input('role', ''));

        if ($name === '' || $email === '' || $role === '') {
            return back()->withInput()->with('error', 'Please fill in all required fields.');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Please enter a valid email address.');
        }
        if ($password === '') {
            return back()->withInput()->with('error', 'Password is required.');
        }
        if (strlen($password) < 6) {
            return back()->withInput()->with('error', 'Password must be at least 6 characters.');
        }
        if (Researcher::where('email', $email)->exists()) {
            return back()->withInput()->with('error', 'This email is already registered.');
        }

        $avatar = $this->handleAvatar($request);

        Researcher::create([
            'name'            => $name,
            'email'           => $email,
            'password'        => Hash::make($password),
            'role'            => $role,
            'profile_picture' => $avatar,
        ]);

        return redirect()->route('admin.researchers.index')->with('message', 'Researcher created successfully.');
    }

    /* ── show ──────────────────────────────────────────────────────── */
    public function show($id)
    {
        $researcher = Researcher::findOrFail($id);
        return view('admin.researchers.show', compact('researcher'));
    }

    /* ── edit ──────────────────────────────────────────────────────── */
    public function edit($id)
    {
        $researcher = Researcher::findOrFail($id);
        return view('admin.researchers.edit', compact('researcher'));
    }

    /* ── update ────────────────────────────────────────────────────── */
    public function update(Request $request, $id)
    {
        $researcher = Researcher::findOrFail($id);

        // Fallback to existing DB values for empty fields (partial update)
        $name     = trim($request->input('name', ''))  ?: $researcher->name;
        $email    = trim($request->input('email', '')) ?: $researcher->email;
        $password = trim($request->input('password', ''));
        $role     = trim($request->input('role', ''))  ?: $researcher->role;

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Please enter a valid email address.');
        }
        if ($password !== '' && strlen($password) < 6) {
            return back()->withInput()->with('error', 'Password must be at least 6 characters.');
        }

        $avatar = $this->handleAvatar($request, $researcher->profile_picture);

        $data = [
            'name'            => $name,
            'email'           => $email,
            'role'            => $role,
            'profile_picture' => $avatar,
        ];
        if ($password !== '') {
            $data['password'] = Hash::make($password);
        }

        $researcher->update($data);

        return redirect()->route('admin.researchers.index')->with('message', 'Researcher updated successfully.');
    }

    /* ── destroy ───────────────────────────────────────────────────── */
    public function destroy($id)
    {
        $researcher = Researcher::findOrFail($id);
        if ($researcher->profile_picture && file_exists(public_path('images/researchers/' . $researcher->profile_picture))) {
            @unlink(public_path('images/researchers/' . $researcher->profile_picture));
        }
        $researcher->delete();
        return redirect()->route('admin.researchers.index')->with('message', 'Researcher deleted successfully.');
    }
}
