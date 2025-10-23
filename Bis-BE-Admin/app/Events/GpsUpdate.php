<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GpsUpdate implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $location;

    /**
     * Create a new event instance.
     */
    public function __construct($location)
    {
        $this->location = $location;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('gps-updates'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'gps.update';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'driver_id' => $this->location['driver_id'],
            'latitude' => $this->location['latitude'],
            'longitude' => $this->location['longitude'],
            'is_moving' => $this->location['is_moving'],
            'speed' => $this->location['speed'],
            'heading' => $this->location['heading'],
            'timestamp' => $this->location['timestamp'],
            'address' => $this->location['address'],
            'zone_id' => $this->location['zone_id'],
            'zone_name' => $this->location['zone_name'],
            'is_restricted_zone' => $this->location['is_restricted_zone'],
        ];
    }
}
