<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentTransactionDetail extends Model
{
    protected $fillable = [];

    public $table = 'payment_transactions_details';
}
