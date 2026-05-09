<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    protected $table = 'chat_sessions';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'status'
    ];

    /**
     * RELATION MESSAGE
     */
    public function messages()
    {
        return $this->hasMany(
            ChatMessage::class,
            'chat_session_id'
        );
    }
}