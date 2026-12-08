<?php

namespace App\Http\Controllers;

use App\Interfaces\ProgramRepositoryInterface;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function __construct(private ProgramRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('programs.index', compact('items'));
    }

    public function store(Request $request)
    {
        $this->repo->create($request->only(['code', 'name', 'department'])); // TODO: validate

        return back()->with('status', 'Saved.');
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['code', 'name', 'department'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }

    public function destroy(int $id)
    {
        $this->repo->delete($id);

        return back()->with('status', 'Deleted.');
    }
}
