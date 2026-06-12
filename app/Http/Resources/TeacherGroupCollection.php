<?php

namespace App\Http\Resources;

use App\Models\ClassUnit;
use App\Models\TeacherGroup;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TeacherGroupCollection extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if (method_exists($this->resource, 'toArray')) {
            return [
                'items' => $this->collection,
                'pagination' => [
                    'current_page' => $this->currentPage(),
                    'per_page' => $this->perPage(),
                    'from' => $this->firstItem(),
                    'to' => $this->lastItem(),
                    'total' => $this->total(),
                    'last_page' => $this->lastPage(),
                ],
                'links' => [
                    'first' => $this->url(1),
                    'last' => $this->url($this->lastPage()),
                    'prev' => $this->previousPageUrl(),
                    'next' => $this->nextPageUrl(),
                ],
            ];
        }

        return [
            'items' => $this->collection,
        ];
    }
}
