<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    //
    protected $fillable = ['name', 'description', 'icon'];

    // A room has many messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Get the latest message in this room (for preview)
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }
}
