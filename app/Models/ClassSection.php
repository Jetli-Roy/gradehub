<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSection extends Model
{
    protected $fillable = ['code', 'subject_id', 'term_id', 'section', 'educator_id', 'schedule'];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function term()
    {
        return $this->belongsTo(Term::class, 'term_id');
    }

    public function educator()
    {
        return $this->belongsTo(User::class, 'educator_id');
    }
}
