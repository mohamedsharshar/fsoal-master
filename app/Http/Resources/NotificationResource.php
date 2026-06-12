<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'img' => img_chk_exist($this->img),
            'details' => $this->details,
            'is_read' => $this->read_at ? true : false,
            'created_at' => $this->created_at,
        ];
    }
}
