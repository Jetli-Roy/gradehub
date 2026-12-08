<?php

namespace App\Interfaces;

interface MessageRepositoryInterface extends RepositoryInterface
{
    // Add Message-specific method signatures here.
    public function conversation(int $userA, int $userB);
}
