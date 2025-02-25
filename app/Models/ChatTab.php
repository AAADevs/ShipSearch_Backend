<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatTab extends Model
{
    use HasFactory;
    protected $fillable = [
        'UUID',
        'chat_id',
        'tag_id',
        'item_id',
        'is_deleted',
        'deleted_for',
    ];

    protected $appends = [
        'last_message'
    ];

    public function scopeWhereNotDeletedForUser($query, $userId)
    {
        return $query->whereRaw('(NOT FIND_IN_SET(?, deleted_for) OR deleted_for IS NULL)', [$userId]);
    }

    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_id', 'UUID');
    }

    public function tags()
    {
        return $this->hasMany(ChatTypes::class, 'id', 'tag_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessages::class, 'tab_id', 'UUID');
    }

    public function unread_messages()
    {
        return $this->messages()->where('seen_at', null);
    }

    public function getLastMessageAttribute()
    {
        $userId = auth()->id();

        $tabUUIDs = $this->messages()->pluck('tab_id');

        if ($tabUUIDs->isEmpty()) {
            return null;
        }

        return ChatMessages::whereNotDeletedForUser($userId)->whereIn('tab_id', $tabUUIDs)
            ->orderBy('created_at', 'DESC')
            ->first();
    }
}
