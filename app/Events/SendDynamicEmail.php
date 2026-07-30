<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendDynamicEmail
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $recipient;
    public $templateKey;
    public $data;

    /**
     * Create a new event instance.
     */
    public function __construct(string $recipient, string $templateKey, array $data = [])
    {
        $this->recipient = $recipient;
        $this->templateKey = $templateKey;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
