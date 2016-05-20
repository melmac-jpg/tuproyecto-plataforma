<?php

namespace App\Events;

use App\Events\Event;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class Notification extends Event implements ShouldBroadcast
{
    use SerializesModels;

    public $title;
    public $content;
    public $image;
    public $receivedBy;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Array $data)
    {
        // Set parameters required
        $this->title = $data['title'];
        $this->content = $data['content'];
        
        // Set image if exist
        if(isset($data['image'])) {
            $this->content = $data['image'];
        }

        // Set receivedBy if exist
        if(isset($data['receivedBy'])) {
            $this->receivedBy = $data['receivedBy'];
        }
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return ['notification-channel'];
    }
}
