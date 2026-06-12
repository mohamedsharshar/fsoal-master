<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class UserDocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // dd($this->name[App::getLocale()]);
        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => isset($this->name[App::getLocale()])
                ? $this->name[App::getLocale()]
                : collect($this->name)->first(),
            'description' => isset($this->description[App::getLocale()])
                ? $this->description[App::getLocale()]
                : collect($this->description)->first(),
            'category' => $this->category,
            'institution' => $this->institution,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_current' => $this->is_current,
        ];
    }
}
