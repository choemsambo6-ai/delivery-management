
    {{-- <?php 
        use Modules\Loan\Entities\Delivery; 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
    ?> --}}
        <table style="width:100%;">  
            <tr>
                <td colspan="12" style="text-align:left;font-size:14px;font-family: 'Khmer OS Content';">
                  របាយការណ៍​ ដឹកជញ្ជូនប្រចាំថ្ងៃ                 
                </td>
            </tr>           

            <tr>
                <td colspan="12" style="font-size:10px;font-family: 'Khmer OS Content';">
                    <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី 
                </td>
            </tr>

            {{-- <tr>
                <td colspan="12" style="font-size:10px;font-family: 'Khmer OS Content';"> សាខា៖  <span style="font-style: italic;"></span>   </td>
            </tr> --}}
            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                <td colspan="12" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"> 
                    <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;font-weight:bold;font-style: italic;"><span style="font-weight:bold">ឈ្មោះភ្នាក់ងារដឹកជញ្ជូន៖</span>   </span>                   
                </td>  
            </tr>   
            <tr>
                <td colspan="12" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;font-weight:bold;font-style: italic;">  <span style="font-weight:bold;font-style: italic;">   </span></span>                   
                </td>
            </tr>                                                         
            <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សាខា</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អ្នកដឹក</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>                            
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខអ្នកទទួល</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">តំបន់</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ស្ថានភាព</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">រូបិយប័ណ្ណ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់(POD)</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវាដឹក</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួនទឹកប្រាក់</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំណាំ</th> 
            </tr>
            <?php
                $i=1;
                $totalusd = 0;
                $totalkhr = 0;
                $totalfee = 0;
            ?>
            @if(!empty($data))
            @foreach($data as $key)
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->branch_name }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->delivery_number }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->delivery_name }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->client_name }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->destination_phone }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->zone_name_kh }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->update_status_date }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                    @if ($key->status == 'Dispatch')
                        {{ trans_choice('loan::general.dispatch', 1) }}
                    @endif
                    @if ($key->status == 'Booking')
                       {{ trans_choice('loan::general.booking', 1) }}
                    @endif
                    @if ($key->status == 'PickUp')
                        {{ trans_choice('loan::general.pickUp', 1) }}
                    @endif

                    @if ($key->status == 'active')
                        {{ trans_choice('loan::general.active', 1) }}
                    @endif
                    @if ($key->status == 'Delivery')
                       {{ trans_choice('loan::general.delivery', 1) }}
                    @endif
                    @if ($key->status == 'inactive')
                       បានទូទាត់រួចរាល់
                    @endif
                    @if ($key->status == 'closed')
                        {{ trans_choice('loan::general.closed', 1) }}
                    @endif
                    @if ($key->status == 'CloseReturn')
                        ឥវ៉ានបានផ្ទេរទៅហាងរួច
                    @endif
                    @if ($key->status == 'Completed')
                        {{ trans_choice('loan::general.completed', 1) }}
                    @endif
                    @if ($key->status == 'Cancel')
                        {{ trans_choice('loan::general.cancel', 1) }}
                    @endif
                    @if ($key->status == 'ReturnToStock')
                        {{ trans_choice('loan::general.return', 1) }}
                    @endif
                    @if ($key->status == 'ReturnToShop')
                        ឥវ៉ាន់បានត្រឡប់ទៅហាង
                    @endif
                </td>
                                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">@if($key->currency_id ==1) USD @else KHR @endif </td>
                                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">@if($key->currency_id ==1) ${{ number_format($key->cod_orig,2) }} @else {{ number_format($key->cod_orig,2) }} ៛ @endif </td>
                                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format(getSevericeFee($key->id),2) }}</td>
                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                     <span> $ {{ number_format(DriverCollectAmount($key->id, "USD"), 2) }}</span>
                     <br/>
                     <span>៛ {{ number_format(DriverCollectAmount($key->id, "KHR")) }}</span>
                </td>

                <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->notes }}</td>

            </tr>
            @endforeach
              <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;" colspan="11">សរុប</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">${{number_format($totalfee,2)}}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                     <p >${{number_format($totalusd,2)}}</p>
                    <p >{{number_format($totalkhr,0)}}៛</p>
                </td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"></td>

              </tr>
            @endif
            
                       
                                        
        </table>
  
                        