<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivateMessage extends Model
{
    //
    protected $fillable = ['sender_id', 'receiver_id', 'message', 'is_read'];

    // Who sent this message?
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Who received this message?
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Mark message as read
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }
}
