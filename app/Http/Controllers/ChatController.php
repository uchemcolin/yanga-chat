<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Events\MessageSent;
use App\Models\Room;
use App\Models\Message;

class ChatController extends Controller
{
    //
    /**
     * Show chat page with all rooms
     */
    public function index()
    {
        // Get all rooms with their latest message
        $rooms = Room::with('latestMessage')->get();
        
        // Get first room (General) as default
        $currentRoom = $rooms->first();
        
        // Get messages for the current room
        $messages = Message::where('room_id', $currentRoom->id)
                          ->with('user')
                          ->latest()
                          ->take(50)
                          ->get()
                          ->reverse(); // Show oldest first
        
        return view('chat', [
            'rooms' => $rooms,
            'currentRoom' => $currentRoom,
            'messages' => $messages
        ]);
    }

    /**
     * Get messages for a specific room
     */
    public function getMessages(Room $room)
    {
        $messages = Message::where('room_id', $room->id)
                          ->with('user')
                          ->latest()
                          ->take(50)
                          ->get()
                          ->reverse();
        
        // Add time ago format
        foreach ($messages as $message) {
            $message->time_ago = $message->created_at->diffForHumans();
            $message->time_formatted = $message->created_at->format('g:i A');
        }
        
        return response()->json([
            'room' => $room,
            'messages' => $messages
        ]);
    }

    /**
     * Send a message to a room
     */
    public function sendMessage(Request $request)
    {
        // Validate
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'message' => 'required|string|max:1000'
        ]);

        // Save to database
        $message = Message::create([
            'room_id' => $request->room_id,
            'user_id' => auth()->id(),
            'message' => $request->message
        ]);

        // Load user relationship
        $message->load('user');

        // Add formatted time
        $message->time_ago = $message->created_at->diffForHumans();
        $message->time_formatted = $message->created_at->format('g:i A');

        Log::info('Broadcasting message', [
            'room_id' => $message->room_id,
            'user_id' => auth()->id(),
            'message_id' => $message->id
        ]);


        try {
            // Broadcast to others
            broadcast(new MessageSent($message))->toOthers();
            Log::info('Broadcast SUCCESSFUL');
        } catch (\Exception $e) {
            Log::error('Broadcast FAILED: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Switch to a different room
     */
    public function switchRoom(Room $room)
    {
        $messages = Message::where('room_id', $room->id)
                          ->with('user')
                          ->latest()
                          ->take(50)
                          ->get()
                          ->reverse();
        
        // Format times
        foreach ($messages as $message) {
            $message->time_ago = $message->created_at->diffForHumans();
            $message->time_formatted = $message->created_at->format('g:i A');
        }
        
        return response()->json([
            'room' => $room,
            'messages' => $messages
        ]);
    }
}
