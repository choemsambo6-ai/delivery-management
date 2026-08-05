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
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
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
            width: 21cm !important;        
            margin-left: 15px;
            margin-right: 5px;
            background: rgb(204,204,204); 
           
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        margin: 0 auto;
        size: A4;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4;
            background: white;
            margin-bottom: 5;
            margin-left: 15px;
            margin-right: 5px;
            margin-top:5;            
            padding:5px;           
            font-family: Battambang,'Roboto', sans-serif !important; 
            width: 21cm !important;
            }
            @media print {
            html, body {
                width: 21cm !important;
                height: auto;                 
                page-break-after: always;   
                page-break-after: avoid;
                page-break-before: avoid;   
                display: block;  
                margin-left: 15px;
                 margin-right: 5px;       
                }
            /* ... the rest of the rules ... */
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            }  
            th {
                white-space: nowrap;
            }  
            .pagebreak {page-break-after: always;}       
        </style>
    </head>
    <body>
    <page size="A4" style="padding-left:15px;">                  
        <table style="width:100%;">
          <tr>
            <td>
                <table style="width:100%;">
                    <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                        <td>
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">      
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>
                                <td style="text-align:center;">{{$company_name_eng}}</td>
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    របាយការណ៍ បញ្ជីចំណូល-ចំណាយ (បេឡាសាច់ប្រាក់) 
                                </td>                    
                            </tr>                                     
                     
                            <tr>
                                <td>
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:80px;border-radius: 10px;margin-top:-100px;"/>                                        
                                    @endif
                                </td>
                            </tr>     
                            <tr>
                                <td>
                                    <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                                </td>
                            </tr>   
                            <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                                <td>
                                    សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name_kh }}</span>
                                </td>
                            </tr>  
                            <tr>
                                <td>
                                    <hr style="border: 1px solid #19191b;"/>
                                </td>
                            </tr> 
                        </table>
                        <table style="width:100%">
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" rowspan="2">ល.រ</td>
                                        <!-- <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" colspan="2">លេខប័ណ្ណ</td> -->
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" rowspan="2">ថ្ងៃ ខែ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;vertical-align: middle;" rowspan="2">បរិយាយ</td> 
                                        <!-- <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" rowspan="2">រូបិយប័ណ្ណ</td> -->
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;">ចំណូល</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;">ចំណាយ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;" rowspan="2">សមតុល្យ</td>                                           
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">ទឹកប្រាក់</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">ទឹកប្រាក់</td> 
                                    </td>
                                    <tbody>
                                        <?php 
                                            $usd = DB::table('exchange_rate_history')->orderBy('rate_date', 'desc')->first();
                                            $data = DB::select(
                                                "
                                            SELECT * FROM(SELECT 
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                'ទទួលប្រាក់ - ' as Descs,
                                                CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                SUM(j.credit) AS total,
                                                IFNULL(GetRepaymentWrittenOffBalance(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS WOTran,
                                                IFNULL(GetRepaymentIntBalance(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                                IFNULL(GetRepaymentFeeCollection(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                                IFNULL(GetRepaymentPrincipal(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                                IFNULL(GetRepaymentPenalty(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran,
                                                0 as total_disbursement,
                                                0 AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN clients c ON c.id = j.client_id
                                               
                                                WHERE 
                                                j.transaction_type='Repayment' 
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d') between '".$_GET['start_date']."' and '".$_GET['end_date']."' 
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                              
                                                and j.branch_id='".$_GET['branch_id']."'
                                                AND j.reversed=0
                                                GROUP BY j.reference

                                                union all

                                                SELECT 
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                'បើកប្រាក់ -  ' as Descs,
                                                CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                0 AS total,
                                                0 AS WOTran,
                                                0 AS IntTran,
                                                0 AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                SUM(j.debit) AS total_disbursement,
                                                0 AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN clients c ON c.id = j.client_id
                                                INNER JOIN loans l ON l.id = j.reference
                                                WHERE 
                                                j.transaction_type='loan_disbursement'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')  between '".$_GET['start_date']."' and '".$_GET['end_date']."' 
                                                and j.reversed=0 AND l.restructure_status IS NULL
                                                and j.chart_of_account_id  in(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."')
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                                and l.currency_id = '".@$_GET['currency_id']."'
                                                and l.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                'សេវារដ្ធបាល - ' as Descs,
                                                CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                0 AS total,
                                                0 AS WOTran,
                                                0 AS IntTran,
                                                IFNULL(GetDisburmentFeeCollection(c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                0 AS total_disbursement,
                                                0 AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN clients c ON c.id = j.client_id
                                                WHERE 
                                                j.transaction_type='repayment_at_disbursement'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')  between '".$_GET['start_date']."' and '".$_GET['end_date']."' 
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                                and j.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                '' AS Descs,
                                                c.name_khr AS client_name,
                                                0 AS total,
                                                0 AS WOTran,
                                                0 AS IntTran,
                                                0 AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                0 AS total_disbursement,
                                                SUM(j.debit) AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                WHERE 
                                                j.transaction_type='expense'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d') between '".$_GET['start_date']."' and '".$_GET['end_date']."'  AND j.debit!=0
                                                AND j.reversed=0
                                                and j.currency_id = '".@$_GET['currency_id']."'
                                                and j.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                '' AS Descs,
                                                c.name_khr AS client_name,
                                                0 AS total,
                                                0 AS WOTran,
                                                0 AS IntTran,
                                                0 AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                0 AS total_disbursement,
                                                0 AS total_expense,
                                                SUM(j.credit) AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                WHERE 
                                                j.transaction_type='income'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d') between '".$_GET['start_date']."' and '".$_GET['end_date']."'  AND j.credit!=0
                                                AND j.reversed=0
                                                and j.currency_id = '".@$_GET['currency_id']."'
                                                and j.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                    j.id,
                                                    0 AS cash_in,
                                                    0 AS cash_out,
                                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                        
                                                    c.id AS customer_code,
                                                    j.reference AS AccountNumber,
                                                    'ដក់ប្រាក់ ' AS Descs,
                                                    c.name_khr AS client_name,
                                                    0 AS total,
                                                    0 AS WOTran,
                                                    0 AS IntTran,
                                                    0 AS FeeTran,
                                                    0 AS PrincipalTran,
                                                    0 AS PenaltyTran,
                                                    0 AS total_disbursement,
                                                    SUM(j.credit) AS total_expense,
                                                    0 AS total_income,
                                                    SUM(j.credit) AS total_cashout,
                                                    0 AS total_cashin,
                                                    j.currency_id
                                                    FROM `journal_entries` j
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE 
                                                    j.transaction_type='manual_entry'
                                                    AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')  between '".$_GET['start_date']."' and '".$_GET['end_date']."'  
                                                    AND j.chart_of_account_id in(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."')
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    GROUP BY j.Transaction_number

                                                    union all

                                                    SELECT 
                                                    j.id,
                                                    0 AS cash_in,
                                                    0 AS cash_out,
                                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                        
                                                    c.id AS customer_code,
                                                    j.reference AS AccountNumber,
                                                    'ចំណាយទិញ Asset' AS Descs,
                                                    c.name_khr AS client_name,
                                                    0 AS total,
                                                    0 AS WOTran,
                                                    0 AS IntTran,
                                                    0 AS FeeTran,
                                                    0 AS PrincipalTran,
                                                    0 AS PenaltyTran,
                                                    0 AS total_disbursement,
                                                    SUM(j.credit) AS total_expense,
                                                    0 AS total_income,
                                                    SUM(j.credit) AS total_cashout,
                                                    0 AS total_cashin,
                                                    j.currency_id
                                                    FROM `journal_entries` j
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE 
                                                    j.transaction_type='fixed_manual_entry'
                                                    AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d') between '".$_GET['start_date']."' and '".$_GET['end_date']."' 
                                                    AND j.chart_of_account_id in(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."')
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    GROUP BY j.Transaction_number
                                                    union all
                                                    SELECT 
                                                    j.id,
                                                    0 AS cash_in,
                                                    0 AS cash_out,
                                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                       
                                                    c.id AS customer_code,
                                                    j.reference AS AccountNumber,
                                                    'ដាក់ប្រាក់ចូល ' AS Descs,
                                                    c.name_khr AS client_name,
                                                    0 AS total,
                                                    0 AS WOTran,
                                                    0 AS IntTran,
                                                    0 AS FeeTran,
                                                    0 AS PrincipalTran,
                                                    0 AS PenaltyTran,
                                                    0 AS total_disbursement,
                                                    0 AS total_expense,
                                                    SUM(j.debit) AS total_income,
                                                    0 AS total_cashout,
                                                    SUM(j.debit) AS total_cashin,
                                                    j.currency_id
                                                    FROM `journal_entries` j
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE 
                                                    j.transaction_type='manual_entry'
                                                    AND j.debit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')  between '".$_GET['start_date']."' and '".$_GET['end_date']."'                                                 
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    AND c.id=(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."') 
                                                  
                                                    GROUP BY j.Transaction_number
                                                )x 
                                                order by x.id asc
                                                "
                                            );
                                            $i=1;
                                            if(@$_GET['currency_id']==1){
                                                $cash_forward = DB::select("
                                                SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) as total_cash FROM journal_entries j 
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE c.account_type='asset' AND c.id=(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=1 AND branch_id='".$_GET['branch_id']."') AND j.reversed=0
                                                    AND j.currency_id = 1
                                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')<'".$_GET['start_date']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                ");

                                            }else{
                                                $cash_forward = DB::select("
                                                    SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) as total_cash FROM journal_entries j 
                                                        INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                        WHERE c.account_type='asset' AND c.id=(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."') AND j.reversed=0
                                                        AND j.currency_id = 2
                                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')<'".$_GET['start_date']."'
                                                        and j.branch_id='".$_GET['branch_id']."'
                                                    ");
                                            }
                                            $total_cash_forward = $cash_forward[0]->total_cash;
                                            $total_cash_begin = $cash_forward[0]->total_cash;
                                            $other_income = 0;
                                            $fee = 0;
                                            $penalty = 0;
                                            $int = 0;
                                            $pri = 0;
                                            $WO = 0;
                                            $total_disbursement = 0;
                                            $other_expense =0;
                                            $j =1;
                                            $k =1;
                                        ?>
                                         <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:right;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;;font-weight: bold;" colspan="5">សមតុល្យដើមគ្រា</td>
                                            <td style="text-align:right;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;;font-weight: bold;">{{ number_format($total_cash_begin,0) }}</td>
                                        </tr>
                                         @foreach($data as $row)
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                              
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{ date('d-m-Y', strtotime($row->transaction_date)) }}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{ $row->Descs }} {{ $row->client_name }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->total_income,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->WOTran,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;"><?php 
                                                    if($row->currency_id==2){                                                    
                                                        $total_cash_forward=$total_cash_forward+($row->total_income+$row->FeeTran+$row->PrincipalTran+$row->PenaltyTran+$row->IntTran+$row->WOTran)-($row->total_disbursement+$row->total_expense);
                                                        $total_cash_forward=$total_cash_forward;
                                                        echo number_format($total_cash_forward,2);
                                                    }else{
                                                        $total_cash_forward=$total_cash_forward;
                                                        echo number_format($total_cash_forward,2);
                                                    }
                                                    $other_income =$other_income + $row->total_income;
                                                    $fee = $fee + $row->FeeTran;
                                                    $penalty =$penalty+$row->PenaltyTran;
                                                    $int = $int + $row->IntTran;
                                                    $pri = $pri + $row->PrincipalTran;
                                                    $WO = $WO + $row->WOTran;
                                                    $total_disbursement =$total_disbursement+ $row->total_disbursement;
                                                    $other_expense = $other_expense +$row->total_expense;
                                                ?></td>
                                            </tr>
                                            @endforeach
                                    </tbody>
                                    <tfooter>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{ number_format($other_income,2) }}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{ number_format($WO,2) }}</td>
 
                                    </tr>
                                    </tfooter>      

                                </table>
                        </td>
                    </tr>               
                    <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                        <td>
                            <table style="text-align:center;width:100%">
                                <tr>
                                    <td style="width:25%" align="center">
                                      <br/>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                <div style="padding-top: 80px;font-size:12px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <br/>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 80px;font-size:16px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                        </div>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">គណនេយ្យករ</h6>
                                                
                                                <div style="padding-top: 80px;;font-size:16px;">......................</div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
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
                var url = "{{ route('accounting.cash_flow') }}";
                //window.location.href=url;
            };
            
        });
    </script>
</html>
