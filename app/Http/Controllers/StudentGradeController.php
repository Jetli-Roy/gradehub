<?php

namespace App\Http\Controllers;

use App\Interfaces\GradeRepositoryInterface;
use Illuminate\Http\Request;

class StudentGradeController extends Controller
{
    public function __construct(private GradeRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('grades.index', compact('items'));
    }
}
