<?php

namespace App\Http\Resources;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class QuizResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'type'        => $this->type,
            'description' => $this->description,
            'duration'    => $this->duration,
            'total_marks' => $this->total_marks,
            'category'    => $this->category_id,
            'topic'       => $this->topic_id,
            'status'      => $this->status,
            'teacher'     => new UserResource($this->whenLoaded('teacher')),
            'subject'     => new SubjectResource($this->whenLoaded('subject')),
            'current_assignment' => $this->whenLoaded('auth_current_assignment'),
            'questions_count' => $this->questions()->count(),
            'last_attempt' => $this->attempts()
                ->where('student_id', Auth::guard('api')->id())
                ->latest()
                ->first()?->id,
        ];
    }
}
