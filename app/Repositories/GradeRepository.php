<?php

namespace App\Repositories;

use App\Interfaces\GradeRepositoryInterface;
use App\Models\Grade;

class GradeRepository extends BaseRepository implements GradeRepositoryInterface
{
    public function __construct(Grade $model)
    {
        parent::__construct($model);
    }

    public function forUser(int $userId)
    {
        return $this->model
            ->whereHas('enrollment.student', fn ($q) => $q->where('user_id', $userId))
            ->with('enrollment.classSection.subject')
            ->get();
    }
}
