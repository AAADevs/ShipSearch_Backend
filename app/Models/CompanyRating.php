<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyRating extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'company_id',
        'rate',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')->selectRaw('
        id,
        CONCAT_WS(" " , name , last_name) as full_name,company_id
        ')->with(['company:id,company_name']);
    }
}
