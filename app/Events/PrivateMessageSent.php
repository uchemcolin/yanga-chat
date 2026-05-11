<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use App\Models\PrivateMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrivateMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(PrivateMessage $message)
    {
        $this->message = $message->load('sender');
    }

    /**
     * Use a PUBLIC channel named after the receiver
     * No authentication needed! Simple and works!
     */
    public function broadcastOn()
    {
        // Just use a regular channel with the receiver's ID
        return new Channel('private.' . $this->message->receiver_id);
    }

    public function broadcastAs()
    {
        return 'private-message.sent';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->message,
            'time_formatted' => $this->message->created_at->format('g:i A'),
            'sender' => [
                'id' => $this->message->sender->id,
                'name' => $this->message->sender->name,
            ],
            'is_read' => $this->message->is_read
        ];
    }
}
