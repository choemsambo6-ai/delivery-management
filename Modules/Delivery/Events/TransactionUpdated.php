<?php

namespace Modules\Delivery\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Delivery\Entities\Delivery;

class TransactionUpdated
{
    use SerializesModels;
    public $Delivery;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Delivery $Delivery)
    {
        $this->Delivery = $Delivery;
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
