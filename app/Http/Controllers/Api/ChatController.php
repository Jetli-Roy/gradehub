<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\MessageRepositoryInterface;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private MessageRepositoryInterface $messages)
    {
    }

    // GET /api/messages/{user} - conversation between the logged-in user and {user}
    public function index(Request $request, int $user)
    {
        return response()->json($this->messages->conversation($request->user()->id, $user));
    }

    // POST /api/messages
    public function store(Request $request)
    {
        $data = $request->validate(['receiver_id' => 'required|exists:users,id', 'body' => 'required|string']);

        return response()->json($this->messages->create($data + ['sender_id' => $request->user()->id]), 201);
    }
}
