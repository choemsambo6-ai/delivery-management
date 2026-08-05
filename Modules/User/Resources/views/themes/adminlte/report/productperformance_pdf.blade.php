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
            if($end_date==null){
                $monthly = KhmerDateTime::parse(Now());  
            }
            else{
            $monthly = KhmerDateTime::parse($end_date);
            }
        ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 100%;          
            margin: auto;
            background: rgb(2040404);
           
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
            background: white;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding:5px;
            font-family: Battambang,'Roboto', sans-serif !important; 
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                                 
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>
        
            <page size="A4 landscape" style="padding:10px;"> 
     
        <?php
             
              $dateTime = KhmerDateTime::parse(Now());
        ?>
      
            <div class="card" style="padding:10px;">
            <?php
            if(@$_GET['loan_product_id']!=''){

                $officer_list =  DB::table('loan_products')
                ->join("loans", "loans.loan_product_id", "loan_products.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->where('loans.branch_id', @$branch_id)   
                ->where('loans.loan_product_id',$_GET['loan_product_id'])            
                ->selectRaw("distinct(concat(loan_products.name)) product_name,
                loans.loan_product_id as loan_product_id,loans.branch_id
                ")
            ->get();
            }else{
                if($branch_id!=0){
                    $officer_list = DB::table('loan_products')
                    ->join("loans", "loans.loan_product_id", "loan_products.id")
                    ->join("branches", "loans.branch_id", "branches.id")
                    ->where('loans.branch_id', @$branch_id)               
                    ->selectRaw("distinct(concat(loan_products.name)) product_name,
                    loans.loan_product_id as loan_product_id,loans.branch_id
                    ")->get();
                }else{
                    $officer_list = DB::table('loan_products')
                    ->join("loans", "loans.loan_product_id", "loan_products.id")
                    ->join("branches", "loans.branch_id", "branches.id")
                    ->selectRaw("distinct(concat(loan_products.name)) product_name,
                    loans.loan_product_id as loan_product_id,loans.branch_id
                    ")->get();
                }
          
            
               
            }
        ?>
               
                    <table style="width:100%;margin-top:20px;">                    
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
                                <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍ផលិតភាពការងារតាមផលិតផល           
                                </p> 
                            </td>                    
                        </tr>  
                        <tr>
                            <td>
                            
                                <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:10px;"></span> 
                                                    
                            </td>
                        </tr>                
                        <tr>
                            <td>      
                                <p  style="margin-top:-20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">{{get_branchName(@$branch_id)->name_kh}}</span>                
                                </p> 

                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                            </td>
                        </tr>          
                        <tr>
                            <td>
                             <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃ {{ @$_GET['start_date']}} ដល់ថ្ងៃទី {{ @$_GET['end_date']}}</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                
                            </td>
                        </tr>            
                        <tr>
                            <td>                            
                            <table class="table table-bordered table-condensed table-striped table-hover">
                                <thead>                                                     
                                <tr style="background-color: #D1F9FF">                                  
                                <th style="white-space: nowrap;">លរ</th>
                                    <th style="white-space: nowrap;">ផលិតផល</th>                                   
                                    <th style="white-space: nowrap;">អតិ.សកម្ម</th>
                                    <th style="text-align:center">ប្រាក់ដើមជំពាក់</th>
                                    <th style="text-align:center">ការប្រាក់ជំពាក់</th>
                                    <th style="text-align:center">សេវាប្រតិបត្តិការជំពាក់</th>
                                    <th style="text-align:center">សរុបប្រាក់ជំពាក់</th>      
                                    <th style="text-align:center">អតិថិជនយឺត</th>
                                    <th style="text-align:center">ទឹកប្រាក់យឺត</th>  
                                    <th style="text-align:center">ប្រាក់សកម្មយឺត</th>  
                                    <th style="text-align:center">អតិថិជនបញ្ចេញថ្មី</th>  
                                    <th style="text-align:center">អតិថិជនបញ្ចេញចាស់</th>                    
                                    <th style="text-align:center">អតិថិជនបញ្ចេញសរុប</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញថ្មី</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញចាស់</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញសរុប</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                         $client_disburment = 0;
                                         $new_client_disburment = 0;
                                         $disburment_amount= 0;
                                         $new_client_disburment_amount = 0;
                                         $client_active = 0;
                                         $client_inactive = 0;
                                         $Outstanding = 0;
                                         $interestAmt = 0;
                                         $client_arrea = 0;
                                         $amount_clientarrea = 0;
                                         $client_arrea = 0;
                                         $percentage_clientarrea = 0;
                                         $principalPaided = 0;
                                         $FeePaid = 0;
                                         $InteratPaid = 0;
                                         $PenaltyPaid = 0;
                                         $client_notrenew = 0;
                                         $FeeAmt = 0;
                                         $ending_balance = 0;
                                         $i=1;
                                    ?>
                                    @foreach($officer_list as $offi)
                                    
                                    <?php 
                                       
                                        $start_date = $_GET["start_date"];
                                        $end_date = $_GET["end_date"];
                                        $currency_id = 2;
                                        $loan = DB::select("SELECT
                                        concat(loan_products.name) product_name,
                                      
                                        IFNULL(GetClientDisburmentByProduct('".$offi->loan_product_id."','$start_date','$end_date'),0) AS client_disburment,
                                        IFNULL(GetNewClientDisburmentByProduct('".$offi->loan_product_id."','$start_date','$end_date','$currency_id'),0) AS new_client_disburment,
                                        IFNULL(GetDisburmentAmountByProduct('".$offi->loan_product_id."','$start_date','$end_date','$currency_id'),0) AS disburment_amount,
                                        IFNULL(GetNewClientDisburmentAmountByProduct('".$offi->loan_product_id."','$start_date','$end_date','$currency_id'),0) AS new_client_disburment_amount,
                                        IFNULL(GetClientActiveByProduct('".$offi->loan_product_id."'),0) AS client_active,
                                        IFNULL(GetClientInActiveByLoanOfficer(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS client_inactive,
                                        IFNULL(GetClientNotRenew(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS client_notrenew,
                                        IFNULL(GetOutstandingbyProduct('".$offi->loan_product_id."','$currency_id'),0) AS Outstanding,
                                        IFNULL(GetClientArrearsByProduct('".$offi->loan_product_id."','$end_date'),0) AS client_arrea,
                                        IFNULL(GetLoanAmountArreaByProduct('".$offi->loan_product_id."','$currency_id'),0) AS amount_clientarrea,
                                        IFNULL((GetLoanAmountArreaByProduct('".$offi->loan_product_id."','$currency_id') / GetOutstandingbyLoanOfficer(loans.loan_officer_id,'$currency_id'))*100,0) AS percentage_clientarrea,
                                        IFNULL(GetPrincipalPaid(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                        IFNULL(GetInteratPaid(loans.loan_officer_id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                        IFNULL(GetIntAmtByProduct('".$offi->loan_product_id."','$currency_id'),0) AS interestAmt,
                                        IFNULL(GetFeeAmtByProduct('".$offi->loan_product_id."','$currency_id'),0) AS FeeAmt,
                                        IFNULL(GetPenaltyPaidGL(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                        IFNULL(GetFeePaid(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS FeePaid
                                        
                                    FROM loan_products
                                    inner join loans on loans.loan_product_id = loan_products.id                                   
                                    where loans.loan_product_id ='".$offi->loan_product_id."'
                                    and loans.branch_id='".$offi->branch_id."'
                                    group by loan_products.name
                                    ");
                                   
                                    ?>
                                   
                                        @foreach($loan as $key)
                                        <?php
                                            $client_disburment = $client_disburment + $key->client_disburment;
                                            $FeeAmt = $FeeAmt + $key->FeeAmt;
                                            $new_client_disburment = $new_client_disburment + $key->new_client_disburment;
                                            $disburment_amount=$disburment_amount + $key->disburment_amount;
                                            $new_client_disburment_amount= $new_client_disburment_amount + $key->new_client_disburment_amount;
                                            $client_active =$client_active + $key->client_active;
                                            $client_inactive =$client_inactive + $key->client_inactive;
                                            $Outstanding =$Outstanding + $key->Outstanding;                                            
                                            $amount_clientarrea =$amount_clientarrea + $key->amount_clientarrea;
                                            $client_arrea =$client_arrea + $key->client_arrea;
                                            $percentage_clientarrea =$percentage_clientarrea + $key->percentage_clientarrea;
                                            $principalPaided =$principalPaided + $key->principalPaided;
                                            $FeePaid =$FeePaid + $key->FeePaid;
                                            $InteratPaid =$InteratPaid + $key->InteratPaid;
                                            $interestAmt =$interestAmt + $key->interestAmt;
                                            $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                                            $client_notrenew = $client_notrenew + $key->client_notrenew;
                                            
                                        ?>
                                        <tr style="text-align:center;white-space: nowrap;">

                                        <td style="white-space: nowrap;margin:0;padding:5px;">{{ $i++ }}</td>
                                            <td style="text-align:left;white-space: nowrap;margin:0;padding:5px;">{{ $key->product_name }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;">{{ number_format($key->client_active,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->interestAmt,0) }}</td>  
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->FeeAmt,0) }}</td> 
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding + $key->interestAmt + $key->FeeAmt,0) }}</td> 
                                            <td style="text-align:center;margin:0;padding:5px;text-align:center">{{ number_format($key->client_arrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:center">{{ number_format($key->new_client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:center">{{ number_format($key->client_disburment-$key->new_client_disburment,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:center">{{ number_format($key->client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->new_client_disburment_amount,0) }}</td>

                                            <td style="text-align:center;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount-$key->new_client_disburment_amount,0) }}</td>

                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount,0) }}</td>

                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot>
                                <tr style="text-align:center;white-space: nowrap;">
                                <td colspan="2" style="text-align:right;margin:0;padding:5px;"><b>សរុប</b></td>
                                    <td style="margin:0;padding:5px;">{{ number_format($client_active,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($interestAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($FeeAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding + $interestAmt + $FeeAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($client_arrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($new_client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($client_disburment-$new_client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($new_client_disburment_amount,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount-$new_client_disburment_amount,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount,0) }} </td>                                 
                                </tr>
                                </tfoot>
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