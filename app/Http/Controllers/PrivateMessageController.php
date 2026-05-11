<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PrivateMessage;
use App\Events\PrivateMessageSent;

class PrivateMessageController extends Controller
{
    //
    /**
     * Show private messages page
     */
    public function index()
    {
        // Get ALL users except myself
        $allUsers = User::where('id', '!=', auth()->id())
                        ->orderBy('name')
                        ->get();
        
        // Get users I've chatted with (for previews)
        $chatPartners = auth()->user()->getChatPartners();
        
        // Create a collection of users with latest message preview
        $usersWithPreview = $allUsers->map(function($user) use ($chatPartners) {
            // Check if we've chatted with this user before
            $existingPartner = $chatPartners->firstWhere('id', $user->id);
            
            if ($existingPartner) {
                // Get the latest message between us
                $latestMessage = PrivateMessage::where(function($query) use ($user) {
                        $query->where('sender_id', auth()->id())
                              ->where('receiver_id', $user->id);
                    })
                    ->orWhere(function($query) use ($user) {
                        $query->where('sender_id', $user->id)
                              ->where('receiver_id', auth()->id());
                    })
                    ->latest()
                    ->first();
                
                if ($latestMessage) {
                    $preview = ($latestMessage->sender_id == auth()->id() ? 'You: ' : $user->name . ': ') 
                             . substr($latestMessage->message, 0, 30);
                    if (strlen($latestMessage->message) > 30) $preview .= '...';
                    
                    $user->preview = $preview;
                    $user->has_chatted = true;
                } else {
                    $user->preview = 'Click to start chatting';
                    $user->has_chatted = false;
                }
            } else {
                $user->preview = 'Click to start chatting';
                $user->has_chatted = false;
            }
            
            // Check for unread messages
            $unreadCount = PrivateMessage::where('sender_id', $user->id)
                                         ->where('receiver_id', auth()->id())
                                         ->where('is_read', false)
                                         ->count();
            $user->unread_count = $unreadCount;
            
            return $user;
        });
        
        // Sort: users with unread first, then with chat history, then alphabetically
        $sortedUsers = $usersWithPreview->sortByDesc(function($user) {
            return ($user->unread_count > 0 ? 3 : 0) + 
                   ($user->has_chatted ? 1 : 0);
        });
        
        // Get the first user as selected (or first with unread)
        $selectedUser = $sortedUsers->first();
        $messages = [];
        
        if ($selectedUser) {
            $messages = $this->getMessagesBetween(auth()->id(), $selectedUser->id);
            
            // Mark messages as read for the selected user
            PrivateMessage::where('sender_id', $selectedUser->id)
                ->where('receiver_id', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }
        
        return view('private-chat', [
            'users' => $sortedUsers,
            'selectedUser' => $selectedUser,
            'messages' => $messages
        ]);
    }

    /**
     * Get messages between two users
     */
    public function getMessages(User $user)
    {
        $messages = $this->getMessagesBetween(auth()->id(), $user->id);
        
        // Mark messages as read
        PrivateMessage::where('sender_id', $user->id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return response()->json([
            'user' => $user,
            'messages' => $messages
        ]);
    }

    /**
     * Send a private message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000'
        ]);

        // Create the message
        $message = PrivateMessage::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'is_read' => false
        ]);

        // Load sender relationship
        $message->load('sender');

        // Broadcast to the receiver only!
        broadcast(new PrivateMessageSent($message));

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Helper function to get messages between two users
     */
    private function getMessagesBetween($user1, $user2)
    {
        return PrivateMessage::where(function($query) use ($user1, $user2) {
                $query->where('sender_id', $user1)
                      ->where('receiver_id', $user2);
            })
            ->orWhere(function($query) use ($user1, $user2) {
                $query->where('sender_id', $user2)
                      ->where('receiver_id', $user1);
            })
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($message) {
                $message->time_formatted = $message->created_at->format('g:i A');
                return $message;
            });
    }
}
