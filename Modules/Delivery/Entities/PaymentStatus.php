<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentStatus extends Model
{
    protected $fillable = [];

    public $table = 'payment_status';
}
