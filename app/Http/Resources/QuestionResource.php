<?php

namespace App\Http\Resources;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'subject'      => new SubjectResource($this->whenLoaded('subject')),
            'category'     => $this->cateogory_id,
            'topic'        => $this->topic_id,
            'type'         => $this->type,
            'text'         => $this->question_text,
            'difficulty'   => __("ms_lang.level_{$this->difficulty}"),
            'options'      => OptionResource::collection($this->whenLoaded('options')),
            'explaination' => $this->explaination,
            'img'          => $this->img,
            'marks'        => $this->marks ?: 1,
        ];
    }
}
