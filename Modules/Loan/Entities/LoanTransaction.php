<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Entities\PaymentDetail;
use Modules\User\Entities\User;

class LoanTransaction extends Model
{
    protected $fillable = [
        'id',
        'loan_id',
        'created_by_id',
        'branch_id',
        'payment_detail_id',
        'name',
        'amount',
        'credit',
        'debit',
        'principal_repaid_derived',
        'interest_repaid_derived',
        'fees_repaid_derived',
        'penalties_repaid_derived',
        'loan_transaction_type_id',
        'reversed',
        'reversible',
        'submitted_on',
        'due_date',
        'created_on',
        'status',
        'reference',
        'gateway_id',
        'description',
        'payment_gateway_data',
        'online_transaction',
        'created_at',
        'updated_at',
        'unpost_transaction',
        'is_allow_approval',
    ];

    public $table = 'loan_transactions';

    public function payment_detail()
    {
        return $this->hasOne(PaymentDetail::class, 'id', 'payment_detail_id');
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    // public function loan()
    // {
    //     return $this->hasOne(Loan::class, 'id', 'loan_id');
    // }
    public function client()
    {
        return $this->hasOne(Client::class, 'id', 'client_id');
    }

    public function created_by()
    {
        return $this->hasOne(User::class, 'id', 'created_by_id');
    }
}
