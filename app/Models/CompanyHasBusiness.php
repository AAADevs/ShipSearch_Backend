<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyHasBusiness extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'business_type_id'
    ];
}
