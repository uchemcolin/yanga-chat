<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message->load('user');
    }

    public function broadcastOn()
    {
        // Each room has its own channel
        return new Channel('room.' . $this->message->room_id);

        // CHANGE THIS: from Channel to PresenceChannel
        //return new PresenceChannel('room.' . $this->message->room_id);
        //return new PresenceChannel('room.' . $this->message->room_id);
        //return new Channel('room.' . $this->message->room_id);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->message,
            'time_ago' => $this->message->created_at->diffForHumans(),
            'time_formatted' => $this->message->created_at->format('g:i A'),
            'user' => [
                'id' => $this->message->user->id,
                'name' => $this->message->user->name,
            ],
            'room_id' => $this->message->room_id
        ];
    }
}
