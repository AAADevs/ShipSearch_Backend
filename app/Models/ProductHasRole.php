<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductHasRole extends Model
{
    protected $fillable = [
        'product_name',
        'role_name'
    ];

    public function product()
    {
        return $this->belongsTo(Subscription::class, 'product_name', 'name');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_name', 'name');
    }
}
