<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatBot extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'role',
        'message',
        'context',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    /**
     * Get the user that owns the chat message
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get messages for a specific session
     */
    public function scopeForSession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    /**
     * Scope to get conversation history ordered by creation time
     */
    public function scopeConversationHistory($query, $sessionId)
    {
        return $query->forSession($sessionId)->orderBy('created_at', 'asc');
    }
}
