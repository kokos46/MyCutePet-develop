<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PlayerDataUpdated implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public array $payload;
    private int $userId;

    public function __construct(int $userId, array $data)
    {
        $this->userId = $userId;
        $this->payload = $data;
    }

    // Канал для PrivateChannel
    public function broadcastOn(): array
    {
        return [
            new Channel('user.' . $this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'stats.updated';
    }
}
