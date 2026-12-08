<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeFormula extends Model
{
    protected $fillable = ['class_section_id', 'quizzes', 'activities', 'exam', 'project'];

    public function classSection()
    {
        return $this->belongsTo(ClassSection::class, 'class_section_id');
    }
}
