<?php

namespace App\Http\Controllers;

use App\Interfaces\AnnouncementRepositoryInterface;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function __construct(private AnnouncementRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('announce.index', compact('items'));
    }

    public function store(Request $request)
    {
        $this->repo->create(array_merge(
            $request->only(['class_section_id', 'title', 'body']),
            ['user_id' => $request->user()?->id]
        ));

        return back()->with('status', 'Announcement posted.');
    }
}
