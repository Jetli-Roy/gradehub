<?php

namespace App\Repositories;

use App\Interfaces\AnnouncementRepositoryInterface;
use App\Models\Announcement;

class AnnouncementRepository extends BaseRepository implements AnnouncementRepositoryInterface
{
    public function __construct(Announcement $model)
    {
        parent::__construct($model);
    }
}
