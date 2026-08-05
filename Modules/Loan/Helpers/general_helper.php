<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/23/19
 * Time: 3:22 PM
 */

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Kreait\Firebase\Messaging\Notification;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Asset\Entities\Asset;
use Modules\Asset\Entities\AssetDepreciation;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientRelationship;
use Modules\Expense\Entities\Expense;
use Modules\Delivery\Entities\Delivery;
use Modules\Delivery\Entities\DeliveryPaymentPickup;
use Modules\Delivery\Entities\DeliveryTransaction;
use Modules\Delivery\Entities\DeliveryTransactionCommission;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanRepaymentSchedule;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Inventory\Entities\Product;
use Modules\Inventory\Entities\ProductWarehouse;
use Modules\Inventory\Entities\Purchase;
use Modules\Loan\Entities\QrcodeBlankItem;
use Modules\Inventory\Entities\Sale;
use Modules\Inventory\Entities\Transfer;
use Modules\Inventory\Entities\Unit;
use Modules\Inventory\Entities\Warehouse;
use Modules\Loan\Services\FirebaseService;
use Modules\Payroll\Entities\ContractModel;
use Modules\Payroll\Entities\Payroll;
use Modules\Setting\Entities\Setting;
use Modules\User\Entities\User;

if (! function_exists('determine_period_interest_rate')) {

    /**
     * @param  int  $days_in_year
     * @param  int  $days_in_month
     * @param  int  $weeks_in_year
     * @param  int  $weeks_in_month
     * @return float
     */
    function determine_period_interest_rate($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {

        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == 'days') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate / 7;
            }
        }
        if ($repayment_frequency_type == 'weeks') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $weeks_in_month;
            }
            if ($interest_rate_type == 'day') {

                $interest_rate = $interest_rate * 7;
            }
            if ($interest_rate_type == null) {
                $interest_rate = $interest_rate / 7;
            }
        }
        if ($repayment_frequency_type == 'months') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / 12;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $weeks_in_month;
            }
            if ($interest_rate_type == 'week') {

                $interest_rate = $interest_rate * $weeks_in_month;
            }
            if ($interest_rate_type == 'day') {

                $interest_rate = $interest_rate * $days_in_month;
            }
        }
        if ($repayment_frequency_type == 'years') {
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate * 12;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_year;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_year;
            }
        }

        return $interest_rate * $repayment_frequency / 100;
    }
}
if (! function_exists('determine_period_interest_rate_equal_installments_days')) {
    function determine_period_interest_rate_equal_installments_days($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {

        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == 'days') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate / 7;
            }
        }
        if ($repayment_frequency_type == 'weeks') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $weeks_in_month;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * 7;
            }
        }
        if ($repayment_frequency_type == 'months') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / 12;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_month;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_month;
            }
        }
        if ($repayment_frequency_type == 'years') {
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_year;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_year;
            }
        }

        return $interest_rate * $repayment_frequency / 100;
    }
}
if (! function_exists('determine_period_interest_rate_equal_installments')) {
    function determine_period_interest_rate_equal_installments($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {

        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == 'days') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate / 7;
            }
        }
        if ($repayment_frequency_type == 'weeks') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $weeks_in_month;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * 7;
            }
        }
        if ($repayment_frequency_type == 'months') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / 12;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_month;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_month;
            }
        }
        if ($repayment_frequency_type == 'years') {
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_year;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_year;
            }
        }

        return $interest_rate * $repayment_frequency / 100;
    }
}
if (! function_exists('determine_period_fee_installments_days')) {
    function determine_period_fee_installments_days($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {

        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == 'days') {
            $interest_rate = $interest_rate / $days_in_month;
        }
        if ($repayment_frequency_type == 'weeks' && $repayment_frequency == 2) {
            $interest_rate = $interest_rate / 14;
        }
        if ($repayment_frequency_type == 'weeks' && $repayment_frequency == 1) {
            $interest_rate = $interest_rate / 7;
        }
        if ($repayment_frequency_type == 'months') {

            $interest_rate = $interest_rate / $days_in_month;

        }

        return $interest_rate;
    }
}
if (! function_exists('determine_period_interest_rate_equal_principal_payments')) {
    function determine_period_interest_rate_equal_principal_payments($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {

        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == 'days') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate / 7;
            }
        }
        if ($repayment_frequency_type == 'weeks') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $weeks_in_month / 7;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * 7;
            }
        }
        if ($repayment_frequency_type == 'months') {
            if ($interest_rate_type == 'year') {
                $interest_rate = $interest_rate / 12 / 30;
            }
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate / $days_in_month;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_month / 7;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_month;
            }
        }
        if ($repayment_frequency_type == 'years') {
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate * 12;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_year;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_year;
            }
        }

        return $interest_rate * $repayment_frequency / 100;
    }
}
if (! function_exists('determine_amortized_payment')) {

    /**
     * @param  $default_interest_rate
     * @param  $repayment_frequency_type
     * @param  $interest_rate_type
     * @param  int  $days_in_year
     * @param  int  $days_in_month
     * @param  int  $weeks_in_year
     * @param  int  $weeks_in_month
     * @return float
     */
    function determine_amortized_payment($interest_rate, $balance, $period)
    {
        if ($interest_rate == 0) {
            return 0;
        } else {
            return ($interest_rate * $balance * pow((1 + $interest_rate), $period)) / (pow((1 + $interest_rate),
                $period) - 1);
        }
    }
}
if (! function_exists('determine_amortized_payment_fee')) {

    /**
     * @param  $default_interest_rate
     * @param  $repayment_frequency_type
     * @param  $interest_rate_type
     * @param  int  $days_in_year
     * @param  int  $days_in_month
     * @param  int  $weeks_in_year
     * @param  int  $weeks_in_month
     * @return float
     */
    function determine_amortized_payment_fee($interest_rate, $balance, $period)
    {

        return ($interest_rate * $balance * pow((1 + $interest_rate), $period)) / (pow((1 + $interest_rate),
            $period) - 1);
    }
}

if (! function_exists('compare_multi_dimensional_array')) {
    function compare_multi_dimensional_array($array1, $array2)
    {
        $result = [];
        foreach ($array1 as $key => $value) {
            if (! is_array($array2) || ! array_key_exists($key, $array2)) {
                $result[$key] = $value;

                continue;
            }
            if (is_array($value)) {
                $recursiveArrayDiff = compare_multi_dimensional_array($value, $array2[$key]);
                if (count($recursiveArrayDiff)) {
                    $result[$key] = $recursiveArrayDiff;
                }

                continue;
            }
            if ($value != $array2[$key]) {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}
if (! function_exists('generate_loan_reference')) {
    function generate_loan_reference($setting_key = '', $id = '')
    {
        $prefix = '';
        if ($setting_key) {
            if ($setting = Setting::where('setting_key', $setting_key)->first()) {
                $prefix = $setting->setting_value;
            }
        }
        if (strlen($id) < 2) {
            $sequence_number = '00'.$id;
        } elseif (strlen($id) < 3) {
            $sequence_number = '0'.$id;
        } else {
            $sequence_number = $id;
        }
        $random_number = uniqid();
        $reference_format = Setting::where('setting_key', 'core.reference_format')->first()->setting_value;
        if ($reference_format == 'Sequence Number') {
            return $prefix.$sequence_number;
        } elseif ($reference_format == 'Random Number') {
            return $prefix.$random_number;
        } elseif ($reference_format == 'YEAR/Sequence Number (SL/2014/001)') {
            return $prefix.date('Y').'/'.$sequence_number;
        } elseif ($reference_format == 'YEAR/MONTH/Sequence Number (SL/2014/08/001)') {
            return $prefix.date('Y').'/'.date('m').'/'.$sequence_number;
        } else {
            return $id;
        }
    }
}
if (! function_exists('generate_clientCode')) {
    function generate_clientCode($setting_key = '', $id = '')
    {
        $prefix = '';
        if ($setting_key) {
            if ($setting = Setting::where('setting_key', $setting_key)->first()) {
                $prefix = $setting->setting_value;
            }
        }
        if (strlen($id) < 2) {
            $sequence_number = '00'.$id;
        } elseif (strlen($id) < 3) {
            $sequence_number = '0'.$id;
        } else {
            $sequence_number = $id;
        }
        $random_number = uniqid();
        $reference_format = Setting::where('setting_key', 'client.reference_format')->first()->setting_value;
        if ($reference_format == 'Sequence Number') {
            return $prefix.$sequence_number;
        } elseif ($reference_format == 'Random Number') {
            return $prefix.$random_number;
        } elseif ($reference_format == 'YEAR/Sequence Number (SL/2014/001)') {
            return $prefix.date('Y').'/'.$sequence_number;
        } elseif ($reference_format == 'YEAR/MONTH/Sequence Number (SL/2014/08/001)') {
            return $prefix.date('Y').'/'.date('m').'/'.$sequence_number;
        } else {
            return $id;
        }
    }
}
if (! function_exists('get_client_relationship')) {
    function get_client_relationship($id)
    {
        $relationship = ClientRelationship::find($id);
        if ($relationship) {
            return $relationship;
        } else {
            return '';
        }
    }
}
if (! function_exists('get_TotalRequiredToClose')) {
    function get_TotalRequiredToClose($id)
    {

        $loan = loan::selectRaw('GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding')
            ->where('id', $id)
            ->where('status', 'active')
            ->first();

        return $loan->total_outstanding;
    }
}

if (! function_exists('get_accounting_notes')) {
    function get_accounting_notes($id)
    {
        $journal_entry = JournalEntry::find($id);

        return $journal_entry->notes;
    }
}
if (! function_exists('get_branchName')) {
    function get_branchName($id)
    {

        $br = Branch::where('id', $id)
            ->where('active', '1')
            ->first();

        if ($br != null) {
            return $br;
        } else {
            return 'All';
        }
        // return $br;
    }
}

if (! function_exists('get_maturityAlert')) {
    function get_maturityAlert($branch_id)
    {
        $data = Loan::join('branches', 'loans.branch_id', 'branches.id')
            ->join('funds', 'loans.fund_id', 'funds.id')
            ->join('loan_purposes', 'loans.loan_purpose_id', 'loan_purposes.id')
            ->join('loan_products', 'loans.loan_product_id', 'loan_products.id')
            ->join('clients', 'loans.client_id', 'clients.id')
            ->leftJoin('users', 'loans.loan_officer_id', 'users.id')
            ->where('loans.status', 'active')
            ->where('loans.branch_id', $branch_id)
            ->whereRaw(DB::raw("GetMatDate(loans.id)<='".date('Y-m-d')."'"))
            ->count();

        return $data;

    }
}
if (! function_exists('get_DisburmentFeeCollection')) {
    function get_DisburmentFeeCollection($loan_id)
    {
        $fee = DB::select("
        
            SELECT  SUM(IFNULL(CREDIT,0)) as CREDIT FROM journal_entries j WHERE j.transaction_type='repayment_at_disbursement' AND j.chart_of_account_id IN(69,135)
            AND j.reference='".$loan_id."' AND j.reversed=0"
        );

        if ($fee) {
            return $fee[0]->CREDIT;
        } else {
            return 0;
        }

    }

}

if (! function_exists('get_maxClientCode')) {
    function get_maxClientCode($branch_id)
    {

        $client_code = DB::select("SELECT MAX(client_code) as codes FROM clients WHERE branch_id='".$branch_id."'");

        return sprintf("%'.04d", $client_code[0]->codes + 1);
    }
}

if (! function_exists('get_clientCode')) {
    function get_clientCode($client_id)
    {
        $client_id = Client::find($client_id);
        if ($client_id) {
            return $client_id;
        }

    }
}

if (! function_exists('get_expense_num')) {
    function get_expense_num($branch_id)
    {
        $Expense = Expense::where('is_active', 1)->where('branch_id', $branch_id)->max('expense_num');

        return $Expense + 1;
    }
}

if (! function_exists('get_journal_entry_num')) {
    function get_journal_entry_num($branch_id, $subTransctionType)
    {
        $journal_entry = JournalEntry::where('branch_id', $branch_id)
            ->where('transaction_sub_type', $subTransctionType)
            ->where('year', date('Y'))
            ->max('auto_jounal_num');

        return $journal_entry + 1;
    }
}
if (! function_exists('get_loan_num')) {
    function get_loan_num($branch_id)
    {
        $loan = Loan::where('status', 'active')->where('branch_id', $branch_id)->max('auto_num');

        return $loan + 1;
    }
}
if (! function_exists('get_dn_num')) {
    function get_dn_num($branch_id)
    {
        $loan = Delivery::where('branch_id', $branch_id)->max('auto_num');

        return $loan + 1;
    }
}
if (! function_exists('getStaffCode')) {
    function getStaffCode()
    {
        $id = User::max('id');

        return $id + 1;
    }
}
if (! function_exists('getLastTransaction')) {
    function getLastTransaction($deliveryId)
    {
        $Amount = DeliveryTransaction::where('delivery_id', $deliveryId)->where('delivery_transaction_type_id', 5)
            ->where('payment_type_id', 1)
            ->get();

        return $Amount;
    }
}

if (! function_exists('getLastTransactionAmount')) {
    function getLastTransactionAmount($deliveryId)
    {
        $Amount = DeliveryTransaction::where('delivery_id', $deliveryId)->where('delivery_transaction_type_id', 5)
            ->where('payment_type_id', 1)
            ->first();

        return $Amount;
    }
}

if (! function_exists('getLastTransactionAmountCompany')) {
    function getLastTransactionAmountCompany($deliveryId)
    {
        $Amount = DeliveryTransaction::where('delivery_id', $deliveryId)->where('delivery_transaction_type_id', 5)
            ->where('payment_type_id', 3)
            ->get();

        return $Amount;
    }
}
if (! function_exists('getLastTransactionAmountShop')) {
    function getLastTransactionAmountShop($deliveryId)
    {
        $Amount = DeliveryTransaction::where('delivery_id', $deliveryId)->where('delivery_transaction_type_id', 5)
            ->where('payment_type_id', 2)
            ->get();

        return $Amount;
    }
}
if (! function_exists('getPaymentByID')) {
    function getPaymentByID($paymentBy)
    {
        $payment = DB::table('payment_types')->where('name', $paymentBy)->first();

        return $payment->id;
    }
}

if (! function_exists('getPaymentBy')) {
    function getPaymentBy($deliveryId)
    {
        if (! empty($deliveryId)) {
            $payment_types = DeliveryTransaction::join('payment_types', 'delivery_transactions.payment_type_id', 'payment_types.id')
                ->where('delivery_transactions.delivery_id', $deliveryId)->where('delivery_transaction_type_id', 5)->first();

            return $payment_types->name;
        } else {
            return '';
        }
    }
}
if (! function_exists('get_delivery_num')) {
    function get_delivery_num($branch_id)
    {
        $delivery = Delivery::where('branch_id', $branch_id)->max('auto_num');

        return $delivery + 1;
    }
}
if (! function_exists('getMaxDNID')) {
    function getMaxDNID($branch_id)
    {
        $delivery = Delivery::where('branch_id', $branch_id)->max('auto_num');

        return $delivery + 1;
    }
}
if (! function_exists('get_client_num')) {
    function get_client_num($branch_id)
    {
        $loan = Client::where('branch_id', $branch_id)->max('auto_num');

        return $loan + 1;
    }
}
if (! function_exists('get_asset_num')) {
    function get_asset_num($branch_id)
    {
        $asset = Asset::where('branch_id', $branch_id)->max('auto_num');
        if (! empty($asset)) {
            return $asset + 1;
        } else {
            return 1;
        }

    }
}

if (! function_exists('get_expenses_note')) {
    function get_expenses_note($acc_id, $date, $reference)
    {
        $Expense = Expense::where('expense_chart_of_account_id', $acc_id)->where('id', $reference)->where('date', $date)->first();
        if ($Expense) {
            return $Expense;
        }

        return '';
    }
}

if (! function_exists('get_maturityDate')) {
    function get_maturityDate($loanid)
    {
        $repayment_penalty = DB::select("
                    SELECT MAX(due_date) as due_date FROM loan_repayment_schedules WHERE loan_id = '".$loanid."'
        ");

        return $repayment_penalty[0]->due_date;
    }
}
if (! function_exists('get_repayment_penalty')) {
    function get_repayment_penalty($loanid, $client_id, $transactiion_date, $branch_id)
    {
        $repayment_penalty = DB::select("
            SELECT SUM(CREDIT) as amount  FROM journal_entries j 
            INNER JOIN loans l ON l.id = j.reference
            WHERE j.transaction_type='Repayment' AND j.chart_of_account_id IN(SELECT `loan_products`.`income_from_penalties_chart_of_account_id` FROM `loan_products` WHERE branch_id='".$branch_id."')  
            AND j.client_id='".$client_id."' AND DATE_FORMAT(j.date,'%Y-%m-%d') = '".$transactiion_date."' AND j.reversed=0
            AND l.id = '".$loanid."'
        ");

        return $repayment_penalty[0]->amount;
    }
}
// Collect Repayment By Co

//    Principal
if (! function_exists('get_repayment_pricipal')) {
    function get_repayment_pricipal($coid, $start_date, $end_date, $branch_id, $currency_id)
    {
        $repayment_principalamount = 0;
        $repayment_principal = LoanTransaction::join('loans', 'loans.id', 'loan_transactions.loan_id')
            ->selectRaw('SUM(loan_transactions.principal_repaid_derived) AS principal_repaid_derived')
            ->where('loans.branch_id', $branch_id)
            ->where('loans.currency_id', $currency_id)
            ->where('loans.loan_officer_id', $coid)
            ->whereIn('loan_transactions.reversed', [0, 2])
            ->whereIn('loan_transactions.loan_transaction_type_id', [2, 25])
            ->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date])
            ->groupBy('loans.loan_officer_id')->first();
        if (empty($repayment_principal)) {
            return $repayment_principalamount = 0;
        } else {
            return $repayment_principalamount = $repayment_principal->principal_repaid_derived;
        }
    }
}

//    Interest
if (! function_exists('get_repayment_interest')) {
    function get_repayment_interest($coid, $start_date, $end_date, $branch_id, $currency_id)
    {
        $repayment_interestamount = 0;
        $repayment_interest = LoanTransaction::join('loans', 'loans.id', 'loan_transactions.loan_id')
            ->selectRaw('SUM(loan_transactions.interest_repaid_derived) AS interest_repaid_derived')
            ->where('loans.branch_id', $branch_id)
            ->where('loans.currency_id', $currency_id)
            ->where('loans.loan_officer_id', $coid)
            ->whereIn('loan_transactions.reversed', [0, 2])
            ->whereIn('loan_transactions.loan_transaction_type_id', [2, 25])
            ->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date])
            ->groupBy('loans.loan_officer_id')->first();
        if (empty($repayment_interest)) {
            return $repayment_interestamount = 0;
        } else {
            return $repayment_interestamount = $repayment_interest->interest_repaid_derived;
        }
    }
}

//    Fee
if (! function_exists('get_repayment_fee')) {
    function get_repayment_fee($coid, $start_date, $end_date, $branch_id, $currency_id)
    {
        $repayment_feeamount = 0;
        $repayment_fee = LoanTransaction::join('loans', 'loans.id', 'loan_transactions.loan_id')
            ->selectRaw('SUM(loan_transactions.fees_repaid_derived) AS fees_repaid_derived')
            ->where('loans.branch_id', $branch_id)
            ->where('loans.currency_id', $currency_id)
            ->where('loans.loan_officer_id', $coid)
            ->whereIn('loan_transactions.reversed', [0, 2])
            ->whereIn('loan_transactions.loan_transaction_type_id', [2, 25])
            ->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date])
            ->groupBy('loans.loan_officer_id')->first();
        if (empty($repayment_fee)) {
            return $repayment_feeamount = 0;
        } else {
            return $repayment_feeamount = $repayment_fee->fees_repaid_derived;
        }
    }
}
//    Fee Disburse
if (! function_exists('get_repayment_fee_dis')) {
    function get_repayment_fee_dis($coid, $start_date, $end_date, $branch_id, $currency_id)
    {
        $repayment_fee_disamount = 0;
        $repayment_fee_dis = JournalEntry::join('loans', 'loans.id', 'journal_entries.reference')
            ->selectRaw('SUM(journal_entries.credit) AS fees_disburse')
            ->where('loans.branch_id', $branch_id)
            ->where('loans.currency_id', $currency_id)
            ->where('loans.loan_officer_id', $coid)
            ->where('journal_entries.transaction_type', 'repayment_at_disbursement')
            ->where('journal_entries.reversed', '0')
            ->whereNotNull('journal_entries.credit')
            ->whereBetween('journal_entries.date', [$start_date, $end_date])
            ->groupBy('loans.loan_officer_id')->first();

        if (empty($repayment_fee_dis)) {
            return $repayment_fee_disamount = 0;
        } else {
            return $repayment_fee_disamount = $repayment_fee_dis->fees_disburse;
        }
    }
}
//    Penalty
if (! function_exists('get_repayment_penalty_co')) {
    function get_repayment_penalty_co($coid, $start_date, $end_date, $branch_id, $currency_id)
    {
        $repayment_penaltyamount = 0;
        $repayment_penalty = JournalEntry::join('loans', 'loans.id', 'journal_entries.reference')
            ->selectRaw('SUM(journal_entries.credit) AS penalty')
            ->where('journal_entries.transaction_type', 'Repayment')
            ->whereIn('journal_entries.chart_of_account_id', [2784, 2792])
            ->where('journal_entries.reversed', '0')
            ->whereBetween('journal_entries.date', [$start_date, $end_date])
            ->where('loans.branch_id', $branch_id)
            ->where('loans.currency_id', $currency_id)
            ->where('loans.loan_officer_id', $coid)
            ->groupBy('loans.loan_officer_id')->first();

        if (empty($repayment_penalty)) {
            return $repayment_penaltyamount = 0;
        } else {
            return $repayment_penaltyamount = $repayment_penalty->penalty;
        }
    }
}

if (! function_exists('get_maturityDate')) {
    function get_maturityDate($loanid)
    {
        $repayment_penalty = DB::select("
                    SELECT MAX(due_date) as due_date FROM loan_repayment_schedules WHERE loan_id = '".$loanid."'
        ");

        return $repayment_penalty[0]->due_date;
    }
}

if (! function_exists('get_maxTrnID')) {
    function get_maxTrnID($loan_id)
    {
        $max_id = DB::table('loan_transactions')->where('loan_id', $loan_id)->where('reversed', 0)->max('id');

        return $max_id;
    }
}

if (! function_exists('get_accountNumber')) {
    function get_accountNumber($reptype, $repkey, $end_date, $branch_id, $currency_id)
    {

        $start_date = '2022-11-01';
        $end_date = $end_date;
        $branch_id = $branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $ChartOfAccount = DB::SELECT("
        SELECT x.id,x.name,x.account_type,
            SUM(debit_usd) AS debit_USD,SUM(credit_usd) AS credit_USD,
            SUM(x.debit_khr) AS debit_KHR,
            SUM(x.credit_khr) AS credit_KHR
                FROM (SELECT
            chart_of_accounts.name,
                    chart_of_accounts.account_type,
                    chart_of_accounts.id,
                    currency_id,
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_USD,            
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_USD,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_KHR,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_KHR,
                    SUM(journal_entries.debit) debit,
                    SUM(journal_entries.credit) credit
        FROM `journal_entries`
        INNER JOIN chart_of_accounts ON chart_of_accounts.id = journal_entries.`chart_of_account_id`
        INNER JOIN `branches` ON branches.id = journal_entries.branch_id
        WHERE journal_entries.reversed=0 and journal_entries.date<='".$end_date."'
        and journal_entries.branch_id = '".$branch_id."'
        and chart_of_accounts.reptype = '".$reptype."'
        and chart_of_accounts.repkey = '".$repkey."'
        and chart_of_accounts.active = 1
        and journal_entries.reversed = 0
        GROUP BY chart_of_accounts.name,currency_id)x
        GROUP BY x.name
        ");

        return $ChartOfAccount;
    }
}

if (! function_exists('get_accountNumber_group')) {
    function get_accountNumber_group($reptype, $repkey, $end_date, $branch_id, $currency_id)
    {

        $start_date = '2022-11-01';
        $end_date = $end_date;
        $branch_id = $branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $ChartOfAccount = DB::SELECT("
        SELECT x.id,x.name,x.account_type,
        SUM(IFNULL(x.debit_usd,0)) AS debit_USD, SUM(IFNULL(credit_usd,0)) AS credit_USD,
        SUM(IFNULL(x.debit_khr,0)) AS debit_KHR,
        SUM(IFNULL(x.credit_khr,0)) AS credit_KHR
                FROM (SELECT
            chart_of_accounts.name,
                    chart_of_accounts.account_type,
                    chart_of_accounts.id,
                    currency_id,
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_USD,            
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_USD,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_KHR,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_KHR,
                    SUM(journal_entries.debit) debit,
                    SUM(journal_entries.credit) credit
        FROM `journal_entries`
        INNER JOIN chart_of_accounts ON chart_of_accounts.id = journal_entries.`chart_of_account_id`
        INNER JOIN `branches` ON branches.id = journal_entries.branch_id
        WHERE journal_entries.reversed=0 and journal_entries.date<='".$end_date."'
        and journal_entries.branch_id = '".$branch_id."'
        and chart_of_accounts.reptype = '".$reptype."'
        and chart_of_accounts.repkey = '".$repkey."'
        and chart_of_accounts.active = 1
        and journal_entries.reversed = 0
        GROUP BY chart_of_accounts.name,currency_id)x
        GROUP BY x.name
        ");

        return $ChartOfAccount;
    }
}

if (! function_exists('get_TotalGroupByAccountNumber')) {
    function get_TotalGroupByAccountNumber($reptype, $end_date, $branch_id, $currency_id)
    {
        $start_date = '2022-11-01';
        $end_date = $end_date;
        $branch_id = $branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $ChartOfAccount = DB::SELECT("
        SELECT x.id,x.name,x.account_type,
            SUM(debit_usd) AS debit_USD,SUM(credit_usd) AS credit_USD,
            SUM(x.debit_khr) AS debit_KHR,
            SUM(x.credit_khr) AS credit_KHR
                FROM (SELECT
            chart_of_accounts.name,
                    chart_of_accounts.account_type,
                    chart_of_accounts.id,
                    currency_id,
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_USD,            
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_USD,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_KHR,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_KHR,
                    SUM(journal_entries.debit) debit,
                    SUM(journal_entries.credit) credit
        FROM `journal_entries`
        INNER JOIN chart_of_accounts ON chart_of_accounts.id = journal_entries.`chart_of_account_id`
        INNER JOIN `branches` ON branches.id = journal_entries.branch_id
        WHERE journal_entries.reversed=0 and journal_entries.date<='".$end_date."'
        and journal_entries.branch_id = '".$branch_id."'
        and chart_of_accounts.reptype = '".$reptype."'     
        and chart_of_accounts.active = 1
        and journal_entries.reversed = 0
        GROUP BY chart_of_accounts.name,currency_id)x
        GROUP BY x.name
        ");

        // $ChartOfAccount = DB::table("chart_of_accounts")
        //     ->leftJoin('journal_entries', function ($join) use ($end_date) {
        //         $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
        //             ->when($end_date, function ($query) use ($end_date) {
        //                 $query->where('journal_entries.created_at', '<=', $end_date);
        //             });
        //     })->leftJoin('branches', function ($join) use ($branch_id) {
        //         $join->on('journal_entries.branch_id', '=', 'branches.id')
        //             ->when($branch_id, function ($query) use ($branch_id) {
        //                 $query->where('journal_entries.branch_id', $branch_id);
        //             });
        //     })
        //     // ->when($currency_id, function ($query) use ($currency_id) {
        //     //     $query->where('journal_entries.currency_id', $currency_id);
        //     // })
        //     ->where('chart_of_accounts.reptype',$reptype)
        //     ->where('chart_of_accounts.active', 1)
        //     ->where('journal_entries.reversed',0)
        //     ->where('chart_of_accounts.branch_id',$branch_id)

        //     ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")->groupBy("chart_of_accounts.id")->get();

        return $ChartOfAccount;
    }
}

if (! function_exists('get_accountNumber_IS')) {
    function get_accountNumber_IS($reptype, $repkey, $end_date, $branch_id, $currency_id)
    {
        $start_date = '2022-11-01';
        $end_date = $end_date;
        $branch_id = $branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $ChartOfAccount = DB::table('chart_of_accounts')
            ->leftJoin('journal_entries', function ($join) use ($end_date) {
                $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
                    ->when($end_date, function ($query) use ($end_date) {
                        $query->where('journal_entries.date', '<=', $end_date);
                    });
            })->leftJoin('branches', function ($join) use ($branch_id) {
                $join->on('journal_entries.branch_id', '=', 'branches.id')
                    ->when($branch_id, function ($query) use ($branch_id) {
                        $query->where('journal_entries.branch_id', $branch_id);
                    });
            })
            // ->when($currency_id, function ($query) use ($currency_id) {
            //     $query->where('journal_entries.currency_id', $currency_id);
            // })
            ->where('chart_of_accounts.inc_st_reptype', $reptype)
            ->where('chart_of_accounts.inc_st_repkey', $repkey)
            ->where('chart_of_accounts.active', 1)
            ->where('journal_entries.reversed', 0)
            ->where('chart_of_accounts.branch_id', $branch_id)

            ->selectRaw('chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')->groupBy('chart_of_accounts.id')->get();

        return $ChartOfAccount;
    }
}

if (! function_exists('get_HasAssetDepreciation')) {
    function get_HasAssetDepreciation($asset_id)
    {
        $AssetDepreciation = AssetDepreciation::where('asset_id', $asset_id)->count();
        if ($AssetDepreciation) {
            return $AssetDepreciation;
        }
    }
}

if (! function_exists('get_TotalGroupByAccountNumber_IS')) {
    function get_TotalGroupByAccountNumber_IS($reptype, $end_date, $branch_id, $currency_id)
    {
        $start_date = '2022-11-01';
        $end_date = $end_date;
        $branch_id = $branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $ChartOfAccount = DB::table('chart_of_accounts')
            ->leftJoin('journal_entries', function ($join) use ($end_date) {
                $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
                    ->when($end_date, function ($query) use ($end_date) {
                        $query->where('journal_entries.date', '<=', $end_date);
                    });
            })->leftJoin('branches', function ($join) use ($branch_id) {
                $join->on('journal_entries.branch_id', '=', 'branches.id')
                    ->when($branch_id, function ($query) use ($branch_id) {
                        $query->where('journal_entries.branch_id', $branch_id);
                    });
            })
            // ->when($currency_id, function ($query) use ($currency_id) {
            //     $query->where('journal_entries.currency_id', $currency_id);
            // })
            ->where('chart_of_accounts.inc_st_reptype', $reptype)
            ->where('chart_of_accounts.active', 1)
            ->where('journal_entries.reversed', 0)
            ->where('chart_of_accounts.branch_id', $branch_id)

            ->selectRaw('chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')->groupBy('chart_of_accounts.id')->get();

        return $ChartOfAccount;
    }
}

if (! function_exists('get_maturityDate')) {
    function get_maturityDate($loanid)
    {
        $repayment_penalty = DB::select("
                    SELECT MAX(due_date) as due_date FROM loan_repayment_schedules WHERE loan_id = '".$loanid."'
        ");

        return $repayment_penalty[0]->due_date;
    }
}

if (! function_exists('get_branchName')) {
    function get_branchName($id)
    {

        $br = Branch::where('id', $id)
            ->where('active', '1')
            ->first();

        return $br;
    }
}

if (! function_exists('is_home_currency')) {
    function is_home_currency()
    {
        $home = DB::table('currencies')->where('home_currency', 1)->first();

        return $home;
    }
}
if (! function_exists('get_currency')) {
    function get_currency($ccy_id)
    {
        $home = DB::table('currencies')->where('id', $ccy_id)->first();

        return $home;
    }
}
if (! function_exists('get_nextpayment_num')) {
    function get_nextpayment_num($first_holiday_payment, $end_holiday_payment)
    {
        $is_holiday = DB::table('calendar1')->whereBetween('workdate', [$first_holiday_payment, $end_holiday_payment])->count();

        return $is_holiday;
    }
}
if (! function_exists('get_firstpayment_dateOnHoliday')) {
    function get_firstpayment_dateOnHoliday($date_payment)
    {
        $is_holiday = DB::table('calendar1')->where('workdate', '<=', $date_payment)->where('HolidayTF', 'F')
            ->where('WeekEndTF', 'F')->where('DateType', 1)->orderBy('workdate', 'DESC')->first();

        return $is_holiday->Workdate;
    }
}
if (! function_exists('get_nextpayment_date')) {
    function get_nextpayment_date($date_payment)
    {
        $is_holiday = DB::table('calendar1')->where('workdate', '>=', $date_payment)->where('HolidayTF', 'F')
            ->where('WeekEndTF', 'F')->where('DateType', 1)->orderBy('workdate', 'ASC')->first();

        return $is_holiday->Workdate;
    }

}
if (! function_exists('get_nextpayment_LastHolidaydate')) {
    function get_nextpayment_LastHolidaydate($date_payment)
    {
        $is_holiday = DB::table('calendar1')->where('workdate', '<=', $date_payment)->where('HolidayTF', 'F')
            ->where('WeekEndTF', 'F')->where('DateType', 1)->orderBy('workdate', 'DESC')->first();

        return $is_holiday->Workdate;
    }

}
if (! function_exists('get_cahe_onhand')) {
    function get_cahe_onhand($ccy)
    {
        $home = DB::select("SELECT DISTINCT(fund_source_chart_of_account_id) as fund_source_chart_of_account_id FROM `loan_products` where currency_id='".$ccy."'");

        return $home[0]->fund_source_chart_of_account_id;
    }
}

if (! function_exists('get_TOTALLIABILITIESEQUITY')) {
    function get_TOTALLIABILITIESEQUITY($reptype, $end_date, $branch_id, $currency_id)
    {
        $start_date = '2022-11-01';
        $end_date = $end_date;
        $branch_id = $branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $ChartOfAccount = DB::SELECT("
        SELECT 
            SUM(IFNULL(x.debit_usd,0)) AS debit_USD, SUM(IFNULL(credit_usd,0)) AS credit_USD,
            SUM(IFNULL(x.debit_khr,0)) AS debit_KHR,
            SUM(IFNULL(x.credit_khr,0)) AS credit_KHR
                FROM (SELECT
            chart_of_accounts.name,
                    chart_of_accounts.account_type,
                    chart_of_accounts.id,
                    currency_id,
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_USD,            
                    CASE WHEN journal_entries.currency_id=1 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_USD,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.debit) ELSE 0 END AS debit_KHR,
                    CASE WHEN journal_entries.currency_id=2 THEN SUM(journal_entries.credit) ELSE 0 END AS credit_KHR,
                    SUM(journal_entries.debit) debit,
                    SUM(journal_entries.credit) credit
        FROM `journal_entries`
        INNER JOIN chart_of_accounts ON chart_of_accounts.id = journal_entries.`chart_of_account_id`
        INNER JOIN `branches` ON branches.id = journal_entries.branch_id
        WHERE journal_entries.reversed=0 and journal_entries.date<='".$end_date."'
        and journal_entries.branch_id = '".$branch_id."'   
        and chart_of_accounts.active = 1
        and journal_entries.reversed = 0 
        and chart_of_accounts.account_type in('equity','liability')
        GROUP BY chart_of_accounts.name,currency_id)x
       
        ");

        // $ChartOfAccount = DB::table("chart_of_accounts")
        //     ->leftJoin('journal_entries', function ($join) use ($end_date) {
        //         $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
        //             ->when($end_date, function ($query) use ($end_date) {
        //                 $query->where('journal_entries.created_at', '<=', $end_date);
        //             });
        //     })->leftJoin('branches', function ($join) use ($branch_id) {
        //         $join->on('journal_entries.branch_id', '=', 'branches.id')
        //             ->when($branch_id, function ($query) use ($branch_id) {
        //                 $query->where('journal_entries.branch_id', $branch_id);
        //             });
        //     })
        //     // ->when($currency_id, function ($query) use ($currency_id) {
        //     //     $query->where('journal_entries.currency_id', $currency_id);
        //     // })
        //     ->where('chart_of_accounts.reptype',$reptype)
        //     ->where('chart_of_accounts.active', 1)
        //     ->where('journal_entries.reversed',0)
        //     ->where('chart_of_accounts.branch_id',$branch_id)

        //     ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")->groupBy("chart_of_accounts.id")->get();

        return $ChartOfAccount;
    }
}

if (! function_exists('get_InstFirstLate')) {
    function get_InstFirstLate($loan_id)
    {
        $instFirst = LoanRepaymentSchedule::where('loan_id', $loan_id)->where('total_due', '>', 0)->where('due_date', '<=', date('Y-m-d'))
            ->min('installment');

        return $instFirst;
    }
}

if (! function_exists('get_InstLastLate')) {
    function get_InstLastLate($loan_id)
    {
        $instFirst = LoanRepaymentSchedule::where('loan_id', $loan_id)->where('total_due', '>', 0)->where('due_date', '<=', date('Y-m-d'))
            ->max('installment');

        return $instFirst;
    }
}

if (! function_exists('get_InstFirstPaid')) {
    function get_InstFirstPaid($loan_id, $paid_date)
    {
        $instFirst = LoanRepaymentSchedule::where('loan_id', $loan_id)
            ->where('paid_by_date', '=', $paid_date)
            ->min('installment');

        return $instFirst;
    }
}
if (! function_exists('get_checkholiday')) {
    function get_checkholiday($date_payment)
    {
        $is_holiday = DB::table('calendar1')->where('workdate', $date_payment)->first();
        if (@$is_holiday->HolidayTF == 'T' && @$is_holiday->WeekEndTF == 'T' && @$is_holiday->DateType == '0') {
            return true;
        } else {
            return false;
        }
    }

}
if (! function_exists('get_first_num_days')) {
    function get_first_num_days($loan_id, $priv_duedate)
    {
        $is_num_days = DB::table('loan_repayment_schedules')->where('loan_id', $loan_id)->where('due_date', '<=', $priv_duedate)->first();
        if ($is_num_days) {
            return $is_num_days->num_days;
        }

        return 0;
    }

}

if (! function_exists('get_InstLastPaid')) {
    function get_InstLastPaid($loan_id, $paid_date)
    {
        $instFirst = LoanRepaymentSchedule::where('loan_id', $loan_id)->where('paid_by_date', '=', $paid_date)
            ->max('installment');

        return $instFirst;
    }
}
if (! function_exists('get_batch_number')) {
    function get_batch_number($branch_id)
    {
        $auto_num = JournalEntry::where('branch_id', $branch_id)->max('auto_num');

        return $auto_num + 1;
    }
}
if (! function_exists('round_down')) {
    function round_down($number, $decimals)
    {
        $numbers = substr($number, -2);
        $value = 0;
        if ($numbers <= 99) {
            $value = $number - $numbers;
        }

        return $value;
    }
}
if (! function_exists('round_up')) {
    function round_up($number, $decimals)
    {

        $numbers = substr($number, -2);
        $value = 0;
        if ($numbers <= 99 && $numbers >= 01) {
            $value = ($number - $numbers) + 100;
        } else {
            $value = ($number - $numbers);
        }

        return round($value, -2);
    }
}

if (! function_exists('get_FirstAndNextPaymentDate')) {
    function get_FirstAndNextPaymentDate($first_paymentdate, $second_payment_date, $next_payment_date, $step, $ints)
    {

        $first_day = date('d', strtotime($first_paymentdate));
        $second_day = date('d', strtotime($second_payment_date));

        if ($step == 1 && $ints == 1) {
            $numofdays = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($first_paymentdate));

            return 1; // Date("Y-m-".Date("d",strtotime($first_paymentdate)),strtotime($next_payment_date));
        }
        if ($step == 1 && $ints > 1) {
            $numofdays = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse((date('Y-m-'.date('d', strtotime($second_payment_date)), strtotime($next_payment_date)))));

            return 1; // Date("Y-m-".Date("d",strtotime($first_paymentdate)),strtotime($next_payment_date));
        }
        if ($step == 2 && $ints == 2) {
            $numofdays = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse((date('Y-m-'.date('d', strtotime($first_paymentdate)), strtotime($next_payment_date)))));

            return 2; // Date("Y-m-".Date("d",strtotime($second_payment_date)),strtotime($next_payment_date));
        }
        if ($step == 2 && $ints > 1) {
            if ($ints == 4) {

                // dd($numofdays);
            }
            $numofdays = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse((date('Y-m-'.date('d', strtotime($first_paymentdate)), strtotime($next_payment_date)))));

            return date('Y-m-'.date('d', strtotime($second_payment_date)), strtotime($next_payment_date));

        }

    }
}
if (! function_exists('get_stepFor2Weekly')) {
    function get_stepFor2Weekly($loan_id, $int)
    {
        $max_step = LoanRepaymentSchedule::where('loan_id', $loan_id)->orderBy('installment', 'DESC')->first();

        if ($max_step == null) {
            return 1;
        } else {

            if ($max_step->step == 1) {
                return 2;
            } elseif ($max_step->step == 2) {
                return 1;
            } else {
                return 1;
            }

        }

    }
}
if (! function_exists('get_totalRepayment')) {
    function get_totalRepayment($loan_id, $duedate)
    {
        $expected_amount = DB::select("
            SELECT
                (lr.principal+lr.interest+lr.fees+lr.penalties) expected_amount
            FROM loan_repayment_schedules lr       
            WHERE lr.due_date <='".$duedate."'
            and lr.loan_id='".$loan_id."' and lr.total_due>0
            limit 1
        ");
        if (empty($expected_amount[0]->expected_amount)) {
            $expected_amount = DB::select("
                SELECT
                    (lr.principal+lr.interest+lr.fees+lr.penalties) expected_amount
                FROM loan_repayment_schedules lr       
                WHERE lr.due_date >'".$duedate."'
                and lr.loan_id='".$loan_id."' and lr.total_due>0
                ORDER BY due_date ASC
                LIMIT 1
            ");

            return @$expected_amount[0]->expected_amount;
        } else {
            return @$expected_amount[0]->expected_amount;
        }

    }
}
if (! function_exists('get_arreaAmountByCO')) {
    function get_arreaAmountByCO($loan_officer, $duedate, $branch_id)
    {
        $expected_amount = DB::select("
        select
            sum(IFNULL(GetPrincipal_due(l.id,'".$duedate."'),0)) AS principal_overdue,
            sum(IFNULL(GetInterat_due(l.id,'".$duedate."'),0)) AS interest_overdue,
            sum(IFNULL(GetPenalty_due(l.id,'".$duedate."'),0)) AS penalties_overdue,
            sum(IFNULL(GetFee_due(l.id,'".$duedate."'),0)) AS fees_overdue,
            sum(IFNULL(GetTotalPaidDue(l.id,'".$duedate."'),0)) AS total_overdue
     
        FROM loans l
        WHERE l.loan_officer_id =".$loan_officer."
        AND IFNULL(GetAgeOfLoanBR('".$duedate."',l.id,0),0)>1
        and l.branch_id='".$branch_id."'
        ");

        return $expected_amount[0]->principal_overdue + $expected_amount[0]->interest_overdue + $expected_amount[0]->penalties_overdue + $expected_amount[0]->fees_overdue;

    }
}
// if(!function_exists('get_incomeyeartodate')){
//     function get_incomeyeartodate($gl_code,$enddate,$branch_id){
//         $data = DB::table("chart_of_accounts")
//             ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
//             ->join("branches", "journal_entries.branch_id", "branches.id")
//             ->where('chart_of_accounts.active', 1)
//             ->where('chart_of_accounts.gl_code', $gl_code)
//             // ->where('journal_entries.date','<=',$enddate)
//             ->whereBetween('journal_entries.date', [date("Y-01-01",strtotime($enddate)), $enddate])
//             ->where('journal_entries.reversed',0)
//             ->where('chart_of_accounts.branch_id',$branch_id)
//             ->selectRaw("SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit")
//             ->first();
//         return $data;
//     }
// }
if (! function_exists('get_incomeyeartodate')) {
    function get_incomeyeartodate($gl_code, $end_date, $branch_id)
    {
        if ($branch_id == 'All' || $branch_id == '') {

            $data = DB::table('chart_of_accounts')
                ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)
                ->where('journal_entries.reversed', 0)
                ->whereBetween('journal_entries.date', [date('Y-01-01', strtotime($end_date)), $end_date])
                ->selectRaw('SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit')
                ->first();

        } else {
            if ($branch_id == 10) {
                $data = DB::table('chart_of_accounts')
                    ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                    ->join('branches', 'journal_entries.branch_id', 'branches.id')
                    ->where('chart_of_accounts.active', 1)
                    ->where('chart_of_accounts.gl_code', $gl_code)
                    ->whereBetween('journal_entries.date', [date('Y-01-01', strtotime($end_date)), $end_date])
                    ->where('journal_entries.reversed', 0)
                    ->where('chart_of_accounts.branch_id', $branch_id)
                    ->selectRaw('SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit')
                    ->first();
            } else {
                $data = DB::table('chart_of_accounts')
                    ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                    ->join('branches', 'journal_entries.branch_id', 'branches.id')
                    ->where('chart_of_accounts.active', 1)
                    ->where('chart_of_accounts.gl_code', $gl_code)
                    ->whereBetween('journal_entries.date', [date('Y-01-01', strtotime($end_date)), $end_date])
                    ->where('journal_entries.reversed', 0)
                    ->where('chart_of_accounts.branch_id', $branch_id)
                    ->selectRaw('SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit')
                    ->first();
            }

        }

        return $data;
    }
}
if (! function_exists('get_TotalMemberInGroup')) {
    function get_TotalMemberInGroup($groupId)
    {
        $TotalCount = Loan::where('group_id', $groupId)->count('group_id');

        return $TotalCount;
    }
}
if (! function_exists('get_repayment_WO_by_co')) {
    function get_repayment_WO_by_co($CoID, $start_date, $end_date, $branch_id)
    {
        $repayment_WO = DB::select("
        SELECT
        SUM(loan_transactions.amount) AS amount
        FROM `loan_transactions` 
        INNER JOIN `loans` ON `loan_transactions`.`loan_id` = `loans`.`id` 
        WHERE `loans`.`branch_id` = '".$branch_id."'  AND `loan_transactions`.`reversed` = 0 
        AND `loan_transactions`.`submitted_on` BETWEEN '".$start_date."' and '".$end_date."' 
        AND loan_transactions.loan_transaction_type_id in(8) AND loans.`status`='written_off'
        AND loans.loan_officer_id = '".$CoID."'
        ");

        if (! empty($repayment_WO)) {

            return $repayment_WO[0]->amount;
        } else {
            return 0;

        }

    }
}
if (! function_exists('get_memberBelowStaff')) {
    function get_memberBelowStaff($menager_id)
    {

        $user_list = DB::table('assign_member')
            ->Join('users', 'users.id', 'assign_member.member_id')
            ->select('assign_member.member_id',
                'assign_member.id',
                'users.first_name',
                'users.last_name')
            ->where('assign_member.menager_id', $menager_id)->get();

        $array = [];
        foreach ($user_list as $row) {
            array_push($array, $row->member_id);
        }
        if (count($array) == 0) {

            $db = DB::table('users')->where('id', $menager_id)->select('id')->get();

            foreach ($db as $row) {
                array_push($array, $row->id);
            }
        }

        return $array;

    }
}
if (! function_exists('get_memberBelowStaffs')) {
    function get_memberBelowStaffs($menager_id)
    {

        $array = DB::table('assign_member')
            ->Join('zone', 'zone.id', 'assign_member.zone_id')
            ->select('assign_member.zone_id',
                'assign_member.id',
                'zone.zone_name_kh as zone_name_kh')
            ->where('assign_member.menager_id', $menager_id)->get();

        if (count($array) == 0) {
            $array = DB::table('users')->where('id', $menager_id)->select('users.id', 'users.first_name', 'users.last_name', DB::raw('NULL as zone_name_kh'))->get();
        }

        return $array;

    }
}
if (! function_exists('get_BranchBelowStaffs')) {
    function get_BranchBelowStaffs($menager_id)
    {

        $array = DB::table('assign_branch')
            ->Join('branches', 'branches.id', 'assign_branch.branch_id')
            ->select('assign_branch.branch_id',
                'assign_branch.id',
                'branches.name_kh')
            ->where('assign_branch.user_id', $menager_id)->get();

        if (count($array) == 0) {
            $array = DB::table('branches')->where('id', $menager_id)->select('branches.id', 'branches.name_kh', 'branches.name')->get();
        }

        return $array;

    }
}
if (! function_exists('get_repayment_penaltyByCO')) {
    function get_repayment_penaltyByCO($CoID, $start_date, $end_date, $branch_id)
    {
        $repayment_penalty = DB::select("
                SELECT SUM(CREDIT) as amount  FROM journal_entries j 
                INNER JOIN loans l ON l.id = j.reference
                WHERE j.transaction_type='Repayment' AND j.chart_of_account_id IN(SELECT `loan_products`.`income_from_penalties_chart_of_account_id` FROM `loan_products` WHERE branch_id='".$branch_id."')  
                AND DATE_FORMAT(j.date,'%Y-%m-%d') between '".$start_date."' and '".$end_date."' AND j.reversed=0
                AND l.loan_officer_id = '".$CoID."'
        ");

        return $repayment_penalty[0]->amount;
    }
}
if (! function_exists('get_incomecurrectMonth')) {

    function get_incomecurrectMonth($gl_code, $start_date, $end_date, $branch_id)
    {
        if ($branch_id == 'All' || $branch_id == '') {
            $data = DB::table('chart_of_accounts')
                ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)
                ->where('journal_entries.reversed', 0)
                ->whereBetween('journal_entries.date', [$start_date, $end_date])
                ->selectRaw('SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit')
                ->first();

        } else {

            $data = DB::table('chart_of_accounts')
                ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)
                ->whereBetween('journal_entries.date', [$start_date, $end_date])
                ->where('journal_entries.reversed', 0)
                ->where('chart_of_accounts.branch_id', $branch_id)
                ->selectRaw('SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit')
                ->first();
        }

        return $data;
    }
}
if (! function_exists('get_installment_fee')) {
    function get_installment_fee($loan_id)
    {
        $fee_intallment = LoanRepaymentSchedule::where('loan_id', $loan_id)->sum('fees');

        return $fee_intallment;
    }
}

if (! function_exists('get_glName')) {
    function get_glName($lavel1, $branch_id)
    {
        $data = DB::table('chart_of_accounts')
            ->where('branch_id', $branch_id)->where('lavel1', $lavel1)
            ->whereIn('id', function ($q) {
                $q->selectRaw('DISTINCT(chart_of_account_id)')->from('journal_entries');
            })
            ->get();

        return $data;
    }
}
if (! function_exists('get_valueByGL')) {
    function get_valueByGL($id, $branch_id, $end_date)
    {
        $data = DB::select("
            SELECT 
            CASE WHEN coa.account_type='asset' THEN 
                SUM(IFNULL(j.debit,0)) - SUM(IFNULL(j.credit,0))
                    WHEN coa.account_type='liability' THEN 
                    SUM(IFNULL(j.credit,0)) - SUM(IFNULL(j.debit,0))
                    WHEN coa.account_type='equity' THEN
                    SUM(IFNULL(j.credit,0)) - SUM(IFNULL(j.debit,0))
                    ELSE
                    SUM(IFNULL(j.debit,0)) - SUM(IFNULL(j.credit,0))
                    END AS amount
            FROM `journal_entries` j
            INNER JOIN `chart_of_accounts` coa ON coa.`id` = j.`chart_of_account_id`
            WHERE chart_of_account_id=".$id.' and j.branch_id='.$branch_id." and j.reversed=0
            and j.date<='".$end_date."'
        ");

        return $data;
    }
}
if (! function_exists('get_valueByGLLavel')) {
    function get_valueByGLLavel($lavel1, $branch_id, $end_date)
    {
        $data = DB::select("
            SELECT 
            CASE WHEN coa.account_type='asset' THEN 
            SUM(IFNULL(j.debit,0)) - SUM(IFNULL(j.credit,0))
                WHEN coa.account_type='liability' THEN 
                SUM(IFNULL(j.credit,0)) - SUM(IFNULL(j.debit,0))
                WHEN coa.account_type='equity' THEN
                SUM(IFNULL(j.credit,0)) - SUM(IFNULL(j.debit,0))
                ELSE
                SUM(IFNULL(j.debit,0)) - SUM(IFNULL(j.credit,0))
                END AS amount
            FROM `journal_entries` j
            INNER JOIN `chart_of_accounts` coa ON coa.`id` = j.`chart_of_account_id`
            WHERE coa.lavel1=".$lavel1.' and j.branch_id='.$branch_id." and j.date<='".$end_date."'
            and j.reversed=0
        ");

        return $data;
    }
}

if (! function_exists('get_AssetvalueByGLLavel')) {
    function get_AssetvalueByGLLavel($branch_id, $end_date)
    {
        $data = DB::select("
            SELECT 
            SUM(IFNULL(j.debit,0)) - SUM(IFNULL(j.credit,0)) AS amount
            FROM `journal_entries` j
            INNER JOIN `chart_of_accounts` coa ON coa.`id` = j.`chart_of_account_id`
            WHERE coa.account_type='asset' and j.branch_id=".$branch_id." and j.date<='".$end_date."'
            and j.reversed=0 
        ");

        return $data;
    }
}
if (! function_exists('get_liabilityEquityvalueByGLLavel')) {
    function get_liabilityEquityvalueByGLLavel($account_type, $branch_id, $endate)
    {
        $data = DB::select("
            SELECT 
            SUM(IFNULL(j.credit,0)) - SUM(IFNULL(j.debit,0)) AS amount
            FROM `journal_entries` j
            INNER JOIN `chart_of_accounts` coa ON coa.`id` = j.`chart_of_account_id`
            WHERE coa.account_type='".$account_type."' and j.branch_id=".$branch_id."
            and j.reversed=0 and j.date<='".$endate."'
        ");

        return $data;
    }
}
if (! function_exists('get_member_new')) {
    function get_member_new($branch_id)
    {
        $db = DB::select("
            SELECT DISTINCT(member_id) member_id FROM 
                (SELECT member_id FROM `assign_member` WHERE menager_id IN(
                    SELECT 
                    DISTINCT(aa.menager_id) AS menager_id
                    FROM `assign_member` a 
                    INNER JOIN assign_member aa ON a.`member_id` = aa.menager_id
                    WHERE a.menager_id='".Auth::user()->id."'
                )
                UNION 
                SELECT member_id FROM `assign_member` WHERE menager_id='".Auth::user()->id."')X"
        );
        $array = [];
        foreach ($db as $row) {
            array_push($array, $row->member_id);
        }
        if (count($array) == 0) {
            $db = DB::table('users')->where('branch_id', $branch_id)->select('id')->get();
            foreach ($db as $row) {
                array_push($array, $row->id);
            }
        }

        return $array;
    }
}
if (! function_exists('get_member')) {
    function get_member()
    {
        $db = DB::select("
            SELECT DISTINCT(member_id) member_id FROM 
                (SELECT member_id FROM `assign_member` WHERE menager_id IN(
                    SELECT 
                    DISTINCT(aa.menager_id) AS menager_id
                    FROM `assign_member` a 
                    INNER JOIN assign_member aa ON a.`member_id` = aa.menager_id
                    WHERE a.menager_id='".Auth::user()->id."'
                )
                UNION 
                SELECT member_id FROM `assign_member` WHERE menager_id='".Auth::user()->id."')X"
        );
        $array = [];
        foreach ($db as $row) {
            array_push($array, $row->member_id);
        }
        if (count($array) == 0) {
            $db = DB::table('users')->where('branch_id', Auth::user()->branch_id)->select('id')->get();
            foreach ($db as $row) {
                array_push($array, $row->id);
            }
        }

        return $array;
    }
}
if (! function_exists('get_memberByUserID')) {
    function get_memberByUserID($id)
    {
        $db = DB::select("
        SELECT DISTINCT(member_id) member_id FROM 
            (SELECT member_id FROM `assign_member` WHERE menager_id IN(
                SELECT 
                DISTINCT(aa.menager_id) AS menager_id
                FROM `assign_member` a 
                INNER JOIN assign_member aa ON a.`member_id` = aa.menager_id
                WHERE a.menager_id='".$id."'
            )
            UNION 
            SELECT member_id FROM `assign_member` WHERE menager_id='".$id."')X"
        );
        $array = [];
        foreach ($db as $row) {
            array_push($array, $row->member_id);
        }
        if (count($array) > 0) {
            return $array;
        } else {
            $db = DB::table('users')->select('id as member_id')->where('id', $id)->get();
            foreach ($db as $row) {
                array_push($array, $row->member_id);
            }

            return $array;
        }

        return $array;
    }
}
if (! function_exists('get_checkHasApproval')) {
    function get_checkHasApproval($branch_id, $startdate, $enddate)
    {
        $db_check = DB::select("
                SELECT count(*) as total_pedding FROM `loan_transactions` WHERE reversed=2
                AND submitted_on between '".$startdate."' and '".$enddate."'
                AND branch_id = ".$branch_id.'
            ');

        return $db_check[0]->total_pedding;
    }
}

if (! function_exists('get_Createdby')) {
    function get_Createdby($id)
    {

        $user = DB::table('users')->where('id', $id);
        if ($user->count() > 0) {
            return $user->selectRaw("CONCAT(`first_name`,' ',`last_name`) as created_by")->first()->created_by;
        } else {
            return '';
        }

    }
}
if (! function_exists('check_payroll')) {
    function check_payroll($id)
    {
        $loan = Payroll::where('contract_id', $id)->where('flag', 1)->count();

        return $loan;
    }
}
if (! function_exists('check_contract')) {
    function check_contract($id)
    {
        $loan = ContractModel::where('employee_id', $id)->count();

        return $loan;
    }
}

if (! function_exists('get_contract_num')) {
    function get_contract_num()
    {
        $loan = ContractModel::max('num');

        return $loan + 1;
    }
}

if (! function_exists('getTotalPackegeNew')) {
    function getTotalPackegeNew($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('submitted_on_date', $dateNow)->whereNotIN('status', ['inactive', 'ReturnToShop', 'CloseReturn', 'Deleted'])->count();

        return $total_delivery;
    }
}
if (! function_exists('getTotalPackegeOld')) {
    function getTotalPackegeOld($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('submitted_on_date', '<=', $dateNow)->where('flag', 1)->where('update_status_date', '<=', $dateNow)->whereIN('status', ['closed', 'Return', 'Completed', 'Delivery', 'Cancel'])->count();

        return $total_delivery - getTotalPackegeNew($dateNow, $client_id);
    }
}

if (! function_exists('getTotalCompletePackege')) {
    function getTotalCompletePackege($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('update_status_date', '<=', $dateNow)->where('flag', 1)->whereIN('status', ['closed', 'Completed', 'inactive'])->count();

        return $total_delivery;
    }
}
if (! function_exists('getTotalCompletePackegeChecking')) {
    function getTotalCompletePackegeChecking($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('update_status_date', '<=', $dateNow)->where('flag', 1)->where('status', 'Completed')->count();

        return $total_delivery;

    }
}
if (! function_exists('getTotalDeliveryPackege')) {
    function getTotalDeliveryPackege($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('update_status_date', '<=', $dateNow)->where('flag', 1)->where('status', 'Delivery')->count();

        return $total_delivery;
    }
}

if (! function_exists('getTotalCancelPackege')) {
    function getTotalCancelPackege($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('update_status_date', '<=', $dateNow)->where('flag', 1)->whereIn('status', ['Cancel', 'ReturnToStock'])->count();

        return $total_delivery;
    }
}

if (! function_exists('getTotalReturnPackege')) {
    function getTotalReturnPackege($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('update_status_date', '<=', $dateNow)->where('flag', 1)->where('status', 'ReturnToShop')->count();

        return $total_delivery;
    }
}

if (! function_exists('getTotalInStcokPackege')) {
    function getTotalInStcokPackege($dateNow, $client_id)
    {
        $total_delivery = Delivery::where('client_id', $client_id)->where('update_status_date', '<=', $dateNow)->where('flag', 1)->whereIN('status', ['Booking', 'PickUp', 'active', 'Dispatch', 'ReturnToStock', 'Cancel'])->count();

        return $total_delivery;
    }
}

//
if (! function_exists('getTotalSevericeFee')) {
    function getTotalSevericeFee($dateNow, $client_id)
    {
        $serviceFee = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 15)
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.client_id', $client_id)
            ->where('delivery_transactions.created_on', '<=', $dateNow)
            ->where('delivery.status', 'closed')
            ->sum('delivery_transactions.service_fee');

        return $serviceFee;
    }
}

if (! function_exists('getTotalInPOD')) {
    function getTotalInPOD($dateNow, $client_id, $CCY)
    {
        if ($CCY == 'KHR') {
            $pod_khr = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', '!=', 2)// by pod សាច់ប្រាក់
                ->sum('amount_khr');

            return $pod_khr;
        } elseif ($CCY == 'USD') {
            $pod_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', '!=', 2)// by pod សាច់ប្រាក់
                ->sum('amount_usd');

            return $pod_usd;
        } else {
            $pod_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', '!=', 2)// by pod សាច់ប្រាក់
                ->sum('amount');

            return $pod_usd;
        }

    }
}

if (! function_exists('getLastTransactionAmountKHR')) {
    function getLastTransactionAmountKHR($driver_id, $dateNow = null)
    {
        $dateNow = $dateNow ?: date('Y-m-d');
        $Amount = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.driver_id', $driver_id)
            ->where('delivery.delivery_officer_id', $driver_id)
            ->where('delivery_transactions.delivery_transaction_type_id', 5)
            ->where('delivery_transactions.payment_type_id', 1)
            ->where('delivery.status', 'Completed')
            ->where('delivery_transactions.created_on', '<=', $dateNow)
            ->sum('amount_khr');

        return $Amount;
    }
}
if (! function_exists('getLastTransactionAmountUSD')) {
    function getLastTransactionAmountUSD($driver_id, $dateNow = null)
    {
        $dateNow = $dateNow ?: date('Y-m-d');
        $Amount = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.driver_id', $driver_id)
            ->where('delivery.delivery_officer_id', $driver_id)
            ->where('delivery_transactions.delivery_transaction_type_id', 5)
            ->where('delivery_transactions.payment_type_id', 1)
            ->where('delivery.status', 'Completed')
            ->whereDate('delivery_transactions.created_on', '<=', $dateNow)
            ->sum('amount_usd');

        return $Amount;
    }
}
// commision driver
if (! function_exists('getCommissionBydriver')) {
    function getCommissionBydriver($driver_id, $dateNow = null)
    {
        $dateNow = $dateNow ?: date('Y-m-d');
        $commission = DeliveryTransactionCommission::Join('delivery', 'delivery.id', 'delivery_transactions_commission.delivery_id')
            ->where('delivery_transactions_commission.delivery_transaction_type_id', 15)
            ->where('delivery_transactions_commission.reversed', 0)
            ->where('delivery.delivery_officer_id', $driver_id)
            ->whereDate('delivery_transactions_commission.created_on', '=', $dateNow)
            ->sum('delivery_transactions_commission.commission_amount');
        if (empty($commission)) {
            return 0;
        } else {
            return $commission;
        }

    }
}
function TotalAmountReviceDriver($AmountUSD, $AmountKHR, $Totalcommision, $exchangeRate)
{

    // យើងត្រូវប្តូរវាទៅជាដុល្លារសិន
    $commissionInUSD = $Totalcommision;
    // បន្ទាប់មកសឹមយកទៅដកតាម Logic ធម្មតា
    $AmountReceiveUSD = $AmountUSD - $commissionInUSD;
    $AmountReceiveKHR = $AmountKHR;

    // ប្រសិនបើដកដុល្លារអស់ នៅតែមិនគ្រាន់ សឹមទៅដកពីលុយរៀល
    if ($AmountReceiveUSD < 0) {
        $remainingDebtInKHR = abs($AmountReceiveUSD) * $exchangeRate;
        $AmountReceiveKHR = $AmountKHR - $remainingDebtInKHR;
        $AmountReceiveUSD = 0;

        if ($AmountReceiveKHR < 0) {
            $AmountReceiveUSD = $AmountReceiveKHR / $exchangeRate;
            $AmountReceiveKHR = 0;
        }
    }

    return [round($AmountReceiveUSD, 2), round($AmountReceiveKHR, 0)];
}

if (! function_exists('getEnumValues')) {
    function getEnumValues($table, $column)
    {
        $type = DB::select("SHOW COLUMNS FROM {$table} WHERE Field = ?", [$column])[0]->Type;
        preg_match('/^enum\((.*)\)$/', $type, $matches);

        return array_map(function ($value) {
            $v = trim($value, "'");

            return ['id' => $v, 'names' => ucfirst($v)];
        }, explode(',', $matches[1]));
    }
}

if (! function_exists('getEnumValues')) {
    function getEnumValues($table, $column)
    {
        $type = DB::select("SHOW COLUMNS FROM {$table} WHERE Field = ?", [$column])[0]->Type;
        preg_match('/^enum\((.*)\)$/', $type, $matches);

        return array_map(function ($value) {
            $v = trim($value, "'");

            return ['id' => $v, 'names' => ucfirst($v)];
        }, explode(',', $matches[1]));
    }
}
if (! function_exists('getTotalQrshop')) {
    function getTotalQrshop($dateNow, $client_id, $CCY)
    {
        if ($CCY == 'KHR') {
            $qrshop_khr = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', 2)// by qrshop
                ->sum('amount_khr');

            return $qrshop_khr;
        } elseif ($CCY == 'USD') {
            $qrshop_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', 2)// by qrshop
                ->sum('amount_usd');

            return $qrshop_usd;
        } else {
            $qrshop_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', 2)// by qrshop
                ->sum('amount');

            return $qrshop_usd;
        }

    }
}

if (! function_exists('getTotalAmount')) {
    function getTotalAmount($dateNow, $client_id, $CCY)
    {
        if ($CCY == 'KHR') {
            $totalAmount_khr = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
               // ->where('delivery_transactions.payment_type_id',2)//by qrshop
                ->sum('amount_khr');

            return $totalAmount_khr;
        } elseif ($CCY == 'USD') {
            $totalAmount_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                // ->where('delivery_transactions.payment_type_id',2)//by qrshop
                ->sum('amount_usd');

            return $totalAmount_usd;
        } else {
            $totalAmount_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', 'closed')
                // ->where('delivery_transactions.payment_type_id',2)//by qrshop
                ->sum('amount');

            return $totalAmount_usd;
        }

    }
}

if (! function_exists('getAutoStaffCode')) {
    function getAutoStaffCode()
    {
        $maxCode = DB::table('users')->max('auto_num');

        // Remove prefix "DL" and convert to integer safely
        $numericCode = (int) str_replace(Auth::user()->branch->brshort, '', $maxCode);

        // Increment and format
        $newCode = Auth::user()->branch->brshort.sprintf('%04d', $numericCode + 1);

        return $newCode;
    }
}
if (! function_exists('getAutoUser')) {
    function getAutoUser()
    {
        $maxCode = DB::table('users')->max('auto_num');

        return $maxCode + 1;
    }
}
if (! function_exists('getSubZoneType')) {
    function getSubZoneType($zoneTypeId)
    {
        $zone_type = DB::table('zone')
            ->where('zone_type_id', $zoneTypeId)
            ->where('status', 1)
            ->get();

        return $zone_type;
    }
}
if (! function_exists('getPickup')) {
    function getPickup($getPickupId)
    {
        $pickup = DB::table('users')
            ->where('id', $getPickupId)
            ->where('status','active')
            ->get();

        return $pickup;
    }
}
// report daily collection
if (! function_exists('DriverCollectAmount')) {
    function DriverCollectAmount($deliveryId, $CCY = 'USD')
    {
        if ($CCY == 'KHR') {
            $totalAmount_khr = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                //->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.id', $deliveryId)
               // ->where('payment_type_id',1)
                ->groupBy('delivery_transactions.delivery_id')
                ->whereIn('delivery.status', ['closed', 'Completed','inactive'])
                ->value('delivery_transactions.amount_khr');

            return $totalAmount_khr;
        } elseif ($CCY == 'USD') {
            $totalAmount_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                //->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.id', $deliveryId)
                ->whereIn('delivery.status', ['closed', 'Completed','inactive'])
                // ->where('payment_type_id',1)
                ->groupBy('delivery_transactions.delivery_id')
                ->value('delivery_transactions.amount_usd');

            return $totalAmount_usd;
        } else {

        }

    }
}
if (! function_exists('getSevericeFee')) {
    function getSevericeFee($deliveryId)
    {
        $serviceFee = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 15)
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.id', $deliveryId)
            ->where('delivery.status', 'closed')
            ->value('delivery_transactions.service_fee');

        return $serviceFee;
    }
}
// collect by deliver
if (! function_exists('getDriverPackage')) {
    function getDriverPackage($start_date, $end_date, $branch_id, $driver_id, $type)
    {

        if ($type == 'all') {
            $amountPackage = Delivery::where('branch_id', $branch_id)
                ->whereBetween('delivery.update_status_date', [$start_date, $end_date])
                ->where('delivery.delivery_officer_id', $driver_id)
                ->count();
        } elseif ($type == 'Delivery') {
            $amountPackage = Delivery::where('branch_id', $branch_id)
                ->whereBetween('delivery.update_status_date', [$start_date, $end_date])
                ->where('delivery.delivery_officer_id', $driver_id)
                ->where('delivery.status', 'Delivery')
                ->count();
        }

        return $amountPackage;
    }
}

if (! function_exists('DriverTotalAmount')) {
    function DriverTotalAmount($driver_id, $CCY = 'USD', $exchangeRate = 4000)
    {
        $totals = DeliveryTransaction::join('delivery', 'delivery.id', '=', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 16)
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.delivery_officer_id', $driver_id)
            ->where('delivery.status', 'inactive')
            ->selectRaw('
                SUM(amount_khr) as total_khr,
                SUM(amount_usd) as total_usd,
                SUM(amount) as total_amount
            ')
            ->first();
        $totalKHR = $totals->total_khr ?? 0;
        $totalUSD = $totals->total_usd ?? 0;
        $totalAmount = $totals->total_amount ?? 0;
        switch (strtoupper($CCY)) {
            case 'KHR':
                return $totalKHR;

            case 'USD':
                return $totalUSD;

            case 'TOTAL':
                return ($totalKHR / $exchangeRate) + $totalUSD;

            default:
                return $totalAmount;
        }
    }
}
// colect by client
if (! function_exists('getClientPackage')) {
    function getClientPackage($client_id)
    {
        $amountPackage = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 16)
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.client_id', $client_id)
            ->where('delivery.status', 'inactive')
            ->count();

        return $amountPackage;
    }
}

if (! function_exists('ClientTotalAmount')) {
    function ClientTotalAmount($client_id, $CCY = 'USD', $exchangeRate = 4000)
    {
        $totals = DeliveryTransaction::join('delivery', 'delivery.id', '=', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 16)
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.client_id', $client_id)
            ->where('delivery.status', 'inactive')
            ->selectRaw('
                SUM(amount_khr) as total_khr,
                SUM(amount_usd) as total_usd,
                SUM(amount) as total_amount
            ')
            ->first();
        $totalKHR = $totals->total_khr ?? 0;
        $totalUSD = $totals->total_usd ?? 0;
        $totalAmount = $totals->total_amount ?? 0;
        switch (strtoupper($CCY)) {
            case 'KHR':
                return $totalKHR;

            case 'USD':
                return $totalUSD;

            case 'TOTAL':
                return ($totalKHR / $exchangeRate) + $totalUSD;

            default:
                return $totalAmount;
        }
    }
}
if (! function_exists('TotalAmountReviceToCustomer')) {
    function TotalAmountReviceToCustomer($AmountUSD, $AmountKHR, $TotalService, $exchangeRate)
    {
        $AmountReceiveUSD = 0;
        $AmountReceiveKHR = 0;
        switch ($TotalService) {
            case $AmountUSD > $TotalService:
                $AmountReceiveUSD = $AmountUSD - $TotalService;
                $AmountReceiveKHR = $AmountKHR;

                return [$AmountReceiveUSD, $AmountReceiveKHR];
                break;
            case $AmountUSD <= $TotalService:
                $AmountReceiveKHR = ($AmountKHR / $exchangeRate) + $AmountUSD - $TotalService;
                if ($AmountReceiveKHR < 0) {
                    $AmountReceiveUSD = $AmountReceiveKHR;
                    $AmountReceiveKHR = 0;

                    return [$AmountReceiveUSD, $AmountReceiveKHR];
                } else {
                    $AmountReceiveUSD = 0;
                    $AmountReceiveKHR = $AmountReceiveKHR * $exchangeRate;

                    return [$AmountReceiveUSD, $AmountReceiveKHR];
                }

                return [$AmountReceiveUSD, $AmountReceiveKHR];
                break;
            default:
                return [$AmountReceiveUSD, $AmountReceiveKHR];
                break;

        }
    }
}

// report pick up
if (! function_exists('TotalAmountRevicePickupCustomer')) {
    function TotalAmountRevicePickupCustomer($AmountUSD, $AmountKHR, $TotalService, $exchangeRate)
    {
        $AmountReceiveUSD = 0;
        $AmountReceiveKHR = 0;
        switch ($TotalService) {
            case $AmountUSD > $TotalService:
                $AmountReceiveUSD = $AmountUSD - $TotalService;
                $AmountReceiveKHR = $AmountKHR;

                return [$AmountReceiveUSD, $AmountReceiveKHR];
                break;
            case $AmountUSD <= $TotalService:
                $AmountReceiveKHR = ($AmountKHR / $exchangeRate) + $AmountUSD - $TotalService;
                if ($AmountReceiveKHR < 0) {
                    $AmountReceiveUSD = $AmountReceiveKHR;
                    $AmountReceiveKHR = 0;

                    return [$AmountReceiveUSD, $AmountReceiveKHR];
                } else {
                    $AmountReceiveUSD = 0;
                    $AmountReceiveKHR = $AmountReceiveKHR * $exchangeRate;

                    return [$AmountReceiveUSD, $AmountReceiveKHR];
                }

                return [$AmountReceiveUSD, $AmountReceiveKHR];
                break;
            default:
                return [$AmountReceiveUSD, $AmountReceiveKHR];
                break;

        }
    }
}

if (! function_exists('getTotalInPickup')) {
    function getTotalInPickup($dateNow, $client_id, $CCY)
    {
        if ($CCY == 'KHR') {
            $pod_khr = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->whereIn('delivery.status', ['closed', 'Delivery', 'Completed'])
                ->whereIn('delivery_transactions.id', function ($query) {
                    $query->selectRaw('MIN(id)')
                        ->from('delivery_transactions')
                        ->groupBy('delivery_id');
                })
                ->sum('amount_khr');

            return $pod_khr;
        } elseif ($CCY == 'USD') {
            $pod_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->whereIn('delivery.status', ['closed', 'Delivery', 'Completed'])
                ->whereIn('delivery_transactions.id', function ($query) {
                    $query->selectRaw('MIN(id)')
                        ->from('delivery_transactions')
                        ->groupBy('delivery_id');
                })
                ->sum('amount_usd');

            return $pod_usd;
        } else {
            $pod_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery.client_id', $client_id)
                ->where('delivery_transactions.created_on', '<=', $dateNow)
                ->where('delivery.status', ['closed', 'Delivery', 'Completed'])
                ->where('delivery_transactions.payment_type_id', '!=', 2)// by pod សាច់ប្រាក់
                ->whereIn('delivery_transactions.id', function ($query) {
                    $query->selectRaw('MIN(id)')
                        ->from('delivery_transactions')
                        ->groupBy('delivery_id');
                })
                ->sum('amount');

            return $pod_usd;
        }

    }
}

if (! function_exists('getTotalSevericeFeePickup')) {
    function getTotalSevericeFeePickup($dateNow, $client_id)
    {
        $serviceFee = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery.client_id', $client_id)
            ->where('delivery_transactions.created_on', '<=', $dateNow)
            ->whereIn('delivery.status', ['closed', 'Delivery', 'Completed'])
            ->whereIn('delivery_transactions.id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('delivery_transactions')
                    ->groupBy('delivery_id');
            })
            ->sum('delivery_transactions.service_fee');

        return $serviceFee;
    }
}

// calculation final amount pay to shop or not

if (! function_exists('getTotalInPickupAmount')) {
    function getTotalInPickupAmount($dateNow, $client_id, $CCY)
    {
        if ($CCY == 'KHR') {
            $pod_khr = DeliveryPaymentPickup::Join('delivery', 'delivery.id', 'delivery_payment_pickup.delivery_id')
                ->where('delivery.client_id', $client_id)
                ->where('delivery_payment_pickup.created_on', '<=', $dateNow)
                ->whereIn('delivery_payment_pickup.id', function ($query) {
                    $query->selectRaw('MIN(id)')
                        ->from('delivery_payment_pickup')
                        ->groupBy('delivery_id');
                })
                ->sum('amount_khr');

            return $pod_khr;
        } elseif ($CCY == 'USD') {
            $pod_usd = DeliveryPaymentPickup::Join('delivery', 'delivery.id', 'delivery_payment_pickup.delivery_id')
                ->where('delivery.client_id', $client_id)
                ->where('delivery_payment_pickup.created_on', '<=', $dateNow)
                ->whereIn('delivery_payment_pickup.id', function ($query) {
                    $query->selectRaw('MIN(id)')
                        ->from('delivery_payment_pickup')
                        ->groupBy('delivery_id');
                })
                ->sum('amount_usd');

            return $pod_usd;
        } else {
            $pod_usd = DeliveryPaymentPickup::Join('delivery', 'delivery.id', 'delivery_payment_pickup.delivery_id')
                ->where('delivery.client_id', $client_id)
                ->where('delivery_payment_pickup.created_on', '<=', $dateNow)
                ->whereIn('delivery_payment_pickup.id', function ($query) {
                    $query->selectRaw('MIN(id)')
                        ->from('delivery_payment_pickup')
                        ->groupBy('delivery_id');
                })
                ->sum('amount');

            return $pod_usd;
        }

    }
}

if (! function_exists('getTotalFeePickup')) {
    function getTotalFeePickup($dateNow, $client_id)
    {
        $serviceFee = DeliveryPaymentPickup::Join('delivery', 'delivery.id', 'delivery_payment_pickup.delivery_id')
            ->where('delivery.client_id', $client_id)
            ->where('delivery_payment_pickup.created_on', '<=', $dateNow)
            ->whereIn('delivery_payment_pickup.id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('delivery_payment_pickup')
                    ->groupBy('delivery_id');
            })
            ->sum('delivery_payment_pickup.service_fee');

        return $serviceFee;
    }
}

if (! function_exists('resolveRealAbaUrl')) {
    function resolveRealAbaUrl($url)
    {
        return 'No redirect found.';

        $shortLink = $url;

        $response = Http::withOptions(['allow_redirects' => false])
            ->get($shortLink);

        // $response = Http::withOptions([
        //         'allow_redirects' => false,
        //         'verify' => 'C:/certs/cacert.pem',
        // ])->get($shortLink);

        // Check if there is a redirect
        if ($response->status() === 302 || $response->status() === 301) {
            $realUrl = $response->header('Location'); // <-- The final redirect URL

            return $realUrl;
        }

        return 'No redirect found.';
    }
}

if (! function_exists('getRemark')) {
    function getRemark($remarkId)
    {
        $remarkId = DB::table('remark')->where('id', $remarkId);
        if ($remarkId->count() > 0) {
            return $remarkId->first()->name_kh;
        } else {
            return '';
        }

    }
}
if (! function_exists('getReason')) {
    function getReason($reasonId)
    {
        $reasonId = DB::table('reason')->where('id', $reasonId);
        if ($reasonId->count() > 0) {
            return $reasonId->first()->name_kh;
        } else {
            return '';
        }

    }
}

if (! function_exists('getTransactionHistory')) {
    function getTransactionHistory($client_id)
    {
        $transaction = Delivery::join('zone', 'zone.id', '=', 'delivery.zone_id')
            ->select(
                'delivery.status',
                'delivery.id',
                'delivery.destination_phone',
                'delivery.cod',
                'delivery.decimals',
                'delivery.delivery_number',
                'delivery.update_status_date',
                'delivery.currency_id',
                'zone.zone_name_kh'
            )->where('delivery.client_id', '=', $client_id)
            ->get();

        return $transaction;
    }
}

if (! function_exists('getHistoryTotalPackege')) {
    function getHistoryTotalPackege($client_id, $start_date = null, $end_date = null)
    {
        // ប្រើថ្ងៃបច្ចុប្បន្នជាលំនាំដើម ប្រសិនបើមិនបញ្ចូល
        $end_date = $end_date ?? date('Y-m-d');
        $start_date = $start_date ?? date('Y-m-d'); // ថ្ងៃចាប់ផ្ដើមស្រទាប់សម្រាប់ទិន្នន័យទាំងអស់

        $total_delivery = Delivery::where('client_id', $client_id)
            ->whereBetween('update_status_date', [$start_date, $end_date])
            ->where('flag', 1)
            ->whereIn('status', ['closed', 'Return', 'Completed', 'Delivery', 'Cancel'])
            ->count();

        return $total_delivery;
    }
}

if (! function_exists('getHistoryTotalCompletePackege')) {
    function getHistoryTotalCompletePackege($client_id, $start_date = null, $end_date = null)
    {
        // ប្រើថ្ងៃបច្ចុប្បន្នជាលំនាំដើម បើគ្មាន endDate
        $end_date = $end_date ?? date('Y-m-d');
        $start_date = $start_date ?? date('Y-m-d'); // default start date

        $total_delivery = Delivery::where('client_id', $client_id)
            ->whereBetween('update_status_date', [$start_date, $end_date])
            ->where('flag', 1)
            ->whereIN('status', ['closed', 'Completed', 'inactive'])
            ->count();

        return $total_delivery;
    }
}

if (! function_exists('getHistoryTotalDeliveryPackege')) {
    function getHistoryTotalDeliveryPackege($client_id, $start_date = null, $end_date = null)
    {
        // ប្រើ default date ប្រសិនបើអ្នកមិនបញ្ចូល
        $end_date = $end_date ?? date('Y-m-d');
        $start_date = $start_date ?? date('Y-m-d'); // ថ្ងៃចាប់ផ្ដើមសម្រាប់ទិន្នន័យទាំងអស់

        $total_delivery = Delivery::where('client_id', $client_id)
            ->whereBetween('update_status_date', [$start_date, $end_date])
            ->where('flag', 1)
            ->where('status', 'Delivery')
            ->count();

        return $total_delivery;
    }
}

if (! function_exists('getHistoryTotalCancelPackege')) {
    function getHistoryTotalCancelPackege($client_id, $start_date = null, $end_date = null)
    {
        $end_date = $end_date ?? date('Y-m-d');
        $start_date = $start_date ?? date('Y-m-d'); // default: all past records

        $total_delivery = Delivery::where('client_id', $client_id)
            ->whereBetween('update_status_date', [$start_date, $end_date])
            ->where('flag', 1)
            ->whereIn('status', ['Cancel', 'ReturnToStock'])
            ->count();

        return $total_delivery;
    }
}

if (! function_exists('getHistoryTotalReturnPackege')) {
    function getHistoryTotalReturnPackege($client_id, $start_date = null, $endDate = null)
    {
        // ប្រើថ្ងៃបច្ចុប្បន្នជាលំនាំដើម
        $end_date = $end_date ?? date('Y-m-d');
        $start_date = $start_date ?? date('Y-m-d');

        $total_delivery = Delivery::where('client_id', $client_id)
            ->whereBetween('update_status_date', [$start_date, $endDate])
            ->where('flag', 1)
            ->where('status', 'ReturnToShop')
            ->count();

        return $total_delivery;
    }
}

if (! function_exists('getHistoryTotalInStcokPackege')) {
    function getHistoryTotalInStcokPackege($client_id, $start_date = null, $end_date = null)
    {
        // បើមិនបញ្ចូល => ប្រើ default
        $end_date = $end_date ?? date('Y-m-d');
        $start_date = $start_date ?? date('Y-m-d');

        $total_delivery = Delivery::where('client_id', $client_id)
            ->whereBetween('update_status_date', [$start_date, $end_date])
            ->where('flag', 1)
            ->whereIn('status', ['Booking', 'PickUp', 'active', 'Dispatch', 'ReturnToStock', 'Cancel'])
            ->count();

        return $total_delivery;
    }
}

if (! function_exists('deliveryTracking')) {
    function deliveryTracking($deliverynumber)
    {
        $tracking = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.id', $deliverynumber)
            ->where('delivery.status');

        return $tracking;
    }
}

if (! function_exists('sendNotificationToUser')) {
    /**
     * Send Firebase notification to a user.
     *
     * @param  string  $title
     * @param  string  $body
     * @param  array  $data
     * @param  string|null  $deviceToken  (optional)
     * @return bool
     */
    function sendNotificationToUser(User $user, $title, $body, $data = [], $deviceToken = null)
    {
        $token = $deviceToken ?? $user->device_token;

        if (! $token) {
            \Log::warning("No device token provided for user ID {$user->id}");

            return false;
        }

        $firebase = app(FirebaseService::class);

        return $firebase->sendNotification($token, $title, $body, $data);
    }
    function encrypt_string($plaintext, $key)
    {
        $ivlen = openssl_cipher_iv_length('AES-256-CBC');
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext = openssl_encrypt($plaintext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);

        return base64_encode($iv.$ciphertext);
    }

    function decrypt_string($b64, $key)
    {
        $data = base64_decode($b64);
        $ivlen = openssl_cipher_iv_length('AES-256-CBC');
        $iv = substr($data, 0, $ivlen);
        $ciphertext = substr($data, $ivlen);

        return openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    }
}
if (! function_exists('deliveryClientServiceFee')) {
    function deliveryClientServiceFee($clientId, $start_date, $end_date)
    {
        $serviceFee = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 15)
            ->where('delivery_transactions.reversed', 0)
            ->where('delivery.client_id', $clientId)
            ->whereBetween('delivery_transactions.created_on', [$start_date, $end_date])
            ->whereIn('delivery.status', ['closed', 'inactive'])
            ->sum('delivery_transactions.service_fee');

        return $serviceFee;
    }
}
if (! function_exists('getPaymentCollectClient')) {
    function getPaymentCollectClient($client_id, $start_date, $end_date, $CCY)
    {
        if ($CCY == 'KHR') {
            $pod_khr = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->whereBetween('delivery_transactions.created_on', [$start_date, $end_date])
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', '!=', 2)// by pod សាច់ប្រាក់
                ->sum('amount_khr');

            return $pod_khr;
        } elseif ($CCY == 'USD') {
            $pod_usd = DeliveryTransaction::Join('delivery', 'delivery.id', 'delivery_transactions.delivery_id')
                ->where('delivery_transactions.delivery_transaction_type_id', 15)
                ->where('delivery_transactions.reversed', 0)
                ->where('delivery.client_id', $client_id)
                ->whereBetween('delivery_transactions.created_on', [$start_date, $end_date])
                ->where('delivery.status', 'closed')
                ->where('delivery_transactions.payment_type_id', '!=', 2)// by pod សាច់ប្រាក់
                ->sum('amount_usd');

            return $pod_usd;
        }

    }
}
if (! function_exists('deliverygetCommissionBydriver')) {
    function deliverygetCommissionBydriver($Id, $start_date, $end_date)
    {
        $serviceFee = DeliveryTransactionCommission::Join('delivery', 'delivery.id', 'delivery_transactions_commission.delivery_id')
            ->where('delivery_transactions_commission.delivery_transaction_type_id', 15)
            ->where('delivery_transactions_commission.reversed', 0)
            ->where('delivery.delivery_officer_id', $Id)
            ->sum('delivery_transactions_commission.commission_amount');
        if (empty($serviceFee)) {
            return 0;
        } else {
            return $serviceFee;
        }

    }
}
//  Inventory Purchase
if (! function_exists('getPurchaseNum')) {
    function getPurchaseNum($branch_id)
    {
        $Purchase = Purchase::where('branch_id', $branch_id)->where('Year', date('Y'))->max('auto_num');

        return $Purchase + 1;
    }
}

if (! function_exists('getPurchaseNum')) {
    function getPurchaseNum($branch_id)
    {
        $Purchase = Purchase::where('branch_id', $branch_id)->where('Year', date('Y'))->max('auto_num');

        return $Purchase + 1;
    }
}
if (! function_exists('getTransferNum')) {
    function getTransferNum($branch_id)
    {
        $Transfer = Transfer::where('branch_id', $branch_id)->where('Year', date('Y'))->max('auto_num');

        return $Transfer + 1;
    }
}

if (! function_exists('getWarehousesName')) {
    function getWarehousesName($warehouse_id)
    {
        $warehouse = Warehouse::join('branches', 'branches.id', 'warehouses.branch_id')
            ->where('warehouses.id', $warehouse_id)
            ->selectRaw('warehouses.*,branches.name as branch_name,branches.id as branch_id')
            ->first();

        return $warehouse;
    }
}
if (! function_exists('getSaleNum')) {
    function getSaleNum($branch_id)
    {
        $sale = Sale::where('branch_id', $branch_id)->where('Year', date('Y'))->max('auto_num');

        return $sale + 1;
    }
}
if (! function_exists('getSaleAutoNum')) {
    function getSaleAutoNum($branch_id)
    {
        $sale = Sale::where('branch_id', $branch_id)->where('Year', date('Y'))->max('auto_num');

        return $sale + 1;
    }
}
if (! function_exists('getWarehouse_idByBranchId')) {
    function getWarehouse_idByBranchId($branch_id)
    {
        $warehouse = Warehouse::where('branch_id', $branch_id)->first();

        return $warehouse;
    }
}
if (! function_exists('getProductName')) {
    function getProductName($product_id)
    {
        $productName = Product::where('id', $product_id)->first();

        return $productName;
    }
}
if (! function_exists('getProducstCode')) {
    function getProducstCode($id)
    {
        $productcount = Product::where('client_id', $id)->count();

        return $productcount + 1;
    }
}
if (! function_exists('getUnitName')) {
    function getUnitName($unitId)
    {
        $unit = Unit::where('id', $unitId)->first();

        return $unit;
    }
}
if (! function_exists('getProductsEnding')) {
    function getProductsEnding($id)
    {
        $stock_in = ProductWarehouse::where('product_id', $id)->sum('qty_in');
        $stock_out = ProductWarehouse::where('product_id', $id)->sum('qty_out');

        return $stock_in - $stock_out;
    }
}
if (! function_exists('getProductsEndingReports')) {
    function getProductsEndingReports($id, $date)
    {
        $stock_in = ProductWarehouse::where('product_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');
        $stock_out = ProductWarehouse::where('product_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_in - $stock_out;
    }
}
if (! function_exists('getProductStockInReports')) {
    function getProductStockInReports($id, $date)
    {
        $stock_in = ProductWarehouse::where('product_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');

        return $stock_in;
    }
}
if (! function_exists('getProductStockOutReports')) {
    function getProductStockOutReports($id, $date)
    {
        $stock_out = ProductWarehouse::where('product_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_out;
    }
}
//  shop
if (! function_exists('getProductsCountByShop')) {
    function getProductsCountByShop($id)
    {
        $products = Product::where('client_id', $id)->count();

        return $products;
    }
}
if (! function_exists('getProductsEndingByShop')) {
    function getProductsEndingByShop($id, $date)
    {
        $stock_in = ProductWarehouse::where('client_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');
        $stock_out = ProductWarehouse::where('client_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_in - $stock_out;
    }
}
if (! function_exists('getProductStockInByShop')) {
    function getProductStockInByShop($id, $date)
    {
        $stock_in = ProductWarehouse::where('client_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');

        return $stock_in;
    }
}
if (! function_exists('getProductStockOutByShop')) {
    function getProductStockOutByShop($id, $date)
    {
        $stock_out = ProductWarehouse::where('client_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_out;
    }
}
// if (! function_exists('getProductsEndingReports_new')) {
//     function getProductsEndingReports_new($product_id, $date, $client_id)
//     {
//         $units = \Modules\Loan\Entities\Unit::where('client_id', $client_id)->pluck('operation_value', 'id', 'client_id');
//         $unitNames = \Modules\Loan\Entities\Unit::where('client_id', $client_id)->pluck('unit_name', 'id', 'client_id');

//         $baseUnitId = collect($units)->search(1);
//         $caseUnitId = collect($units)->filter(fn ($v) => $v > 1)->keys()->first();

//         $baseUnitName = $unitNames[$baseUnitId] ?? 'Base';
//         $caseUnitName = $unitNames[$caseUnitId] ?? 'Case';
//         $caseQty = $units[$caseUnitId] ?? 12;

//         $stockIn = ProductWarehouse::select('unit_in', DB::raw('SUM(qty_in) as total_in'))
//             ->where('client_id', $client_id)
//             ->where('product_id', $product_id)
//             ->where('purchase_date', '<=', $date)
//             ->groupBy('unit_in')
//             ->get();

//         $stockOut = ProductWarehouse::select('unit_out', DB::raw('SUM(qty_out) as total_out'))
//             ->where('client_id', $client_id)
//             ->where('product_id', $product_id)
//             ->where('sale_date', '<=', $date)
//             ->groupBy('unit_out')
//             ->get();

//         $totalIn = $stockIn->sum(function ($item) use ($units) {
//             $multiplier = $units[$item->unit_in] ?? 1;

//             return $item->total_in * $multiplier;
//         });

//         $totalOut = $stockOut->sum(function ($item) use ($units) {
//             $multiplier = $units[$item->unit_out] ?? 1;

//             return $item->total_out * $multiplier;
//         });

//         $remaining = $totalIn - $totalOut;

//         if ($remaining <= 0) {
//             return "0 {$baseUnitName}";
//         }

//         $cases = floor($remaining / $caseQty);
//         $boxes = $remaining % $caseQty;

//         return "{$cases} {$caseUnitName} និង {$boxes} {$baseUnitName}";
//     }
// }
if (! function_exists('getProductsEndingReports')) {
    function getProductsEndingReports($id, $date)
    {
        $stock_in = ProductWarehouse::where('product_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');
        $stock_out = ProductWarehouse::where('product_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_in - $stock_out;
    }
}
if (! function_exists('getProductStockInReports')) {
    function getProductStockInReports($id, $date)
    {
        $stock_in = ProductWarehouse::where('product_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');

        return $stock_in;
    }
}
if (! function_exists('getProductStockOutReports')) {
    function getProductStockOutReports($id, $date)
    {
        $stock_out = ProductWarehouse::where('product_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_out;
    }
}
//  shop
if (! function_exists('getProductsEndingByShop')) {
    function getProductsEndingByShop($id, $date)
    {
        $stock_in = ProductWarehouse::where('client_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');
        $stock_out = ProductWarehouse::where('client_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_in - $stock_out;
    }
}
if (! function_exists('getProductStockInByShop')) {
    function getProductStockInByShop($id, $date)
    {
        $stock_in = ProductWarehouse::where('client_id', $id)->where('purchase_date', '<=', $date)->sum('qty_in');

        return $stock_in;
    }
}
if (! function_exists('getProductStockOutByShop')) {
    function getProductStockOutByShop($id, $date)
    {
        $stock_out = ProductWarehouse::where('client_id', $id)->where('sale_date', '<=', $date)->sum('qty_out');

        return $stock_out;
    }
}
if (! function_exists('getProductsEndingReports_new')) {
    function getProductsEndingReports_new($product_id, $date, $client_id)
    {
        // 1. ទាញយក Stock In (ជា Key-Value: unit_id => total_in)
        $stockIn = ProductWarehouse::select('unit_in', DB::raw('SUM(qty_in) as total_in'))
            ->where('client_id', $client_id)
            ->where('product_id', $product_id)
            ->where('purchase_date', '<=', $date)
            ->groupBy('unit_in')
            ->pluck('total_in', 'unit_in'); // ត្រលប់មកវិញជា Array [unit_id => total_in]

        // 2. ទាញយក Stock Out (កែត្រង់នេះដោយប្រើ pluck ដូចគ្នា)
        $stockOut = ProductWarehouse::select('product_warehouse.unit_out', DB::raw('SUM(product_warehouse.qty_out) as total_out'))
            ->join('delivery', 'delivery.sale_id', '=', 'product_warehouse.sale_id')
            ->where('product_warehouse.client_id', $client_id)
            ->where('product_warehouse.product_id', $product_id)
            ->where('product_warehouse.sale_date', '<=', $date)
            ->whereNotIn('delivery.status', [
                'Deleted',
                'Booking',
                'ReturnToStock',
                'ReturnToShop',
                'CloseReturn'
            ])
            ->groupBy('product_warehouse.unit_out')
            ->pluck('total_out', 'product_warehouse.unit_out'); // កែពី ->get() មកជា ->pluck() ដើម្បីបានជា Array [unit_id => total_out]

        // រួមបញ្ចូល Keys (unit_id) ទាំងអស់ចូលគ្នា
        $units = $stockIn->keys()->merge($stockOut->keys())->unique();

        $result = [];
        foreach ($units as $unit_id) {
            $in = $stockIn[$unit_id] ?? 0;
            $out = $stockOut[$unit_id] ?? 0; // ពេលនេះ $out នឹងទៅជា លេខ (int/float) វិញហើយ
            
            $qty = $in - $out;

            if ($qty > 0) {
                $unitName = Unit::find($unit_id)?->unit_name ?? 'Unknown';
                $result[] = $qty.' '.$unitName;
            }
        }

        return implode(' / ', $result);
    }
}
if (! function_exists('getProductsBeginReports')) {
    function getProductsBeginReports($product_id, $date, $client_id)
    {

        $stockIn = ProductWarehouse::select('unit_in', DB::raw('SUM(qty_in) as total_in'))
            ->where('client_id', $client_id)
            ->where('product_id', $product_id)
            ->where('purchase_date', '<', $date)
            ->groupBy('unit_in')
            ->pluck('total_in', 'unit_in');

        $stockOut = ProductWarehouse::select('unit_out', DB::raw('SUM(qty_out) as total_out'))
            ->where('client_id', $client_id)
            ->where('product_id', $product_id)
            ->where('sale_date', '<', $date)
            ->groupBy('unit_out')
            ->pluck('total_out', 'unit_out');

        $units = $stockIn->keys()->merge($stockOut->keys())->unique();

        $result = [];
        foreach ($units as $unit_id) {
            $in = $stockIn[$unit_id] ?? 0;
            $out = $stockOut[$unit_id] ?? 0;
            $qty = $in - $out;

            if ($qty > 0) {

                $unitName = Unit::find($unit_id)?->unit_name ?? 'Unknown';
                $result[] = $qty.' '.$unitName;
            }
        }

        return implode(' / ', $result);
    }
}

if (! function_exists('getProductsEndingReportsArray')) {
    function getProductsEndingReportsArray($date, $client_id)
    {
        $stockIn = ProductWarehouse::select('unit_in', DB::raw('SUM(qty_in) as total_in'))
            ->where('client_id', $client_id)
            ->where('purchase_date', '<=', $date)
            ->groupBy('unit_in')
            ->pluck('total_in', 'unit_in');

        $stockOut = ProductWarehouse::select('unit_out', DB::raw('SUM(qty_out) as total_out'))

            ->where('sale_date', '<=', $date)
            ->groupBy('unit_out')
            ->pluck('total_out', 'unit_out');

        $units = $stockIn->keys()->merge($stockOut->keys())->unique();

        $result = [];
        foreach ($units as $unit_id) {
            $in = $stockIn[$unit_id] ?? 0;
            $out = $stockOut[$unit_id] ?? 0;
            $qty = $in - $out;

            if ($qty > 0) {

                $unitName = Unit::find($unit_id)?->unit_name ?? 'Unknown';
                $result[] = $qty.' '.$unitName;
            }
        }

        return implode(' / ', $result);
    }
}

if(!function_exists('getStockOutByUnitString')){
    function getStockOutByUnitString($product_id, $date,$client_id)
    {
        
        $stockOut = ProductWarehouse::
           join('delivery', 'delivery.sale_id', '=', 'product_warehouse.sale_id')
            ->select('unit_out', DB::raw('SUM(qty_out) as total_out'))
            ->whereNotIn('delivery.status', ['Deleted','Booking','ReturnToStock', 'ReturnToShop', 'CloseReturn'])
            ->where('product_warehouse.client_id',$client_id)
            ->where('product_warehouse.product_id', $product_id)
            ->where('product_warehouse.sale_date', '<=', $date)
            ->groupBy('product_warehouse.unit_out')
            ->pluck('total_out', 'unit_out');

        if ($stockOut->isEmpty()) {
            return '';
        }

       
        $units = Unit::whereIn('id', $stockOut->keys())->pluck('unit_name', 'id');

        
        $result = [];
        foreach ($stockOut as $unit_id => $qty) {
            $unitName = $units[$unit_id] ?? 'Unknown';
            $result[] = $qty . ' ' . $unitName;
        }

        return implode(' / ', $result);
    }
 }
if (! function_exists('getTotalStockOutByUnitString')) {
    function getTotalStockOutByUnitString($date, $client_id)
    {

        $stockOut = ProductWarehouse::select('unit_out', DB::raw('SUM(qty_out) as total_out'))
            ->where('client_id', $client_id)
            ->where('sale_date', '<=', $date)
            ->groupBy('unit_out')
            ->pluck('total_out', 'unit_out');

        if ($stockOut->isEmpty()) {
            return '';
        }

        $units = Unit::whereIn('id', $stockOut->keys())->pluck('unit_name', 'id');

        $result = [];
        foreach ($stockOut as $unit_id => $qty) {
            $unitName = $units[$unit_id] ?? 'Unknown';
            $result[] = $qty.' '.$unitName;
        }

        return implode(' / ', $result);
    }
}
if (! function_exists('getStockInByUnitString')) {
    function getStockInByUnitString($product_id, $date, $client_id)
    {

        $stockIn = ProductWarehouse::select('unit_in', DB::raw('SUM(qty_in) as total_in'))
            ->where('product_id', $product_id)
            ->where('client_id', $client_id)
            ->where('purchase_date', '<=', $date)
            ->groupBy('unit_in')
            ->pluck('total_in', 'unit_in');

        if ($stockIn->isEmpty()) {
            return '';
        }

        $units = Unit::whereIn('id', $stockIn->keys())->pluck('unit_name', 'id');

        $result = [];
        foreach ($stockIn as $unit_id => $qty) {
            $unitName = $units[$unit_id] ?? 'Unknown';
            $result[] = $qty.' '.$unitName;
        }

        return implode(' / ', $result);
    }
}
if (! function_exists('getTotalStockInByUnitString')) {
    function getTotalStockInByUnitString($date, $client_id)
    {

        $stockIn = ProductWarehouse::select('unit_in', DB::raw('SUM(qty_in) as total_in'))
            ->where('client_id', $client_id)
            ->where('purchase_date', '<=', $date)
            ->groupBy('unit_in')
            ->pluck('total_in', 'unit_in');

        if ($stockIn->isEmpty()) {
            return '';
        }

        $units = Unit::whereIn('id', $stockIn->keys())->pluck('unit_name', 'id');

        $result = [];
        foreach ($stockIn as $unit_id => $qty) {
            $unitName = $units[$unit_id] ?? 'Unknown';
            $result[] = $qty.' '.$unitName;
        }

        return implode(' / ', $result);
    }
}

function getQrcodenum($branch_id)
{
    $lastAutoNum = QrcodeBlankItem::where('branch_id', $branch_id)
        ->orderByDesc('id')
        ->value('auto_num');
    $nextNum = ($lastAutoNum ?? 0) + 1;

    return sprintf('%08d', $nextNum);
}
