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
                if($_GET['start_date'] == $_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }else if($_GET['start_date'] != $_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }else{
                    $dateTime = KhmerDateTime::parse(NOW());
                }
            use Modules\Loan\Entities\Loan;
            $i=1;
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
        <page  style="padding:10px;">                  
            @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:65px;"/>
                @endif 
              
            <table style="width:100%;">                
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
                        របាយការណ៍ផលិតភាពការងារតាមតំបន់ប្រតិបត្ដិការ
                        </span>
                    </td>                    
                </tr>        
                <tr>
                    <td>      
                        <span  style="text-align:left;font-weight:bold;font-family: 'Khmer OS Content';font-size:12px;">
                            សាខា៖  <span style="font-style: italic;">{{get_branchName(@$_GET['branch_id'])->name_kh}}</span> </br> រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>  </span>               
                        </span> 
                        <br/>
                       
                    </td>
                </tr> 
                <tr>
                    <td>
                        @if($_GET['start_date']!=$_GET['end_date'])
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                @elseif($_GET['start_date']==$_GET['end_date'])
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                @else
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                @endif
                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                    </td>
                </tr>  
                <tr>
                    <td>                 
                    <table class="table table-bordered table-condensed table-striped table-hover">
                        <thead>                                                     
                            <tr style="background-color: #D1F9FF;font-size:12px;border:2px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;">                                  
                                <th style="white-space: nowrap;border:2px solid;">លរ</th>
                                <th style="white-space: nowrap;border:2px solid;">ឈ្មោះភូមិ</th>
                                <th style="white-space: nowrap;border:2px solid;">ឈ្មោះភ្នាក់ងារ</th>
                                <th style="white-space: nowrap;border:2px solid;">អតិ.សកម្ម</th>
                                <th style="text-align:center;border:2px solid;">ប្រាក់ដើមជំពាក់</th>
                                <th style="text-align:center;border:2px solid;">ការប្រាក់ជំពាក់</th>
                                <th style="text-align:center;border:2px solid;">សេវាប្រតិបត្តិការជំពាក់</th>
                                <th style="text-align:center;border:2px solid;">សរុបប្រាក់ជំពាក់</th>      
                                <th style="text-align:center;border:2px solid;">អតិថិជនយឺត</th>
                                <th style="text-align:center;border:2px solid;">ទឹកប្រាក់យឺត</th>  
                                <th style="text-align:center;border:2px solid;">ប្រាក់សកម្មយឺត</th>  
                                <th style="text-align:center;border:2px solid;">ប្រាក់ប្រមូល</th> 
                                <th style="text-align:center;border:2px solid;">អតិថិជនបញ្ចេញថ្មី</th>  
                                <th style="text-align:center;border:2px solid;">អតិថិជនបញ្ចេញចាស់</th>                    
                                <th style="text-align:center;border:2px solid;">អតិថិជនបញ្ចេញសរុប</th>
                                <th style="text-align:center;border:2px solid;">ប្រាក់បញ្ចេញថ្មី</th>
                                <th style="text-align:center;border:2px solid;">ប្រាក់បញ្ចេញចាស់</th>
                                <th style="text-align:center;border:2px solid;">ប្រាក់បញ្ចេញសរុប</th>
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
                                $total_paid = 0;
                            ?>

                            <?php 
                                $start_date = $_GET["start_date"];
                                $end_date = $_GET["end_date"];
                                $currency_id = $_GET["currency_id"];
                                $where="";
                                if($village_id!=""){
                                    $where = "where v.village_id='".$_GET['village_id']."'";
                                }else{
                                    $where = "where v.village_id in(SELECT DISTINCT(c.`village_id`) FROM clients c)";
                                }
                                $loan = DB::select("SELECT
                                v.name_kh as name,
                                IFNULL(GetDisburmentClientByVillages(v.village_id,'$start_date','$end_date','$currency_id'),0) AS client_disburment,
                                IFNULL(GetNewClientDisburmentVillages(v.village_id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment,
                                IFNULL(GetDisburmentAmountByVillages(v.village_id,'$start_date','$end_date','$currency_id'),0) AS disburment_amount,
                                IFNULL(GetNewClientDisburmentAmountVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment_amount,
                                IFNULL(GetClientActiveByVillage(v.village_id,'$currency_id'),0) AS client_active,
                                IFNULL(GetClientInActiveByVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS client_inactive,
                                IFNULL(GetClientNotRenewVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS client_notrenew,
                                IFNULL(GetOutstandingbyLoanVillage(v.village_id,'$currency_id'),0) AS Outstanding,
                                IFNULL(GetLoanArreaByVillage(v.village_id,'$currency_id'),0) AS client_arrea,
                                IFNULL(GetLoanAmountArreaByLoanOfficerVillage(v.village_id,'$currency_id'),0) AS amount_clientarrea,
                                IFNULL((GetLoanAmountArreaByLoanOfficerVillage(v.village_id,'$currency_id') / GetOutstandingbyLoanVillage(v.village_id,'$currency_id'))*100,0) AS percentage_clientarrea,
                                IFNULL(GetIntAmtVillage(v.village_id,'$currency_id'),0) AS interestAmt,
                                IFNULL(GetFeeAmtVillage(v.village_id,'$currency_id'),0) AS FeeAmt,
                                IFNULL(GetPrincipalPaidVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                IFNULL(GetInteratPaidVillage(v.village_id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                IFNULL(GetPenaltyGLVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                IFNULL(GetFeePaidVillage(v.village_id,'$currency_id'),0) AS FeePaid,
                                (SELECT SUM(disbursement_charges) FROM loans l
                            INNER JOIN clients c ON c.id = l.client_id
                            WHERE disbursed_on_date 
                            BETWEEN '$start_date' AND '$end_date' AND currency_id='$currency_id'  
                            AND c.village_id = v.village_id) 
                            AS feedisburse
                            FROM villages v
                            ".$where."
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

                                    $total_paid = $total_paid + ($key->FeePaid + $key->principalPaided + $key->PenaltyPaid + $key->feedisburse);
                                ?>
                                <tr style="text-align:center;white-space: nowrap;border:2px solid;">
                                    <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ $i++ }}</td>
                                    <td style="text-align:left;white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ $key->name }}</td>
                                    <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{ number_format($key->client_active,0) }}</td>
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->Outstanding,0) }}</td>                                
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->interestAmt,0) }}</td>  
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->FeeAmt,0) }}</td> 
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->Outstanding + $key->interestAmt + $key->FeeAmt,0) }}</td> 
                                    <td style="text-align:center;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_arrea,0) }}</td>
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->amount_clientarrea,0) }}</td>
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->amount_clientarrea,0) }}</td>
                                    <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->FeePaid + $key->principalPaided + $key->PenaltyPaid + $key->feedisburse,0) }}</td>
                                    <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->new_client_disburment,0) }}</td>
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_disburment-$key->new_client_disburment,0) }}</td>                                
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->client_disburment,0) }}</td>
                                    <td style="white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->new_client_disburment_amount,0) }}</td>
                                    <td style="text-align:center;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->disburment_amount-$key->new_client_disburment_amount,0) }}</td>
                                    <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($key->disburment_amount,2) }}</td>
                                </tr>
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
                                <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($amount_clientarrea,0) }}</td>
                                <td style="margin:0;padding:5px;text-align:right;border:2px solid;">{{ number_format($total_paid,0) }}</td>
                                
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
