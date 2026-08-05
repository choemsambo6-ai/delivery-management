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
               
            use Modules\Loan\Entities\Loan;
            $i=1;
        ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 100%;          
            margin: auto;
           
            padding:10px;
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
            margin-bottom: 5;
            margin-left: 5;
            margin-right: 5;
            margin-top:5;   
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 5;
            margin-right: 5;
            margin-top:5;            
            font-family: Battambang,'Roboto', sans-serif !important; 

            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                   
                margin-bottom: 5;
                margin-left: 5;
                margin-right: 5;
                margin-top:5;   
                }
            /* ... the rest of the rules ... */
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
               
            }  
            
            .pagebreak {page-break-after: always;}   
    </style>
    </head>
    <body>
            <page size="A4 landscape" style="padding:10px;">                  
                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:-10px;margin-left:65px;"/>
                        
                    @endif 
                <table style="width:132%;padding:10px;margin-top:-90px;">
                    <tr style="margin-top:-10px;">
                        <td style="text-align:center;">                       
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                {{$company_name}}
                            </span>
                        </td>                               
                    </tr>
                    <tr>                    
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                {{$company_name_eng}}
                            </span>
                        </td>                    
                    </tr>                 
                    <tr>
                        <td>      
                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                សាខា៖  <span style="font-style: italic;">
                                        {{$data->first()->branch}}
                                </span>                
                            </p>            
                            <p  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                លេខInvoice ៖  <span> {{$data->first()->invoice_number}}</span>       
                            </p>    
                                                       
                            <p  style="margin-top:-30px;text-align:right;font-weight:bold;;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                               Invoice របស់ហាង             
                            </p>
                            <p  style="margin-top:-20px;text-align:right;;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                               ឈ្មោះហាង៖  <span> {{$data->first()->clients}}</span>         
                            </p>    
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr>          
                    <tr>
                        <td>
                          
                            <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        </td>
                    </tr> 
                                        
                                    <table class="table table-bordered table-striped table-condensed table-hover body">
                                        <thead>                                                         
                                        <tr style="background-color: #D1F9FF">
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">ល.រ</th>
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">កូដ</th>
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">ទីតាំង</th>
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">ទូរស័ព្ទអ្នកទទួល</th>
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">កាលបរិច្ឆេទ</th>
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">កាលបរិច្ឆេទបញ្ចប់</th>
                                            <th colspan="2" style="text-align:center;white-space: nowrap;">សាច់ប្រាក់</th>
                                            <th colspan="3" style="text-align:center;white-space: nowrap;">QR Bank</th>
                                            <th rowspan="2" style="text-align:center;white-space: nowrap;">ស្ថានភាព</th>
                                        </tr>
                                        <tr style="background-color: #D1F9FF">
                                            <th style="text-align:center;white-space: nowrap;">សាច់ប្រាក់ KHR</th>
                                            <th style="text-align:center;white-space: nowrap;">សាច់ប្រាក់ USD</th>
                                            <th style="text-align:center;white-space: nowrap;">QR Bank KHR</th>
                                            <th style="text-align:center;white-space: nowrap;">QR Bank USD</th>
                                            <th style="text-align:center;white-space: nowrap;">ប្រភេទ</th>
                                        </tr>
                                        </thead>
                                      
                                            <tbody>
                                            <?php
                                               $i=1;
                                               $totalamountusd =0;
                                               $totalamountkhr =0;
                                               $totalqrkhr =0;
                                               $totalqrusd =0;
                                            ?>
                                         @if($data->count() > 0)
                                            @foreach($data as $key)
                                                <?php ?>
                        
                                                <tr style="white-space: nowrap;">
                                                    <td style="text-align:center;white-space: nowrap;">{{ $i++}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{$key->delivery_number}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{$key->zone_name}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{$key->destination_phone}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{$key->date}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{$key->date}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{number_format($key->amount_khr,0)}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{number_format($key->amount_usd,2)}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{number_format($key->qrbank_khr,0)}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">{{number_format($key->qrbank_usd,2)}}</td> 
                                                    <td style="text-align:center;white-space: nowrap;">
                                                        @if($key->payment_type_id == 1)
                                                            <span>សាច់ប្រាក់</span>
                                                        @elseif($key->payment_type_id == 2)
                                                            <span>QRហាង</span>
                                                        @elseif($key->payment_type_id == 3)
                                                            <span>QRក្រុមហ៊ុន</span>
                                                        @else
                                                            <span> QR ហាង + សាច់ប្រាក់</span>
                                                        @endif
                                                    </td> 
                                                    <td style="text-align:center;white-space: nowrap;">
                                                        @if($key->status == 'Dispatch')
                                                        <span
                                                            class="badge badge-secondary">{{trans_choice('loan::general.dispatch', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'Booking')
                                                        <span
                                                            class="badge badge-secondary">{{trans_choice('loan::general.booking', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'PickUp')
                                                        <span
                                                            class="badge badge-info">{{trans_choice('loan::general.pickUp', 1)}}</span>
                                                        @endif
                            
                                                        @if($key->status == 'active')
                                                        <span
                                                            class="badge badge-info">{{trans_choice('loan::general.active', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'Delivery')
                                                        <span
                                                            class="badge badge-info">{{trans_choice('loan::general.delivery', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'closed')
                                                        <span
                                                            class="badge badge-danger">{{trans_choice('loan::general.closed', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'Completed')
                                                        <span
                                                            class="badge badge-success">{{trans_choice('loan::general.completed', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'Cancel')
                                                        <span
                                                            class="badge badge-warning">{{trans_choice('loan::general.cancel', 1)}}</span>
                                                        @endif
                                                        @if($key->status == 'Return')
                                                        <span
                                                            class="badge badge-danger">{{trans_choice('loan::general.return', 1)}}</span>
                                                        @endif
                                                    </td> 
                                                </tr>
                                                <?php 
                                                    $totalamountusd = $totalamountusd + $key->amount_usd;
                                                    $totalamountkhr = $totalamountkhr + $key->amount_khr;
                                                    $totalqrkhr     = $totalqrkhr + $key->qrbank_khr;
                                                    $totalqrusd     = $totalqrusd + $key->qrbank_usd;
                                                ?>
                                            @endforeach
                                        @endif
                                            </tbody>
                                           
                                            <tfoot>
                                                <tr class="">
                                                    <td colspan="6" style="text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                    <td style="text-align:center;white-space: nowrap;">៛{{number_format($totalamountkhr,0)}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">${{number_format($totalamountusd,2)}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">៛{{number_format($totalqrkhr,0)}}</td>
                                                    <td style="text-align:center;white-space: nowrap;">${{number_format($totalqrusd,2)}}</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr class="">
                                                    <td colspan="8"  style="text-align:center;white-space: nowrap;border:none !important"></td>
                                                    <td colspan="2"  style="text-align:right;"><b>ដឹកជោគជ័យ</b></td>
                                                    <td colspan="2"  style="text-align:right;white-space: nowrap;">{{ $data->count()}} កញ្ចប់</td>
                                                   
                                                </tr>
                                                <tr class="">
                                                    <td colspan="8"  style="text-align:center;white-space: nowrap;border:none !important"></td>
                                                    <td colspan="2"  style="text-align:right;"><b>សេវាដឹក</b></td>
                                                    <td colspan="2"  style="text-align:right;white-space: nowrap;">${{number_format($key->total_service_fee,2)}}</td>
                                                   
                                                </tr>
                                                <tr class="">
                                                    <td  colspan="8" style="text-align:center;white-space: nowrap;border:none !important"></td>
                                                    <td  colspan="2" style="text-align:right;"><b>ទឹកប្រាក់បានទូទាត់(USD)</b></td>
                                                    <td  colspan="2" style="text-align:right;white-space: nowrap;">${{number_format($key->amount_comfirm_usd,2)}}</td>
                                                </tr>
                                                <tr class="">
                                                    <td colspan="8"  style="text-align:center;white-space: nowrap;border:none !important"></td>
                                                    <td colspan="2"  style="text-align:right;"><b>ទឹកប្រាក់បានទូទាត់(KHR)</b></td>
                                                    <td colspan="2"  style="text-align:right;white-space: nowrap;">៛{{number_format($key->amount_comfirm_khr,0)}}</td>
                                                   
                                                </tr>
                                               
                                            </tfoot>
                                    </table>
                                
                                    <tr>
                                        <td>
                                            <table style="text-align:center;width:125%;margin-top:15px" class="table table-borderless">
                                                <tr>
                                                    <td style="width:20%" align="center">
                                                        <div>
                                                            <div class="text-center">
                                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញនឺងឯកភាព</h6>
                                                                <div style="padding-top: 60px;font-size:16px;">..................</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td style="width:60%" align="center">
                                                        <div>
                                                            <div class="text-center">
                                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td style="width:60%" align="center">
                                                        <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ......
                                                        </div>
                                                        <div>
                                                            <div class="text-center">
                                                                <h6 style="font-weight:600;font-size:16px;">រៀបចំដោយ</h6>
                                                                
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
