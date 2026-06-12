<?php

namespace App\Http\Resources;

use App\Models\ClassUnit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class TeacherGroupResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'banner'            => asset("uploads/$this->banner_path"),
            'title'             => $this->title,
            'short_description' => strip_tags($this->short_description),
            'type'              => $this->type,
            'start_time'        => $this->type == 'package'
                ? $this->schedule_time
                : $this->class_start_time,
            'price_per_student' => $this->price_per_student,
            'status'            => $this->status,
            'min_students'      => $this->min_students,
            'max_students'      => $this->max_students,
            'enrollments_count' => $this->enrollments->count(),
            'schedule_days'     => $this->schedule_days ? json_decode($this->schedule_days) : null,
            'notes'             => $this->class_notes,
            'start_date'        => $this->start_date,
            'end_date'          => $this->end_date,
            // 'scheduled_time'    => $this->scheduled_time,
            'duration'          => $this->duration_minutes,
            'teacher'           => new UserResource($this->whenLoaded('teacher')),
            'subject'           => new SubjectResource($this->whenLoaded('subject')),
            'curriculum'        => new CurriculumResource($this->whenLoaded('curriculum')),
            'lesson_plan'       => new LessonPlanResource($this->whenLoaded('lessonPlan')),
            'units'             => ClassUnitResource::collection($this->whenLoaded('units')),
            'record_links'      => $this->when(
                Auth::guard('api')->check()
                    && (Auth::guard('api')->user()->enrollments
                        ->where('status', 'confirmed')
                        ->where('group_id', $this->id)
                        ->first())
                    && $this->status == 'completed',
                $this->recording_link . "/{$this->teacher_id}"
            ),
            'is_favorited'   => Auth::guard('api')->check()
                ? (Auth::guard('api')->user()->favoriteClasses->contains($this->id))
                : false,
            'is_enrolled' => Auth::guard('api')->check()
                ? (Auth::guard('api')->user()->enrollments
                    ->where('status', 'confirmed')
                    ->where('group_id', $this->id)
                    ->first() ? true : false)
                : false,
        ];
    }

    public static function collection($resource)
    {
        return new TeacherGroupCollection($resource);
    }
}
