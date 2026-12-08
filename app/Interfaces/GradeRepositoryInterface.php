<?php

namespace App\Interfaces;

interface GradeRepositoryInterface extends RepositoryInterface
{
    // Add Grade-specific method signatures here.
    public function forUser(int $userId);
}
