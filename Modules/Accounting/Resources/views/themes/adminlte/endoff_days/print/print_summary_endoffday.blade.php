<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="{{ asset('themes/adminlte/css/adminlte.css') }}" type="text/css">
        <link rel="stylesheet" href="{{ asset('themes/adminlte/css/custom.css') }}" type="text/css"/>
        <link rel="preload" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer"></noscript>
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">   
    <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
            $data = DB::select("
            SELECT 
                concat(u.first_name,' ',u.last_name) AS created_by,
                c.name_khr as acctype,
                SUM(ifnull(j.debit,0)) - sum(ifnull(j.credit,0)) AS amount,
                j.created_at
             FROM journal_entries j 
            INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
            INNER JOIN users u ON u.id = j.created_by_id
            WHERE c.account_type='expense' AND j.reversed=0 AND j.created_at>=CURDATE();");
            $i=1;
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 29cm;
            min-height: 29.7cm;            
            background: rgb(204,204,204); 
            font-size:18px !important;
            background: white;
        }
       
        page {
        size: A4;
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        background: white;
        }
        @page {
            size: A4;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;     
            width: 21cm !important;
            padding:5px;
            }
            @media print {
            html, body {
                width: 21cm !important;
                min-height: 29.7cm;
                height: auto;       
                background: white;              
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
               
                th {
                    white-space: nowrap;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>

            <page size="A4" style="padding:10px;">                  
                           
            <table style="width:100%;">     
                <tr>
                    <td>
                    <table style="width:100%;">
                        <tr style="margin-top:-10px;">
                            <td style="text-align:center;">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name}}
                                </span>
                            </td>                               
                        </tr>
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                    {{$company_name_eng}}
                                </span>
                                <br/>
                                <span  style="margin-top:-30px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍សង្ខេបប្រតិបត្ដិការបិទបញ្ជីរប្រចាំថ្ងៃ​​​​​                  
                                </span>
                            </td>                    
                        </tr> 
                        <tr>
                            <td>   
                                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-left:65px;margin-top:-100px;"/>
                                    
                                @endif
                            </td>
                        </tr>     
                        <tr>
                            <td>      
                                <span  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                </span>                   
                                
                                
                            </td>
                        </tr>          
                        <tr>
                            <td>
                                <span style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}    ​​​​​​​​</span>
                                <br/><span style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}​​​​​​​​</span>
                            </td>
                        </tr> 
                    </table>
                    <table id="data-table" class="table table-bordered body">
                        <thead>
                        <tr>
                            <th>
                                ល.រ
                            </th>
                            <th style="white-space: nowrap;">
                                ប្រភេទប្រតិបត្ដិការ
                            </th>
                            <th colspan="2" style="text-align:center;white-space: nowrap;">
                                លុយចូល (Debit)
                            </th>
                            <th colspan="2" style="text-align:center;white-space: nowrap;">
                                លុយចេញ (Credit)
                            </th>
                            <th style="white-space: nowrap;">
                                មើលព័ត៌មានលំអិត
                            </th>
                                                
                        </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $debit_disburment = 0;
                                $debit_disburment_usd = 0;
                                $credit_disburment = 0;
                                $credit_disburment_usd = 0;
                            ?>
                            <tr>
                                <td rowspan="5" style="vertical-align: middle;text-align:center">1</td>
                                <td style="font-weight:bold;background-color: #dee2e6;white-space: nowrap;"><span>ប្រតិបត្ដិការបញ្ចេញឥណទាន</span></td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់រៀល</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់ដុល្លារ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់រៀល</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់ដុល្លារ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;"></td>
                            </tr>
                            <?php 
                                $disburment = DB::select("
                                SELECT 
                                    DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,                                
                                    SUM(j.debit) AS total_disbursement                                    
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                    INNER JOIN loans l ON l.id = j.reference
                                WHERE 
                                j.transaction_type='loan_disbursement' and j.reversed=0
                                and j.reversed=0 AND l.restructure_status IS NULL
                                and j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                                AND DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$date."' 
                                and j.branch_id='".Auth::user()->branch_id."'
                                ");
                                $disburment_usd = DB::select("
                                SELECT 
                                    DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,                                
                                    SUM(j.debit) AS total_disbursement                                    
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                    INNER JOIN loans l ON l.id = j.reference
                                WHERE 
                                j.transaction_type='loan_disbursement' and j.reversed=0
                                and j.reversed=0 AND l.restructure_status IS NULL
                                and j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                                AND DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$date."' 
                                and j.branch_id='".Auth::user()->branch_id."'
                                ");
                                $credit_disburment = $credit_disburment+@$disburment[0]->total_disbursement;
                                $credit_disburment_usd = $credit_disburment_usd+@$disburment_usd[0]->total_disbursement;
                            ?>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">1- ទឹកប្រាក់ផ្ដល់អោយទៅអតិថិជន</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</span></td>
                                <td style="margin:0;padding:5px;text-align:right">0</td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format(@$disburment[0]->total_disbursement,0) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format(@$disburment_usd[0]->total_disbursement,0) }}</span></td>
                                <td></td>
                            </tr>
                            <?php 
                                $disburment_RE = DB::select("
                                SELECT 
                                    DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,                                
                                    SUM(j.debit) AS total_disbursement                                    
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                WHERE 
                                j.transaction_type='loan_disbursement' and j.reversed=0
                                AND DATE_FORMAT(j.created_at,'%Y-%m-%d')='".@$date."' AND j.reference IN(SELECT id FROM loans WHERE restructure_status='active')
                                AND j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                                and j.branch_id='".Auth::user()->branch_id."'
                                ");

                                $disburment_RE_USD = DB::select("
                                SELECT 
                                    DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,                                
                                    SUM(j.debit) AS total_disbursement                                    
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                    
                                WHERE 
                                j.transaction_type='loan_disbursement' and j.reversed=0
                                AND DATE_FORMAT(j.created_at,'%Y-%m-%d')='".@$date."' AND j.reference IN(SELECT id FROM loans WHERE restructure_status='active')
                                AND j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                                and j.branch_id='".Auth::user()->branch_id."'
                                ");
                                $credit_disburment = $credit_disburment+@$disburment_RE[0]->total_disbursement;
                                $credit_disburment_usd = $credit_disburment_usd+@$disburment_RE_USD[0]->total_disbursement;
                            ?>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">2- អតិថិជន Restructure </span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td style="margin:0;padding:5px;text-align:right">0</td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format(@$disburment_RE[0]->total_disbursement,0)}}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format(@$disburment_RE_USD[0]->total_disbursement,0)}}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                            </tr>
                            <?php 
                                $FeeTran = DB::select("
                                
                                SELECT         
                                    SUM(IFNULL(GetDisburmentFeeCollection(l.client_id,'".@$date."'),0)) AS FeeTran                                   
                                    FROM `journal_entries` j
                                    INNER JOIN loans l ON l.id = j.reference
                                    WHERE 
                                    j.transaction_type='repayment_at_disbursement' 
                                            and j.reversed=0 and j.chart_of_account_id in(SELECT DISTINCT(income_from_fees_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                                             
                                            and DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$date."'  
                                            and j.branch_id='".Auth::user()->branch_id."'            
                                ");
                                $A=count($FeeTran);
                                if($A>0){
                                    $debit_disburment = $debit_disburment+@$FeeTran[0]->FeeTran;
                                }

                                $FeeTran_USD = DB::select("
                                
                                SELECT         
                                    SUM(IFNULL(GetDisburmentFeeCollection(l.client_id,'".@$date."'),0)) AS FeeTran                                   
                                    FROM `journal_entries` j
                                    INNER JOIN loans l ON l.id = j.reference
                                    WHERE 
                                    j.transaction_type='repayment_at_disbursement' 
                                            and j.reversed=0 and j.chart_of_account_id in(SELECT DISTINCT(income_from_fees_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                                           
                                            and DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$date."'    
                                            and j.branch_id='".Auth::user()->branch_id."'    
                                ");
                                $B=count($FeeTran_USD);
                                if($A>0){
                                    $debit_disburment_usd = $debit_disburment_usd+@$FeeTran_USD[0]->FeeTran;
                                }
                            ?>

                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">3- សេវារដ្ឋបាលពេលបញ្ចេញឥណទាន</span></td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span>{{ number_format(@$FeeTran[0]->FeeTran,0)}}</span></td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span>{{ number_format(@$FeeTran_USD[0]->FeeTran,0)}}</span></td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span>0</td>
                                <td style="margin:0;padding:5px;text-align:right">0</td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="margin:0;padding:5px;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">{{ number_format(@$debit_disburment,0)}}</span></td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">{{ number_format(@$debit_disburment_usd,0)}}</span></td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">{{ number_format(@$credit_disburment,0)}}</td>
                                <td style="margin:0;padding:5px;margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">{{ number_format(@$credit_disburment_usd,0)}}</td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                            </tr>

                            <?php 
                                $collection_sheeting = DB::select("
                                    SELECT
                                        SUM(IntTran) AS IntTran,
                                        SUM(FeeTran) AS FeeTran,
                                        SUM(PrincipalTran) AS PrincipalTran,
                                        SUM(PenaltyTran) AS PenaltyTran
                                    FROM(
                                    SELECT 
                                        DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                        IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                        IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                        IFNULL(GetRepaymentPrincipal(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                        IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                        FROM `journal_entries` j
                                        INNER JOIN clients c ON c.id = j.client_id
                                        INNER JOIN loans l on l.id = j.reference
                                        WHERE 
                                        j.transaction_type='Repayment' and j.reversed=0
                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                        and j.currency_id=2
                                        and j.branch_id='".Auth::user()->branch_id."'
                                        GROUP BY l.id
                                    )X
                                ");
                                $collection_sheeting_usd = DB::select("
                                    SELECT
                                        SUM(IntTran) AS IntTran,
                                        SUM(FeeTran) AS FeeTran,
                                        SUM(PrincipalTran) AS PrincipalTran,
                                        SUM(PenaltyTran) AS PenaltyTran
                                    FROM(
                                    SELECT 
                                        DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                        IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                        IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                        IFNULL(GetRepaymentPrincipal_usd(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                        IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                        FROM `journal_entries` j
                                        INNER JOIN clients c ON c.id = j.client_id
                                        INNER JOIN loans l on l.id = j.reference
                                        WHERE 
                                        j.transaction_type='Repayment' and j.reversed=0
                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                        and j.currency_id=1
                                        and j.branch_id='".Auth::user()->branch_id."'
                                        GROUP BY l.id
                                    )X
                                ");
                            ?>
                            <?php 
                                $other_income = DB::select("
                                    SELECT 
                                        c.name_khr AS client_name,                                   
                                        SUM(j.credit) AS total_income
                                    FROM `journal_entries` j
                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                    WHERE 
                                    j.transaction_type='income' and j.reversed=0
                                    AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                    and j.currency_id=2
                                    and j.branch_id='".Auth::user()->branch_id."'
                                    GROUP BY c.id
                                ");
                                $other_income_usd = DB::select("
                                    SELECT 
                                        c.name_khr AS client_name,                                   
                                        SUM(j.credit) AS total_income
                                    FROM `journal_entries` j
                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                    WHERE 
                                    j.transaction_type='income' and j.reversed=0
                                    AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                    and j.currency_id=1
                                    and j.branch_id='".Auth::user()->branch_id."'
                                    GROUP BY c.id
                                ");
                                $i=5;
                            
                                $other_incomes = COUNT($other_income)+$i;
                            ?>
                            <tr>
                                <td rowspan="{{ $other_incomes+1 }}" style="vertical-align: middle;text-align:center">2</td>
                                <td style="font-weight:bold;background-color: #dee2e6;white-space: nowrap;">ប្រតិបត្ដិការប្រមូលប្រាក់បានពីអតិថិជន</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់រៀល</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់ដុល្លារ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់រៀល</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់ដុល្លារ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;"></td>
                            </tr>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">1- ប្រាក់ដើមដែលប្រមូលបាន</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting[0]->PrincipalTran,0) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting_usd[0]->PrincipalTran,2) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">2- ការប្រាក់ដែលប្រមូលបាន</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting[0]->IntTran,0) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting_usd[0]->IntTran,2) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">3- សេវាប្រតិបត្តិការណ៍ឥណទានប្រមូលបាន</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting[0]->FeeTran,0) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting_usd[0]->FeeTran,2) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">4- ប្រាក់ពិន័យដែលប្រមូលបាន</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($collection_sheeting[0]->PenaltyTran,0) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right">{{ number_format($collection_sheeting_usd[0]->PenaltyTran,2) }}</td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                            </tr>
                        
                            @foreach($other_income as $row)
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">{{$i++}}- {{ $row->client_name }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>{{ number_format($row->total_income,2) }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                                <td style="margin:0;padding:5px;text-align:right"><span>0</td>
                                <td></td>
                                <td></td>
                            </tr>   
                            @endforeach
                            <?php 
                                $total_collection = DB::select("
                                SELECT
                                (SUM(IntTran)+
                                        SUM(FeeTran)+
                                        SUM(PrincipalTran)+
                                        SUM(PenaltyTran)+
                                        IFNULL((SELECT 
                                        SUM(j.credit) AS total_income
                                        FROM `journal_entries` j
                                        INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                        WHERE 
                                        j.transaction_type='income' and j.reversed=0
                                        AND j.credit!=0
                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                        and j.branch_id='".Auth::user()->branch_id."'
                                    ),0)
                                ) AS TOTAL
                                        FROM(
                                        SELECT 
                                            DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,
                                            IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                            IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                            IFNULL(GetRepaymentPrincipal(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                            IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                            FROM `journal_entries` j
                                            INNER JOIN clients c ON c.id = j.client_id
                                            INNER JOIN loans l on l.id = j.reference
                                            WHERE 
                                            j.transaction_type='Repayment' and j.reversed=0
                                            and j.currency_id=2
                                            AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                            and j.branch_id='".Auth::user()->branch_id."'
                                    GROUP BY l.id
                                )X");

                                $total_collection_usd = DB::select("
                                SELECT
                                (SUM(IntTran)+
                                        SUM(FeeTran)+
                                        SUM(PrincipalTran)+
                                        SUM(PenaltyTran)+
                                        IFNULL((SELECT 
                                        SUM(j.credit) AS total_income
                                        FROM `journal_entries` j
                                        INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                        WHERE 
                                        j.transaction_type='income' and j.reversed=0
                                        AND j.credit!=0
                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                        and j.branch_id='".Auth::user()->branch_id."'
                                    ),0)
                                ) AS TOTAL
                                        FROM(
                                        SELECT 
                                            DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                            IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                            IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                            IFNULL(GetRepaymentPrincipal_usd(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                            IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                            FROM `journal_entries` j
                                            INNER JOIN clients c ON c.id = j.client_id 
                                            INNER JOIN loans l on l.id = j.reference
                                            WHERE 
                                            j.transaction_type='Repayment' and j.reversed=0
                                            and j.currency_id=1
                                            AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."'
                                            and j.branch_id='".Auth::user()->branch_id."'
                                            
                                    GROUP BY l.id
                                )X");
                            ?>
                            <tr>
                                <td style="margin:0;padding:5px;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">{{ number_format(@$total_collection[0]->TOTAL,0)}}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">{{ number_format(@$total_collection_usd[0]->TOTAL,2)}}</span></td>
                                <td style="margin:0;padding:5px;text-align:right"><span style="font-weight:bold;">0</td>
                                <td style="margin:0;padding:5px;text-align:right">0</td>
                                <td style="margin:0;padding:5px;text-align:right"></td>
                            </tr>
                            <?php
                                $exspance = DB::select("
                                SELECT 
                                0 AS cash_in,
                                0 AS cash_out,
                                DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,
                                c.id AS customer_code,
                                j.reference AS AccountNumber,
                                '' AS Descs,
                                c.name_khr AS client_name,
                                0 AS total,
                                0 AS IntTran,
                                0 AS FeeTran,
                                0 AS PrincipalTran,
                                0 AS PenaltyTran,
                                0 AS total_disbursement,
                                SUM(j.debit) AS total_expense,
                                0 AS total_income,
                                0 AS total_cashout,
                                0 AS total_cashin
                                FROM `journal_entries` j
                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                WHERE 
                                c.account_type='expense' and j.reversed=0
                                AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."' AND j.debit!=0
                                and c.branch_id = '".Auth::user()->branch_id."'
                                and j.branch_id='".Auth::user()->branch_id."'
                                GROUP BY c.id
                            ");
                                $e = 1;
                                $exspances = COUNT($exspance)+2;   
                                $total_exspance = 0; 
                            ?>
                            <tr>
                                <td rowspan="{{ $exspances }}" style="vertical-align: middle;text-align:center">3</td>
                                <td style="font-weight:bold;background-color: #dee2e6;white-space: nowrap;">ប្រតិបត្ដិការចំណាយ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់រៀល</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់ដុល្លារ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់រៀល</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">ប្រាក់ដុល្លារ</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;"></td>
                            </tr>
                            
                            @foreach($exspance as $row)
                            <?php
                                $total_exspance = $total_exspance+@$row->total_expense;
                            ?>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">{{ $e++ }}- {{ $row->client_name }}</span></td>
                                <td style="margin:0;padding:5px;text-align:right;"><span style="margin-left:10px;">0</td>
                                <td style="margin:0;padding:5px;text-align:right;"><span style="margin-left:10px;">0</td>
                                <td style="margin:0;padding:5px;text-align:right;"><span style="margin-left:10px;">{{ number_format(@$row->total_expense,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;"><span style="margin-left:10px;">0</td>
                                <td></td>
                            </tr>
                            @endforeach
                            <tr>
                                <td style="margin:0;padding:5px;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold"><span>0</span></td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">0</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$total_exspance,0)}}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">0</td>
                                <td></td>
                            </tr>
                            <?php
                               $widthdrawal = DB::select("
                               SELECT                                        
                                   'ដក់ប្រាក់ចេញពី ' AS Descs,
                                   c.name_khr AS client_name,
                                   SUM(j.credit) AS total_cashout                                       
                                   FROM `journal_entries` j
                                   INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                               WHERE 
                               j.transaction_type='manual_entry' and j.reversed=0
                               AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."' AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                               and c.branch_id = '".Auth::user()->branch_id."'
                               and j.branch_id='".Auth::user()->branch_id."'
                              
                           "); 
                           $widthdrawal_USD = DB::select("
                           SELECT                                        
                               'ដក់ប្រាក់ចេញពី ' AS Descs,
                               c.name_khr AS client_name,
                               SUM(j.credit) AS total_cashout                                       
                               FROM `journal_entries` j
                               INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                           WHERE 
                           j.transaction_type='manual_entry' and j.reversed=0
                           AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$date."' AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                           and c.branch_id = '".Auth::user()->branch_id."'
                           and j.branch_id='".Auth::user()->branch_id."'
                                
                            "); 
                            ?>

                            <tr style="margin:0;padding:0;">
                                <td style="margin:0;padding:5px;vertical-align: middle;text-align:center" rowspan="3"><span>4</span></td>
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">1- ប្រតិបត្ដិការដក់ប្រាក់ពីគណនី Cash on Head</span></td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">0</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">0</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$widthdrawal[0]->total_cashout,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$$widthdrawal_USD[0]->total_cashout,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold"></td>
                            </tr>
                        
                            <?php
                            $diposit = DB::select("
                            SELECT                            
                            SUM(j.debit) AS total_cashin
                            FROM `journal_entries` j
                            INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                            WHERE 
                            j.transaction_type='manual_entry' and j.reversed=0
                            AND j.debit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                            AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                            and c.branch_id = '".Auth::user()->branch_id."'
                            and j.branch_id='".Auth::user()->branch_id."'
                            GROUP BY j.date
                            ");
                            $diposit_USD = DB::select("
                            SELECT                            
                            SUM(j.debit) AS total_cashin
                            FROM `journal_entries` j
                            INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                            WHERE 
                            j.transaction_type='manual_entry' and j.reversed=0
                            AND j.debit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$date."'
                            AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                            and c.branch_id = '".Auth::user()->branch_id."'
                            and j.branch_id='".Auth::user()->branch_id."'
                            GROUP BY j.date
                            ");
                        ?>
                            <tr style="margin:0;padding:0;">                           
                                <td style="margin:0;padding:5px;font-style: italic;"><span style="margin-left:10px;">2- ប្រតិបត្ដិការដាក់ប្រាក់ចូលគណនី Cash on Head</span></td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$diposit[0]->total_cashin,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$diposit_USD[0]->total_cashin,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">0</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">0</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold"></td>
                            </tr>
                            <tr>
                                <td style="margin:0;padding:5px;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$diposit[0]->total_cashin,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$diposit_USD[0]->total_cashin,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$widthdrawal[0]->total_cashout,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold">{{ number_format(@$$widthdrawal_USD[0]->total_cashout,0) }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    
                        <footer>
                        <?php
                                $asset_and_bank = DB::select("
                                        SELECT 
                                        a.name as gl_name,
                                        (IFNULL(SUM(j.debit),0) - IFNULL(SUM(j.credit),0)) AS asset_amount
                                        FROM journal_entries j 
                                        INNER JOIN chart_of_accounts a ON a.id = j.chart_of_account_id
                                        WHERE reversed=0 AND a.account_type='asset' AND a.bank_and_cash_fitter=1
                                        and j.branch_id='".Auth::user()->branch_id."' and a.branch_id = '".Auth::user()->branch_id."'
                                        and a.ccy_type =2
                                        and DATE_FORMAT(j.date,'%Y-%m-%d')<='".@$date."'
                                        GROUP BY a.gl_code
                                        UNION ALL
                                        SELECT 
                                        a.name as gl_name,
                                        (IFNULL(SUM(j.debit),0) - IFNULL(SUM(j.credit),0)) AS asset_amount                                    
                                        FROM journal_entries j 
                                        INNER JOIN chart_of_accounts a ON a.id = j.chart_of_account_id
                                        WHERE reversed=0 AND a.account_type='asset' AND a.bank_and_cash_fitter=1
                                        and a.ccy_type=1
                                        and DATE_FORMAT(j.date,'%Y-%m-%d')<='".@$date."'
                                        and j.branch_id='".Auth::user()->branch_id."' and a.branch_id = '".Auth::user()->branch_id."'
                                        GROUP BY a.gl_code
                                    ");
                                $e = 1;
                                $asset_and_banks = count($asset_and_bank)+1;
                                $total_asset_and_bank = 0; 
                            ?>
                            
                            <tr>
                                <td rowspan="{{ $asset_and_banks }}" style="margin:0;padding:0;vertical-align: middle;text-align:center"><span>5</span></td>
                                <td style="font-weight:bold;background-color: #dee2e6;margin:0;padding:5px;">ប្រតិបត្ដិការសាច់ប្រាក់ក្នុងដៃ និងធនាគារ</td>
                                <td style="background-color: #dee2e6;margin:0;padding:5px;text-align:right"></td>
                                <td style="background-color: #dee2e6;margin:0;padding:5px;text-align:right"></td>
                                <td style="background-color: #dee2e6;margin:0;padding:5px;text-align:right"></td>
                                <td style="background-color: #dee2e6;margin:0;padding:5px;text-align:right"></td>
                                <td style="background-color: #dee2e6;margin:0;padding:5px;text-align:right"></td>
                            </tr>

                            @foreach($asset_and_bank as $row)
                            <?php
                                $total_asset_and_bank = $total_asset_and_bank+@$row->asset_amount;
                            ?>
                            <tr>
                                <td style="margin:0;padding:5px;font-style: italic;" colspan="1"><span style="margin-left:10px;">{{ $e++ }}- {{ $row->gl_name }}</span></td>
                                <td style="margin:0;padding:5px;text-align:left" colspan="4"><span style="margin-left:10px;">{{ number_format(@$row->asset_amount,) }}</td>                            
                                <td></td>
                            </tr>
                            @endforeach  
                               
                        </footer>    
                                  
                        </table>
                    </td>
                </tr>               
                <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td>
                        <table style="text-align:center;" class="table table-borderless">
                            <tr>
                                <td style="width:25%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:600;font-size:16px;">បានឃើញនឹងឯកភាព</h6>
                                            <div style="padding-top: 60px;font-size:16px;">..................</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="width:50%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                            <div style="padding-top: 60px;font-size:16px;">...................</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="width:50%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:600;font-size:16px;">គណនេយ្យករ</h6>
                                            
                                            <div style="padding-top: 60px;;font-size:16px;">......................</div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>           
            </page>
    </body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        $( document ).ready(function() {

            window.print();
            window.onafterprint = function() {
                // var url = "{{ route('accounting.end_off_days.print_fees') }}";
                // window.location.href=url;
            };
            
        });
    </script>
</html>
