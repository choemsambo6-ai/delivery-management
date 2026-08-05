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
       
       
        // if($_GET['start_date'] == $_GET['end_date']){
        //     $dateTime = KhmerDateTime::parse($_GET['end_date']);
        // }else if($_GET['start_date'] != $_GET['end_date']){
        //     $dateTime = KhmerDateTime::parse($_GET['end_date']);
        // }else{
        //     $dateTime = KhmerDateTime::parse(NOW());
        // }
        
   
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
            size: A4 landscape;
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
                                    <p style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">  {{$company_name_eng}}</p>
                                    <p style="margin-top:0px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;"> របាយការណ៍សង្ខេបបានដឹកតាមភ្នាក់ងារ </p>
                                </td>                    
                            </tr>  
                            <tr>
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                    @endif 
                                </td>
                            </tr>    
                             
                            <tr>
                                <td>
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> </p>
                                </td>
                            </tr>     
                            </table>
                            <table class="table table-bordered table-condensed table-hover body">
                                <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">{{trans_choice('core::general.id',1)}}</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">សាខា</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">លេខកូដ {{trans_choice('loan::general.driver',1)}}</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">{{trans_choice('loan::general.driver',1)}}</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កាលបរិច្ឆេទ</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">សរុបកញ្ចប់</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់កំពុងដំណើការ</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់បញ្ហា</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់ជោគជ័យ</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់បានទូទាត់</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កម្រៃជើងសារ</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់បានប្រមូល</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់បានទូទាត់</th>
                                    <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់មិនទាន់បានទូទាត់</th>
                                </tr>
                                <tbody style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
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
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <?php 
                                            $amountUSD = $amountUSD + $key->Amount_usd;
                                            $amountKHR = $amountKHR + $key->Amount_khr;
                                            $amount_CompleteUSD = $amount_CompleteUSD + $key->Amount_Completeusd;
                                            $amount_CompleteKHR = $amount_CompleteKHR + $key->Amount_Completekhr;
                                            $amount_CloseUSD = $amount_CloseUSD + $key->Amount_Clear_usd;
                                            $amount_CloseKHR = $amount_CloseKHR + $key->Amount_Clear_khr;
                                            $commission = $commission + deliverygetCommissionBydriver($key->id,$start_date,$end_date);

                                            $Package_all = $Package_all + $key->package_all;
                                            $Package_delivery = $Package_delivery + $key->package_delivery;
                                            $Package_complete = $Package_complete + $key->package_Completed;
                                            $Package_cancel = $Package_cancel + $key->package_Cancel;
                                            $Package_inactive = $Package_inactive + $key->package_inactive;
                                        ?>
                                        <td style="text-align:center;border:1px solid;">{{$i++}}</td>
                                        <td style="text-align:left;border:1px solid;">{{$key->branch_name}}</td>
                                        <td style="text-align:left;border:1px solid;">{{$key->staff_code}}</td>
                                        <td style="text-align:left;border:1px solid;">{{$key->names}}</td>
                                        <td style="text-align:center;border:1px solid;">{{ Date("d/m/Y")}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$key->package_all}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$key->package_delivery}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$key->package_Cancel}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$key->package_Completed}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$key->package_inactive}}</td>
                                        <td style="text-align:right;border:1px solid;">៛ {{ number_format(deliverygetCommissionBydriver($key->id,$start_date,$end_date), 0) }}</td>
                                        <td style="text-align:right;border:1px solid;">
                                            <span>$ {{ number_format($key->Amount_usd, 2) }}</span>
                                            <br/>
                                                <span>៛​ {{ number_format($key->Amount_khr) }}</span>
                                        </td>
                                        <td style="text-align:right;border:1px solid;">
                                            <span>$ {{ number_format($key->Amount_Clear_usd, 2) }}</span>
                                            <br/>
                                                <span>៛​ {{ number_format($key->Amount_Clear_khr) }}</span>
                                        </td>
                                        <td style="text-align:right;border:1px solid;">
                                            <span>$ {{ number_format($key->Amount_Completeusd, 2) }}</span>
                                            <br/>
                                                <span>៛​ {{ number_format($key->Amount_Completekhr) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="5"  style="text-align:right;border:1px solid;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                        <td style="text-align:center;border:1px solid;">{{$Package_all}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$Package_delivery}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$Package_cancel}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$Package_complete}}</td>
                                        <td style="text-align:center;border:1px solid;">{{$Package_inactive}}</td>
                                        <td style="text-align:right;border:1px solid;">៛ {{number_format($commission,0)}}</td>
                                        <td style="text-align:right;border:1px solid;">
                                            $ {{ number_format($amountUSD, 2) }}</br>
                                            ៛ {{ number_format($amountKHR,0) }}</br>
                                        </td>
                                        <td style="text-align:right;border:1px solid;">
                                            $ {{ number_format($amount_CloseUSD, 2) }}</br>
                                            ៛ {{ number_format($amount_CloseKHR,0) }}</br>
                                        </td>
                                        <td style="text-align:right;border:1px solid;">
                                            $ {{ number_format($amount_CompleteUSD, 2) }}</br>
                                            ៛ {{ number_format($amount_CompleteKHR, 0) }}</br>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>               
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
