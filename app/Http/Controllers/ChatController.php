<?php

namespace App\Http\Controllers;

use App\Interfaces\MessageRepositoryInterface;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private MessageRepositoryInterface $repo)
    {
    }

    public function index()
    {
        $items = $this->repo->all(); // TODO: replace placeholder rows in the view with $items

        return view('chat.index', compact('items'));
    }
}
