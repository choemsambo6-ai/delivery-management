
<table>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="9">{{trans_choice('loan::general.delivery_summary', 1)}}</td>
    </tr>
    <tr>
        <td></td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះហាង</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទបញ្ចូលបុង</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទបញ្ចប់</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">តំបន់</td>   
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខអ្នកទទួល</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ទទួលបាន USD</td> 
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ទទួលបាន KHR </td> 
    </tr>
     <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="10">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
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
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                {{$data->client_name}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                {{$data->qrcode_number}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                {{$data->submitted_on_date}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                {{$data->update_status_date}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                {{$data->zone_name}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                {{$data->destination_phone}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
              $ {{number_format($data->Amount_usd,2)}}
            </td>
            <td class="" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
             ៛ {{number_format($data->Amount_khr)}}
            </td>
        </tr>
        @endforeach
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="7">សរុប</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>
        </tr>
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="3">តារាងទូទាត់ប្រាកជាមួយអ្នកដឹក</td>                            
        </tr>
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">បរិយាយ</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ប្រាក់ដុល្លារ</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ប្រាក់រៀល</td>                            
        </tr>
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ទឹកប្រាក់ទទួលបាន</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>
        </tr>
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ទឹកប្រាក់ ABA</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> @if(!empty($driverClearPayment)) <span style="float:right;">{{number_format($driverClearPayment->qrbank_usd ,2)}}</span> @endif</td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> @if(!empty($driverClearPayment)) <span style="float:right;"> {{number_format($driverClearPayment->qrbank_khr ,0)}}</span>@endif</td>
        </tr>
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ទឹកប្រាក់បានទូទាត់</td>                            
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> @if(!empty($driverClearPayment)) <span style="float:right;">{{number_format($driverClearPayment->amount_usd ,2)}}</span> @endif</td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> @if(!empty($driverClearPayment)) <span style="float:right;"> {{number_format($driverClearPayment->amount_khr ,0)}}</span>@endif</td>
        </tr>
        <tr>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">@if($driverClearPayment->compaire == 1 )<span style="color:red"> គ្រប់ចំនួន </span> @elseif($driverClearPayment->compaire == 3)<span>លើសចំនួន</span> @else <span>មិនទាន់គ្រប់ចំនួន</span> @endif</td>  
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">@if($driverClearPayment->compaire == 1 ) {{number_format($driverClearPayment->balance_amount_usd ,2)}} @elseif($driverClearPayment->compaire == 3) {{number_format($driverClearPayment->balance_amount_usd,2)}} @else {{number_format($driverClearPayment->balance_amount_usd,2)}} @endif</span> </td>
            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;">@if($driverClearPayment->compaire == 1 ){{number_format($driverClearPayment->balance_amount_khr ,0)}} @elseif($driverClearPayment->compaire == 3 ) {{number_format($driverClearPayment->balance_amount_khr ,0)}} @else {{number_format($driverClearPayment->balance_amount_khr ,0)}} @endif</span></td>
        </tr>
   
</table>
        
