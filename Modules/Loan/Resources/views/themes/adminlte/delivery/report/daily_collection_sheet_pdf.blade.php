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
                use Modules\Loan\Entities\Delivery;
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
                font-family: Battambang, 'Roboto', sans-serif !important;
                background: rgb(204,204,204);
                margin: 0;
                padding: 0;
            }

            /* Page container */
            .page {
                background: #fff;
                width: 21cm;          /* ✅ A4 width */
                min-height: 29.7cm;   /* ✅ A4 height */
                margin: 0 auto 0.5cm auto;
                padding: 10px;
                box-shadow: 0 0 0.5cm rgba(0,0,0,0.3);
            }

            /* Print setting */
            @page {
                size: A4 portrait;
                margin: 2mm;
            }

            /* Print only */
            @media print {
                body {
                    background: #fff;
                }

                .page {
                    margin: 0;
                    box-shadow: none;
                    page-break-after: always; /* ✅ page per sheet */
                }

                .page:last-child {
                    page-break-after: auto;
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
                                             <img src="{{ asset('uploads/' . $logo) }}" alt="logo" class="text-center"style="width: 80px; height: 80px; object-fit: cover;   border-radius: 50%; margin-top: 0;"/>                                        
                                        @endif 
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td colspan="17"> សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>   </td>
                                </tr>
                                <tr>
                                    <td colspan="17">
                                         <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី
                                          {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                                        </p>   
                                    </td>
                                </tr>
                                <table style="width:100%">
                                    <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ល.រ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">លេខកូដ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">អ្នកដឹក</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">អ្នក (pickup)</th>
                                        <th  style="text-align:center;white-space: nowrap;margin:0;padding:5px;border-right:1px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">លេខអ្នកទទួល</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">តំបន់</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">Delivered Date</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;"> <span>Close with</span><br>
                                            <span>staff date</span></th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;"> <span>Close with</span><br>
                                             <span>customer date</span></th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">Return Date</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">កាលបរិច្ឆេទ</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ស្ថានភាព</th>
                                        {{-- <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">រូបិយប័ណ្ណ</th> --}}
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ប្រាក់(POD)$</th>
                                        <th  style="text-align:center;margin:0;padding:5px;border-right:1px solid;">ប្រាក់(POD)៛</th>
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
                                        $totalusd +=$key->cod_usd;
                                        $totalkhr +=$key->cod_khr;
                                        $totalfee +=getSevericeFee($key->id);
                                        ?>
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $i++ }} </td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->delivery_number }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->delivery_name ?? 'N/A' }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->pickup_by ?? 'N/A' }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->client_name }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->destination_phone }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->zone_name_kh }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->delivered_date ?? 'N/A' }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->close_staff_date ?? 'N/A' }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->close_shop_date ?? 'N/A' }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->return_date ?? 'N/A'}}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->update_status_date }}</td>
                                        <td style="margin:0;;border-right:1px solid;text-align:center">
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
                                        {{-- <td style="margin:0;;border-right:1px solid;text-align:right">   @if($key->currency_id ==1) USD @else KHR @endif  </td> --}}
                                        <td style="margin:0;;border-right:1px solid;text-align:right"> {{number_format($key->cod_usd,2)}} </td>
                                        <td style="margin:0;;border-right:1px solid;text-align:right"> {{number_format($key->cod_khr,0)}} </td>
                                        <td style="margin:0;;border-right:1px solid;text-align:right"> {{ number_format(getSevericeFee($key->id)) }} </td>
                                        <td style="margin:0;;border-right:1px solid;text-align:right"> <span>
                                            $ {{ number_format(DriverCollectAmount($key->id, "USD"), 2) }}</span>
                                            <br/>
                                            <span>៛ {{ number_format(DriverCollectAmount($key->id, "KHR")) }}</span></td>

                                        <td style="margin:0;;border-right:1px solid;text-align:center">{{ $key->notes }}</td>
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center" colspan="13" >សរុប​</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">
                                            <span style="font-weight: bolder">${{number_format($totalusd,2)}}</span>
                                        </td>
                                         <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">
                                            <span style="font-weight: bolder">{{number_format($totalkhr,0)}}៛</span></td>
                                        </td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">${{number_format($totalfee,2)}}</td>

                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center"></td>


                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="10" style="text-align:center;">No Data</td>    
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
