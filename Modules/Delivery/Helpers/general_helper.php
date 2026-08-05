<?php
/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/23/19
 * Time: 3:22 PM
 */

use Modules\Setting\Entities\Setting;
use Modules\Client\Entities\ClientRelationship;
use Modules\Delivery\Entities\Delivery;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Expense\Entities\Expense;
use Modules\Client\Entities\Client;
use Modules\Asset\Entities\Asset;
use Modules\Delivery\Entities\DeliveryTransaction;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Asset\Entities\AssetDepreciation;
use Modules\Delivery\Entities\DeliveryRepaymentSchedule;
use Modules\Delivery\Entities\DeliveryLinkedCharge;
use Modules\Payroll\Entities\Payroll;
use Modules\Payroll\Entities\ContractModel;
if (!function_exists('determine_period_interest_rate')) {

    /**
     * @param $default_interest_rate
     * @param $repayment_frequency_type
     * @param $interest_rate_type
     * @param int $days_in_year
     * @param int $days_in_month
     * @param int $weeks_in_year
     * @param int $weeks_in_month
     * @return float
     */
    function determine_period_interest_rate($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {
        
        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == "days") {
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
        if ($repayment_frequency_type == "weeks") {           
            if ($interest_rate_type == 'year') {               
                $interest_rate = $interest_rate / $days_in_year;
            }
            if ($interest_rate_type == 'month') {              
                $interest_rate = $interest_rate / $weeks_in_month ;
            }
            if ($interest_rate_type == 'day') {
               
                $interest_rate = $interest_rate * 7;
            }
            if ($interest_rate_type==null){
                $interest_rate = $interest_rate / 7;
            }
        }
        if ($repayment_frequency_type == "months") {
            if ($interest_rate_type == 'year') {                
                $interest_rate = $interest_rate / 12;
            }
            if ($interest_rate_type == 'month') {              
                $interest_rate = $interest_rate / $weeks_in_month ;
            }
            if ($interest_rate_type == 'week') {
                
                $interest_rate = $interest_rate * $weeks_in_month ;
            }
            if ($interest_rate_type == 'day') {
               
                $interest_rate = $interest_rate * $days_in_month;
            }
        }
        if ($repayment_frequency_type == "years") {
            if ($interest_rate_type == 'month') {
                $interest_rate = $interest_rate * 12;
            }
            if ($interest_rate_type == 'week') {
                $interest_rate = $interest_rate * $weeks_in_year ;
            }
            if ($interest_rate_type == 'day') {
                $interest_rate = $interest_rate * $days_in_year;
            }
        }
        
        return $interest_rate * $repayment_frequency / 100;
    }
}
if (!function_exists('determine_period_interest_rate_equal_installments_days')) {
    function determine_period_interest_rate_equal_installments_days($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {
        
        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == "days") {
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
        if ($repayment_frequency_type == "weeks") {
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
        if ($repayment_frequency_type == "months") {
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
        if ($repayment_frequency_type == "years") {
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
if (!function_exists('determine_period_interest_rate_equal_installments')) {
    function determine_period_interest_rate_equal_installments($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {
      
        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == "days") {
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
        if ($repayment_frequency_type == "weeks") {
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
        if ($repayment_frequency_type == "months") {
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
        if ($repayment_frequency_type == "years") {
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
if (!function_exists('determine_period_fee_installments_days')) {
    function determine_period_fee_installments_days($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {
        
        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == "days") {
            $interest_rate = $interest_rate / $days_in_month;
        }
        if ($repayment_frequency_type == "weeks" && $repayment_frequency==2) {
            $interest_rate = $interest_rate / 14;
        }
        if($repayment_frequency_type == "weeks" && $repayment_frequency==1){
            $interest_rate = $interest_rate / 7;
        }
        if ($repayment_frequency_type == "months") {
            
            $interest_rate = $interest_rate / $days_in_month;
            
        }
       
        return $interest_rate;
    }
}
if (!function_exists('determine_period_interest_rate_equal_principal_payments')) {
    function determine_period_interest_rate_equal_principal_payments($default_interest_rate, $repayment_frequency_type, $interest_rate_type, $repayment_frequency = 1, $days_in_year = 365, $days_in_month = 30, $weeks_in_year = 52, $weeks_in_month = 4)
    {
        
        $interest_rate = $default_interest_rate;
        if ($repayment_frequency_type == "days") {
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
        if ($repayment_frequency_type == "weeks") {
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
        if ($repayment_frequency_type == "months") {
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
        if ($repayment_frequency_type == "years") {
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
if (!function_exists('determine_amortized_payment')) {

    /**
     * @param $default_interest_rate
     * @param $repayment_frequency_type
     * @param $interest_rate_type
     * @param int $days_in_year
     * @param int $days_in_month
     * @param int $weeks_in_year
     * @param int $weeks_in_month
     * @return float
     */
    function determine_amortized_payment($interest_rate, $balance, $period)
    {
        if($interest_rate==0){
            return 0;
        }else{
        return ($interest_rate * $balance * pow((1 + $interest_rate), $period)) / (pow((1 + $interest_rate),
                    $period) - 1);
        }
    }
}
if (!function_exists('determine_amortized_payment_fee')) {

    /**
     * @param $default_interest_rate
     * @param $repayment_frequency_type
     * @param $interest_rate_type
     * @param int $days_in_year
     * @param int $days_in_month
     * @param int $weeks_in_year
     * @param int $weeks_in_month
     * @return float
     */
    function determine_amortized_payment_fee($interest_rate, $balance, $period)
    {

        return ($interest_rate * $balance * pow((1 + $interest_rate), $period)) / (pow((1 + $interest_rate),
                    $period) - 1);
    }
}

if (!function_exists('compare_multi_dimensional_array')) {
    function compare_multi_dimensional_array($array1, $array2)
    {
        $result = array();
        foreach ($array1 as $key => $value) {
            if (!is_array($array2) || !array_key_exists($key, $array2)) {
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
if (!function_exists('generate_Delivery_reference')) {
    function generate_Delivery_reference($setting_key = '', $id = '')
    {
        $prefix = '';
        if ($setting_key) {
            if ($setting = Setting::where('setting_key', $setting_key)->first()) {
                $prefix = $setting->setting_value;
            }
        }
        if (strlen($id) < 2) {
            $sequence_number = '00' . $id;
        } elseif (strlen($id) < 3) {
            $sequence_number = '0' . $id;
        } else {
            $sequence_number = $id;
        }
        $random_number = uniqid();
        $reference_format = Setting::where('setting_key', 'core.reference_format')->first()->setting_value;
        if ($reference_format == 'Sequence Number') {
            return $prefix . $sequence_number;
        } elseif ($reference_format == 'Random Number') {
            return $prefix . $random_number;
        } elseif ($reference_format == 'YEAR/Sequence Number (SL/2014/001)') {
            return $prefix . date("Y") . '/' . $sequence_number;
        } elseif ($reference_format == 'YEAR/MONTH/Sequence Number (SL/2014/08/001)') {
            return $prefix . date("Y") . '/' . date("m") . '/' . $sequence_number;
        } else {
            return $id;
        }
    }
}
if (!function_exists('generate_clientCode')) {
    function generate_clientCode($setting_key = '', $id = '')
    {
        $prefix = '';
        if ($setting_key) {
            if ($setting = Setting::where('setting_key', $setting_key)->first()) {
                $prefix = $setting->setting_value;
            }
        }
        if (strlen($id) < 2) {
            $sequence_number = '00' . $id;
        } elseif (strlen($id) < 3) {
            $sequence_number = '0' . $id;
        } else {
            $sequence_number = $id;
        }
        $random_number = uniqid();
        $reference_format = Setting::where('setting_key', 'client.reference_format')->first()->setting_value;
        if ($reference_format == 'Sequence Number') {
            return $prefix . $sequence_number;
        } elseif ($reference_format == 'Random Number') {
            return $prefix . $random_number;
        } elseif ($reference_format == 'YEAR/Sequence Number (SL/2014/001)') {
            return $prefix . date("Y") . '/' . $sequence_number;
        } elseif ($reference_format == 'YEAR/MONTH/Sequence Number (SL/2014/08/001)') {
            return $prefix . date("Y") . '/' . date("m") . '/' . $sequence_number;
        } else {
            return $id;
        }
    }
}
if (!function_exists('get_client_relationship')) {
    function get_client_relationship($id){
        $relationship = ClientRelationship::find($id);
        if($relationship){
            return $relationship;
        }else{
            return '';
        }
    }
}
if (!function_exists('get_TotalRequiredToClose')) {
    function get_TotalRequiredToClose($id){
     
        $Delivery = Delivery::
        selectRaw("GetBalAmt(Deliverys.id)+GetIntAmt(Deliverys.id)+GetPenAmt(Deliverys.id)+GetChangBalAmt(Deliverys.id) as total_outstanding")
        ->where('id',$id)
        ->where('status','active')
        ->first();

        return $Delivery->total_outstanding;
    }
 }


if (!function_exists('get_accounting_notes')) {
    function get_accounting_notes($id)
    {
        $journal_entry = JournalEntry::find($id);
        return $journal_entry->notes;
    }
}
if (!function_exists('get_branchName')) {
    function get_branchName($id){
     
        $br =Branch::
        where('id',$id)
        ->where('active','1')
        ->first();
        
        if($br!=null){
            return $br;
        }else{
            return 'All';
        }
        //return $br;
    }
 }

 if (!function_exists('get_maturityAlert')){
    function get_maturityAlert($branch_id){
        $data = Delivery::
                join("branches", "Deliverys.branch_id", "branches.id")
                ->join("funds", "Deliverys.fund_id", "funds.id")
                ->join("Delivery_purposes", "Deliverys.Delivery_purpose_id", "Delivery_purposes.id")
                ->join("Delivery_products", "Deliverys.Delivery_product_id", "Delivery_products.id")
                ->join("clients", "Deliverys.client_id", "clients.id")
                ->leftJoin("users", "Deliverys.Delivery_officer_id", "users.id")
                ->where('Deliverys.status','active')
                ->where('Deliverys.branch_id', $branch_id)
                ->whereRaw(DB::raw("GetMatDate(Deliverys.id)<='".Date("Y-m-d")."'"))
                ->count();
                
        return $data;

    }
 }
 if(!function_exists('get_DisburmentFeeCollection')){
    function get_DisburmentFeeCollection($Delivery_id){
        $fee = DB::select("
        
            SELECT  SUM(IFNULL(CREDIT,0)) as CREDIT FROM journal_entries j WHERE j.transaction_type='repayment_at_disbursement' AND j.chart_of_account_id IN(69,135)
            AND j.reference='".$Delivery_id."' AND j.reversed=0"
        );
      
        if($fee){
            return $fee[0]->CREDIT;
        }else{
            return 0;
        }
        
    }
    
 }

 if(!function_exists('get_maxClientCode')){
    function get_maxClientCode($branch_id){

        $client_code = DB::select("SELECT MAX(client_code) as codes FROM clients WHERE branch_id='".$branch_id."'");
        return sprintf("%'.04d",$client_code[0]->codes+1);
    }
 }

 if(!function_exists('get_clientCode')){
    function get_clientCode($client_id){
        $client_id = Client::find($client_id);
        if($client_id){
            return $client_id;
        }

    }
 }

 if(!function_exists('get_expense_num')){
    function get_expense_num($branch_id){
        $Expense = Expense::where('is_active',1)->where('branch_id',$branch_id)->max('expense_num');
        return $Expense+1;
    }
 }

 if(!function_exists('get_journal_entry_num')){
    function get_journal_entry_num($branch_id,$subTransctionType){
        $journal_entry = JournalEntry::where('branch_id',$branch_id)
        ->where('transaction_sub_type',$subTransctionType)
        ->where('year',Date('Y'))
        ->max('auto_jounal_num');
        return $journal_entry+1;
    }
 }
if(!function_exists('get_Delivery_num')){
    function get_Delivery_num($branch_id){
        $Delivery = Delivery::where('status','active')->where('branch_id',$branch_id)->max('auto_num');
        return $Delivery+1;
    }
 }
 if(!function_exists('get_client_num')){
    function get_client_num($branch_id){
        $Delivery = Client::where('branch_id',$branch_id)->max('auto_num');
        return $Delivery+1;
    }
 }
 if(!function_exists('get_asset_num')){
    function get_asset_num($branch_id){
        $asset = Asset::where('branch_id',$branch_id)->max('auto_num');
        if(!empty($asset)){
            return $asset+1;
        }else{
            return 1;
        }
        
    }
 }
 
 if (!function_exists('get_expenses_note')) {
    function get_expenses_note($acc_id, $date,$reference)
    {
        $Expense = Expense::where('expense_chart_of_account_id',$acc_id)->where('id',$reference)->where('date',$date)->first();
        if($Expense){
            return $Expense;
        }
        return '';
    }
}

if (!function_exists('get_maturityDate')) {
    function get_maturityDate($Deliveryid)
    {
        $repayment_penalty = DB::select("
                    SELECT MAX(due_date) as due_date FROM Delivery_repayment_schedules WHERE Delivery_id = '".$Deliveryid."'
        ");
        return $repayment_penalty[0]->due_date;
    }
}
if (!function_exists('get_repayment_penalty')) {
    function get_repayment_penalty($Deliveryid, $client_id, $transactiion_date,$branch_id)
    {
        $repayment_penalty = DB::select("
            SELECT SUM(CREDIT) as amount  FROM journal_entries j 
            INNER JOIN Deliverys l ON l.id = j.reference
            WHERE j.transaction_type='Repayment' AND j.chart_of_account_id IN(SELECT `Delivery_products`.`income_from_penalties_chart_of_account_id` FROM `Delivery_products` WHERE branch_id='".$branch_id."')  
            AND j.client_id='".$client_id."' AND DATE_FORMAT(j.date,'%Y-%m-%d') = '".$transactiion_date."' AND j.reversed=0
            AND l.id = '".$Deliveryid."'
        ");
        return $repayment_penalty[0]->amount;
    }
}
// Collect Repayment By Co

//    Principal
if (!function_exists('get_repayment_pricipal')) {
    function get_repayment_pricipal($coid, $start_date, $end_date,$branch_id,$currency_id)
    {
        $repayment_principalamount=0;
        $repayment_principal = DeliveryTransaction:: join("Deliverys", "Deliverys.id", "Delivery_transactions.Delivery_id")
        ->selectRaw('SUM(Delivery_transactions.principal_repaid_derived) AS principal_repaid_derived')
        ->where('Deliverys.branch_id',$branch_id)
        ->where('Deliverys.currency_id',$currency_id)
        ->where('Deliverys.Delivery_officer_id',$coid)
        ->whereIn('Delivery_transactions.reversed',[0,2])
        ->whereIn('Delivery_transactions.Delivery_transaction_type_id',[2,25])
        ->whereBetween('Delivery_transactions.submitted_on',[$start_date,$end_date])
        ->groupBy('Deliverys.Delivery_officer_id')->first();
        if(empty($repayment_principal))
        {
            return $repayment_principalamount=0;
        }else{
            return $repayment_principalamount= $repayment_principal->principal_repaid_derived;
        } 
    }
}

//    Interest
if (!function_exists('get_repayment_interest')) {
    function get_repayment_interest($coid, $start_date, $end_date,$branch_id,$currency_id)
    {   $repayment_interestamount=0;
        $repayment_interest = DeliveryTransaction:: join("Deliverys", "Deliverys.id", "Delivery_transactions.Delivery_id")
        ->selectRaw("SUM(Delivery_transactions.interest_repaid_derived) AS interest_repaid_derived")
        ->where('Deliverys.branch_id',$branch_id)
        ->where('Deliverys.currency_id',$currency_id)
        ->where('Deliverys.Delivery_officer_id',$coid)
        ->whereIn('Delivery_transactions.reversed',[0,2])
        ->whereIn('Delivery_transactions.Delivery_transaction_type_id',[2,25])
        ->whereBetween('Delivery_transactions.submitted_on',[$start_date,$end_date])
        ->groupBy('Deliverys.Delivery_officer_id')->first();
        if(empty($repayment_interest))
        {
            return $repayment_interestamount=0;
        }else{
            return $repayment_interestamount =$repayment_interest->interest_repaid_derived;
        }
    }
}

//    Fee
if (!function_exists('get_repayment_fee')) {
    function get_repayment_fee($coid, $start_date, $end_date,$branch_id,$currency_id)
    {   $repayment_feeamount=0;
        $repayment_fee = DeliveryTransaction:: join("Deliverys", "Deliverys.id", "Delivery_transactions.Delivery_id")
        ->selectRaw("SUM(Delivery_transactions.fees_repaid_derived) AS fees_repaid_derived")
        ->where('Deliverys.branch_id',$branch_id)
        ->where('Deliverys.currency_id',$currency_id)
        ->where('Deliverys.Delivery_officer_id',$coid)
        ->whereIn('Delivery_transactions.reversed',[0,2])
        ->whereIn('Delivery_transactions.Delivery_transaction_type_id',[2,25])
        ->whereBetween('Delivery_transactions.submitted_on',[$start_date,$end_date])
        ->groupBy('Deliverys.Delivery_officer_id')->first();
        if(empty($repayment_fee))
        {
            return $repayment_feeamount=0;
        }else{
            return $repayment_feeamount=$repayment_fee->fees_repaid_derived;
        }
    }
}
//    Fee Disburse
if (!function_exists('get_repayment_fee_dis')) {
    function get_repayment_fee_dis($coid, $start_date, $end_date,$branch_id,$currency_id)
    {   $repayment_fee_disamount=0;
        $repayment_fee_dis = JournalEntry:: join("Deliverys", "Deliverys.id", "journal_entries.reference")

        ->selectRaw("SUM(journal_entries.credit) AS fees_disburse")
        ->where('Deliverys.branch_id',$branch_id)
        ->where('Deliverys.currency_id',$currency_id)
        ->where('Deliverys.Delivery_officer_id',$coid)
        ->where('journal_entries.transaction_type','repayment_at_disbursement')
        ->where('journal_entries.reversed','0')
        ->whereNotNull('journal_entries.credit')
        ->whereBetween('journal_entries.date',[$start_date,$end_date])
        ->groupBy('Deliverys.Delivery_officer_id')->first();
        
        if(empty($repayment_fee_dis))
        {
            return $repayment_fee_disamount = 0;
        }else{
            return  $repayment_fee_disamount =$repayment_fee_dis->fees_disburse;
        }
    }
}
//    Penalty
if (!function_exists('get_repayment_penalty_co')) {
    function get_repayment_penalty_co($coid, $start_date, $end_date,$branch_id,$currency_id)
    {  
        $repayment_penaltyamount=0;
        $repayment_penalty = JournalEntry:: join("Deliverys", "Deliverys.id", "journal_entries.reference")

        ->selectRaw("SUM(journal_entries.credit) AS penalty")
        ->where('journal_entries.transaction_type','Repayment')
        ->whereIn('journal_entries.chart_of_account_id',[2784,2792])
        ->where('journal_entries.reversed','0')
        ->whereBetween('journal_entries.date',[$start_date,$end_date])
        ->where('Deliverys.branch_id',$branch_id)
        ->where('Deliverys.currency_id',$currency_id)
        ->where('Deliverys.Delivery_officer_id',$coid)
        ->groupBy('Deliverys.Delivery_officer_id')->first();
        
        if(empty($repayment_penalty))
        {
            return $repayment_penaltyamount = 0;
        }else{
            return  $repayment_penaltyamount = $repayment_penalty->penalty;
        }
    }
}



if (!function_exists('get_maturityDate')) {
    function get_maturityDate($Deliveryid)
    {
        $repayment_penalty = DB::select("
                    SELECT MAX(due_date) as due_date FROM Delivery_repayment_schedules WHERE Delivery_id = '".$Deliveryid."'
        ");
        return $repayment_penalty[0]->due_date;
    }
}

if(!function_exists('get_maxTrnID')){
    function get_maxTrnID($Delivery_id)
    {
        $max_id = DB::table('Delivery_transactions')->where('Delivery_id',$Delivery_id)->where('reversed',0)->max('id');
        return $max_id;
    }
}

if(!function_exists('get_accountNumber')){
    function get_accountNumber($reptype,$repkey,$end_date,$branch_id,$currency_id){
        
        $start_date = "2022-11-01";
        $end_date = $end_date;
        $branch_id = $branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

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

if(!function_exists('get_accountNumber_group')){
    function get_accountNumber_group($reptype,$repkey,$end_date,$branch_id,$currency_id){
        
        $start_date = "2022-11-01";
        $end_date = $end_date;
        $branch_id = $branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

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

if(!function_exists('get_TotalGroupByAccountNumber')){
    function get_TotalGroupByAccountNumber($reptype,$end_date,$branch_id,$currency_id){
        $start_date = "2022-11-01";
        $end_date = $end_date;
        $branch_id = $branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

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

if(!function_exists('get_accountNumber_IS')){
    function get_accountNumber_IS($reptype,$repkey,$end_date,$branch_id,$currency_id){ 
        $start_date = "2022-11-01";
        $end_date = $end_date;
        $branch_id = $branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

        $ChartOfAccount = DB::table("chart_of_accounts")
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
            ->where('chart_of_accounts.inc_st_reptype',$reptype)
            ->where('chart_of_accounts.inc_st_repkey',$repkey)
            ->where('chart_of_accounts.active', 1)
            ->where('journal_entries.reversed',0)
            ->where('chart_of_accounts.branch_id',$branch_id)

            ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")->groupBy("chart_of_accounts.id")->get();
            
        return $ChartOfAccount;
    }
}

if(!function_exists('get_HasAssetDepreciation')){
    function get_HasAssetDepreciation($asset_id){
        $AssetDepreciation = AssetDepreciation::where('asset_id',$asset_id)->count();
        if($AssetDepreciation){
            return $AssetDepreciation;
        }
    }
    }

if(!function_exists('get_TotalGroupByAccountNumber_IS')){
    function get_TotalGroupByAccountNumber_IS($reptype,$end_date,$branch_id,$currency_id){
        $start_date = "2022-11-01";
        $end_date = $end_date;
        $branch_id = $branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

        $ChartOfAccount = DB::table("chart_of_accounts")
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
            ->where('chart_of_accounts.inc_st_reptype',$reptype)
            ->where('chart_of_accounts.active', 1)
            ->where('journal_entries.reversed',0)
            ->where('chart_of_accounts.branch_id',$branch_id)

            ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")->groupBy("chart_of_accounts.id")->get();
            
        return $ChartOfAccount;
    }
}

if (!function_exists('get_maturityDate')) {
    function get_maturityDate($Deliveryid)
    {
        $repayment_penalty = DB::select("
                    SELECT MAX(due_date) as due_date FROM Delivery_repayment_schedules WHERE Delivery_id = '".$Deliveryid."'
        ");
        return $repayment_penalty[0]->due_date;
    }
}

if (!function_exists('get_branchName')) {
    function get_branchName($id){
        
        $br =Branch::
        where('id',$id)
        ->where('active','1')
        ->first();

        return $br;
    }
    }


if(!function_exists('is_home_currency')){
    function is_home_currency(){
        $home = DB::table('currencies')->where('home_currency',1)->first();
        return $home;
    }
}
if(!function_exists('get_currency')){
    function get_currency($ccy_id){
        $home = DB::table('currencies')->where('id',$ccy_id)->first();
        return $home;
    }
}
if(!function_exists('get_nextpayment_num')){
    function get_nextpayment_num($first_holiday_payment,$end_holiday_payment){
        $is_holiday = DB::table("calendar1")->whereBetween('workdate',[$first_holiday_payment, $end_holiday_payment])->count();
        return $is_holiday;
    }
}
if(!function_exists('get_firstpayment_dateOnHoliday')){
    function get_firstpayment_dateOnHoliday($date_payment){
        $is_holiday = DB::table("calendar1")->where('workdate','<=',$date_payment)->where('HolidayTF','F')
        ->where('WeekEndTF','F')->where('DateType',1)->orderBy('workdate','DESC')->first();
        return $is_holiday->Workdate;
    }
}
if(!function_exists('get_nextpayment_date')){
    function get_nextpayment_date($date_payment){
        $is_holiday = DB::table("calendar1")->where('workdate','>=',$date_payment)->where('HolidayTF','F')
        ->where('WeekEndTF','F')->where('DateType',1)->orderBy('workdate','ASC')->first();
        return $is_holiday->Workdate;
    }
   
}
if(!function_exists('get_nextpayment_LastHolidaydate')){
    function get_nextpayment_LastHolidaydate($date_payment){
        $is_holiday = DB::table("calendar1")->where('workdate','<=',$date_payment)->where('HolidayTF','F')
        ->where('WeekEndTF','F')->where('DateType',1)->orderBy('workdate','DESC')->first();
        return $is_holiday->Workdate;
    }
   
}
if(!function_exists('get_cahe_onhand')){
    function get_cahe_onhand($ccy){
        $home = DB::select("SELECT DISTINCT(fund_source_chart_of_account_id) as fund_source_chart_of_account_id FROM `Delivery_products` where currency_id='".$ccy."'");
        
        return $home[0]->fund_source_chart_of_account_id;
    }
}

if(!function_exists('get_TOTALLIABILITIESEQUITY')){
    function get_TOTALLIABILITIESEQUITY($reptype,$end_date,$branch_id,$currency_id){
        $start_date = "2022-11-01";
        $end_date = $end_date;
        $branch_id = $branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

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

if(!function_exists('get_InstFirstLate')){
    function get_InstFirstLate($Delivery_id){
        $instFirst = DeliveryRepaymentSchedule::where('Delivery_id',$Delivery_id)->where('total_due','>',0)->where('due_date','<=',Date('Y-m-d'))
        ->min('installment');
        
        return $instFirst;
    }
};

if(!function_exists('get_InstLastLate')){
    function get_InstLastLate($Delivery_id){
        $instFirst = DeliveryRepaymentSchedule::where('Delivery_id',$Delivery_id)->where('total_due','>',0)->where('due_date','<=',Date('Y-m-d'))
        ->max('installment');
        
        return $instFirst;
    }
};

if(!function_exists('get_InstFirstPaid')){
    function get_InstFirstPaid($Delivery_id,$paid_date){
        $instFirst = DeliveryRepaymentSchedule::where('Delivery_id',$Delivery_id)
        ->where('paid_by_date','=',$paid_date)
        ->min('installment');
        
        return $instFirst;
    }
};
if(!function_exists('get_checkholiday')){
    function get_checkholiday($date_payment){
        $is_holiday = DB::table("calendar1")->where('workdate',$date_payment)->first();
        if(@$is_holiday->HolidayTF=='T' && @$is_holiday->WeekEndTF=='T' && @$is_holiday->DateType=='0'){
            return true;
        }else{
            return false;
        }
    }
   
}
if(!function_exists('get_first_num_days')){
    function get_first_num_days($Delivery_id,$priv_duedate){
        $is_num_days = DB::table("Delivery_repayment_schedules")->where('Delivery_id',$Delivery_id)->where('due_date',"<=",$priv_duedate)->first();
        if($is_num_days){
            return $is_num_days->num_days;
        }
        return 0;
    }
    
}

if(!function_exists('get_InstLastPaid')){
    function get_InstLastPaid($Delivery_id,$paid_date){
        $instFirst = DeliveryRepaymentSchedule::where('Delivery_id',$Delivery_id)->where('paid_by_date','=',$paid_date)
        ->max('installment');
        
        return $instFirst;
    }
};
if(!function_exists('get_batch_number')){
    function get_batch_number($branch_id){
        $auto_num = JournalEntry::where('branch_id',$branch_id)->max('auto_num');
        return $auto_num+1;
    }
}
if(!function_exists('round_down')){
function round_down($number,$decimals) {        
    $numbers = substr($number,-2);
    $value = 0;
    if($numbers<=99){
        $value = $number - $numbers;
    }
    return $value;       
} 
}
if(!function_exists('round_up')){
function round_up($number,$decimals) {       
    
    $numbers = substr($number,-2);
    $value = 0;
    if($numbers<=99 && $numbers>=01){
        $value = ($number - $numbers)+100;
    }else{
        $value = ($number - $numbers);
    }
    return round($value,-2);       
} 
}

if(!function_exists('get_FirstAndNextPaymentDate')){
    function get_FirstAndNextPaymentDate($first_paymentdate,$second_payment_date,$next_payment_date,$step,$ints){

        $first_day = Date("d",strtotime($first_paymentdate));
        $second_day= Date("d",strtotime($second_payment_date));

        if($step==1 && $ints==1){
            $numofdays=\Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($first_paymentdate));
            return 1;//Date("Y-m-".Date("d",strtotime($first_paymentdate)),strtotime($next_payment_date));
        }
        if($step==1 && $ints>1){
            $numofdays=\Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse((Date("Y-m-".Date("d",strtotime($second_payment_date)),strtotime($next_payment_date)))));
            
            return 1;//Date("Y-m-".Date("d",strtotime($first_paymentdate)),strtotime($next_payment_date));
        }
        if($step==2 && $ints==2){
            $numofdays=\Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse((Date("Y-m-".Date("d",strtotime($first_paymentdate)),strtotime($next_payment_date)))));
            return 2;//Date("Y-m-".Date("d",strtotime($second_payment_date)),strtotime($next_payment_date));
        }
        if($step==2 && $ints>1){
            if($ints==4){
                
                //dd($numofdays);
            }
            $numofdays=\Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse((Date("Y-m-".Date("d",strtotime($first_paymentdate)),strtotime($next_payment_date)))));
            return Date("Y-m-".Date("d",strtotime($second_payment_date)),strtotime($next_payment_date));
            
        }
        
    }
}
if(!function_exists('get_stepFor2Weekly')){
    function get_stepFor2Weekly($Delivery_id,$int){
        $max_step = DeliveryRepaymentSchedule::where('Delivery_id',$Delivery_id)->orderBy('installment','DESC')->first();
        
        if($max_step==null){
            return 1;
        }else{
           
            if($max_step->step==1){                   
               return 2;
            }       
            else if($max_step->step==2){
                return 1;
            }else{
                return 1;
            }
           
        }
      
       
    }
}
if(!function_exists('get_totalRepayment')){
    function get_totalRepayment($Delivery_id,$duedate){
        $expected_amount = DB::select("
            SELECT
                (lr.principal+lr.interest+lr.fees+lr.penalties) expected_amount
            FROM Delivery_repayment_schedules lr       
            WHERE lr.due_date <='".$duedate."'
            and lr.Delivery_id='".$Delivery_id."' and lr.total_due>0
            limit 1
        ");
        if(empty($expected_amount[0]->expected_amount)){
            $expected_amount = DB::select("
                SELECT
                    (lr.principal+lr.interest+lr.fees+lr.penalties) expected_amount
                FROM Delivery_repayment_schedules lr       
                WHERE lr.due_date >'".$duedate."'
                and lr.Delivery_id='".$Delivery_id."' and lr.total_due>0
                ORDER BY due_date ASC
                LIMIT 1
            ");
            return @$expected_amount[0]->expected_amount;
        }else{
            return @$expected_amount[0]->expected_amount;
        }
       
       
    }
}
if(!function_exists('get_arreaAmountByCO')){
    function get_arreaAmountByCO($Delivery_officer,$duedate,$branch_id){
        $expected_amount = DB::select("
        select
            sum(IFNULL(GetPrincipal_due(l.id,'".$duedate."'),0)) AS principal_overdue,
            sum(IFNULL(GetInterat_due(l.id,'".$duedate."'),0)) AS interest_overdue,
            sum(IFNULL(GetPenalty_due(l.id,'".$duedate."'),0)) AS penalties_overdue,
            sum(IFNULL(GetFee_due(l.id,'".$duedate."'),0)) AS fees_overdue,
            sum(IFNULL(GetTotalPaidDue(l.id,'".$duedate."'),0)) AS total_overdue
     
        FROM Deliverys l
        WHERE l.Delivery_officer_id =".$Delivery_officer."
        AND IFNULL(GetAgeOfDeliveryBR('".$duedate."',l.id,0),0)>1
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
if(!function_exists('get_incomeyeartodate')){
    function get_incomeyeartodate($gl_code,$end_date,$branch_id){
        if($branch_id=="All" || $branch_id==""){

            $data = DB::table("chart_of_accounts")
            ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
            ->join("branches", "journal_entries.branch_id", "branches.id")            
            ->where('chart_of_accounts.active', 1)
            ->where('chart_of_accounts.gl_code', $gl_code)                
            ->where('journal_entries.reversed',0)
            ->whereBetween('journal_entries.date', [date("Y-01-01",strtotime($end_date)), $end_date])
            ->selectRaw("SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit")
           ->first(); 

        }else{
            if($branch_id==10){
                $data = DB::table("chart_of_accounts")
                ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
                ->join("branches", "journal_entries.branch_id", "branches.id")            
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)               
                ->whereBetween('journal_entries.date', [date("Y-01-01",strtotime($end_date)), $end_date])
                ->where('journal_entries.reversed',0)
                ->where('chart_of_accounts.branch_id',$branch_id)
                ->selectRaw("SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit")         
                ->first();
            }else{
                $data = DB::table("chart_of_accounts")
                ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
                ->join("branches", "journal_entries.branch_id", "branches.id")            
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)               
                ->whereBetween('journal_entries.date', [date("Y-01-01",strtotime($end_date)), $end_date])
                ->where('journal_entries.reversed',0)
                ->where('chart_of_accounts.branch_id',$branch_id)
                ->selectRaw("SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit")         
                ->first();
            }
            
        }
        return $data;
    }
}
if(!function_exists('get_TotalMemberInGroup')){
    function get_TotalMemberInGroup($groupId){
        $TotalCount = Delivery::where('group_id',$groupId)->count("group_id");
        return $TotalCount;
    }
}
if (!function_exists('get_repayment_WO_by_co')) {
    function get_repayment_WO_by_co($CoID,$start_date,$end_date,$branch_id)
    {
        $repayment_WO = DB::select("
        SELECT
        SUM(Delivery_transactions.amount) AS amount
        FROM `Delivery_transactions` 
        INNER JOIN `Deliverys` ON `Delivery_transactions`.`Delivery_id` = `Deliverys`.`id` 
        WHERE `Deliverys`.`branch_id` = '".$branch_id."'  AND `Delivery_transactions`.`reversed` = 0 
        AND `Delivery_transactions`.`submitted_on` BETWEEN '".$start_date."' and '".$end_date."' 
        AND Delivery_transactions.Delivery_transaction_type_id in(8) AND Deliverys.`status`='written_off'
        AND Deliverys.Delivery_officer_id = '".$CoID."'
        ");
        
        if(!empty($repayment_WO)){
           
            return $repayment_WO[0]->amount;
        }else{
            return 0;;

        }

        
    }
}
if(!function_exists('get_memberBelowStaff')){
    function get_memberBelowStaff($menager_id){
       
        $user_list = DB::table("assign_member")
        ->Join("users","users.id","assign_member.member_id")
        ->select("assign_member.member_id",
        "assign_member.id",
        "users.first_name",
        "users.last_name")
        ->where("assign_member.menager_id",$menager_id)->get();
       
        $array = [];
        foreach($user_list as $row){
            array_push($array,$row->member_id);
        }
        if(count($array)==0){
          
            $db = DB::table("users")->where('id',$menager_id)->select('id')->get();
          
            foreach($db as $row){
                array_push($array,$row->id);
            }
        }
        return $array;
        
        
    }
}
if(!function_exists('get_memberBelowStaffs')){
    function get_memberBelowStaffs($menager_id){
       
        $array = DB::table("assign_member")
        ->Join("users","users.id","assign_member.member_id")
        ->select("assign_member.member_id",
        "assign_member.id",
        "users.first_name",
        "users.last_name")
        ->where("assign_member.menager_id",$menager_id)->get();
       
        if(count($array)==0){
            $array = DB::table("users")->where('id',$menager_id)->select('users.id',"users.first_name", "users.last_name")->get();   
        }
        return $array;
        
        
    }
}
if(!function_exists('get_BranchBelowStaffs')){
    function get_BranchBelowStaffs($menager_id){
       
        $array = DB::table("assign_branch")
        ->Join("branches","branches.id","assign_branch.branch_id")
        ->select("assign_branch.branch_id",
        "assign_branch.id",
        "branches.name_kh")
        ->where("assign_branch.user_id",$menager_id)->get();
       
        if(count($array)==0){
            $array = DB::table("branches")->where('id',$menager_id)->select('branches.id',"branches.name_kh", "branches.name")->get();   
        }
        return $array;
        
        
    }
}
if (!function_exists('get_repayment_penaltyByCO')) {
    function get_repayment_penaltyByCO($CoID,$start_date,$end_date,$branch_id)
    {
        $repayment_penalty = DB::select("
                SELECT SUM(CREDIT) as amount  FROM journal_entries j 
                INNER JOIN Deliverys l ON l.id = j.reference
                WHERE j.transaction_type='Repayment' AND j.chart_of_account_id IN(SELECT `Delivery_products`.`income_from_penalties_chart_of_account_id` FROM `Delivery_products` WHERE branch_id='".$branch_id."')  
                AND DATE_FORMAT(j.date,'%Y-%m-%d') between '".$start_date."' and '".$end_date."' AND j.reversed=0
                AND l.Delivery_officer_id = '".$CoID."'
        ");
        return $repayment_penalty[0]->amount;
    }
}
if(!function_exists('get_incomecurrectMonth')){

    function get_incomecurrectMonth($gl_code,$start_date,$end_date,$branch_id){
        if($branch_id=="All" || $branch_id==""){
            $data = DB::table("chart_of_accounts")
                ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
                ->join("branches", "journal_entries.branch_id", "branches.id")            
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)                
                ->where('journal_entries.reversed',0)
                ->whereBetween('journal_entries.date', [$start_date, $end_date])
                ->selectRaw("SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit")
                ->first(); 

        }else{
            
            $data = DB::table("chart_of_accounts")
                ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
                ->join("branches", "journal_entries.branch_id", "branches.id")            
                ->where('chart_of_accounts.active', 1)
                ->where('chart_of_accounts.gl_code', $gl_code)
                ->whereBetween('journal_entries.date', [$start_date, $end_date])
                ->where('journal_entries.reversed',0)
                ->where('chart_of_accounts.branch_id',$branch_id)
                ->selectRaw("SUM(IFNULL(journal_entries.debit,0))-SUM(IFNULL(journal_entries.credit,0)) debit,SUM(IFNULL(journal_entries.credit,0))-SUM(IFNULL(journal_entries.debit,0)) credit")         
                ->first();
        }
        return $data;
    }
}
if (!function_exists('get_installment_fee')) {
    function get_installment_fee($Delivery_id){
        $fee_intallment = DeliveryRepaymentSchedule::where('Delivery_id',$Delivery_id)->sum('fees');
        return $fee_intallment;
    }
}

if (!function_exists('get_glName')) {
    function get_glName($lavel1,$branch_id){
        $data = DB::table("chart_of_accounts")
            ->where('branch_id',$branch_id)->where('lavel1',$lavel1)
            ->whereIn('id', function($q){
                $q->selectRaw('DISTINCT(chart_of_account_id)')->from('journal_entries');})
            ->get();
        return $data;
    }
}
if (!function_exists('get_valueByGL')) {
    function get_valueByGL($id,$branch_id,$end_date){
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
            WHERE chart_of_account_id=".$id." and j.branch_id=".$branch_id." and j.reversed=0
            and j.date<='".$end_date."'
        ");
        return $data;
    }
}
if (!function_exists('get_valueByGLLavel')) {
    function get_valueByGLLavel($lavel1,$branch_id,$end_date){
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
            WHERE coa.lavel1=".$lavel1." and j.branch_id=".$branch_id." and j.date<='".$end_date."'
            and j.reversed=0
        ");
        return $data;
    }
}

if (!function_exists('get_AssetvalueByGLLavel')) {
    function get_AssetvalueByGLLavel($branch_id,$end_date){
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
if (!function_exists('get_liabilityEquityvalueByGLLavel')) {
    function get_liabilityEquityvalueByGLLavel($account_type,$branch_id,$endate){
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
if (!function_exists('get_member_new')) {
    function get_member_new($branch_id){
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
        foreach($db as $row){
            array_push($array,$row->member_id);
        }
        if(count($array)==0){
            $db = DB::table("users")->where('branch_id',$branch_id)->select('id')->get();
            foreach($db as $row){
                array_push($array,$row->id);
            }
        }
        
        return $array;
    }
}
if (!function_exists('get_member')) {
    function get_member(){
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
        foreach($db as $row){
            array_push($array,$row->member_id);
        }
        if(count($array)==0){
            $db = DB::table("users")->where('branch_id',Auth::user()->branch_id)->select('id')->get();
            foreach($db as $row){
                array_push($array,$row->id);
            }
        }
        
        return $array;
    }
}
if (!function_exists('get_memberByUserID')) {
    function get_memberByUserID($id){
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
    foreach($db as $row){
        array_push($array,$row->member_id);
    }
    if(count($array)>0){
        return $array;
    }else{
        $db = DB::table('users')->select('id as member_id')->where('id',$id)->get();
        foreach($db as $row){
            array_push($array,$row->member_id);
        }
        return $array;
    }
    
    return $array;
    }
}
if (!function_exists('get_checkHasApproval')) {
    function get_checkHasApproval($branch_id,$startdate,$enddate){
        $db_check =DB::select("
                SELECT count(*) as total_pedding FROM `Delivery_transactions` WHERE reversed=2
                AND submitted_on between '".$startdate."' and '".$enddate."'
                AND branch_id = ".$branch_id."
            ");
        return $db_check[0]->total_pedding;
    }
}

if(!function_exists('get_Createdby')){
    function get_Createdby($id)
    {

        $user = DB::table('users')->where('id',$id);
        if($user->count()>0){
            return $user->selectRaw("CONCAT(`first_name`,' ',`last_name`) as created_by")->first()->created_by;
        }else{
            return "";
        }
        
        
    }
}
if(!function_exists('check_payroll')){
    function check_payroll($id){
        $Delivery = Payroll::where('contract_id',$id)->where('flag',1)->count();
    
        return $Delivery;
    }
}
if(!function_exists('check_contract')){
    function check_contract($id){
        $Delivery = ContractModel::where('employee_id',$id)->count();
        return $Delivery;
    }
}
if(!function_exists('get_contract_num')){
    function get_contract_num(){
        $Delivery = ContractModel::max('num');
        return $Delivery+1;
    }
 }