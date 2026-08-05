<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [];

    public $table = 'payment_methods';
}
