<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class LoanRepaymentSchedule extends Model
{
    protected $fillable = ['id',
        'created_by_id',
        'num_days',
        'over_num_days',
        'name_days',
        'loan_id',
        'paid_by_date',
        'from_date',
        'orig_from_date',
        'due_date',
        'orig_due_date',
        'installment',
        'principal',
        'principal_repaid_derived',
        'principal_written_off_derived',
        'interest',
        'interest_repaid_derived',
        'interest_written_off_derived',
        'interest_waived_derived',
        'fees',
        'fees_repaid_derived',
        'fees_written_off_derived',
        'fees_waived_derived',
        'penalties',
        'penalties_repaid_derived',
        'penalties_written_off_derived',
        'penalties_waived_derived',
        'total_due',
        'principal_redue',
        'balance',
        'month',
        'year',
        'step',
        'created_at',
        'updated_at',
        'orig_loan_id',
        'branch_id'];

    public $table = 'loan_repayment_schedules';

    public function loan()
    {
        return $this->hasOne(Loan::class, 'id', 'loan_id');
    }
}
