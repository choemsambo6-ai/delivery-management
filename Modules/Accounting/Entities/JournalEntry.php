<?php

namespace Modules\Accounting\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Branch\Entities\Branch;
use Modules\User\Entities\User;

class JournalEntry extends Model
{
    protected $table = 'journal_entries';

    protected $fillable = [
        'id',
        'created_by_id',
        'transaction_number',
        'payment_detail_id',
        'branch_id',
        'currency_id',
        'chart_of_account_id',
        'transaction_type',
        'transaction_sub_type',
        'name',
        'date',
        'month',
        'year',
        'reference',
        'client_id',
        'supplier_id',
        'debit',
        'credit',
        'balance',
        'active',
        'reversed',
        'reversible',
        'manual_entry',
        'receipt',
        'notes',
        'created_at',
        'updated_at',
        'auto_num',
        'batch_number',
        'unpost_transaction',
    ];

    public function chart_of_account()
    {
        return $this->hasOne(ChartOfAccount::class, 'id', 'chart_of_account_id');
    }

    public function branch()
    {
        return $this->hasOne(Branch::class, 'id', 'branch_id');
    }

    public function supplier()
    {
        return $this->hasOne(Supplier::class, 'id', 'supplier_id');
    }

    public function created_by()
    {
        return $this->hasOne(User::class, 'id', 'created_by_id');
    }
}
