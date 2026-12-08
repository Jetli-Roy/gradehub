<?php

namespace App\Http\Controllers;

use App\Interfaces\GradeFormulaRepositoryInterface;
use Illuminate\Http\Request;

class GradeFormulaController extends Controller
{
    public function __construct(private GradeFormulaRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('formula.index', compact('items'));
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['quizzes', 'activities', 'exam', 'project'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }
}
