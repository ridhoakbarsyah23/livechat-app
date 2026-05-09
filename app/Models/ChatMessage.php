<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $table = 'chat_messages';

    protected $fillable = [
        'chat_session_id',
        'sender',
        'message'
    ];

    /**
     * RELATION SESSION
     */
    public function session()
    {
        return $this->belongsTo(
            ChatSession::class,
            'chat_session_id'
        );
    }
}