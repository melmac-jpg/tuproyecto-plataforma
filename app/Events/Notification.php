<?php

namespace App\Events;

use App\Events\Event;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

use Auth;

use App\RegistroSesion;
use App\Models\mongodb\Notificacion as MDBNotificacion;

class Notification extends Event implements ShouldBroadcast
{
    use SerializesModels;

    public $title;
    public $content;
    public $institution;
    public $type;
    public $image;
    public $url;
    public $receivedBy;
    public $deliveredBy;

    /**
     * Create a new event instance.
     * Type 1 - General, 2 - Solicitud contacto
     * @return void
     */
    public function __construct(Array $data)
    {
        // Default values
        $this->institution = RegistroSesion::getInstitution();
        $this->image = RegistroSesion::getInstitutionImg();
        $this->type = MDBNotificacion::getType('general');
        $this->deliveredBy = Auth::user()->codigo_usuario;

        // Set parameters required
        $this->title = $data['title'];
        $this->content = $data['content'];

        // Set image if exist
        if(isset($data['image'])) {
            $this->content = $data['image'];
        }

        // Set url if exist
        if(isset($data['url'])) {
            $this->url = $data['url'];
        }

        // Set type if exist
        if(isset($data['type'])) {
            $this->type = $data['type'];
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
