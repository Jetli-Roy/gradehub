<?php

namespace App\Http\Controllers;

use App\Interfaces\StudentRepositoryInterface;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private StudentRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('students.index', compact('items'));
    }

    public function store(Request $request)
    {
        $this->repo->create($request->only(['student_no', 'user_id', 'program_id', 'year_level', 'status'])); // TODO: validate

        return back()->with('status', 'Saved.');
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['student_no', 'user_id', 'program_id', 'year_level', 'status'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }

    public function destroy(int $id)
    {
        $this->repo->delete($id);

        return back()->with('status', 'Deleted.');
    }
}
