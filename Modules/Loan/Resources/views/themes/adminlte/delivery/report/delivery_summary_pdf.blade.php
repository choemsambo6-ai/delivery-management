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
                margin: 10mm;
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
            <page size="A4 landscape" style="padding: 10px;">       
                <table style="width:100%;">    
                    <tr>
                        <td>     
                           <table style="width:100%">
                            <tr style="margin-top:200px;">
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
                                    <br/>
                                    <span  style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            <p style="text-align:center;font-size:14px;margin-top:-12px; font-weight:bold">ឈ្មោះអ្នកដឹក ៖ @if(count($driverarray ) ==1) @php $driver = DB::table('users')->whereIn('id', $driverarray)->first();  @endphp    {{ $driver->first_name }} {{ $driver->last_name }} @else All @endif</p>     
                                    </span>  
                                </td>                    
                            </tr>  
                            <tr class="d-none">
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:80px;height:80px;object-fit:cover;border-radius:50%;margin-top:20px;"/>                                        
                                    @endif 
                                </td>
                            </tr>  
                            </table>
                            <br>
                             @if(!empty($start_date) && !empty($end_date))                  
                                {{-- <p style="text-align:left;font-size:14px;margin-top:-12px;">ឈ្មោះអ្នកដឹក ៖ @if(count($driverarray ) ==1) @php $driver = DB::table('users')->whereIn('id', $driverarray)->first();  @endphp    {{ $driver->first_name }} {{ $driver->last_name }} @else All @endif</p>                    --}}
                                <p style="display:none;text-align:left;font-size:14px;margin-top:-12px;">អត្រាប្តូប្រាក់ ៖ {{@$driverClearPayment->exchange_rate}}</p>                   
                               
                                <table style="width:100%" style="margin-top:-10px;">
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខកូដ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">កាលបរិច្ឆេទបញ្ចូលបុង</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">កាលបរិច្ឆេទបញ្ចប់</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">តំបន់</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខអ្នកទទួល</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ទឹកប្រាក់ទទួលបាន USD</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ទឹកប្រាក់ទទួលបាន KHR</td>                                       
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="10">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
                                    </tr>
                                    <tbody>
                                        <?php 
                                            $i=1;
                                            $SuccessAmountUsd=0;
                                            $SuccessAmountKhr=0;
                                            $SuccessAmountfee=0;
                                        
                                        ?>
                                        @foreach($driverSuccess as $data)
                                        <?php
                                            $SuccessAmountUsd +=$data->Amount_usd;
                                            $SuccessAmountKhr +=$data->Amount_khr;
                                            $SuccessAmountfee +=$data->service_fee;
                                        ?>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->qrcode_number}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->submitted_on_date}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->update_status_date}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->zone_name}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->destination_phone}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfooter>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="7">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>
                                    </tr>
                                    </tfooter> 
                                    <?php 
                                        $i=1;
                                        $DeliveryAmountUsd=0;
                                        $DeliveryAmountKhr=0;
                                        $DeliveryAmountfee=0;
                                    ?> 
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់កំពុងដឹក</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;display:none;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខកូដ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ទឹកប្រាក់ត្រូវប្រមូល USD</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ទឹកប្រាក់ត្រូវប្រមូល KHR</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;"> សេវាដឹក</td>                                      
                                    </tr>
                                     @foreach($driverDelivery as $data)
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                        <?php
                                            if($data->currency_id==1){
                                                $data->Amount_usd=$data->cod_orig;
                                                $data->Amount_khr=0;
                                            }else{
                                                $data->Amount_khr=$data->cod_orig;
                                                $data->Amount_usd=0;
                                            }
                                            $DeliveryAmountUsd +=$data->Amount_usd;
                                            $DeliveryAmountKhr +=$data->Amount_khr;  
                                            $DeliveryAmountfee +=$data->service_fee;
                                        ?>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:    5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($DeliveryAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountfee,2)}}</span></td>

                                    </tr>

                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់បោះបង់</td>
                                    </tr>
                                    <?php 
                                        $CancelAmountUsd=0;
                                        $CancelAmountKhr=0;
                                        $CancelAmountfee=0;?>
                                    @foreach($driverCancel as $data)
                                    <?php 
                                        if($data->currency_id==1){
                                            $data->Amount_usd=$data->cod_orig;
                                            $data->Amount_khr=0;
                                        }else{
                                            $data->Amount_khr=$data->cod_orig;
                                            $data->Amount_usd=0;
                                        }
                                        $CancelAmountUsd +=$data->Amount_usd;
                                        $CancelAmountKhr +=$data->Amount_khr;  
                                        $CancelAmountfee +=$data->service_fee;  
                                    ?>
                                        
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>   
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($CancelAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountfee,2)}}</span></td>

                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ត្រឡប់</td>
                                    </tr>
                                    <?php 
                                        $ReturnAmountUsd =0;
                                        $ReturnAmountKhr =0;  
                                        $ReturnAmountfee =0;
                                    
                                    ?>
                                    @foreach($driverReturn as $data)
                                    <?php 
                                        if($data->currency_id==1){
                                            $data->Amount_usd=$data->cod_orig;
                                            $data->Amount_khr=0;
                                        }else{
                                            $data->Amount_khr=$data->cod_orig;
                                            $data->Amount_usd=0;
                                        }
                                        $ReturnAmountUsd +=$data->Amount_usd;
                                        $ReturnAmountKhr +=$data->Amount_khr;  
                                        $ReturnAmountfee +=$data->service_fee;
                                    ?>
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>     
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>

                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($ReturnAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountfee,2)}}</span></td>

                                    </tr>

                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ក្នុងស្តុក</td>
                                    </tr>
                                    <?php 
                                    $StockAmountUsd=0;
                                    $StockAmountKhr=0;
                                    $StockAmountfee=0;
                                    
                                    ?>
                                    @foreach($driverInstock as $data)
                                    <?php
                                        if($data->currency_id==1){
                                            $data->Amount_usd=$data->cod_orig;
                                            $data->Amount_khr=0;
                                        }else{
                                            $data->Amount_khr=$data->cod_orig;
                                            $data->Amount_usd=0;
                                        }   
                                        $StockAmountUsd +=$data->Amount_usd;
                                        $StockAmountKhr +=$data->Amount_khr;    
                                        $StockAmountfee +=$data->service_fee;
                                    ?>
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>     
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($StockAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountfee,2)}}</span></td>
                                    </tr>
                                </table>
                                <table style="width:50%;margin-top: 20px;float:right;">
                                    <?php 
                                            $total_usdAll=0;
                                            $total_khrAll=0;
                                            $final_usd =0;
                                            $final_khr =0;
                                            $sumInKHR = 0;
                                            $sumInUSD = 0;
                                            $exchangeRate=$driverClearPayment->exchange_rate;

                                             if(!empty($driverClearPayment)){
                                                if(!empty($driverClearPayment)){
                                                    $total_usdAll=$SuccessAmountUsd - ($driverClearPayment->amount_usd  + $driverClearPayment->qrbank_usd);
                                                    $total_khrAll=$SuccessAmountKhr - ($driverClearPayment->amount_khr + $driverClearPayment->qrbank_khr);
                                                };
                                                if($total_usdAll >= ($total_khrAll / $exchangeRate)){
                                                    if($total_khrAll > 0 ){
                                                        $final_usd = $total_usdAll - ($total_khrAll / $exchangeRate);
                                                        $final_khr = 0;
                                                    }else{
                                                        $final_usd = $total_usdAll - ((($driverClearPayment->amount_khr + $driverClearPayment->qrbank_khr) - $SuccessAmountKhr) / $exchangeRate);
                                                        $final_khr = 0;
                                                      

                                                    }
                                                }else{
                                                     if($total_usdAll > 0 ){
                                                        $final_khr = $total_khrAll - ($total_usdAll * $exchangeRate);
                                                        $final_usd = 0;
                                                    }else{
                                                        $final_khr = $total_khrAll - ((($driverClearPayment->amount_usd + $driverClearPayment->qrbank_usd ) - $SuccessAmountUsd) * $exchangeRate);
                                                        $final_usd = 0;
                                                    }
                                                }

                                               $sumInKHR = $final_khr + ($final_usd * $exchangeRate);  
                                               $sumInUSD = $final_usd + ($final_khr / $exchangeRate);
                                            }
                                    ?>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;font-weight: bold;" colspan="3">តារាងទូទាត់ប្រាកជាមួយអ្នកដឹក</td>                            
                                        
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">បរិយាយ</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ប្រាក់ដុល្លារ</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ប្រាក់រៀល</td>                            
                                        
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ទឹកប្រាក់ទទួលបាន</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>

                                    </tr>
                                     <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ទឹកប្រាក់ ABA</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> @if(!empty($driverClearPayment)) <span style="float:right;">{{number_format($driverClearPayment->qrbank_usd ,2)}}</span> @endif</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> @if(!empty($driverClearPayment)) <span style="float:right;"> {{number_format($driverClearPayment->qrbank_khr ,0)}}</span>@endif</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ទឹកប្រាក់បានទូទាត់</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> @if(!empty($driverClearPayment)) <span style="float:right;">{{number_format($driverClearPayment->amount_usd ,2)}}</span> @endif</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> @if(!empty($driverClearPayment)) <span style="float:right;"> {{number_format($driverClearPayment->amount_khr ,0)}}</span>@endif</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">

                                        {{-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">@if($final_usd == 0 && $final_khr == 0 )<span style="color:red"> គ្រប់ចំនួន </span> @elseif($final_usd  < 0 || $final_khr < 0 )<span>លើសចំនួន</span> @else <span>មិនទាន់គ្រប់ចំនួន</span> @endif</td>  
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">@if($final_usd > 0 || $final_khr > 0) {{number_format($sumInUSD ,2)}} @elseif($final_usd == 0 || $final_khr == 0) {{number_format(abs($sumInUSD) ,2)}} @else 0 @endif</span> </td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;">@if($final_usd > 0 || $final_khr > 0){{number_format($sumInKHR ,0)}} @elseif($final_usd == 0 || $final_khr == 0) {{number_format(abs($sumInKHR) ,0)}} @else 0 @endif</span></td> --}}
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">@if($driverClearPayment->compaire == 1 )<span style="color:red"> គ្រប់ចំនួន </span> @elseif($driverClearPayment->compaire == 3)<span>លើសចំនួន</span> @else <span>មិនទាន់គ្រប់ចំនួន</span> @endif</td>  
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">@if($driverClearPayment->compaire == 1 ) {{number_format($driverClearPayment->balance_amount_usd ,2)}} @elseif($driverClearPayment->compaire == 3) {{number_format($driverClearPayment->balance_amount_usd,2)}} @else {{number_format($driverClearPayment->balance_amount_usd,2)}} @endif</span> </td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;">@if($driverClearPayment->compaire == 1 ){{number_format($driverClearPayment->balance_amount_khr ,0)}} @elseif($driverClearPayment->compaire == 3 ) {{number_format($driverClearPayment->balance_amount_khr ,0)}} @else {{number_format($driverClearPayment->balance_amount_khr ,0)}} @endif</span></td>
                                    </tr>
                                </table>
                                @endif            
                        </td>
                    </tr>               
                    <tr>
                        <td>
                            <br>
                            <table style="text-align:center;width:100%" >
                                <tr>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <br/> <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ......
                                        </div>
                                        <br>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">អ្នកដឹក</h6>
                                                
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
            var url = "{{ url('payment/staff') }}";
             window.location.href= url;
            };
            
        });
    </script>
</html>
