
<table>
        <tr>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="7">របាយការណ៍សង្ខេបបានដឹកតាមភ្នាក់ងារ</td>
        </tr>
        <tr>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                លរ
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                សាខា
            </td>

            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                លេខកូដ {{trans_choice('loan::general.driver',1)}}
            </td>

            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                {{trans_choice('loan::general.driver',1)}}
            </td>

            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            កាលបរិច្ឆេទ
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
                កម្រៃជើងសារ
            </td>
             <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                ទឹកប្រាក់បានប្រមូល
            </td>
             <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                ទឹកប្រាក់បានទូទាត់
            </td>
             <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                ទឹកប្រាក់មិនទាន់បានទូទាត់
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
            $commission = 0;
            $Package_all = 0;
            $Package_delivery = 0;
            $Package_complete = 0;
            $Package_cancel = 0;
            $Package_inactive = 0;
        ?>
        @foreach($driverlist as $key)
        <tr>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$i++}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->branch_name}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->staff_code}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->names}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{ Date("d/m/Y")}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->package_all}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->package_delivery}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->package_Cancel}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->package_Completed}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>{{$key->package_inactive}}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span>៛ {{ number_format(deliverygetCommissionBydriver($key->id,$start_date,$end_date), 0) }}</span></td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>$ {{ number_format($key->Amount_usd, 2) }}</span><br/>
                <span>៛​ {{ number_format($key->Amount_khr) }}</span> </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
               <span>$ {{ number_format($key->Amount_Clear_usd, 2) }}</span> <br/>
                <span>៛​ {{ number_format($key->Amount_Clear_khr) }}</span> </td>
           <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>$ {{ number_format($key->Amount_Completeusd, 2) }}</span> <br/>
                <span>៛​ {{ number_format($key->Amount_Completekhr) }}</span></td>
        </tr>
   @endforeach
</table>
        
