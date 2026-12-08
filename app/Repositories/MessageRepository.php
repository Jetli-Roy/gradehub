<?php

namespace App\Repositories;

use App\Interfaces\MessageRepositoryInterface;
use App\Models\Message;

class MessageRepository extends BaseRepository implements MessageRepositoryInterface
{
    public function __construct(Message $model)
    {
        parent::__construct($model);
    }

    public function conversation(int $userA, int $userB)
    {
        return $this->model
            ->where(fn ($q) => $q->where('sender_id', $userA)->where('receiver_id', $userB))
            ->orWhere(fn ($q) => $q->where('sender_id', $userB)->where('receiver_id', $userA))
            ->orderBy('created_at')
            ->get();
    }
}
