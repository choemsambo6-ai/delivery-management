<?php

namespace Modules\Savings\Listeners;

class UpdateTransactions
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $savings = $event->savings;
        $balance = 0;
        foreach ($savings->transactions as $savings_transaction) {
            $balance = $balance - $savings_transaction->debit + $savings_transaction->credit;
            $savings_transaction->balance = $balance;
            $savings_transaction->save();
        }
        $savings->balance_derived = $balance;
        $savings->save();
    }
}
