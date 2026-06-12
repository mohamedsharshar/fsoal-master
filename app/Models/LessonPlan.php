<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class LessonPlan extends Model implements Auditable
{
    use HasTranslations;
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $guarded = [];

    public $translatable = [
        'title',
        'objectives',
        'materials',
        'actvities',
        'assessment'
    ];

    protected $casts = [
        'title' => 'array',
        'objectives' => 'array',
        'materials' => 'array',
        'activities' => 'array',
        'assessment' => 'array',
        'is_shared' => 'boolean',
        // 'homework' => 'array',
        'notes' => 'array',
        'date_time' => 'datetime',
        'homework_due_date' => 'datetime',
        'is_template' => 'boolean',
        'lesson_date' => 'datetime',
        'lesson_outline' => 'array',
        'attachments' => 'array',
        'duration' => 'integer',
        'version' => 'integer',
        'file_path' => 'array',
    ];

    protected $attributes = [
        // 'status' => 'draft',
        'is_shared' => false,
        'is_template' => false,
        'version' => 1,
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function classes()
    {
        return $this->hasMany(TeacherGroup::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function level()
    {
        return $this->belongsTo(Stage::class);
    }

    public function session()
    {
        return $this->belongsTo(TeacherGroup::class);
    }

    public function originalTemplate()
    {
        return $this->belongsTo(LessonPlan::class, 'original_template_id');
    }

    public function canBeEdited()
    {
        return $this->classes()->whereIn('status', ['scheduled', 'in_progress', 'completed'])->doesntExist();
    }

    public function scopeForTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeShared($query)
    {
        return $query->where('is_shared', true);
    }

    public function scopeTemplates($query)
    {
        return $query->where('is_template', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('lesson_date', '>=', now());
    }

    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn($value) => is_string($value) ? $value : (is_array($value) ? $value['en'] ?? '' : ''),
            set: fn($value) => is_string($value) ? $value : $value,
        );
    }

    public function getTotalDuration(): int
    {
        if ($this->duration) {
            return $this->duration;
        }

        if (!$this->lesson_outline) {
            return 0;
        }

        return collect($this->lesson_outline)->sum('duration');
    }

    public function getObjectivesCount(): int
    {
        return $this->objectives ? count($this->objectives) : 0;
    }

    public function getMaterialsCount(): int
    {
        return $this->materials ? count($this->materials) : 0;
    }

    public function getActivitiesCount(): int
    {
        return $this->activities ? count($this->activities) : 0;
    }

    public function getHomeworkCount(): int
    {
        return $this->homework ? count($this->homework) : 0;
    }

    public function hasClassAttachments(): bool
    {
        return !empty($this->session_id) ||
            $this->classes()->exists();
    }

    public function getAttachmentsCount(): int
    {
        return $this->attachments ? count($this->attachments) : 0;
    }

    public function isOverdue(): bool
    {
        return $this->lesson_date && $this->lesson_date->isPast();
    }

    public function isToday(): bool
    {
        return $this->lesson_date && $this->lesson_date->isToday();
    }

    public function isUpcoming(): bool
    {
        return $this->lesson_date && $this->lesson_date->isFuture();
    }

    public function getDaysUntilLesson(): int
    {
        if (!$this->lesson_date) {
            return 0;
        }

        return $this->lesson_date->diffInDays(now(), false);
    }

    public function getStudentView(): array
    {
        return [
            'title' => $this->title,
            'subject' => $this->subject?->name,
            'level' => $this->level?->name,
            'lesson_date' => $this->lesson_date?->format('M d, Y H:i'),
            'duration' => $this->duration,
            'objectives' => $this->objectives,
            'materials' => $this->materials,
            'homework' => $this->homework,
            'attachments' => $this->attachments,
        ];
    }

    public function createFromTemplate(): self
    {
        $newPlan = $this->replicate();
        $newPlan->is_template = false;
        $newPlan->is_shared = false;
        $newPlan->status = 'draft';
        $newPlan->lesson_date = null;
        $newPlan->session_id = null;
        $newPlan->original_template_id = $this->id;
        $newPlan->version = 1;
        $newPlan->save();

        return $newPlan;
    }

    public function markAsTemplate(): self
    {
        $this->update(['is_template' => true]);
        return $this;
    }

    public function publish(): self
    {
        $this->update(['status' => 'published']);
        return $this;
    }

    public function unpublish(): self
    {
        $this->update(['status' => 'draft']);
        return $this;
    }

    public function shareWithStudents(): self
    {
        $this->update(['is_shared' => true]);
        return $this;
    }

    public function unshareFromStudents(): self
    {
        $this->update(['is_shared' => false]);
        return $this;
    }

    public function linkToSession(TeacherGroup $session): self
    {
        $this->update(['session_id' => $session->id]);
        return $this;
    }

    public function unlinkFromSession(): self
    {
        $this->update(['session_id' => null]);
        return $this;
    }

    public function hasUpcomingOrOngoingSessions()
    {
        return $this->session()->where('class_start_time', '>=', now())->exists();
    }

    public function archivedBy()
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    public function homework()
    {
        return $this->belongsTo(Quiz::class,'homework_id');
    }
}
