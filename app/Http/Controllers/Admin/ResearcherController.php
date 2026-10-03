<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Researcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResearcherController extends Controller
{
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

    public function create()
    {
        return view('admin.researchers.create');
    }

    public function store(Request $request)
    {
        $name     = trim($request->input('name', ''));
        $email    = trim($request->input('email', ''));
        $password = trim($request->input('password', ''));
        $role     = trim($request->input('role', ''));

        if ($name===''||$email===''||$role==='') {
            return back()->withInput()->with('error', 'Please fill all required fields.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Enter a valid email address.');
        }
        if ($password==='') {
            return back()->withInput()->with('error', 'Password is required.');
        }
        if (strlen($password) < 8) {
            return back()->withInput()->with('error', 'Password must be at least 8 characters.');
        }
        if (Researcher::where('email', $email)->exists()) {
            return back()->withInput()->with('error', 'This email is already registered.');
        }

        Researcher::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'role'     => $role,
        ]);

        return redirect()->route('admin.researchers.index')->with('message', 'Researcher created successfully.');
    }

    public function show($id)
    {
        $researcher = Researcher::findOrFail($id);
        return view('admin.researchers.show', compact('researcher'));
    }

    public function edit($id)
    {
        $researcher = Researcher::findOrFail($id);
        return view('admin.researchers.edit', compact('researcher'));
    }

    public function update(Request $request, $id)
    {
        $researcher = Researcher::findOrFail($id);
        $name       = trim($request->input('name', ''));
        $email      = trim($request->input('email', ''));
        $password   = trim($request->input('password', ''));
        $role       = trim($request->input('role', ''));

        if ($name===''||$email===''||$role==='') {
            return back()->withInput()->with('error', 'Please fill all required fields.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Enter a valid email address.');
        }
        if ($password !== '' && strlen($password) < 8) {
            return back()->withInput()->with('error', 'Password must be at least 8 characters.');
        }

        $data = ['name' => $name, 'email' => $email, 'role' => $role];
        if ($password !== '') {
            $data['password'] = Hash::make($password);
        }

        $researcher->update($data);

        return redirect()->route('admin.researchers.index')->with('message', 'Researcher updated successfully.');
    }

    public function destroy($id)
    {
        Researcher::findOrFail($id)->delete();
        return redirect()->route('admin.researchers.index')->with('message', 'Researcher deleted successfully.');
    }
}
