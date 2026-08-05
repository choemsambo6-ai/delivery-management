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
            padding: 1.5cm;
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
    <?php 
     use KhmerDateTime\KhmerDateTime;
        $dateTime = KhmerDateTime::parse(NOW());
       
        
    ?>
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
                                       របាយការណ៍ឥវ៉ាន់ប្រចាំថ្ងៃ
                                    </span>
                                </td>                               
                            </tr>
                            <tr>
                              <td style="padding-top:60px; display:none">
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo"  style="padding-left:-50px;width:80px;border-radius: 10px;margin-top:-100px;margin-left:-15px;"/>                                        
                                    @endif
                                </td>
                            </tr>   
                             <?php 
                           
                            use Illuminate\Support\Carbon;
                            use Modules\Loan\Entities\Delivery;
                            
                            $i=1;
                            $shop_success = Delivery::
                            join("delivery_transactions","delivery_transactions.delivery_id","delivery.id")
                             ->join("payment_types","delivery_transactions.payment_type_id","payment_types.id")
                             ->leftJoin("zone","zone.id","delivery.zone_id")
                            ->where('delivery.client_id',$client_id)
                            // ->where('delivery_transactions.reversed',0)
                            ->selectRaw("delivery_transactions.*,payment_types.name as way_pay,delivery.destination_phone,delivery.notes,delivery.status,delivery.submitted_on_date,zone.zone_name_kh,delivery.update_status_date,delivery.notes,delivery.delivery_number,delivery_transactions.payment_type_id")
                            ->where('delivery_transactions.delivery_transaction_type_id',15)
                            ->where('delivery.status',"closed")
                            ->orderby('delivery.submitted_on_date','asc')
                            ->get();

                            // $inprogress = Delivery::
                            // join("delivery_transactions","delivery_transactions.delivery_id","delivery.id")
                            // ->leftJoin("zone","zone.id","delivery.zone_id")
                            // ->where('delivery_transactions.delivery_transaction_type_id',4)
                            // ->where('delivery.client_id',$client_id)
                            // ->where('delivery_transactions.reversed',0)
                            // ->selectRaw("delivery_transactions.*,delivery.destination_phone,delivery.status,delivery.submitted_on_date,zone.zone_name_kh,delivery.update_status_date,delivery.delivery_number")
                            // ->where('delivery.status',"Delivery")
                            // ->orderby('delivery.submitted_on_date','asc')
                            // ->get();
                            $subin = \DB::table('delivery_transactions as dt1')
                            ->select('dt1.delivery_id', \DB::raw('MAX(dt1.id) as last_id'))
                            ->where('dt1.delivery_transaction_type_id', 4)
                            ->where('dt1.reversed', 0)
                            ->groupBy('dt1.delivery_id');
                            
                           $inprogress = Delivery::joinSub($subin, 'latest_dt', function ($join) {
                                $join->on('delivery.id', '=', 'latest_dt.delivery_id');
                            })
                            ->join('delivery_transactions as dt', 'dt.id', '=', 'latest_dt.last_id')
                            ->leftJoin('zone', 'zone.id', '=', 'delivery.zone_id')
                            ->leftJoin('reason', 'reason.id', '=', 'delivery.reason_id')
                            ->where('delivery.client_id', $client_id)
                            ->where('delivery.status', "Delivery")
                            ->selectRaw("dt.*, delivery.destination_phone, reason.name_kh as reason_name, delivery.status, delivery.notes, delivery.submitted_on_date, zone.zone_name_kh, delivery.cod, delivery.update_status_date, delivery.delivery_number")
                            ->orderby('delivery.submitted_on_date','asc')
                            ->get();




                            $sub = \DB::table('delivery_transactions as dt1')
                            ->select('dt1.delivery_id', \DB::raw('MAX(dt1.id) as last_id'))
                            ->where('dt1.delivery_transaction_type_id', 6)
                            ->where('dt1.reversed', 0)
                            ->groupBy('dt1.delivery_id');
                            
                           $cancel = Delivery::joinSub($sub, 'latest_dt', function ($join) {
                                $join->on('delivery.id', '=', 'latest_dt.delivery_id');
                            })
                            ->join('delivery_transactions as dt', 'dt.id', '=', 'latest_dt.last_id')
                            ->leftJoin('zone', 'zone.id', '=', 'delivery.zone_id')
                            ->leftJoin('reason', 'reason.id', '=', 'delivery.reason_id')
                            ->where('delivery.client_id', $client_id)
                            ->whereIn('delivery.status', ["Cancel", "ReturnToStock"])
                            ->selectRaw("dt.*, delivery.destination_phone, reason.name_kh as reason_name, delivery.status, delivery.notes, delivery.submitted_on_date, zone.zone_name_kh, delivery.cod, delivery.update_status_date, delivery.delivery_number")
                            ->orderby('delivery.submitted_on_date','asc')
                            ->get();

                            $return = Delivery::
                            join("delivery_transactions","delivery_transactions.delivery_id","delivery.id")
                            ->leftJoin("zone","zone.id","delivery.zone_id")
                            ->leftJoin("reason","reason.id","delivery.reason_id")
                            ->where('delivery.client_id',$client_id)
                            // ->where('delivery_transactions.reversed',0)
                            ->selectRaw("delivery_transactions.*,delivery.destination_phone,delivery.status,reason.name_kh as reason_name,delivery.notes,delivery.description,delivery.submitted_on_date,zone.zone_name_kh,delivery.update_status_date,delivery.cod,delivery.delivery_number")
                            ->where('delivery_transactions.delivery_transaction_type_id',14)
                            ->where('delivery.status',"ReturnToShop")
                            ->orderby('delivery.submitted_on_date','asc')
                            ->get();

                           $instock = Delivery::
                            join("delivery_transactions","delivery_transactions.delivery_id","delivery.id")
                            ->leftJoin("zone","zone.id","delivery.zone_id")
                            ->where('delivery.client_id',$client_id)
                            // ->where('delivery_transactions.reversed',0)
                            ->selectRaw("delivery_transactions.*,delivery.destination_phone,delivery.status,delivery.submitted_on_date,zone.zone_name_kh,delivery.notes,delivery.update_status_date,delivery.delivery_number")
                            ->whereIn('delivery.status',["Booking","Booking","active","Dispatch"])
                            ->orderby('delivery.submitted_on_date','asc')
                            ->get();

                            


                          
                            $totalPodUsd=0;
                            $totalPodKhr=0;
                            $totalServicefee=0;

                            $shop_infor = DB::table("clients")
                            ->selectRaw("CONCAT(first_name,' ',last_name) as names, mobile, created_date")
                            ->where('id', $client_id)
                            ->first();
                            $ProductsReport = DB::table('products')
                            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                            ->leftJoin('units', 'units.id', '=', 'products.unit_id')
                            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
                            ->join('clients', 'clients.id', '=', 'products.client_id')
                            ->select(
                                'products.id',
                                'products.name',
                                'products.name_khr',
                                'products.code',
                                'products.image',
                                'products.price',
                                'products.cost',
                                'products.qty',
                                'brands.name as brand',
                                'units.unit_name',
                                'categories.name as item_category',
                                'clients.first_name as client_name',
                                'clients.id as client_id',
                                'products.updated_at'
                            )->where('products.client_id',$client_id)
                            ->GroupBy('products.id')->get();


                           
                           
                            ?>  
                               <tr style="font-family: 'Battambang', 'Roboto', sans-serif; vertical-align: top;">
                                    <td style="font-size: 14px;">
                                        <div style="margin-top: -20px;">
                                            <strong><em>{{ $company_name }}</em></strong><br>
                                            អាស័យដ្ឋាន៖<em>{{ $company_address }}</em>
                                            <strong>  </strong><br>
                                            ទូរស័ព្ទ៖<em>{{ $company_phone }}</em>
                                            <strong></strong>
                                        </div>
                                    </td>
                                 
                                        <td style="text-align: right; font-size: 14px;">
                                            <div style="margin-top:-15px;">
                                                ឈ្មោះហាង៖ 
                                                <strong><em>{{ $shop_infor->names }}</em></strong><br>
                                                ទូរស័ព្ទ៖ 
                                                <strong>{{ $shop_infor->mobile }}</strong>
                                                <br>
                                               កាលបរិច្ឆេទ៖
                                                <strong>
                                                    {{ $shop_success->isNotEmpty()
                                                        ? \Carbon\Carbon::parse($shop_success->first()->update_status_date)->format('d/m/y')
                                                        : \Carbon\Carbon::today()->format('d/m/y') }}
                                                </strong>
                                            </div>
                                        </td>
                                   
                                </tr>
                            <tr>
                                <td colspan="2">
                                    <hr style="border: 1px solid #19191b;margin-top:5px;"/>
                                </td>
                            </tr> 
                        </table>
                        <table style="width:100%" style="margin-top:-10px;">
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">កាលបរិច្ឆេទ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;vertical-align: middle;">បរិយាយ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;" colspan="2">ទឹកប្រាក់ទទួលបាន (ដុល្លា / ខ្មែរ)</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> សេវាដឹក</td>   
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> ផ្សេងៗ</td>                                        
                                    </tr>
                                     {{-- data success --}}
                                     <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">អីវ៉ាន់ដឹកបានជោគជ័យ</td>
                                    </tr>
                                    <tbody>
                                       
                                        @foreach ($shop_success as $item)
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{ Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="float:right;">
                                                    {{ $item->payment_type_id != 2 ? '$' . number_format($item->amount_usd, 2) : '$0.00' }}
                                                </span>
                                                </td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;"> {{ $item->payment_type_id != 2 ? number_format($item->amount_khr, 0) . ' ៛' : '0 ៛' }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_fee,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                <span style="text-align:left;">{{ getRemark($item->remark_id)}}</span>
                                                <span>{{getReason($item->reason_id)}}  {{ $item->payment_type_id == 2 ? $item->way_pay : '' }}</span>
                                                <span style="float:right;">{{@$item->notes}} </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfooter>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format(getTotalInPOD(Date("Y-m-d"),$client_id,"USD"),2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{number_format(getTotalInPOD(Date("Y-m-d"),$client_id,"KHR"),2)}} រៀល</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format(getTotalSevericeFee(Date("Y-m-d"),$client_id),2)}}</span></td>

                                    </tr>
                                    </tfooter> 
                                      {{-- data ingrogress --}}
                                      <?php 
                                        $i=1;
                                   
                                    $inpAmountUsd=0;
                                    $inpAmountKhr=0;
                                    $inpAmountfee=0;
                                    ?> 
                                   @if($inprogress->isNotEmpty())
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">អីវ៉ាន់កំពុងដឹក</td>
                                    </tr>
                                    <tr>
                                        @foreach($inprogress as $item)
                                        <?php
                                          $inpAmountUsd += $item->amount_usd;
                                          $inpAmountKhr += $item->amount_khr;
                                          $inpAmountfee += $item->service_fee;
                                         ?>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date))}}</td>
                                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                        <span style="text-align:left;">{{ getRemark(@$item->remark_id)}}</span>
                                                        <span>{{getReason(@$item->reason_id)}}</span>
                                                        <span style="float:right;">{{@$item->notes}} </td>
                                                    </td>

                                        </tr>
                                        @endforeach
                                       
                                    </tr>
                                    @endif
                                     {{-- data cancel --}}
                                     <?php 
                                       
                                    $canAmountUsd=0;
                                    $canAmountKhr=0;
                                    $canAmountfee=0;
                                    $i=1;
                                    ?>  
                                    @if($cancel->isNotEmpty())
                                      <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">អីវ៉ាន់កំពុងតាមដានការដឹក</td>
                                      </tr>
                                        <tr>
                                            @foreach($cancel as $item)
                                            <?php
                                            $canAmountUsd += $item->amount_usd;
                                            $canAmountKhr += $item->amount_khr;
                                            $canAmountfee += $item->service_fee;
                                            ?>
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date))}}</td>
                                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                        <span style="text-align:left;">{{ getRemark(@$item->remark_id)}}</span>
                                                        <span>{{getReason(@$item->reason_id)}} </span>
                                                        <span style="float:right;">{{@$item->notes}} </td>
                                            </tr>
                                            @endforeach
                                            {{-- <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($canAmountUsd,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"> {{number_format($item->canAmountKhr,2)}}រៀល</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($canAmountfee,2)}}</span> </td>
                                            </tr> --}}
                                        </tr>
                                    @endif
                                     {{-- data return --}}
                                     <?php 
                                        $i=1;
                                        $reAmountUsd=0;
                                        $reAmountKhr=0;
                                        $reAmountfee=0;
                                    ?>  
                                     @if($return->isNotEmpty())
                                        <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">អីវ៉ាន់ត្រឡប់</td>
                                        </tr>
                                        <tr>
                                            @foreach($return as $item )
                                            <?php
                                            $reAmountUsd += $item->amount_usd;
                                            $reAmountKhr += $item->amount_khr;
                                            $reAmountfee += $item->service_fee;
                                            ?>
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date))}}</td>
                                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                        <span style="text-align:left;">{{ getRemark(@$item->remark_id)}}</span>
                                                        <span>{{getReason(@$item->reason_id)}} </span>
                                                        <span style="float:right;">{{@$item->notes}} </td>
                                                        </td>
                                            </tr>
                                            @endforeach
                                            {{-- <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountUsd,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{number_format($reAmountKhr,2)}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountfee,2)}}</span> </td>
                                            </tr> --}}
                                        </tr>
                                    @endif
                                    {{-- data instock --}}
                                        <?php 
                                        $i=1;
                                        $stoAmountUsd=0;
                                        $stoAmountKhr=0;
                                        $stoAmountfee=0;
                                      ?> 
                                 @if($instock->isNotEmpty())
                                     <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">អីវ៉ាន់ក្នុងស្តុក</td>
                                    </tr>
                                    {{-- <tr>
                                        @foreach($instock as $item )

                                         <?php
                                          $stoAmountUsd += $item->amount_usd;
                                          $stoAmountKhr += $item->amount_khr;
                                          $stoAmountfee += $item->service_fee;
                                         ?>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->update_status_date))}}</td>
                                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                        </tr>
                                        @endforeach
                                        <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountUsd,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{number_format($stoAmountKhr,0)}} រៀល</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountUsd,2)}}</span> </td>
                                        </tr>
                                    </tr> --}}
                                 @endif
                                 {{-- /data instock    --}}
                                {{-- @if(!empty($ProductsReport)) --}}
                                @if($ProductsReport->isNotEmpty())
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ផលិតផលស្តុកប្រចាំថ្ងៃ</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">កាលបរិច្ឆេទ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;">ផលិតផល</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;">ស្តុកដើមគ្រា</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;" >ស្តុកចូល</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> ស្តុកចេញ</td>   
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> ស្តុកចុងគ្រា</td>                                        
                                    </tr>
                                    <?php 
                                        $i=1;
                                        $total_stockbegin=0;
                                        $total_stockending=0;
                                        $total_stockin=0;
                                        $total_stockout=0;
                                    ?>
                                    @foreach($ProductsReport as $item)
                                    
                                    <tr>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;white-space: nowrap;">{{date('Y-m-d')}}</td>
                                        <td style="text-align:left;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$item->name_khr}}</td>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getProductsBeginReports($item->id,date('Y-m-d'),$item->client_id) ?? 0 }}</td>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getStockInByUnitString($item->id,date('Y-m-d'),$item->client_id) ?? 0}}</td>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getStockOutByUnitString($item->id,date('Y-m-d'),$item->client_id) ?? 0}}</td>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getProductsEndingReports_new($item->id,date('Y-m-d'),$item->client_id) ?? 0 }}</td>
                                                  

                                    </tr>
                                    @endforeach
                                    @endif
                                </table>
                                <br>
                              @php
                                $today = date("Y-m-d");

                                // 1. គណនាសម្រាប់ POD
                                $AmountUSD = getTotalInPOD($today, $client_id, "USD");
                                $AmountKHR = getTotalInPOD($today, $client_id, "KHR");
                                $totalfee  = getTotalSevericeFee($today, $client_id);
                                $resPOD    = TotalAmountReviceToCustomer($AmountUSD, $AmountKHR, $totalfee, 4000);
                                $finalUSD  = $resPOD[0];
                                $finalKHR  = $resPOD[1];
                               

                                // 2. គណនាសម្រាប់ Pickup
                                $PickupUSD = getTotalInPickupAmount($today, $client_id, "USD");
                                $PickupKHR = getTotalInPickupAmount($today, $client_id, "KHR");
                                $PickFee   = getTotalFeePickup($today, $client_id);
                                $resPi     = TotalAmountRevicePickupCustomer($PickupUSD, $PickupKHR, $PickFee, 4000);
                                $PifinalUSD = $resPi[0];
                                $PifinalKHR = $resPi[1];
                                // 3. ធ្វើប្រមាណវិធីដក (Total Difference)
                                $diffUSD = $finalUSD - $PifinalUSD;
                                $diffKHR = $finalKHR - $PifinalKHR ;
                               
                              @endphp

                               <table style="border-collapse: collapse; font-family: 'Battambang', 'Roboto', sans-serif !important; font-size: 14px; width: auto; margin-left: auto; margin-right: 0;">
                                     <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            ប្រាក់សរុប
                                        </td>
                                        <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                           <span style="text-align:left;">$</span> <span style="float: right;">{{ number_format(getTotalInPOD(Date("Y-m-d"),$client_id,"USD"),2) }} / {{ number_format(getTotalInPOD(Date("Y-m-d"),$client_id,"KHR"), 0) }} រៀល</span>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            សេវាដឹក
                                        </td>
                                        <td colspan="2" style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;">$</span><span style="float: right;">{{number_format(getTotalSevericeFee(Date("Y-m-d"),$client_id),2)}}</span>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            ទឹកប្រាក់ដែលបានទូទាត់ទៅហាងមុន
                                        </td>
                                        <td colspan="2" style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;">$</span><span style="float: right;">{{number_format($PifinalUSD,2)}} / {{number_format($PifinalKHR,0)}}រៀល</span>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            {{-- ២. បង្ហាញអត្ថបទតាមលក្ខខណ្ឌរបស់អ្នក --}}
                                            @if($diffUSD == 0 && $diffKHR == 0)
                                                គ្មានទឹកប្រាក់ត្រូវទូទាត់ទេ
                                            @elseif($diffUSD > 0 || $diffKHR > 0)
                                                ទឹកប្រាក់ដែលត្រូវបាញ់ឱ្យហាង (Payment)
                                            @elseif($diffUSD < 0 || $diffKHR < 0)
                                                ទឹកប្រាក់ដែលហាងត្រូវបាញ់មកវិញ (Refund)
                                            @endif
                                        </td>
                                        <td colspan="2" style="border-left: 1px solid; padding: 5px; font-weight: bold; color: {{ ($diffUSD < 0 || $diffKHR < 0) ? '#d9534f' : '#28a745' }}">
                                            <span style="float: left;">$</span>
                                            <span style="float: right;">
                                                {{-- ប្រើ abs() ដើម្បីបង្ហាញជាលេខវិជ្ជមានជានិច្ច តែប្តូរអត្ថបទ និងពណ៌តាមខាងលើវិញ --}}
                                                {{ number_format(abs($diffUSD), 2) }} / {{ number_format(abs($diffKHR), 0) }} រៀល
                                            </span>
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
                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                <div style="padding-top: 10px;font-size:12px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:30%" align="center">
                                        {{-- <br/>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 80px;font-size:16px;">...................</div>
                                            </div>
                                        </div> --}}
                                    </td>
                                    <td style="width:70%" align="center">
                                        <div class="text-right" style="font-size:16px;">
                                            ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                                        </div>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;"></h6>
                                                <div style="padding-top: 80px;;font-size:16px;"></div>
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
    {{-- <script type="text/javascript">
        $( document ).ready(function() {

            window.print();
            window.onafterprint = function() {
                var url = "{{ route('accounting.cash_flow') }}";
                //window.location.href=url;
            };
            
        });
    </script> --}}
</html>
