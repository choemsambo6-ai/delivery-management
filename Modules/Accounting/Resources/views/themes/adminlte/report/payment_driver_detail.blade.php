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
        <style>
        body {
            font-family: 'Battambang', 'Roboto', sans-serif !important;
            background: #ccc; /* light gray background for screen */
            margin: 0;
            padding: 0;
            width: 100vw;
            overflow-x: hidden;
        }

        page {
            background: white;
            display: block;
            margin: 1cm auto;
            padding: 0.5cm;
            width: 21cm;       /* A4 width */
            height: 29.7cm;     /* A4 height */
            box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);
            position: relative;
        }

        /* Remove shadow and margins when printing */
        @media print {
            body {
                background: white !important;
                width: auto;
                margin: 0;
                padding: 0;
            }

            page {
                box-shadow: none;
                margin: 0;
                padding: 1cm;
                width: auto;
                height: auto;
                page-break-after: always;
            }

            footer {
                page-break-after: always;
            }

            @page {
                size: A4;
                margin: 1cm;
                height:auto;
            }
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
             
            th {
                white-space: nowrap;
            }  
            .pagebreak {page-break-after: always;}       
        </style>
    </head>
    <body>
    
    <page size="A4" style="height:auto">                  
        <table style="width:100%;">
          <tr>
            <td>
                <table style="width:100%;">
                    <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                        <td>
                            <table style="width:100%;">
                                <tr style="margin-top:px;">
                                    <td style="text-align:center;" colspan="2">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        វិក្កយបត្រទូទាត់ប្រាក់អ្នកដឹក
                                        </span>
                                    </td>                               
                                </tr>
                                <tr style="margin-top:px;">
                                    <td style="text-align:center;" colspan="2">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        <b>Delivery Payment Invoice</b>
                                        </span>
                                    </td>                               
                                </tr>
                                
                                <tr>
                                    <td style="padding-top:0px;">
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:80px;height:80px;object-fit:cover;border-radius:50%;margin-top:-10px;margin-left:-15px;"/>                                        
                                        @endif
                                    </td>
                                </tr> 
                                
                                <tr style="font-family: 'Battambang', 'Roboto', sans-serif;padding-top:60px;">
                                        <td style="font-size: 14px;"  colspan="3">
                                            <div style="margin-top: px;">
                                                <span style="font-weight: bold">{{$company_name}}</span><br>
                                                <span style="font-weight: bold">Adress: <em>{{ $company_address }}</em></span>  <br>
                                                <span style="font-weight: bold"><em> Tel: {{ $company_phone }}</em></span>
                                            </div>
                                        </td>
                                </tr>  
                                <td colspan="3">
                                    <div style="border-top:1px solid #000; border-bottom:1px solid #000; height:0; margin:px 0;"></div>
                                </td>
                                <?php 
                                    use KhmerDateTime\KhmerDateTime;
                                    $dateTime = KhmerDateTime::parse(NOW());
                                    
                                    use Illuminate\Support\Carbon;
                                    use Modules\Loan\Entities\Delivery;
                                    
                                                    
                                    $i=1;
                                    $shop_success = Delivery::query()
                                    ->join("delivery_transactions", "delivery_transactions.delivery_id", "=", "delivery.id")
                                    ->join("payment_details", "payment_details.reference", "=", "delivery_transactions.reference")
                                    ->join("payment_types", "payment_types.id", "=", "delivery.payment_type_id")
                                    ->join("users", "users.id", "=", "delivery.delivery_officer_id")
                                    ->join("clients", "clients.id", "=", "delivery.client_id")
                                    ->leftJoin("zone", "zone.id", "=", "delivery.zone_id")
                                    ->where("delivery.delivery_officer_id", $driver_id)
                                    ->where("payment_details.reference", $reference)
                                    ->whereIn("delivery.status", ['closed', 'inactive'])
                                    ->selectRaw("
                                        delivery.*,
                                        CONCAT(clients.first_name,' ',clients.last_name) AS shop,
                                        CONCAT(users.first_name,' ',users.last_name) AS deliveryname,
                                        zone.zone_name_kh,
                                        payment_types.name AS way_pay,
                                        payment_details.created_date,
                                        payment_details.amount_khr,
                                        payment_details.amount_usd,
                                        payment_details.qrbank_khr,
                                        payment_details.qrbank_usd
                                    ")
                                    ->orderBy('delivery.submitted_on_date', 'asc')
                                    ->get();

                                    //  $shop_infor = DB::table("users")
                                    // ->selectRaw("CONCAT(first_name,' ',last_name) as names, mobile,client_code,address,client_exchange")
                                    // ->where('id', $driver_id)
                                    // ->first();
                                
                                    ?>
                                <tr style="margin-top:px;">
                                    <td style="text-align:center;" colspan="2">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                                                            
                                        </span>
                                    </td>                               
                                </tr>
                                <tr style="margin-top:px;">
                                    <td style="text-align:center;" colspan="2">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                                                            
                                        </span>
                                    </td>                               
                                </tr>
                                <tr style="font-family: 'Battambang', 'Roboto', sans-serif; vertical-align: top;">
                                        <td style="font-size: 14px;">
                                            <div style="margin-top:px;">
                                                    <span style="font-family: 'Battambang', 'Roboto', sans-serif;line-height: 1.8;font-weight:bold;">ឈ្មោះ អ្នកដឹក {{$shop_success->value('deliveryname')}} </span><br>
                                                </div>
                                        </td>
                                        <td style="text-align: right; font-size: 14px; padding-right: 10px;" class="d-none">
                                            <table style="display:inline-table; text-align:left; font-size:14px; line-height:22px;">
                                                    <tr>
                                                        <td>លេខរៀងវិក្កយបត្រ៖</td>
                                                        <td>
                                                            
                                                    </tr>
                                                    <tr>
                                                        <td>Invoice No.</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>ទូរស័ព្ទ៖</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>កាលបរិច្ឆេទ៖</td>
                                                        <td>
                                                            <?php

                                                            $createdDate = $shop_success->value('created_date');
                                                            $carbonDate = Carbon::parse($createdDate)->setTimezone('Asia/Phnom_Penh');
                                                            // Pass formatted string to KhmerDateTime
                                                            $khmerDate = KhmerDateTime::parse($carbonDate->format('Y-m-d H:i:s'));
                                                                    ?>
                                                            {{ $khmerDate->format('LL') }}

                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td>Date:</td>
                                                        <td></td>
                                                    </tr>

                                                    <tr>
                                                        <td>អត្រាប្ដូរប្រាក់:</td>
                                                        <td>$1.00 </td>
                                                    </tr>
                                                </table>
                                        </td>
                                    </tr>
                            </table>
                            <br>
                            <table style="width:100%" style="margin-top:-10px;">
                                <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                    <td style="padding:5px; width:50px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">
                                        <span>ល.រ</span>
                                    </td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">
                                        <span>កាលបរិច្ឆេទ</span> 
                                    </td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">
                                        <span>លេខកូដ</span> 
                                    </td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">
                                        <span>ទីតាំង</span>

                                    </td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">
                                        <span>លេខអ្នកទទួល</span>
                                    </td> 
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;">
                                        <span>ហាង</span>
                                    </td>  
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;">
                                        <span>ប្រាក់ទទួលបាន៛</span>
                                    </td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;">
                                        <span>ប្រាក់ទទួលបាន$</span>
                                    </td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;">
                                        <span>ប្រភេទទូទាត់</span>
                                    </td>  
                                </tr>
                                <?php
                                $totalkhr = 0;
                                $totalusd = 0;
    
                                    ?>
                                @foreach($shop_success as $item)
                                <?php
                                    $totalkhr += $item->total_collection_amount_kh;
                                    $totalusd += $item->total_collection_amount_usd;
                                    ?>
                                <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->update_status_date}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->delivery_number}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->zone_name_kh}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->destination_phone}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->shop}}</td>
                                    <td style="text-align:right;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">៛ {{$item->total_collection_amount_kh}}</td>
                                    <td style="text-align:right;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">$ {{$item->total_collection_amount_usd}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"> {{ @getPaymentBy($item->id) }}</span></td>
                                </tr>
                                @endforeach
                                <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td colspan="6" style="text-align:right;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">សរុប</td>
                                    <td style="text-align:right;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">៛ {{number_format($totalkhr,0)}}</td>
                                        <td style="text-align:right;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">$ {{number_format($totalusd,2)}}</td>
                                    <td style="text-align:right;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"></td>
                                </tr>
                                    
                            </table>
                            <br>
                            <table style="width:100%;border-collapse: collapse; font-family: 'Battambang', 'Roboto', sans-serif !important; font-size: 14px; width: auto; margin-left: auto; margin-right: 0;">
                                <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                    <td colspan="2" style="padding: 5px; text-align: right; font-weight: bold;">
                                        ប្រាក់បានទូទាត់ជាសាច់ប្រាក់​ (KHR)
                                    </td>
                                    <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;color:rgb(221, 30, 30)">៛ {{$shop_success->value('amount_khr')}}</span> 
                                    </td>
                                        
                                </tr>
                                <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                    <td colspan="2" style="padding: 5px; text-align: right; font-weight: bold;">
                                        ប្រាក់បានទូទាត់ជាសាច់ប្រាក់​ (USD)
                                    </td>
                                    <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;color:rgb(221, 30, 30)">$ {{$shop_success->value('amount_usd')}}</span> 
                                    </td>
                                    
                                </tr>
                                <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                    <td colspan="2" style="padding: 5px; text-align: right; font-weight: bold;">
                                        ប្រាក់បានទូទាត់ជាធនាគារ​ (KHR)
                                    </td>
                                    <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;color:rgb(221, 30, 30)">៛ {{$shop_success->value('qrbank_khr')}}</span> 
                                    </td>
                                        
                                </tr>
                                <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                    <td colspan="2" style="padding: 5px; text-align: right; font-weight: bold;">
                                        ប្រាក់បានទូទាត់ជាធនាគារ​ (USD)
                                    </td>
                                    <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;color:rgb(221, 30, 30)">$ {{$shop_success->value('qrbank_usd')}}</span> 
                                    </td>
                                    
                                </tr>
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
                                                
                                                <h6 style="font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                <div style="padding-top: -20px;font-size:12px;">...............</div>
                                                
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:30%" align="center">
                                       
                                    </td>
                                    <td style="width:70%" align="center">
                                        <div class="text-right " style="font-size:16px;">
                                            ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                                        </div>
                                        <div>
                                            <div>
                                            <div class="text-center d-none">
                                                <h6 style="font-size:16px;">ហត្ថលេខា នឹងឈ្មោះអ្នក</h6>
                                                <div style="padding-top: 20px;font-size:12px;">.............</div>
                                            </div>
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
        //    window.onafterprint = function() {
        //         var url = "{{ route('accounting.cash_flow') }}";
        //         window.location.href=url;
        //    };
        });
    </script>
</html>
