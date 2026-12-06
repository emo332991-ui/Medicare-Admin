<?php

namespace App\Http\Controllers\Api;

use App\Models\Study;
use Illuminate\Http\Request;

class StudyController extends ApiController
{
    /**
     * GET /api/studies
     * Query params: search, per_page
     */
    public function index(Request $request)
    {
        $search  = trim($request->input('search', ''));
        $perPage = max(1, min((int) $request->input('per_page', 15), 100));

        $query = Study::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $studies = $query->orderByDesc('id')->paginate($perPage);

        return $this->success([
            'studies'    => $studies->items(),
            'pagination' => [
                'total'        => $studies->total(),
                'per_page'     => $studies->perPage(),
                'current_page' => $studies->currentPage(),
                'last_page'    => $studies->lastPage(),
            ],
        ]);
    }

    /**
     * POST /api/studies
     * Body: title*, description*, created_by*
     * Admin only
     */
    public function store(Request $request)
    {
        $errors = [];

        $title       = trim($request->input('title', ''));
        $description = trim($request->input('description', ''));
        $created_by  = trim($request->input('created_by', ''));

        if ($title === '')       $errors['title']       = 'Title is required.';
        if ($description === '') $errors['description'] = 'Description is required.';
        if ($created_by === '')  $errors['created_by']  = 'Created by is required.';

        if ($title !== '' && strlen($title) < 3) {
            $errors['title'] = 'Title must be at least 3 characters.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        $study = Study::create([
            'title'         => $title,
            'description'   => $description,
            'created_by'    => $created_by,
            'created_by_id' => $request->user()?->id,
        ]);

        return $this->success(['study' => $study], 'Study created successfully.', 201);
    }

    /**
     * GET /api/studies/{id}
     */
    public function show($id)
    {
        $study = Study::find($id);

        if (! $study) {
            return $this->notFound('Study not found.');
        }

        return $this->success(['study' => $study]);
    }

    /**
     * PUT /api/studies/{id}
     * Body: title*, description*, created_by*
     * Admin only
     */
    public function update(Request $request, $id)
    {
        $study = Study::find($id);

        if (! $study) {
            return $this->notFound('Study not found.');
        }

        $errors = [];

        $title       = trim($request->input('title', ''));
        $description = trim($request->input('description', ''));
        $created_by  = trim($request->input('created_by', ''));

        if ($title === '')       $errors['title']       = 'Title is required.';
        if ($description === '') $errors['description'] = 'Description is required.';
        if ($created_by === '')  $errors['created_by']  = 'Created by is required.';

        if ($title !== '' && strlen($title) < 3) {
            $errors['title'] = 'Title must be at least 3 characters.';
        }

        if (! empty($errors)) {
            return $this->error('Validation failed.', 422, $errors);
        }

        $study->update([
            'title'         => $title,
            'description'   => $description,
            'created_by'    => $created_by,
            'created_by_id' => $request->user()?->id,
        ]);

        return $this->success(['study' => $study->fresh()], 'Study updated successfully.');
    }

    /**
     * DELETE /api/studies/{id}
     * Admin only
     */
    public function destroy($id)
    {
        $study = Study::find($id);

        if (! $study) {
            return $this->notFound('Study not found.');
        }

        $study->delete();

        return $this->success(null, 'Study deleted successfully.');
    }
}
