<?php

namespace App\Http\Controllers;

use App\Interfaces\ClassSectionRepositoryInterface;
use Illuminate\Http\Request;

class ClassWorkspaceController extends Controller
{
    public function __construct(private ClassSectionRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('classmgmt.index', compact('items'));
    }
}
