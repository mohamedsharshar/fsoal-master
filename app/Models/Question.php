<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Monolog\Level;

class Question extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function options()
    {
        return $this->hasMany(Option::class);
    }

   public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_questions')->withPivot('order');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'question_tags');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function grade_level()
    {
        return $this->belongsTo(Stage::class, 'grade_level_id');
    }

    public function correctAnswers(): array
    {
        if($this->has('options')){
            return $this->options->where('is_correct', 1)->pluck('id')->toArray();
        } else {
            return [$this->answer];
        }
    }
    public static function booted() {
        static::saving(function ($model) {
            $model->added_by = Auth::id();
        });
    }

    public function questionGroups()
    {
        return $this->belongsToMany(QuestionGroup::class, 'group_question', 'question_id', 'question_group_id');
    }

    public function reports()
    {
        return $this->hasMany(QuestionReport::class);
    }
}
