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
        ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
                     
            margin: auto;
            background: rgb(204,204,204);
            size: A4 landscape;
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
            size: A4 landscape;
        }
        @page {
            size: A4 landscape;
            /* page: rotated;
            transform-origin: top left;
            transform: translateX(100vw) rotate(90deg);
            width: 100vh;
            height: 100vw; */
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
                    size: A4 landscape;
                    page: rotated;
                    transform-origin: top left;
                    transform: translateX(100vw) rotate(180deg);
                    width: 100vh;
                    height: 100vw;                                
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>
        <?php 
            if($loan_officer_id_array==null){                               
                $loan_officer_id_arrays = '';
            }else{
                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
            }
        ?>
            <page  style="padding:10px;">                  
            <?php
                if(is_array(json_decode($loan_officer_id_arrays))==true){
                    $officer_list = DB::table('users')
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where('loans.branch_id',$_GET['branch_id']) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                    ->distinct()->get();
                   
                }else{
                    if(Auth::user()->is_report_assign==1){
                        $officer_list = DB::table('users')
                        ->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')   
                        ->whereIn('loans.loan_officer_id',get_member())
                        ->where('loans.branch_id',@$_GET['branch_id'])     
                        ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                            $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                        })     
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                        ->distinct()->get();
                    }else{
                        $officer_list = DB::table('users')
                        ->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')   
                        ->where('loans.branch_id',@$_GET['branch_id'])         
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                        ->distinct()->get();
                    }
                }
            ?>
                <table style="width:100%;">                
                              
                    <tr>
                        <td>    
                        <table>
                        <tr style="margin-top:-10px;">
                            <td style="text-align:center;">                       
                                <span style="font-family: 'Khmer OS Content';font-size:12px;">
                                    {{$company_name}}
                                </span>
                            
                            </td>                               
                        </tr>
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: 'Khmer OS Content';font-size:12px;margin-top:-15px;">
                                    {{$company_name_eng}}
                                </span>
                        
                            </td>                    
                        </tr>  
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: 'Khmer OS Content';font-size:12px;margin-top:-15px;">
                                របាយការណ៍ទឹកប្រាក់សកម្ម និង បញ្ចេញ
                                </span>
        
                            </td>                    
                        </tr> 
                                 
                        <tr>
                            <td>      
                                <span  style="text-align:left;font-weight:bold;font-family: 'Khmer OS Content';font-size:12px;">
                                    សាខា៖  <span style="font-style: italic;">{{$branch->name_kh}}</span> 
                                    </br> រូបិយប័ណ្ណ៖<span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>  
                                </span>               
                                
                                <br/>
                                <span style="text-align:left;font-size:12px;font-family: 'Khmer OS Content';margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃ {{ @$_GET['start_date']}} ដល់ថ្ងៃទី {{ @$_GET['end_date']}}</span>
                            
                            </td>
                        </tr>           
                        </table>         
                        
                        <table class="table table-bordered table-condensed table-striped table-hover">
                                                                                   
                                <tr style="background-color: #D1F9FF;font-size:12px;border:2px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;">                                  
                                    <td style="white-space: nowrap;border:2px solid;">លរ</td>
                                    <td style="white-space: nowrap;border:2px solid;">កាតការងារ</td>
                                    <td style="white-space: nowrap;border:2px solid;">ឈ្មោះភ្នាក់ងារ</td>
                                    <td style="white-space: nowrap;border:2px solid;">អតិ.សកម្ម</td>
                                    <td style="text-align:center;border:2px solid;">ប្រាក់ដើមជំពាក់</td>
                                    <td style="text-align:center;border:2px solid;">ការប្រាក់ជំពាក់</td>
                                    <td style="text-align:center;border:2px solid;">សេវាប្រតិបត្តិការជំពាក់</td>
                                    <td style="text-align:center;border:2px solid;">សរុបប្រាក់ជំពាក់</td>      
                                    <td style="text-align:center;border:2px solid;">អតិថិជនយឺត</td>
                                    <td style="text-align:center;border:2px solid;">ទឹកប្រាក់យឺត</td>  
                                    <td style="text-align:center;border:2px solid;">ប្រាក់សកម្មយឺត</td>  
                                    <td style="text-align:center;border:2px solid;">អតិថិជនបង់ផ្ដាច់</td>
                                    <td style="text-align:center;border:2px solid;">អតិថិជនបញ្ចេញថ្មី</td>  
                                    <td style="text-align:center;border:2px solid;">អតិថិជនបញ្ចេញចាស់</td>                    
                                    <td style="text-align:center;border:2px solid;">អតិថិជនបញ្ចេញសរុប</td>
                                    <td style="text-align:center;border:2px solid;">ប្រាក់បញ្ចេញថ្មី</td>
                                    <td style="text-align:center;border:2px solid;">ប្រាក់បញ្ចេញចាស់</td>
                                    <td style="text-align:center;border:2px solid;">ប្រាក់បញ្ចេញសរុប</td>
                                </tr>
                               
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
                                         $principalArrea = 0;
                                         $i=1;
                                    ?>
                                    @foreach($officer_list as $offi)
                                    
                                    <?php 
                                       
                                        $start_date = $_GET["start_date"];
                                        $end_date = $_GET["end_date"];
                                        $currency_id = $_GET["currency_id"];
                                        $loan = DB::select("SELECT
                                        CONCAT(u.first_name,' ',u.last_name) AS loan_officer,
                                        u.staff_code,
                                        IFNULL(GetDisburmentClientByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0) AS client_disburment,
                                        IFNULL(GetNewClientDisburment(u.id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment,
                                        IFNULL(GetDisburmentAmountByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0) AS disburment_amount,
                                        IFNULL(GetNewClientDisburmentAmount(u.id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment_amount,
                                        IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0) AS client_active,
                                        IFNULL(GetClientInActiveByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0) AS client_inactive,
                                        IFNULL(GetClientNotRenew(u.id,'$start_date','$end_date','$currency_id'),0) AS client_notrenew,
                                        IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0) AS Outstanding,
                                        IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0) AS client_arrea,
                                        IFNULL(GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id'),0) AS amount_clientarrea,
                                        IFNULL(GetPrincipal_due_byloan_officer(u.id,'$end_date'),0) AS principalArrea,
                                        IFNULL((GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea,
                                        IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                        IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                        IFNULL(GetIntAmtCo(u.id,'$currency_id'),0) AS interestAmt,
                                        IFNULL(GetFeeAmt(u.id,'$currency_id'),0) AS FeeAmt,
                                        IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                        IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0) AS FeePaid
                                        
                                    FROM users u
                                    where u.id ='".$offi->id."'
                                    and u.branch_id='".$offi->branch_id."'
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
                                            $principalArrea  = $principalArrea + $key->principalArrea;
                                        ?>
                                        <tr style="text-align:center;white-space: nowrap;border:2px solid;">

                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ $i++ }}</td>
                                            <td style="border-right:2px solid;white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ $key->staff_code }}</td>
                                            <td style="text-align:left;white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ $key->loan_officer }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ number_format($key->client_active,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->Outstanding,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->interestAmt,0) }}</td>  
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->FeeAmt,0) }}</td> 
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->Outstanding + $key->interestAmt + $key->FeeAmt,0) }}</td> 
                                            <td style="text-align:center;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_arrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->principalArrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_inactive,0) }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->new_client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_disburment-$key->new_client_disburment,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->new_client_disburment_amount,0) }}</td>

                                            <td style="text-align:center;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->disburment_amount-$key->new_client_disburment_amount,0) }}</td>

                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->disburment_amount,2) }}</td>

                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                               
                                <tr style="text-align:center;white-space: nowrap;border:2px solid;">
                                    <td colspan="3" style="text-align:right;margin:0;padding:5px;border:2px solid;"><b>សរុប</b></td>
                                    <td style="margin:0;padding:5px;border:2px solid;">{{ number_format($client_active,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($Outstanding,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($interestAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($FeeAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($Outstanding + $interestAmt + $FeeAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($client_arrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($amount_clientarrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($principalArrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($client_inactive,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($new_client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($client_disburment-$new_client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($new_client_disburment_amount,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($disburment_amount-$new_client_disburment_amount,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($disburment_amount,2) }} </td>                                 
                                </tr>
                               
                            </table>
                            <table style="width:100%;margin-top:10px">
                                <tr style="text-align:center;white-space: nowrap;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="width:20%"> អនុម័តដោយ</td>
                                    <td style="width:60%"> ​ត្រួតពិនិត្យដោយ</td>
                                    <td style="width:20%">រៀបចំដោយ</td>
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
