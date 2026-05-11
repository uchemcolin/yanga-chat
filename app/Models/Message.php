<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    //
    protected $fillable = ['room_id', 'user_id', 'message'];

    // A message belongs to a room
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // A message belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
