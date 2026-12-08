<?php

namespace App\Http\Controllers;

use App\Interfaces\ClassSectionRepositoryInterface;
use Illuminate\Http\Request;

class ClassSectionController extends Controller
{
    public function __construct(private ClassSectionRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('classes.index', compact('items'));
    }

    public function store(Request $request)
    {
        $this->repo->create($request->only(['code', 'subject_id', 'term_id', 'section', 'educator_id', 'schedule'])); // TODO: validate

        return back()->with('status', 'Saved.');
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['code', 'subject_id', 'term_id', 'section', 'educator_id', 'schedule'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }

    public function destroy(int $id)
    {
        $this->repo->delete($id);

        return back()->with('status', 'Deleted.');
    }
}
