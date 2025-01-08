<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserFilteredResource extends JsonResource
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
            'first_name' => $this->name,
            'name' => $this->name,
            'last_name' => $this->last_name,
            'company' => new CompanyFilteredResource($this->company),
            'is_online' => $this->is_online,
        ];
    }
}
