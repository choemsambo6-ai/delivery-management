
<table>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="9">របាយការណ៍សង្ខេបបានដឹកតាមអតិថិជន</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            លរ
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            អតិថិជន(shop)
        </td>
         <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            សរុបកញ្ចប់
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
           កញ្ចប់កំពុងដំណើការ
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
          កញ្ចប់បញ្ហា
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            កញ្ចប់ជោគជ័យ
        </td>   
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            កញ្ចប់បានទូទាត់
        </td>
         <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ទឹកប្រាក់ទទួលបាន
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            សេវាដឹក
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ប្រាក់ត្រូវបានទទួល
        </td>
    </tr>
      <?php 
            $i=1;
            $amountUSD = 0;
            $amountKHR = 0;
            $amount_CompleteUSD = 0;
            $amount_CompleteKHR = 0;
            $amount_CloseUSD = 0;
            $amount_CloseKHR = 0;
            $totalAll = 0;
            $total_fee = 0;
            $Package_all = 0;
            $Package_delivery = 0;
            $Package_complete = 0;
            $Package_cancel = 0;
            $Package_inactive = 0;
        ?>
        @foreach($driverlist as $key)
        <?php 

            $Package_all = $Package_all + $key->package_all;
            $Package_delivery = $Package_delivery + $key->package_delivery;
            $Package_complete = $Package_complete + $key->package_Completed;
            $Package_cancel = $Package_cancel + $key->package_Cancel;
            $Package_inactive = $Package_inactive + $key->package_inactive;
            $total_fee = $total_fee + deliveryClientServiceFee($key->id,$start_date,$end_date);
            $amountUSD =  $amountUSD +  getPaymentCollectClient($key->id,$start_date,$end_date,'USD');
            $amountKHR = $amountKHR + getPaymentCollectClient($key->id,$start_date,$end_date,'KHR');
        ?>
        <tr>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$i++}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->names}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->package_all}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->package_delivery}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->package_Cancel}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
               {{$key->package_Completed}}
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->package_inactive}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                $ {{number_format(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),2)}}
                ៛ {{number_format(getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),0)}}
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>$ {{number_format(deliveryClientServiceFee($key->id,$start_date,$end_date),2)}}</span>
            </td>
             <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                @if(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),0,0,0,4000)[0]<0)         
                $ {{ number_format(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),0,0,0,4000)[0],2) }} 
               @else 
                
                ${{ number_format(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),0,0,0,0,4000)[0],2) }} @endif
                
                
                ៛ {{ number_format(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),0,0,0,4000)[1],0) }}
            </td>
        </tr>

        <tr>
            <td colspan="2"  style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><b>{{trans_choice('core::general.total',1)}}</b></td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$Package_all}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$Package_delivery}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$Package_cancel}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$Package_complete}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$Package_inactive}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                $ {{number_format($amountUSD,2)}} <br>
                ៛ {{number_format($amountKHR,0)}}
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_fee,2)}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" >
                @if(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,0,0,0,4000)[0]<0)
                <span style="color:red">
            $ {{ number_format(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,0,0,0,4000)[0],2) }}
            </span> @else
                ${{ number_format(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,0,0,0,4000)[0],2) }} @endif <br>
                ៛ {{ number_format(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,0,0,0,4000)[1],0) }}
            </td>
        </tr>   
      @endforeach
   
</table>
        
