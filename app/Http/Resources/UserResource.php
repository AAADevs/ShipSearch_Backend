<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'last_name' => $this->last_name,
            // 'dob' => $this->dob,
            'job_title' => $this->job_title,
            'email' => $this->email,
            'description' => $this->description,
            'membership' => $this->membership,
            'subscription' => $this->subscription,
            'instagram_link' => $this->instagram_link,
            'facebook_link' => $this->facebook_link,
            'linkedin_link' => $this->linkedin_link,
            'twitter_link' => $this->twitter_link,
            'company' => $this->company,
            // 'business' => $this->business,
            'email_verified_at' => $this->email_verified_at,
            'is_online' => $this->is_online,
            'phone_number' => $this->phone_number,
            'ctx' => session()->getId(),
            'last_seen_at' => $this->last_seen_at,
            'profile_image_url' => $this->profile_image_url
        ];
    }
}
