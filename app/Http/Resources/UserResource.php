<?php

namespace App\Http\Resources;

use App\Helpers\Helper;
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
        $sub = null;
        if (!empty($this->subscription('default'))) {
            $sub = $this->subscription('default');
        }
        $subscription = Helper::getActiveSubscriptionDetails($sub);
        return [
            'id' => $this->id,
            'name' => $this->name,
            'last_name' => $this->last_name,
            // 'dob' => $this->dob,
            'job_title' => $this->job_title,
            'email' => $this->email,
            'description' => $this->description,
            'membership' =>  $subscription['membership'],
            'subscription' => $subscription['subscription'],
            'subscription_upgrade_available' => $this->subscription_upgrade_available,
            'instagram_link' => $this->instagram_link,
            'facebook_link' => $this->facebook_link,
            'linkedin_link' => $this->linkedin_link,
            'twitter_link' => $this->twitter_link,
            'company' => null,
            'company_id' => $this->company_id,
            // 'business' => $this->business,
            'email_verified_at' => $this->email_verified_at,
            'is_online' => $this->is_online,
            'phone_number' => $this->phone_number,
            'ctx' => session()->getId(),
            'last_seen_at' => $this->last_seen_at,
            'profile_image_url' => $this->profile_image_url,
            'permissions' => auth()->user()->permissions()->pluck('name')->toArray(),
            'country_code' => $this->country_code,
            'dial_code' => $this->dial_code,
            'phone_format' => $this->phone_format,
            'phone_country_name' => $this->phone_country_name,
            'on_grace_period' => !empty($sub) ? $sub->onGracePeriod() : false,
            'credit_in_cents' => $this->hasStripeId() ? ($this->balance() ?? '$0.00') : '$0.00',
            'company_name' => $this->company_name
        ];
    }
}
