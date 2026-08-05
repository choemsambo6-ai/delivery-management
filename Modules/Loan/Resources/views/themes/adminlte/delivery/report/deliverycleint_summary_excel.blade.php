
<table>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="7"> របាយការណ៍សង្ខេបប្រតិបត្ដិការ </td>
    </tr>
    <tr>
        <td></td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះហាង</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ទទួលបាន USD</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ទទួលបាន KHR</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវាដឹក</td> 
    </tr>
     <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
    </tr>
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
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
            {{$data->client_name}}
            </td>
            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
               {{$data->delivery_number}}
            </td>
            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
               $ {{number_format($data->Amount_usd,2)}}
            </td>
            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                ៛ {{number_format($data->Amount_khr)}}
            </td>
            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                $ {{number_format($data->service_fee,2)}}
            </td>
        </tr>
        
        @endforeach
       <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="3">សរុប</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountfee,2)}}</span></td>
        </tr>

        <?php 
        $i=1;
        $DeliveryAmountUsd=0;
        $DeliveryAmountKhr=0;
        $DeliveryAmountfee=0;
    ?> 
    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់កំពុងដឹក</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះហាង</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</td> 
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ត្រូវប្រមូល USD</td>  
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" >ទឹកប្រាក់ត្រូវប្រមូល KHR</td>  
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"> សេវាដឹក</td>                                      
    </tr>
    <tr>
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
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$i++}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->client_name}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->delivery_number}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->Amount_usd,2)}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">៛ {{number_format($data->Amount_khr)}}</td>  
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->service_fee,2)}}</td>
    </tr>
    @endforeach
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3">សរុប</td>                            
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountUsd ,2)}}</span></td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($DeliveryAmountKhr,2)}}</span></td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountfee,2)}}</span></td>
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
        
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$e++}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->client_name}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->delivery_number}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->Amount_usd,2)}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">៛ {{number_format($data->Amount_khr)}}</td>  
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->service_fee,2)}}</td>   
    </tr>
    @endforeach
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3">សរុប</td>                            
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountUsd ,2)}}</span></td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($CancelAmountKhr,2)}}</span></td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountfee,2)}}</span></td>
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
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$t++}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->client_name}}</td>     
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->delivery_number}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->Amount_usd,2)}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">៛ {{number_format($data->Amount_khr)}}</td>  
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->service_fee,2)}}</td>

    </tr>
    @endforeach
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3">សរុប</td>                            
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountUsd ,2)}}</span></td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($ReturnAmountKhr,2)}}</span></td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountfee,2)}}</span></td>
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
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$s++}}</td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->client_name}}</td>     
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->delivery_number}}</td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->Amount_usd,2)}}</td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">៛ {{number_format($data->Amount_khr)}}</td>  
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">$ {{number_format($data->service_fee,2)}}</td>
        </tr>
        @endforeach
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3">សរុប</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountUsd ,2)}}</span></td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($StockAmountKhr,2)}}</span></td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountfee,2)}}</span></td>
        </tr>
        @endif




   
</table>
        
