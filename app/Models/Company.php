<?php

namespace App\Models;

use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = [
        'company_name',
        'company_email',
        'company_website',
        'company_contacts',
        'company_address',
        'company_additional_contact_number',
        'status',
        'created_at',
        'updated_at',
        'fax_number',
        'city',
        'state_province',
        'country_id',
        'zip_postal_code',
        'pending_verification',
        'verification_due_date',
        'document_links',
        'is_active',
        'verified_by',
        'verified_at',
        'verification_status',
        'business_type_ids',
        'admin_id',
        'facebook_link',
        'instagram_link',
        'linkedin_link',
        'twitter_link',
        'description',
        'company_profile_image_url',
        'country_code',
        'dial_code',
        'phone_format',
        'phone_country_name',
    ];

    public function verification()
    {
        return $this->belongsTo(CompanyVerificationStatus::class, 'verification_status', 'id');
    }

    public function business()
    {
        return $this->belongsToMany(BusinessType::class, CompanyHasBusiness::class, 'company_id', 'business_type_id');
    }

    public function ratings()
    {
        return $this->hasMany(CompanyRating::class, 'company_id', 'id')->with(['user']);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function members()
    {
        return $this->hasMany(User::class, 'company_id', 'id')->selectRaw('
            id,
            CONCAT_WS(" " , name , last_name) AS full_name,
            email,
            phone_number,
            country_code,
            dial_code,
            phone_format,
            phone_country_name,
            job_title,
            last_seen_at,
            is_active
        ');
    }

    public function cargos()
    {
        return $this->hasMany(Cargo::class, 'company_id', 'id');
    }

    public function charters()
    {
        return $this->hasMany(VesselCharter::class, 'company_id', 'id');
    }

    public function sales()
    {
        return $this->hasMany(SalesPurchase::class, 'company_id', 'id');
    }
}
