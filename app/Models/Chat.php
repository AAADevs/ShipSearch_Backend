<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'UUID',
        'sender_id',
        'receiver_id',
        'deleted_for',
    ];

    protected $appends = [
        'last_message'
    ];

    public function scopeWhereNotDeletedForUser($query, $userId)
    {
        return $query->whereRaw('(NOT FIND_IN_SET(?, deleted_for) OR deleted_for IS NULL)', [$userId]);
    }

    public function scopeWithUser($q, $id)
    {
        return $q->whereRaw("(`sender_id` = '{$id}' OR `receiver_id` = '{$id}')");
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function tabs()
    {
        return $this->hasMany(ChatTab::class, 'chat_id', 'UUID');
    }

    public function getLastMessageAttribute()
    {
        return !empty($this->tabs()->pluck('UUID')) ? ChatMessages::whereNotDeletedForUser(auth()->id())->whereIn('tab_id', $this->tabs()->pluck('UUID'))->orderBy('created_at', 'DESC')->first() : 0;
    }
}
