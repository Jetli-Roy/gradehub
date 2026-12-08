<?php

namespace App\Http\Controllers;

use App\Interfaces\TermRepositoryInterface;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function __construct(private TermRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('terms.index', compact('items'));
    }

    public function store(Request $request)
    {
        $this->repo->create($request->only(['name', 'start_date', 'end_date', 'grading_open'])); // TODO: validate

        return back()->with('status', 'Saved.');
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['name', 'start_date', 'end_date', 'grading_open'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }

    public function destroy(int $id)
    {
        $this->repo->delete($id);

        return back()->with('status', 'Deleted.');
    }
}
