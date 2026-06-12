<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class TeacherGroup extends Model implements Auditable
{
    use HasTranslations;
    use \OwenIt\Auditing\Auditable;

    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        //     'session_times' => 'array',
        //     'tags' => 'array',
        //     'is_recurring' => 'boolean',
        //     'is_free' => 'boolean',
        //     'waitlist_enabled' => 'boolean',
        //     'is_public' => 'boolean',
        //     'show_teacher_photo' => 'boolean',
        //     'show_teacher_bio' => 'boolean',
        //     'published_at' => 'datetime',
        //     'enrollment_deadline' => 'datetime',
        //     'title' => 'array',
        //     'short_description' => 'array',
        //     'class_title' => 'array',
        //     'class_notes' => 'array',
        //     'banner_path' => 'array',
        // 'schedule_days' => 'array',
    ];

    // public $translatable = [
    //     'title',
    //     'short_description',
    //     'class_title',
    //     'class_notes',
    // ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function getBannerUrlAttribute()
    {
        return $this->banner_path
            ? Storage::disk('public')->url($this->banner_path)
            : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);

                $count = static::where('slug', $model->slug)->count();
                if ($count > 0) {
                    $model->slug = $model->slug . '-' . ($count + 1);
                }
            }

            if (!$model->is_public && empty($model->invite_code)) {
                $model->invite_code = Str::upper(Str::random(8));
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = Str::slug($model->title);

                $count = static::where('slug', $model->slug)
                    ->where('id', '!=', $model->id)
                    ->count();
                if ($count > 0) {
                    $model->slug = $model->slug . '-' . ($count + 1);
                }
            }

            if ($model->isDirty('is_public') && !$model->is_public && empty($model->invite_code)) {
                $model->invite_code = Str::upper(Str::random(8));
            }
        });
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function gradeLevel()
    {
        return $this->belongsTo(Stage::class, 'grade_level_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'group_id');
    }

    public function waitlists()
    {
        return $this->hasMany(WaitList::class, 'group_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function canAddManualEnrollment(): bool
    {
        return $this->enrollments()->where('status', 'confirmed')->count() < $this->max_students;
    }

    public function assigned_quizzes()
    {
        return $this->hasMany(QuizAssignment::class, 'group_id');
    }

    public function canPublish()
    {
        $requiredFields = [
            'title',
            'banner_path',
            'subject_id',
            'grade_level_id',
            'duration_minutes',
            'description',
            'session_times'
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        if ($this->session_times) {
            $hasFutureSession = false;
            foreach ($this->session_times as $session) {
                if (Carbon::parse($session['start_time'])->isFuture()) {
                    $hasFutureSession = true;
                    break;
                }
            }

            if (!$hasFutureSession) {
                return false;
            }
        }

        return true;
    }

    public function canBeCancelled()
    {
        if ($this->status === 'completed' || $this->status === 'cancelled') {
            return false;
        }

        if ($this->session_times) {
            foreach ($this->session_times as $session) {
                $startTime = Carbon::parse($session['start_time']);
                if ($startTime->isPast()) {
                    return false;
                }
            }
        }

        if ($this->class_start_time) {
            $startTime = Carbon::parse($this->class_start_time);
            if ($startTime->isPast()) {
                return false;
            }
        }

        return true;
    }

    public function publish()
    {
        if ($this->canPublish()) {
            $this->update([
                'status' => 'published',
                'published_at' => now()
            ]);
            return true;
        }
        return false;
    }

    public function generateInviteCode(): string
    {
        if (empty($this->invite_code)) {
            $this->invite_code = strtoupper(substr(md5(uniqid()), 0, 8));
            $this->save();
        }

        return $this->invite_code;
    }

    public function getEnrolledCount(): int
    {
        return $this->enrollments()->count();
    }

    public function hasAvailableSpots(): bool
    {
        return $this->getEnrolledCount() < $this->max_students;
    }

    public function getAvailableSpotsAttribute()
    {
        return $this->max_students - $this->enrollments()->count();
    }

    public function getNextSessionAttribute()
    {
        if (!$this->session_times) {
            return null;
        }

        $nextSession = null;
        foreach ($this->session_times as $session) {
            $sessionTime = Carbon::parse($session['start_time']);
            if ($sessionTime->isFuture() && (!$nextSession || $sessionTime->lt($nextSession))) {
                $nextSession = $sessionTime;
            }
        }

        return $nextSession;
    }

    public function lessonPlan()
    {
        return $this->belongsTo(LessonPlan::class);
    }

    public function scopeCanAttachLessonPlan($query)
    {
        return $query->whereIn('status', ['draft', 'published']);
    }

    public function canEditLessonPlan(): bool
    {
        return in_array($this->status, ['draft', 'published']) &&
            !in_array($this->status, ['completed', 'cancelled']);
    }

    public function classes()
    {
        return $this->hasMany(TeacherGroup::class, 'group_id');
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
    public function sumTotalTime()
    {
        return $this->classes()->sum('duration_minutes');
    }

    public function published()
    {
        return $this->where('status', 'published');
    }

    public function units()
    {
        return $this->hasMany(ClassUnit::class, 'class_id');
    }

    public function scopeFilters($query, ?string $search, ?array $subjects, ?array $grades, ?array $langs, ?float $fromPrice, ?float $toPrice, ?int $rate, ?string $fromDate = null)
    {
        return $query
            ->when(
                $search,
                fn($q) => $q->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('title', 'like', "%$search%")
                        ->orWhereHas('subject', function ($subjectQuery) use ($search) {
                            $subjectQuery->where('name', 'like', "%$search%");
                        })
                        ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                            $teacherQuery->where('name', 'like', "%$search%");
                        });
                })
            )
            ->when(
                $subjects,
                fn($q) => $q
                    ->whereIn('subject_id', $subjects)
            )
            ->when(
                $grades,
                fn($q) => $q
                    ->whereIn('grade_level_id', $grades)
            )
            ->when(
                $langs,
                fn($q) => $q
                    ->whereIn('language', $langs)
            )
            ->when(
                $fromPrice,
                fn($q) => $q
                    ->where('price_per_student', '>=', $fromPrice)
            )
            ->when(
                $toPrice,
                fn($q) => $q
                    ->where('price_per_student', '<=', $toPrice)
            )
            ->when(
                $fromDate,
                function ($q) use ($fromDate) {
                    $q->where(function ($sub) use ($fromDate) {
                        $sub->where(function ($q1) use ($fromDate) {
                            $q1->where('type', 'package')
                                ->whereDate('start_date', '>=', $fromDate);
                        })
                        ->orWhere(function ($q2) use ($fromDate) {
                            $q2->whereIn('type', ['private', 'class'])
                                ->whereDate('class_start_time', '>=', $fromDate);
                        });
                    });
                }
            )
            ->when(
                $rate,
                fn($q) => $q
                    ->whereHas(
                        'teacher',
                        fn($q) => $q
                            ->where('rating', '>=', $rate)
                    )
            );
    }





    protected static function booted()
    {
        static::creating(function ($group) {
            $group->meeting_id = 'bbb-' . time() . '-' . \Illuminate\Support\Str::random(10);

            $group->moderator_link = env('APP_URL') . "/communication/bbb-links/{$group->meeting_id}";
            $group->student_link = env('APP_URL') . "/communication/bbb-links/{$group->meeting_id}";
            $group->recording_link = env('APP_URL') . "/recordings/{$group->meeting_id}";
        });
    }

    public function favoritedByStudents()
    {
        return $this->belongsToMany(User::class, 'class_favorites', 'class_id', 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }





    public function getStatusAttribute()
    {
        if (!$this->meeting_id) {
            return $this->attributes['status'] ?? '';
        }

        try {
            $isRunning = \JoisarJignesh\Bigbluebutton\Facades\Bigbluebutton::isMeetingRunning([
                'meetingID' => $this->meeting_id,
            ]);

            if ($isRunning) {
                return 'live';
            }

            // return the stored status from DB if not live
            return $this->attributes['status'] ?? '';
        } catch (\Exception $e) {
            \Log::error('BBB check failed for meeting ' . $this->meeting_id . ': ' . $e->getMessage());
            return $this->attributes['status'] ?? '';
        }
    }
}
