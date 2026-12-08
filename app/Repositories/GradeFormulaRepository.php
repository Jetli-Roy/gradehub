<?php

namespace App\Repositories;

use App\Interfaces\GradeFormulaRepositoryInterface;
use App\Models\GradeFormula;

class GradeFormulaRepository extends BaseRepository implements GradeFormulaRepositoryInterface
{
    public function __construct(GradeFormula $model)
    {
        parent::__construct($model);
    }
}
