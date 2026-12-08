<?php

namespace App\Repositories;

use App\Interfaces\TermRepositoryInterface;
use App\Models\Term;

class TermRepository extends BaseRepository implements TermRepositoryInterface
{
    public function __construct(Term $model)
    {
        parent::__construct($model);
    }
}
