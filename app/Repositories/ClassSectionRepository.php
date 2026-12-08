<?php

namespace App\Repositories;

use App\Interfaces\ClassSectionRepositoryInterface;
use App\Models\ClassSection;

class ClassSectionRepository extends BaseRepository implements ClassSectionRepositoryInterface
{
    public function __construct(ClassSection $model)
    {
        parent::__construct($model);
    }
}
