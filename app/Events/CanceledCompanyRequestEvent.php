<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CanceledCompanyRequestEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $payload, $userIDS;

    /**
     * Create a new event instance.
     */
    public function __construct($payload, $userIDS = [])
    {
        $this->payload = $payload;
        $this->userIDS = $userIDS;
    }

    /**
     * The model event's broadcast name.
     */
    public function broadcastAs()
    {
        return 'event';
    }

    /**
     * Get the data to broadcast for the model.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith()
    {
        return [
            'type' => 'company_request',
            'message' => 'Company - Request Canceled',
            'data' => $this->payload,
            'broadCasterID' => auth()->user()->id,
            'for' => $this->userIDS
        ];
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('record_update_notifications'),
        ];
    }
}
