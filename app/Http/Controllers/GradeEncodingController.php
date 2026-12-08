<?php

namespace App\Http\Controllers;

use App\Interfaces\GradeRepositoryInterface;
use Illuminate\Http\Request;

class GradeEncodingController extends Controller
{
    public function __construct(private GradeRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('encode.index', compact('items'));
    }

    public function update(Request $request, int $id)
    {
        $this->repo->update($id, $request->only(['quiz', 'activity', 'exam', 'project', 'final'])); // TODO: validate

        return back()->with('status', 'Updated.');
    }
}
