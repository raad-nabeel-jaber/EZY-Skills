<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user;
    public $chatRoom;

    public function __construct($message, $user, $chatRoom = null)
    {
        $this->message = $message;
        $this->user = $user;
        $this->chatRoom = $chatRoom;
    }

    public function broadcastOn(): array
    {
        $channels = [];
        
        $channels[] = new Channel('app');
        
        if ($this->chatRoom) {
            $channels[] = new PrivateChannel('chat-room.' . $this->chatRoom);
        }
        
        $channels[] = new PrivateChannel('user.' . $this->user->id);
        
        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'new.message';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
            'chat_room' => $this->chatRoom,
            'timestamp' => now()->toISOString(),
        ];
    }
}
