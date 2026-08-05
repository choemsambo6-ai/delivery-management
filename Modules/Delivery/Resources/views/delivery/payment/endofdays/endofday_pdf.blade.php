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
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                        {{$company_name_eng}}
                                    </span>
                                    <br/><span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        របាយការណ៍​ សង្ខេបប្រតិបត្តិការប្រចាំថ្ងៃ  
                                    </span>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                    @endif 
                                </td>
                            </tr>  
                            <br>    
                            </table>
                             @if( !empty($end_date))     
                                <table style="width:100%" style="margin-top:-10px;">
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបដឹកជញ្ជូនប្រចាំថ្ងៃ</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2">ចំនួនកញ្ចប់</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2">កញ្ចប់ក្នុងស្តុក</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;" rowspan="2">កញ្ចប់កំពុងដំណើការ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" rowspan="2">កញ្ចប់បញ្ហា	</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" rowspan="2">កញ្ចប់ជោគជ័យ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" rowspan="2">សរុបទឹកប្រាក់សេវា</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">សរុបទឹកប្រាក់ត្រូវប្រមូល</td>                                            
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">រៀល</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ដុល្លារ</td>                                      
                                    </tr>
                                    
                                    <tbody>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$summaryDelivery->package_all}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$summaryDelivery->package_instock}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$summaryDelivery->package_delivery}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$summaryDelivery->package_Cancel}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$summaryDelivery->package_Completed}}</td>
                                            <td style="text-align:left;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">
                                                {{number_format($summaryDelivery->ServiceFee,2)}} $
                                            </td>
                                            <td style="text-align:left;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"> {{number_format($summaryDelivery->Amount_Completekhr)}} ៛  </td>
                                            <td style="text-align:left;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"> {{number_format($summaryDelivery->Amount_Completeusd,2)}} $ </td>
                                        </tr> 
                                        <!-- Clear Payment with Staff -->
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបប្រតិបត្តិការអ្នកដឹកប្រចាំថ្ងៃ</td>
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2" colspan="4">ចំនួនអ្នកដឹក</td>                                    
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់ប្រមូលបាន</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់បានទូទាត់រួចរាល់</td>                                          
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">                                    
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                        </tr>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="4">{{$summaryStaff->driver_all}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryStaff->Amount_khr)}} ៛</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryStaff->Amount_usd,2)}} $</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryStaff->Amount_clearKHR)}} ៛</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryStaff->Amount_clearUSD,2)}} $</td>
                                        </tr>
                                        <!-- Clear Payment with Shop -->
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបប្រតិបត្តិការហាងប្រចាំថ្ងៃ</td>
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2" colspan="3">ចំនួនហាង</td>                                    
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2">សេវាសរុប</td>                                    
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់កញ្ចប់</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់បានទូទាត់</td>                                          
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">                                    
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                        </tr>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="3">{{$summaryShop->Client_all}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryShop->ServiceFee,2)}} $</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryShop->Amount_khr)}} ៛</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryShop->Amount_usd,2)}} $</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryShop->Amount_clearKHR)}} ៛</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format($summaryShop->Amount_clearUSD,2)}} $</td>
                                        </tr>
                                            <!-- Clear Payment with Shop -->
                                    </tbody>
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
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ.......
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
