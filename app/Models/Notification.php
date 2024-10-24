<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = [
        'notification_type_id',
        'user_id',
        'title',
        'description',
        'link',
        'is_read',
    ];


    public function type()
    {
        return $this->belongsTo(NotificationTypes::class, 'notification_type_id', 'id');
    }
}
