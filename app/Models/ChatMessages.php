<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMessages extends Model
{
    use HasFactory;

    protected $fillable = [
        'UUID',
        'tab_id',
        'sender_id',
        'receiver_id',
        'reply_id',
        'message',
        'sent_at',
        'delivered_at',
        'seen_at',
        'created_at',
        'updated_at',
        'deleted_at',
        'deleted_for',
    ];

    public function scopeWhereNotDeletedForUser($query, $userId)
    {
        return $query->whereRaw('(NOT FIND_IN_SET(?, deleted_for) OR deleted_for IS NULL)', [$userId]);
    }

    public function reply()
    {
        return $this->belongsTo(ChatMessages::class, 'reply_id', 'UUID');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function tab()
    {
        return $this->belongsTo(ChatTab::class, 'tab_id', 'UUID');
    }
}
