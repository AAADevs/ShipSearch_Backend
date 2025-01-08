<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminCompanyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'requestee_id',
        'request_type_id',
        'request_status_id',
        'request_data',
        'approved_by_id',
        'approved_at',
        'rejection_reason',
    ];

    public function request_type()
    {
        return $this->belongsTo(AdminCompanyRequestTypes::class, 'request_type_id', 'id');
    }

    public function request_status()
    {
        return $this->belongsTo(AdminCompanyRequestStatus::class, 'request_status_id', 'id');
    }

    public function requestee()
    {
        return $this->belongsTo(User::class, 'requestee_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }
}
