<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RefreshQrCode implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    protected $scheduleId;
    public function __construct($scheduleId)
    {
        $this->scheduleId = $scheduleId;
    }

    public function broadcastOn()
    {
        return new Channel('schedule.' . $this->scheduleId);
    }

    public function broadcastAs()
    {
        return 'qr-code.updated';
    }

    public function broadcastWith()
    {
        return [
            'schedule_id' => $this->scheduleId,
        ];
    }
}
