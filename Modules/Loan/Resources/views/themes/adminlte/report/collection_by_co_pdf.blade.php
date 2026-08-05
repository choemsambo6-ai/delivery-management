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
        use Modules\Loan\Entities\Loan;
       
       
        if($_GET['start_date'] == $_GET['end_date']){
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
        }else if($_GET['start_date'] != $_GET['end_date']){
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
        }else{
            $dateTime = KhmerDateTime::parse(NOW());
        }
        
   
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 34cm;          
            margin: auto;
            background: rgb(204,204,204); 
           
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
                page-break-after: always;   
                page-break-after: avoid;
                page-break-before: avoid;   
                display: block;         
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
        
            <page size="A4 landscape" style="padding:10px;">                  
               
                <table style="width:100%;">
                                 
                    <tr>
                        <td>     
                           <table style="width:100%">
                            <tr>
                                <td style="text-align:center;">                       
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>                    
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                        {{$company_name_eng}}
                                    </span>
                                    <br/><span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        របាយការណ៍សង្ខេបប្រមូលប្រាក់តាមភ្នាក់ងារឥណទាន              
                                    </span>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                    @endif 
                                </td>
                            </tr>    
                            <tr>
                                <td>      
                                    <span  style="margin-top:20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                                    </span> 
                                    <br/><span  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                                    </span>                
                                     <br/>
                                     <span>
                                     ​កាលបរិច្ឆេទ {{ date("d-M-Y",strtotime($_GET['start_date'])) }} ដល់ {{ date("d-M-Y",strtotime($_GET['end_date'])) }}
                                     </span>
                                                     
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
                            </table>
                            <table class="table table-bordered table-condensed table-hover body">
                                
                            
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center">{{trans_choice('core::general.id',1)}}</th>
                                    <th style="text-align:center">{{trans_choice('loan::general.card',1)}}</th>
                                    <th style="text-align:center">{{trans_choice('loan::general.officer',1)}}</th>

                                    <!-- <th style="text-align:center">{{trans_choice('client::general.client',1)}}</th> -->
                                    <!-- <th>{{trans_choice('loan::general.loan',1)}}#</th> -->                           
                                    <th style="text-align:center">{{trans_choice('loan::general.principal_collect',1)}}</th>
                                    <th style="text-align:center">{{ trans_choice('loan::general.interest_collect',1) }}</th>
                                    <th style="text-align:center">{{trans_choice('loan::general.fee_operatio_collect',2)}}</th>
                                    <th style="text-align:center">{{trans_choice('loan::general.fee_collect',2)}}</th>
                                    <th style="text-align:center">{{ trans_choice('loan::general.penalty_collect',2) }}</th>
                                    <th style="text-align:center">ប្រាក់លុបចេញពីបញ្ជី WO</th>
                                    <th style="text-align:center">{{ trans_choice('loan::general.total_collect',1) }}</th>
                                </tr>
                               
                                <tbody>
                                <?php
                                    $total_principal = 0;
                                    $principal_paidKHR = 0;
                                    $principal_paidUSD = 0;
                                    $interest_paidKHR = 0;
                                    $interest_paidUSD = 0;
                                    $fee_paidKHR = 0;
                                    $fee_paidUSD = 0;
                                    $fee_dis_paidKHR = 0;
                                    $fee_dis_paidUSD = 0;
                                    $penalty_paidKHR = 0;
                                    $penalty_paidUSD = 0;
                                    $total_wo = 0;

                                    $total_interest = 0;
                                    $total_fees = 0;
                                    $total_fees_dis = 0;
                                    $total_penalties = 0;
                                    $total_amount = 0;
                                    $i=1;
                                    $currency_id=$_GET["currency_id"];

                                ?>
                                @foreach($data as $key)
                                    <?php
                                        
                                        $principal_paidKHR = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,2);
                                        $principal_paidUSD = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,1);
                                        $Writtten_off = get_repayment_WO_by_co($key->coid,$start_date,$end_date,$branch_id);
                            
                                        $interest_paidKHR = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,2);
                                        $interest_paidUSD = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,1);
                                    
                                        $fee_paidKHR      = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,2);
                                        $fee_paidUSD     = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,1);
                            
                                        $fee_dis_paidKHR = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,2);
                                        $fee_dis_paidUSD = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,1);

                                        $penalty_paidKHR = get_repayment_penaltyByCO($key->coid,$start_date,$end_date,$branch_id);
                                        $penalty_paidUSD = get_repayment_penalty_co($key->coid,$start_date,$end_date,$branch_id,1);
                                

                                        if($currency_id==1){

                                            $total_principal = $total_principal+ $principal_paidUSD;
                                            $total_interest  = $total_interest + $interest_paidUSD;
                                            $total_fees      = $total_fees + $fee_paidUSD;
                                            $total_fees_dis  = $total_fees_dis + $fee_dis_paidUSD;
                                            $total_penalties = $total_penalties + $penalty_paidUSD;

                                        }elseif($currency_id==2){
                                            $total_principal = $total_principal+ $principal_paidKHR;
                                            $total_interest  = $total_interest + $interest_paidKHR;
                                            $total_fees      = $total_fees + $fee_paidKHR;
                                            $total_fees_dis  = $total_fees_dis + $fee_dis_paidKHR;
                                            $total_penalties = $total_penalties + $penalty_paidKHR;

                                        }else{

                                            $total_principal = $total_principal+(($principal_paidKHR/$Rate->nbc_rate) + $principal_paidUSD);
                                            $total_interest  = $total_interest + (($interest_paidKHR/$Rate->nbc_rate) + $interest_paidUSD);
                                            $total_fees      = $total_fees + (($fee_paidKHR/$Rate->nbc_rate) + $fee_paidUSD);
                                            $total_fees_dis  = $total_fees_dis + (($fee_dis_paidKHR/$Rate->nbc_rate) + $fee_dis_paidUSD);
                                            $total_penalties = $total_penalties + (($penalty_paidKHR/$Rate->nbc_rate) + $penalty_paidUSD);
                                        }
                                        $total_wo = $total_wo + $Writtten_off;

                                    ?>

                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;text-align:center">{{ $i++ }}</td>
                                        <td style="margin:0;padding:5px;">{{ $key->staff_code }}</td>
                                        <td style="margin:0;padding:5px;">
                                            {{$key->loan_officer}}
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                        @if($currency_id==1)
                                            {{ number_format($principal_paidUSD,2) }}
                                        @elseif($currency_id==2)
                                            {{ number_format($principal_paidKHR,2) }}
                                        @else
                                            @if($principal_paidUSD=='0')
                                                {{ number_format(($principal_paidKHR/$Rate->nbc_rate),2) }}
                                            @else
                                                {{ number_format(($principal_paidKHR/$Rate->nbc_rate) + number_format($principal_paidUSD,2) ,2) }}
                                            @endif
                                        @endif
                                        
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                            @if($currency_id==1)
                                                {{ number_format($interest_paidUSD,2) }}
                                            @elseif($currency_id==2)
                                                {{ number_format($interest_paidKHR,2) }}
                                            @else
                                                @if($principal_paidUSD=='0')
                                                {{ number_format(($interest_paidKHR/$Rate->nbc_rate),2) }}
                                                @else
                                                {{ number_format(($interest_paidKHR/$Rate->nbc_rate) + number_format($interest_paidUSD,2) ,2) }}
                                                @endif
                                            @endif
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                        @if($currency_id==1)
                                            {{ number_format($fee_paidUSD,2) }}
                                        @elseif($currency_id==2)
                                            {{ number_format($fee_paidKHR,2) }}
                                        @else
                                            @if($fee_paidUSD=='0')
                                            {{ number_format(($fee_paidKHR/$Rate->nbc_rate),2) }}
                                            @else
                                            {{ number_format(($fee_paidKHR/$Rate->nbc_rate) + number_format($fee_paidUSD,2) ,2) }}
                                            @endif
                                        @endif
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                        @if($currency_id==1)
                                            {{ number_format($fee_dis_paidUSD,2) }}
                                        @elseif($currency_id==2)
                                            {{ number_format($fee_dis_paidKHR,2) }}
                                        @else
                                            @if($fee_dis_paidUSD=='0')
                                                {{ number_format(($fee_dis_paidKHR /$Rate->nbc_rate),2) }}
                                            @else
                                                {{ number_format(($fee_dis_paidKHR/$Rate->nbc_rate) + number_format($fee_dis_paidUSD,2) ,2) }}
                                            @endif
                                        @endif
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                        {{ number_format($penalty_paidKHR,2) }}
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                       
                                            {{ number_format($Writtten_off,2) }}
                                            
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">
                                            @if($currency_id==1)
                                                {{ number_format(round_up($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD+$Writtten_off,2),2) }}
                                            @elseif($currency_id==2)
                                                    {{ number_format(round_up($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR+$Writtten_off,2),2) }}
                                            @else
                                                @if($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD=='0')
                                                    {{ number_format(round_up((($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR) /$Rate->nbc_rate),2),2) }}
                                                @else
                                                    {{ number_format(round_up((($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR)/$Rate->nbc_rate) + number_format($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD,2),2) ,2) }}
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                               
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="3" style="margin:0;padding:5px;text-align:center"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_principal,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_interest,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_fees,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_fees_dis,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_penalties,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_wo,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_principal+$total_interest+$total_fees+$total_fees_dis+$total_penalties+$total_wo,2),2)}}</td>
                              
                                    </tr>
                               
                            </table>               
                        </td>
                    </tr>               
                    <tr>
                        <td>
                            <table style="text-align:center;width:100%" >
                                <tr>
                                    <td style="width:25%" align="center">
                                        <div>
                                            <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:16px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២២.
                                        </div>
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
             <br class="pagebreak" />  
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
