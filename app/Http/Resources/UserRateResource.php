<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class UserRateResource extends JsonResource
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
            'type' => $this->type,
            'rate' => $this->rate,
            'comment' => isset($this->comment[App::getLocale()]) 
                    ? $this->comment[App::getLocale()] 
                    : $this->comment,
            'author' => new UserResource($this->whenLoaded('author')),
        ];
    }
}
