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

class _PrivateMessageSent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */

    public function __construct(PrivateMessage $message)
    {
        $this->message = $message->load('sender');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    /**
     * THIS IS THE MAGIC! Private Channel for the receiver only!
     */
    public function broadcastOn()
    {
        // Create a channel that ONLY the receiver can listen to
        //return new PrivateChannel('private-message.' . $this->message->receiver_id);
        return new PrivateChannel('message.' . $this->message->receiver_id);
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
            'time_ago' => $this->message->created_at->diffForHumans(),
            'time_formatted' => $this->message->created_at->format('g:i A'),
            'sender' => [
                'id' => $this->message->sender->id,
                'name' => $this->message->sender->name,
            ],
            'is_read' => $this->message->is_read
        ];
    }
}
