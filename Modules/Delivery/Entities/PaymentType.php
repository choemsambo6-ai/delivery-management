<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentType extends Model
{
    protected $fillable = [];

    public $table = 'payment_types';
}
