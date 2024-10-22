<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Directory extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'status'
    ];

    public function user()
    {
        $auth_relations = [
            'company' => 'company:id,company_name,company_email,business_type_ids,company_website,company_contacts,company_address,company_additional_contact_number,fax_number,city,state_province,country_id,zip_postal_code',
            'company.business' => 'company.business:id,name',
            'user' => 'id,name,last_name,job_title,email,description,company_id,is_online,instagram_link,facebook_link,linkedin_link,twitter_link'
        ];
        $guest_relations = [
            'business' => 'business:id,name',
            'company' => 'company:id,company_name,company_website,business_type_ids',
            'user' => 'id,name,last_name,email,company_id'
        ];

        $directory_user = $auth_relations;

        // if (auth()->user()) {
        //     $directory_user = $auth_relations;
        // }



        return $this->belongsTo(User::class, 'user_id', 'id')
            ->selectRaw($directory_user['user'])
            ->with([
                $directory_user['company'],
                $directory_user['company.business'],
                'company.ratings'
            ])
            ->whereHas('company', function ($q) {
                $q->where(
                    [
                        ['pending_verification', 0],
                        ['is_active', 1],
                        ['verified_by', '!=', null]
                    ]
                );
            });
    }
}
