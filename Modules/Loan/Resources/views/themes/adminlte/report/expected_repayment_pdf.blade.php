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
            width: 34cm;           
            page-break-after: avoid;
            page-break-before: avoid;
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
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                table.body{
                    padding:10px;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                
            /* ... the rest of the rules ... */
            }                
    </style>
    </head>
    <body>        
            <page size="A4 landscape" style="padding:10px;">                  
                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:20px;margin-left:65px;"/>
                        
                    @endif 
                <table style="width:100%;padding:10px;">
                
                       
                    <tr>
                        <td>   
                        <table style="width:100%">
                        <tr>
                            <td style="text-align:center;" colspan="13">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name}}
                                </span>
                            </td>                               
                        </tr>
                        <tr>                    
                            <td style="text-align:center;" colspan="13">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                    {{$company_name_eng}}
                                </span>
                                <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍ទឹកប្រាក់រំពឹងទុកធៀប និងការសងពិតប្រាកដ                  
                                </p>  
                            </td>                    
                        </tr>  
                        <tr>
                            <td colspan="13">
                            
                                <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:10px;"></span> 
                                                    
                            </td>
                        </tr>                
                        <tr>
                            <td colspan="13">      
                                <p  style="margin-top:-20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span >@if(get_branchname($_GET['branch_id'])=="All") All Branch @else {{ get_branchname($_GET['branch_id'])->name_kh }} @endif</span>             
                                </p>
                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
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
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <thead>
                            
                            <tr>
                                
                                <th colspan="5">{{trans_choice('loan::general.expected',1)}}</th>
                                <th colspan="7">{{trans_choice('loan::general.actual',1)}}</th>
                                <!-- <th></th>
                                <th></th> -->
                            </tr>
                            <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <th style="margin:0;padding:5px;">{{trans_choice('core::general.branch',1)}}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.principal',1)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.interest',1) }}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.fee',2)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.total',1) }}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.principal',1)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.interest',1) }}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.fee',2)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.total',1) }}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.balance',1) }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $total_actual_principal = 0;
                            $total_actual_interest = 0;
                            $total_actual_fees = 0;
                            $total_actual_penalties = 0;
                            $total_actual_amount = 0;
                            $total_expected_principal = 0;
                            $total_expected_interest = 0;
                            $total_expected_fees = 0;
                            $total_expected_penalties = 0;
                            $total_expected_amount = 0;
                            ?>
                            @foreach($data as $key)
                                <?php
                                $total_actual_principal = $total_actual_principal + $key->principal_repaid_derived;
                                $total_actual_interest = $total_actual_interest + $key->interest_repaid_derived;
                                $total_actual_fees = $total_actual_fees + $key->fees_repaid_derived;
                                $total_actual_penalties = $total_actual_penalties + $key->penalties_repaid_derived;

                                $total_expected_principal = $total_expected_principal + $key->principal;
                                $total_expected_interest = $total_expected_interest + $key->interest;
                                $total_expected_fees = $total_expected_fees + $key->fees;
                                $total_expected_penalties = $total_expected_penalties + $key->penalties;
                                ?>
                                <tr  style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="margin:0;padding:5px;white-space: nowrap;">{{ $key->branch }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->interest,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->fees,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->penalties,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal+$key->interest+$key->fees+$key->penalties,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->interest_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->fees_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->penalties_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( ($key->principal+$key->interest+$key->fees+$key->penalties)-($key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived),2) }}</td>

                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <th style="margin:0;padding:5px;"><b>{{trans_choice('core::general.total',1)}}</b></th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_principal,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_interest,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_fees,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_principal+$total_expected_interest+$total_expected_fees+$total_expected_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_principal,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_interest,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_fees,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_principal+$total_actual_interest+$total_actual_fees+$total_actual_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format(($total_expected_principal+$total_expected_interest+$total_expected_fees+$total_expected_penalties)-($total_actual_principal+$total_actual_interest+$total_actual_fees+$total_actual_penalties),2)}}</th>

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
