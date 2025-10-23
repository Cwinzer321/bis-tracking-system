<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ViolationAlert implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $violation;

    /**
     * Create a new event instance.
     */
    public function __construct($violation)
    {
        $this->violation = $violation;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('violation-alerts'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'violation.alert';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->violation['id'],
            'driver_id' => $this->violation['driver_id'],
            'violation_type' => $this->violation['violation_type'],
            'zone_id' => $this->violation['zone_id'],
            'zone_name' => $this->violation['zone_name'],
            'duration_minutes' => $this->violation['duration_minutes'],
            'severity' => $this->violation['severity'],
            'status' => $this->violation['status'],
            'reason' => $this->violation['reason'],
            'created_at' => $this->violation['created_at'],
            'location' => $this->violation['location'] ?? null,
        ];
    }
}
