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
            if(!empty($start_date)){
                $start_date = date("d-m-Y",strtotime($start_date));
                $dateTime_end = date("d-m-Y",strtotime($end_date));
            }else{
                $start_date = date("d-m-Y",strtotime(now()));  
                $end_date = date("d-m-Y",strtotime(now()));     
            }
            use Modules\Loan\Entities\Loan; 
        ?>
    <style>
       body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 38cm;          
            margin: auto;
            background: rgb(204,204,204); 
        }
        page {
            background: white;
            display: block;
            margin: 0 auto;
            size: A4 landscape;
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
            width: 29.7cm !important;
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
            }  
        </style>
    </head>
    <body>
        
        <table style="width:100%;">
            <tr>
                <td>
                    <table style="width:100%;">                                    
                        <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                            <td>   
                                <table style="width:100%;">  
                                <tr style="margin-top:-10px;">
                                    <td colspan="17" style="text-align:center;">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                            {{$company_name}}
                                        </span>
                                    </td>                               
                                </tr>
                                <tr>              
                                    <td colspan="17" style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td colspan="17" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            របាយការណ៍​ ដឹកជញ្ជូនប្រចាំថ្ងៃ              
                                    </td>
                                </tr>                                         
                                <tr>
                                    <td colspan="17">   
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:0px;"/>                                        
                                        @endif 
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="17">
                                         <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី
                                          {{-- {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }} --}}
                                        </p>   
                                    </td>
                                </tr>
                                <table style="width:100%">
                                    <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ល.រ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">សាខា</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">លេខកូដ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">អ្នកដឹក</th>
                                        <th  style="text-align:center;white-space: nowrap;margin:0;padding:5px;border-right:1px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">លេខអ្នកទទួល</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">តំបន់</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">កាលបរិច្ឆេទ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ស្ថានភាព</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">រូបិយប័ណ្ណ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ទឹកប្រាក់(POD)</th>
                                         <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;text-align:center;white-space: nowrap">សេវាដឹក</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;margin:0;padding:5px;border-right:1px solid;text-align:center;white-space: nowrap">ចំនួនទឹកប្រាក់</th>

                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;text-align:center">ចំណាំ</th> 
                                    </tr>
                                     <?php
                                         $i=1;
                                         $totalusd = 0;
                                         $totalkhr = 0;
                                         $totalfee = 0;
                                    ?>
                                    @if(!empty($data))
                                    @foreach($data as $key)
                                     <?php 
                                        $totalusd +=DriverCollectAmount($key->id, "USD");
                                        $totalkhr +=DriverCollectAmount($key->id, "KHR");
                                        $totalfee +=getSevericeFee($key->id);
                                        ?>
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $i++ }} </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->branch_name }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->delivery_number }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->delivery_name }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->client_name }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->destination_phone }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->zone_name_kh }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->update_status_date }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">
                                            @if ($key->status == 'Dispatch')
                                                    <span>{{ trans_choice('loan::general.dispatch', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'Booking')
                                                    <span>{{ trans_choice('loan::general.booking', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'PickUp')
                                                    <span>{{ trans_choice('loan::general.pickUp', 1) }}</span>
                                                @endif

                                                @if ($key->status == 'active')
                                                    <span >{{ trans_choice('loan::general.active', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'Delivery')
                                                    <span>{{ trans_choice('loan::general.delivery', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'inactive')
                                                    <span>បានទូទាត់រួចរាល់</span>
                                                @endif
                                                @if ($key->status == 'closed')
                                                    <span>{{ trans_choice('loan::general.closed', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'CloseReturn')
                                                    <span>ឥវ៉ានបានផ្ទេរទៅហាងរួច</span>
                                                @endif
                                                @if ($key->status == 'Completed')
                                                    <span>{{ trans_choice('loan::general.completed', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'Cancel')
                                                    <span>{{ trans_choice('loan::general.cancel', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'ReturnToStock')
                                                    <span>{{ trans_choice('loan::general.return', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'ReturnToShop')
                                                    <span>ឥវ៉ាន់បានត្រឡប់ទៅហាង</span>
                                                @endif

                                        </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:right">   @if($key->currency_id ==1) USD @else KHR @endif  </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:right"> @if($key->currency_id ==1) ${{ number_format($key->cod_orig,2) }} @else {{ number_format($key->cod_orig,2) }} ៛ @endif </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:right"> {{ number_format(getSevericeFee($key->id)) }} </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:right"> <span>
                                            $ {{ number_format(DriverCollectAmount($key->id, "USD"), 2) }}</span>
                                            <br/>
                                            <span>៛ {{ number_format(DriverCollectAmount($key->id, "KHR")) }}</span></td>

                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->notes }}</td>
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center" colspan="11" >សរុប​</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">${{number_format($totalfee,2)}}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">
                                            <span style="font-weight: bolder">${{number_format($totalusd,2)}}</span><br>
                                            <span style="font-weight: bolder">{{number_format($totalkhr,0)}}៛</span></td>
                                        </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center"></td>


                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="11" style="text-align:center;">No Data</td>    
                                    </tr>
                                    @endif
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
                // var url = "{{ route('accounting.end_off_days.print_fees') }}";
                // window.location.href=url;
            };
            
        });
    </script>
</html>
