<?php

namespace Modules\Delivery\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Delivery\Entities\Delivery;

class DeliveryStatusChanged
{
    use SerializesModels;
    public $Delivery;
    public $previous_status;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Delivery $Delivery, $previous_status = '')
    {
        $this->Delivery = $Delivery;
        $this->previous_status = $previous_status;
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return [];
    }
}
