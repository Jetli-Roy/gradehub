<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\GradeRepositoryInterface;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function __construct(private GradeRepositoryInterface $grades)
    {
    }

    // GET /api/my-grades - grades of the logged-in student
    public function index(Request $request)
    {
        return response()->json($this->grades->forUser($request->user()->id));
    }
}
