<?php

namespace App\Http\Controllers;

use App\Interfaces\EnrollmentRepositoryInterface;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(private EnrollmentRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('distribute.index', compact('items'));
    }

    public function store(Request $request)
    {
        foreach ((array) $request->input('students', []) as $studentId) {
            $this->repo->create(['student_id' => $studentId, 'class_section_id' => $request->input('class_section_id')]);
        }

        return back()->with('status', 'Students assigned.');
    }
}
