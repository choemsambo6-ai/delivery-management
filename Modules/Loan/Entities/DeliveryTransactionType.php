<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class DeliveryTransactionType extends Model
{
    protected $fillable = [];
    public $table = "delivery_transaction_types";
    public $timestamps = false;
}
