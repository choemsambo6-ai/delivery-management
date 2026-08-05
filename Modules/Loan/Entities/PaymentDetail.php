<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    protected $fillable = [];
    public $table = "payment_details";
    public $timestamps = false;
}
