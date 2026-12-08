<?php

namespace App\Http\Controllers;

use App\Interfaces\SubjectRepositoryInterface;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function __construct(private SubjectRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('subjects.index', compact('items'));
    }

    public function store(Request $request)
    {
        $this->repo->create($request->only(['code', 'title', 'units', 'program_id'])); // TODO: validate

        return back()->with('status', 'Saved.');
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['code', 'title', 'units', 'program_id'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }

    public function destroy(int $id)
    {
        $this->repo->delete($id);

        return back()->with('status', 'Deleted.');
    }
}
