<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionGroup extends Model
{
    protected $table = 'group_question';
    protected $guarded = [];

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'group_question', 'question_group_id', 'question_id');
    }
}
