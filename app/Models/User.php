<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Althinect\FilamentSpatieRolesPermissions\Concerns\HasSuperAdmin;
use Attribute;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Exceptions\HttpResponseException;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Translatable\HasTranslations;

class User extends Authenticatable implements FilamentUser, HasMedia, Auditable,MustVerifyEmail
{
    use \OwenIt\Auditing\Auditable;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, InteractsWithMedia;
    use HasTranslations;
    use HasApiTokens;
    use HasRoles;
    use SoftDeletes;
    // use HasSuperAdmin;

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin') || $this->role_id === self::SUPER_ADMIN;
    }
    protected $translatable = ['about', 'feedback', 'headline', 'bio'];
    // // Role ID constants'pick_your_stage' => 'اختر المرحلة الدراسية',
    public const SUPER_ADMIN = 1;
    public const ADMIN = 2;
    public const TEACHER = 3;
    public const STUDENT = 4;
    public const PARENT = 5;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // protected $casts = [
    //     'skills' => 'array',
    // ];


    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'bio' => 'array',
        ];
    }

    public function bank_accounts()
    {
        return $this->hasMany(BankAccount::class, 'user_id');
    }

    public function credit_cards()
    {
        return $this->hasMany(CreditCard::class, 'user_id');
    }

    public function details()
    {
        return $this->hasOne(UserDetail::class, 'user_id', 'id');
    }

    public function balance()
    {
        return $this->hasOne(UserBalance::class);
    }

    public function documents()
    {
        return $this->hasMany(UserDocument::class, 'user_id', 'id');
    }

    // public function rates(){
    //   return $this->hasMany(UserRate::class);
    // }
    public function receivedRates()
    {
        return $this->hasMany(UserRate::class, 'tutor_id');
    }
    public function rates()
    {
        return $this->hasMany(Feedback::class, 'tutor_id', 'id');
    }

    // public function getAverageRatingAttribute()
    // {
    //     return $this->rates()->avg('rating');
    // }
    public function userRates()
    {
        return $this->hasMany(UserRate::class, 'tutor_id', 'id');
    }

    public function getUserAverageRatingAttribute()
    {
        return round($this->userRates()->avg('rate') ?? 0, 1);
    }

    public function chats()
    {
        return $this->belongsToMany(Chat::class, 'chat_user');
    }

    public function getAverageRatingAttribute()
    {
        return round($this->rates()->avg('rating'), 1);
    }
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'teacher_id', 'id');;
    }

    public function student_lessons()
    {
        return $this->hasMany(Lesson::class, 'student_id', 'id');;
    }
    public function teacher_lessons()
    {
        return $this->hasMany(Lesson::class, 'teacher_id', 'id');;
    }

    public function uniqueLearners()
    {
        return $this->hasManyThrough(Enrollment::class, TeacherGroup::class, 'teacher_id', 'group_id')
            ->select('enrollments.student_id')
            ->distinct();
    }

    public function getUserRatingCountAttribute()
    {
        return $this->userRates()
            ->distinct('user_id')
            ->count('user_id');
    }

    public function getUniqueLearnersCountAttribute()
    {
        return $this->uniqueLearners()->count();
    }
    public function getLessonsCountAttribute()
    {
        return $this->lessons()->count();
    }

    public function plans()
    {
        return $this->hasMany(UserPlan::class);
    }
    
    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function country()
    {
        return $this->belongsTo(CountryCity::class, 'country_id', 'id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'teacher_skill', 'user_id', 'skill_id');
    }

    protected $casts = [
        'details' => 'object',
        'documents' => 'array',
    ];

    // public function canAccessPanel($panel): bool
    // {
    //     return true;
    //     // return  in_array($this->role_id, [
    //     //     self::SUPER_ADMIN,
    //     //     self::ADMIN,

    //     // ]);
    // }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('user_image')
            ->singleFile();
    }

    public function subjectPricing()
    {
        return $this->hasMany(TeacherSubjectPrice::class, 'teacher_id');
    }

    public function experiences()
    {
        return $this->hasMany(UserDocument::class, 'user_id');
    }
    public function addresses()
    {
        return $this->hasMany(UserAddress::class, 'user_id');
    }

    public function teacherSubjects()
    {
        return $this->belongsToMany(Subject::class, 'user_subjects');
    }



    public function fullName()
    {
        return "{$this->name} {$this->lname}";
    }

    // public function getNameAttribute($value)
    // {
    //     if ($this->role_id == 3) {
    //         $locale = App::getLocale();
    //         $prefix = $locale === 'ar' ? 'ا. ' : 'Mr. ';
    //         return $prefix . $value;
    //     }
    //     return $value;
    // }

    public function canAccessPanel($panel): bool
    {
        $userCanAccess = match ($panel->getId()) {
            'A_ms_admin', 'adminpanel', 'admin' => in_array($this->role_id, [self::SUPER_ADMIN, self::ADMIN]),
            'teacher', 'Teacher' => $this->role_id === self::TEACHER,
            'student', 'Student' => $this->role_id === self::STUDENT,
            'parent', 'Parent' => $this->role_id === self::PARENT,
            default => false,
        };



        return $userCanAccess;
    }

    // public function subjects()
    // {
    //     return $this->belongsToMany(Subject::class, 'user_curriculum_subjects')
    //         ->withPivot('curriculum_id')
    //         ->withTimestamps();
    // }

    // If you want to include curriculum info as well
    
    public function curriculumSubjects()
    {
        return $this->hasMany(UserCurriculumSubject::class, 'user_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'user_subjects');
    }

    public function langs()
    {
        return $this->hasManyThrough(
            CountryCity::class,
            UserCurriculumSubject::class,
            'user_id',
            'id',
            'id',
            'lang_id'
        )->distinct();
    }

    public function curriculums()
    {
        return $this->hasManyThrough(
            Curriculum::class,
            UserCurriculumSubject::class,
            'user_id',
            'id',
            'id',
            'curriculum_id'
        )->distinct();
    }

    public function stages()
    {
        return $this->hasManyThrough(
            Stage::class,
            UserCurriculumSubject::class,
            'user_id',
            'id',
            'id',
            'stage_id'
        )->distinct();
    }

    public function assigned_quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_assignments', 'student_id');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    public function group()
    {
        return $this->belongsTo(TeacherGroup::class, 'group_id');
    }

    public function classesAsTeacher()
    {
        return $this->hasMany(TeacherGroup::class, 'teacher_id');
    }

    public function courses()
    {
        return $this->hasMany(TeacherGroup::class, 'teacher_id')->where('type', 'package');
    }

    public function classes()
    {
        return $this->hasMany(TeacherGroup::class, 'teacher_id')->where('type', 'class');
    }

    public function private_classes()
    {
        return $this->hasMany(TeacherGroup::class, 'teacher_id')->where('type', 'private');
    }

    public function favoriteTeachers()
    {
        return $this->belongsToMany(User::class, 'user_favorites', 'favoriter_id', 'favorited_id');
    }

    public function favoritedByStudents()
    {
        return $this->belongsToMany(User::class, 'user_favorites', 'favorited_id', 'favoriter_id');
    }


// public function favoriteTeachers()
// {
//     return $this->hasMany(UserFavorite::class, 'favorited_id');
// }

// public function favoritedByStudents()
// {
//     return $this->hasMany(UserFavorite::class, 'favoriter_id');
// }


    public function favoriteClasses()
    {
        return $this->belongsToMany(TeacherGroup::class, 'class_favorites', 'user_id', 'class_id');
    }

    public function seniority()
    {
        return $this->belongsTo(Seniority::class);
    }

    public function seniority_logs()
    {
        return $this->hasMany(SeniorityLog::class, 'user_id');
    }

    public function availabilties()
    {
        return $this->hasMany(TeacherAvailability::class, 'teacher_id');
    }



    protected static function booted()
    {
        static::updated(function ($user) {
            // Check if status was changed to "needs to review"
            // if ($user->isDirty('status') && $user->status === 'needs_review') {
            //     // Create verification record
            //     \App\Models\Verification::create([
            //         'type' => 'teacher',
            //         'user_id' => $user->id,
            //         'code' => rand(100000, 999999),
            //         'token' => \Illuminate\Support\Str::random(60),
            //         'email' => $user->email,
            //         'phone' => $user->phone,
            //         'expire' => time() + (60 * 60), // 1 hour expiration
            //     ]);

            //dd($user->email,$user->status);
            // Send email notification
            //\Mail::to($user->email)->send(new \App\Mail\UserNeedsReviewMail($user));
            //}
        });
    }

    /**
     * Get the entity's notifications.
     */
    public function notifications()
    {
        return $this->morphMany(FilamentNotification::class, 'notifiable')->orderBy('created_at', 'desc');
    }
}
