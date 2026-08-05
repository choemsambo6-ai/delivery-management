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
            size: A4 portrait;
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
                                             {{trans_choice('loan::general.delivery_summary', 1)}}
              
                                    </span>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:80px;height:80px;object-fit:cover;border-radius:50%;margin-top:-100px;"/>                                        
                                    @endif 
                                </td>
                            </tr>    
                            <tr>
                                <td>      
                                    <span  style="margin-top:20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                                    </span> 
                                </td>
                            </tr> 
                            <br>
                            <tr>
                                <td>
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> </p>
                                </td>
                            </tr>     
                            </table>
                             @if(!empty($start_date) && !empty($end_date))                  
                                <p style="text-align:left;font-size:14px;margin-top:-12px;">ឈ្មោះហាង ៖ @if(count($clientarray ) ==1) @php $client = DB::table('clients')->whereIn('id', $clientarray)->first();  @endphp    {{ $client->first_name }} {{ $client->last_name }} @else All @endif</p>                   
                                
                                <table style="width:100%" style="margin-top:-10px;">
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខកូដ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ទឹកប្រាក់ទទួលបាន USD</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ទឹកប្រាក់ទទួលបាន KHR</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;"> សេវាដឹក</td>                                      
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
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
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>
                                            
                                        </tr>
                                        @endforeach
                                    
                                    
                                    </tbody>
                                    <tfooter>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountfee,2)}}</span></td>

                                    </tr>
                                    </tfooter> 
                                    <?php 
                                        $i=1;
                                        $DeliveryAmountUsd=0;
                                        $DeliveryAmountKhr=0;
                                        $DeliveryAmountfee=0;
                                    ?> 
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់កំពុងដឹក</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខកូដ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ទឹកប្រាក់ត្រូវប្រមូល USD</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ទឹកប្រាក់ត្រូវប្រមូល KHR</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;"> សេវាដឹក</td>                                      
                                    </tr>
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                        @foreach($driverDelivery as $data)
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
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($DeliveryAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountfee,2)}}</span></td>

                                    </tr>

                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់សល់</td>
                                    </tr>
                                    <?php 
                                        $e=1;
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
                                        
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$e++}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>   

                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($CancelAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountfee,2)}}</span></td>

                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ត្រឡប់</td>
                                    </tr>
                                    <?php 
                                    $t=1;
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
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$t++}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>     
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>

                                    </tr>
                                    @endforeach
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($ReturnAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountfee,2)}}</span></td>

                                    </tr>
                                @if(count($driverInstock) > 0)
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ក្នុងស្តុក</td>
                                    </tr>
                                    <?php 
                                    $s=1;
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
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$s++}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>     
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountUsd ,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($StockAmountKhr,2)}}</span></td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountfee,2)}}</span></td>
                                    </tr>
                                    @endif
                                </table>
                                @endif            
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
