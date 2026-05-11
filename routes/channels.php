<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;
use App\Models\Room;

Log::info('🚀 channels.php loaded at ' . now());

Broadcast::channel('presence-room.{roomId}', function ($user, $roomId) {
    Log::info('🔐 Presence channel auth attempt START', [
        'user_id' => $user->id ?? 'null',
        'user_name' => $user->name ?? 'null',
        'room_id' => $roomId,
        'time' => now()->toDateTimeString(),
        'session_id' => session()->getId(),
        'url' => request()->fullUrl(),
        'method' => request()->method()
    ]);

    // Check if room exists
    try {
        $room = Room::find($roomId);
        
        if (!$room) {
            Log::warning('❌ Room not found', ['room_id' => $roomId]);
            return false;
        }
        
        Log::info('✅ Room found', ['room' => $room->name]);
        
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'avatar' => '🟢',
        ];
        
        Log::info('✅ Presence auth successful', [
            'user' => $user->name, 
            'room' => $roomId,
            'user_data' => $userData
        ]);
        
        return $userData;
        
    } catch (\Exception $e) {
        Log::error('❌ Exception in channel auth', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return false;
    }
});

// Auth for private channels - THIS IS CRITICAL!
Broadcast::channel('private-message.{userId}', function ($user, $userId) {
    // Only the user with this ID can listen to their private channel
    return (int) $user->id === (int) $userId;
});