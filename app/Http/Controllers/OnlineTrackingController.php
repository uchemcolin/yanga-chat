<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class OnlineTrackingController extends Controller
{
    /**
     * Send heartbeat to indicate user is online
     */
    public function heartbeat(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|integer',
            'user_id' => 'required|integer',
            'user_name' => 'required|string'
        ]);
        
        $roomId = $validated['room_id'];
        $userId = $validated['user_id'];
        $userName = $validated['user_name'];
        
        // Store user in cache for this room (expires in 40 seconds)
        $userKey = "room_{$roomId}_user_{$userId}";
        Cache::put($userKey, [
            'id' => $userId,
            'name' => $userName,
            'last_seen' => now()->timestamp
        ], now()->addSeconds(40));
        
        // Get all active users in this room
        $users = [];
        
        // Get all cache keys
        $keys = Cache::get('room_keys', []);
        
        foreach ($keys as $key) {
            if (str_starts_with($key, "room_{$roomId}_user_")) {
                $userData = Cache::get($key);
                if ($userData && $userData['last_seen'] > now()->subSeconds(35)->timestamp) {
                    $users[] = $userData;
                }
            }
        }
        
        // Store the key for future iteration if not already stored
        if (!in_array($userKey, $keys)) {
            $keys[] = $userKey;
            Cache::put('room_keys', $keys, now()->addMinutes(5));
        }
        
        return response()->json([
            'success' => true,
            'users' => $users
        ]);
    }

    /**
     * User left the room
     */
    public function left(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|integer',
            'user_id' => 'required|integer'
        ]);
        
        $userKey = "room_{$validated['room_id']}_user_{$validated['user_id']}";
        Cache::forget($userKey);
        
        return response()->json(['success' => true]);
    }
}