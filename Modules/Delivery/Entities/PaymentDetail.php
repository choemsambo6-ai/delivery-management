<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    protected $fillable = [];

    public $table = 'payment_details';

    public $timestamps = false;
}
