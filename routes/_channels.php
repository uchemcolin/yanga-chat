<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;
use App\Models\Room;

// Auth for presence channels
//Broadcast::channel('room.{roomId}', function ($user, $roomId) {
Broadcast::channel('presence-room.{roomId}', function ($user, $roomId) {

    Log::info('🔐 Channel auth attempt', [
        'user_id' => $user->id,
        'user_name' => $user->name,
        'room_id' => $roomId,
        'time' => now()->toDateTimeString()
    ]);

    // Check if room exists
    $room = Room::find($roomId);
    
    if (!$room) {
        return false; // Room doesn't exist, don't let them in
    }
    
    // Return user info that will be visible to others
    return [
        'id' => $user->id,
        'name' => $user->name,
        'avatar' => '🟢', // We'll use emoji for now
        'typing' => false
    ];
});