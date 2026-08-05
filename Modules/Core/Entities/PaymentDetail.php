<?php

namespace Modules\Core\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    protected $table = 'payment_details';

    protected $fillable = [
        'id',
        'created_by_id',
        'payment_type_id',
        'transaction_type',
        'amount_usd',
        'amount_khr',
        'penalty_usd',
        'penalty_khr',
        'buy_rate',
        'sale_rate',
        'reference',
        'cheque_number',
        'receipt',
        'account_number',
        'bank_name',
        'routing_code',
        'description',
        'collect_by_id',
        'created_at',
        'updated_at',
    ];

    public function payment_type()
    {
        return $this->hasOne(PaymentType::class, 'id', 'payment_type_id');
    }
}
