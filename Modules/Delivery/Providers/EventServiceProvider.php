<?php


namespace Modules\Delivery\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'Modules\Delivery\Events\DeliveryStatusChanged' => [
            'Modules\Delivery\Listeners\DeliveryStatusChangedCampaigns',
        ],
        'Modules\Delivery\Events\TransactionUpdated' => [
            'Modules\Delivery\Listeners\UpdateTransactions',
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
      
        parent::boot();
        //
    }

    public function shouldDiscoverEvents()
    {
        return true;
    }
}