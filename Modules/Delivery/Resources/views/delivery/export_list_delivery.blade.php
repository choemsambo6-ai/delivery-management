
    <?php 
        use Modules\Delivery\Entities\Delivery; 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
    ?>
        <table style="width:100%;">  
            <tr>
                <td colspan="16" style="text-align:left;font-size:14px;font-family: 'Khmer OS Content';">
                       Export List of Delivery          
                </td>
            </tr>           

            <tr>
                <td colspan="16" style="font-size:10px;font-family: 'Khmer OS Content';">
                    <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> {{$start_date}} To {{$end_date}}
                </td>
            </tr>
            <tr>
                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;font-weight:bold;font-style: italic;">  <span style="font-weight:bold;font-style: italic;">   </span></span>                   
                </td>
            </tr>                                                         
            <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខ Barcode</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទ</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទបញ្ចប់</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ហាង</th>                            
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">តំបន់</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខអ្នកទទួល</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់(COD) $</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់(COD) ៛</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ទទូលជាក់ស្ដែង $</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ទទូលជាក់ស្ដែង ៛</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវាដឹក</th>
                {{-- <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវាCOD</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវាផ្សេងៗ</th> --}}
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អ្នក(pickup)</th> 
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ដឹកដោយ</th> 
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រភេទទូទាត់</th>
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំណាំ</th> 
                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ស្ថាបភាព</th> 
            </tr>
             <?php
                $i = 1;
                ?>
                @foreach ($data as $key)
                    <tr>
                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->delivery_number }}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->qrcode_number }}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ Date("d/m/y",strtotime($key->submitted_on_date)) }}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                          {{ $key->completed_date
                                ? \Carbon\Carbon::parse($key->completed_date)->format('d/m/y')
                                : now()->format('d/m/y')
                            }}

                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->client }}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->zone_name }}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->destination_phone }}</td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            @if ($key->currency_id == 1)
                                $ {{ number_format($key->cod,2) }}
                            @else
                                00
                            @endif
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            @if ($key->currency_id == 2)
                                ៛ {{ number_format($key->cod,0) }}
                            @else
                                0
                            @endif
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            $ {{ number_format(@getLastTransactionAmount($key->id)->amount_usd,2) ?? '0.00' }}
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            ៛ {{ number_format(@getLastTransactionAmount($key->id)->amount_khr,0) ?? '0' }}
                        </td>
                         <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                          $ {{ number_format($key->service_fee,2) }}
                        </td>
                         {{-- <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                          $ {{ number_format($key->cod_fee,2) }}
                        </td>
                         <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                          $ {{ number_format($key->other_fee,2) }}
                        </td> --}}
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            @if (!empty($key->pickup_by))
                                <span style="white-space: nowrap;">{{ $key->pickup_by }}</span>
                                
                            @else
                                <span class="badge badge-info" style="white-space: nowrap;">មិនទាន់ធ្វើការ
                                    assign អ្នកpickup</span>
                            @endif
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            @if (!empty($key->delivery_by))
                                <span style="white-space: nowrap;">{{ $key->delivery_by }}</span>
                            @else
                                <span class="badge badge-info" style="white-space: nowrap;">មិនទាន់ធ្វើការ
                                    assign អ្នកដឹក</span>
                            @endif
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            @if(in_array($key->status, ['closed', 'inactive']))
                            <span class="badge badge-info">{{ @getPaymentBy($key->id) }}</span>
                            @endif
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            {{ $key->name_kh }}
                        </td>
                        <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        @if ($key->status == 'Dispatch')
                                <span
                                    class="badge badge-secondary">{{ trans_choice('loan::general.dispatch', 1) }}</span>
                            @endif
                            @if ($key->status == 'Booking')
                                <span
                                    class="badge badge-secondary">{{ trans_choice('loan::general.booking', 1) }}</span>
                            @endif
                            @if ($key->status == 'PickUp')
                                <span class="badge badge-info">{{ trans_choice('loan::general.pickUp', 1) }}</span>
                            @endif
                            @if ($key->status == 'active')
                                <span class="badge badge-info">{{ trans_choice('loan::general.active', 1) }}</span>
                            @endif
                            @if ($key->status == 'Delivery')
                                <span
                                    class="badge badge-info">{{ trans_choice('loan::general.delivery', 1) }}</span>
                            @endif
                            @if ($key->status == 'inactive')
                                <span
                                    class="badge badge-danger">បានទូទាត់រួចរាល់</span>
                            @endif
                            @if ($key->status == 'closed')
                                <span
                                    class="badge badge-danger">{{ trans_choice('loan::general.closed', 1) }}</span>
                            @endif
                            @if ($key->status == 'CloseReturn')
                                <span
                                    class="badge badge-danger">ឥវ៉ានបានផ្ទេរទៅហាងរួច</span>
                            @endif
                            @if ($key->status == 'Completed')
                                <span
                                    class="badge badge-success">{{ trans_choice('loan::general.completed', 1) }}</span>
                            @endif
                            @if ($key->status == 'Cancel')
                                <span
                                    class="badge badge-warning">{{ trans_choice('loan::general.cancel', 1) }}</span>
                            @endif
                            @if ($key->status == 'ReturnToStock')
                                <span
                                    class="badge badge-warning">{{ trans_choice('loan::general.return', 1) }}</span>
                            @endif
                            @if ($key->status == 'ReturnToShop')
                                <span
                                    class="badge badge-danger">ឥវ៉ាន់បានត្រឡប់ទៅហាង</span>
                            @endif
                        </td>

                    </tr>
                @endforeach
                       
                                        
        </table>
  
                        