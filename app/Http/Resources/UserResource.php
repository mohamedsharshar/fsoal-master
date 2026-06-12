<?php

namespace App\Http\Resources;

use App\Models\User;
use App\Models\UserRate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'lname'          => $this->lname,
            'email'          => $this->email,
            'phone'          => $this->phone,
            'gender'         => $this->gender,
            'status'         => $this->status,
            'bio'            => strip_tags($this->bio),
            'intro_video'    => $this->intro_video,
            'img'            => img_chk_exist($this->img),
            'type'           => $this->getRoleType(),
            'curriculums'    => CurriculumResource::collection($this->whenLoaded('curriculums')),
            'stages'         => StageResource::collection($this->whenLoaded('stages')),
            'experiences'    => UserDocumentResource::collection($this->whenLoaded('experiences')),
            'subjects'       => TeacherSubjectPriceResource::collection($this->whenloaded('subjectPricing')),
            'langs'          => CountryCityResource::collection($this->whenLoaded('langs')),
            'reviews'        => UserRateResource::collection($this->whenLoaded('userRates')),
            'students_count' => count($this->uniqueLearners) ?? '0',
            'classes_count'  => count($this->teacher_lessons) ?? '0',
            'courses_count'  => $this->courses->count(),
            'role_id'        => $this->role_id,
            'average_rating' => $this->user_average_rating,
            'is_favorited'   => Auth::guard('api')->check()
                ? (Auth::guard('api')->user()->favoriteTeachers->contains($this->id))
                : false,
            'link' => $this->role_id == User::TEACHER
                ? route('teacher-details', base64_encode($this->id))
                : null,
        ];
    }

    public static function collection($resource)
    {
        return new UserCollection($resource);
    }

    public function with($request)
    {
        return [
            'links' => [
                'first' => $this->url(1),
                'last'  => $this->url($this->lastPage()),
                'prev'  => $this->previousPageUrl(),
                'next'  => $this->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $this->currentPage(),
                'from'         => $this->firstItem(),
                'last_page'    => $this->lastPage(),
                'path'         => $this->path(),
                'per_page'     => $this->perPage(),
                'to'           => $this->lastItem(),
                'total'        => $this->total(),
            ],
        ];
    }

    private function getRoleType(): string
    {
        return match ($this->role_id) {
            User::ADMIN => 'admin',
            User::STUDENT => 'student',
            User::PARENT => 'parent',
            User::TEACHER => 'teacher',
            default => 'unknown',
        };
    }
}
