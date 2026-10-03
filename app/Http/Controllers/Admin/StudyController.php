<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Researcher;
use App\Models\Study;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $query   = Study::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        $studies = $query->orderByDesc('id')->paginate(10)->withQueryString();
        return view('admin.studies.index', compact('studies', 'search'));
    }

    public function create()
    {
        return view('admin.studies.create');
    }

    public function store(Request $request)
    {
        $title       = trim($request->input('title', ''));
        $description = trim($request->input('description', ''));
        $created_by  = trim($request->input('created_by', ''));

        if ($title===''||$description===''||$created_by==='') {
            return back()->withInput()->with('error', 'Please fill all fields.');
        }
        if (strlen($title) < 3) {
            return back()->withInput()->with('error', 'Title must be at least 3 characters.');
        }

        $researcher = Researcher::where('email', session('admin_login'))->first();

        Study::create([
            'title'         => $title,
            'description'   => $description,
            'created_by'    => $created_by,
            'created_by_id' => $researcher ? $researcher->id : null,
        ]);

        return redirect()->route('admin.studies.index')->with('message', 'Study created successfully.');
    }

    public function show($id)
    {
        $study = Study::findOrFail($id);
        return view('admin.studies.show', compact('study'));
    }

    public function edit($id)
    {
        $study = Study::findOrFail($id);
        return view('admin.studies.edit', compact('study'));
    }

    public function update(Request $request, $id)
    {
        $study       = Study::findOrFail($id);
        $title       = trim($request->input('title', ''));
        $description = trim($request->input('description', ''));
        $created_by  = trim($request->input('created_by', ''));

        if ($title===''||$description===''||$created_by==='') {
            return back()->withInput()->with('error', 'Please fill all fields.');
        }
        if (strlen($title) < 3) {
            return back()->withInput()->with('error', 'Title must be at least 3 characters.');
        }

        $researcher = Researcher::where('email', session('admin_login'))->first();

        $study->update([
            'title'         => $title,
            'description'   => $description,
            'created_by'    => $created_by,
            'created_by_id' => $researcher ? $researcher->id : null,
        ]);

        return redirect()->route('admin.studies.index')->with('message', 'Study updated successfully.');
    }

    public function destroy($id)
    {
        Study::findOrFail($id)->delete();
        return redirect()->route('admin.studies.index')->with('message', 'Study deleted successfully.');
    }
}
