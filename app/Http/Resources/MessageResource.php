<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $auth = Auth::guard('api')->user();

        return [
            'id'         => $this->id,
            'created_at' => $this->created_at,
            'text'       => $this->text,
            'sender'     => new UserResource($this->whenLoaded('sender')),
            'chat'       => new ChatResource($this->whenLoaded('chat')),
            'status'     => $this->userStatuses?->first()?->status,
        ];
    }
}
