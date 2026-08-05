<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class PaymentTransactionDetail extends Model
{
    protected $fillable = [];
    public $table = "payment_transactions_details";

    
   
}
