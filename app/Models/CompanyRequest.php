<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'company_id',
        'company_admin_id',
        'requestee_id',
        'request_type',
        'action_taken_by_id',
        'action_taken_at',
        'cancellation_reason',
        'status',
    ];
}
