<?php

use Modules\Accounting\Entities\DenoCashTransaction;

if (! function_exists('record_accounting_record')) {
    function record_accounting_record($amount, $debit, $credit, $transaction_type) {}
}
if (! function_exists('get_denocaskh')) {
    function get_denocaskh($denoid, $branch_id, $loan_officer_id, $end_date)
    {
        if ($loan_officer_id != 'All') {
            $denocash = DenoCashTransaction::join('deno_type', 'deno_cash_transaction.deno_id', 'deno_type.id')
                ->selectRaw('
                  deno_cash_transaction.deno_amount,
                  deno_type.id,
                  deno_type.ccy,
                  deno_cash_transaction.qty_amount,
                  deno_cash_transaction.user_id,
                  deno_cash_transaction.branch_id,
                  deno_cash_transaction.date,
                  deno_cash_transaction.deno_id
            ')
                ->where('deno_cash_transaction.date', $end_date)
                ->where('deno_cash_transaction.user_id', $loan_officer_id)
                ->where('deno_cash_transaction.branch_id', $branch_id)
                ->where('deno_type.id', $denoid)
                ->where('deno_type.ccy', '2')
                ->first();

        } else {
            $denocash = DenoCashTransaction::join('deno_type', 'deno_cash_transaction.deno_id', 'deno_type.id')
                ->selectRaw('
                  deno_cash_transaction.deno_amount,
                  deno_type.id,
                  deno_type.ccy,
                  deno_cash_transaction.qty_amount,
                  deno_cash_transaction.user_id,
                  deno_cash_transaction.branch_id,
                  deno_cash_transaction.date,
                  deno_cash_transaction.deno_id
            ')
                ->where('deno_cash_transaction.date', $end_date)
                ->where('deno_cash_transaction.branch_id', $branch_id)
                ->where('deno_type.id', $denoid)
                ->where('deno_type.ccy', '2')
                ->first();
        }

        return $denocash;
    }
}
if (! function_exists('get_denocasusd')) {
    function get_denocasusd($denoid, $branch_id, $loan_officer_id, $end_date)
    {
        if ($loan_officer_id != 'All') {
            $denocash = DenoCashTransaction::join('deno_type', 'deno_cash_transaction.deno_id', 'deno_type.id')
                ->selectRaw('
                deno_cash_transaction.deno_amount,
                deno_type.id,
                deno_type.ccy,
                deno_cash_transaction.qty_amount,
                deno_cash_transaction.user_id,
                deno_cash_transaction.branch_id,
                deno_cash_transaction.date,
                deno_cash_transaction.deno_id
            ')
                ->where('deno_cash_transaction.date', $end_date)
                ->where('deno_cash_transaction.user_id', $loan_officer_id)
                ->where('deno_cash_transaction.branch_id', $branch_id)
                ->where('deno_type.id', $denoid)
                ->where('deno_type.ccy', '1')
                ->first();

        } else {
            $denocash = DenoCashTransaction::join('deno_type', 'deno_cash_transaction.deno_id', 'deno_type.id')
                ->selectRaw('
                deno_cash_transaction.deno_amount,
                deno_type.id,
                deno_type.ccy,
                deno_cash_transaction.qty_amount,
                deno_cash_transaction.user_id,
                deno_cash_transaction.branch_id,
                deno_cash_transaction.date,
                deno_cash_transaction.deno_id
            ')
                ->where('deno_cash_transaction.date', $end_date)
                ->where('deno_cash_transaction.branch_id', $branch_id)
                ->where('deno_type.id', $denoid)
                ->where('deno_type.ccy', '1')
                ->first();

        }

        return $denocash;
    }
}
if (! function_exists('get_total_deno')) {
    function get_total_deno($branch_id, $loan_officer_id, $end_date, $ccy)
    {
        if ($loan_officer_id != 'All') {
            $denototal = DenoCashTransaction::join('deno_type', 'deno_cash_transaction.deno_id', 'deno_type.id')
                ->selectRaw('sum(deno_cash_transaction.deno_amount) as total,
                sum(deno_cash_transaction.qty_amount) as totalqty')
                ->where('deno_cash_transaction.date', $end_date)
                ->where('deno_cash_transaction.user_id', $loan_officer_id)
                ->where('deno_cash_transaction.branch_id', $branch_id)
                ->where('deno_type.ccy', $ccy)
                ->first();

        } else {
            $denototal = DenoCashTransaction::join('deno_type', 'deno_cash_transaction.deno_id', 'deno_type.id')
                ->selectRaw('sum(deno_cash_transaction.deno_amount) as total,
                sum(deno_cash_transaction.qty_amount) as totalqty')
                ->where('deno_cash_transaction.date', $end_date)
                ->where('deno_cash_transaction.branch_id', $branch_id)
                ->where('deno_type.ccy', $ccy)
                ->first();

        }

        return $denototal;
    }
}
