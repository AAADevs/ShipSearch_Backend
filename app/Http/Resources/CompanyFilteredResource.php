<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyFilteredResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'company_address' => auth()->user() ? $this->company_address : '', 
            'company_email' => $this->company_email, 
            'company_name' => $this->company_name, 
            'company_website' => $this->company_website, 
        ];
    }
}
