<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Quiz extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public const STATUS_DRAFT = 1;
    public const STATUS_ACTIVE = 2;
    public const STATUS_CANCELED = 3;
    public const STATUS_TAKEN = 4;
    public const STATUS_SCHEDULED = 5;

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'quiz_questions')
            ->withPivot(['marks', 'order']);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function studentsAttempted()
    {
        return $this->belongsToMany(User::class, 'quiz_attempts', 'quiz_id', 'student_id')
            ->withPivot(['status', 'score'])
            ->wherePivot('status', 'submitted');
    }

    public function assignments()
    {
        return $this->hasMany(QuizAssignment::class, 'quiz_id');
    }

    public function assigned_students()
    {
        return $this->belongsToMany(User::class, 'quiz_assignments', 'quiz_id', 'student_id')
            ->withPivot(['created_at', 'status', 'type']);
    }

    public function assigned_classes()
    {
        return $this->belongsToMany(TeacherGroup::class, 'quiz_assignments', 'quiz_id', 'group_id');
    }

    public function auth_current_assignment()
    {
        return $this->hasOne(QuizAssignment::class, 'quiz_id')->where('student_id', Auth::id());
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'quiz_id');
    }

    public function maxScoreAttempt()
    {
        $maxScore = $this->attempts()->orderBy('created_at', 'desc')->max('score');
        return $this->attempts()->orderBy('created_at', 'desc')->where('score', $maxScore)->first();
    }

    public static function booted()
    {
        static::saving(function ($model) {
            $model->added_by = Auth::id();
        });
    }

    public function gradeLevel()
    {
        return $this->belongsTo(Stage::class, 'grade_level_id');
    }

    public function lessonPlan()
    {
        return $this->belongsTo(LessonPlan::class, 'homework_id');
    }

    public function getQuestionsCountAttribute()
    {
        return $this->questions->count();
    }
}
