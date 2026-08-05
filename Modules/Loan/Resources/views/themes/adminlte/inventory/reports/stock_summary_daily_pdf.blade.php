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
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">      
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                    <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                       របាយការណ៍បញ្ជីស្តុកទំនិញប្រចាំថ្ងៃ          
                                    </p>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>
                                    <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                        
                                </td>
                            </tr>                
                            <tr>
                                <td> 
                                    <p style="text-align:left;font-size:16px;margin-top:-16px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        <span style="font-style: italic;"></span>                
                                    </p>                                                        
                                    <hr style="border: 1px solid #19191b;margin-top:30px;"/>                     
                                </td>
                            </tr>     
                            <tr>
                                <td> 
                                    <br/>
                                     @if(!empty($start_date) && !empty($end_date))                  
                                    <p style="text-align:left;font-size:14px;margin-top:-12px;">ឈ្មោះហាង ៖ @if(count($clientarray ) ==1) @php $client = DB::table('clients')->whereIn('id', $clientarray)->first();  @endphp    {{ $client->first_name }} {{ $client->last_name }} @else All @endif</p>                   
                                   
                                    <table style="width:100%" style="margin-top:-10px;">
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;">
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                            <!-- <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td> -->
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">លេខកូដ</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ឈ្មោះទំនិញ</td>  
                                            <!-- <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;"> ឯកតា</td> -->
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ចំនួន (ឯកតា)</td>                                        
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="4">ស្តុកចុងគ្រា</td>
                                        </tr>
                                        <tbody>
                                            <?php 
                                                $i=1;
                                                $total_stock=0;
                                            ?>
                                            @foreach($ProductsReport as $data)
                                           
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <!-- <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td> -->
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;text-align:center;">{{$data->code}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:left;">{{$data->name_khr}}</td>
                                                <!-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{$data->unit_name}}</td> -->
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{getProductsEndingReports_new($data->id,$end_date,$data->client_id) ?? 0 }}</td>

                                               
                                            </tr>
                                            @endforeach
                                        
                                        
                                        </tbody>
                                        <!-- <tfooter>
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;text-align:center;"><span>{{ getProductsEndingReportsArray($end_date,$client_id) }}</span></td>

                                        </tr>
                                        </tfooter>  -->
                                        <?php 
                                            $i=1;
                                            $total_stock_in=0;
                                        ?> 
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="4">ចំនួនស្តុកចូលប្រចាំថ្ងៃតាមហាង</td>
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;">
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                            <!-- <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td> -->
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">លេខកូដ</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ឈ្មោះទំនិញ</td>  
                                            <!-- <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;"> ឯកតា</td> -->
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ចំនួន (ឯកតា)</td>                                       
                                        </tr>
                                         @foreach($StockInReport as $data)
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                         
                                        
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                            <!-- <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td> -->
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;text-align:center;">{{$data->code}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:    5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:left;">{{$data->name_khr}}</td>
                                            <!-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{$data->unit_name}}</td>   -->
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{getStockInByUnitString($data->id,$end_date,$data->client_id)}}</td>
                                        </tr>
                                        @endforeach
                                        <!-- <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;text-align:center;"><span >{{ getTotalStockInByUnitString($end_date,$client_id) }}</span></td>

                                        </tr> -->

                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="4">ចំនួនស្តុកចេញប្រចាំថ្ងៃតាមហាង</td>
                                        </tr>
                                        <?php 
                                        $i=1;
                                        $total_stock_out=0;
                                        ?>
                                        @foreach($StockOutReport as $data)
                                        <?php 
                                            $total_stock_out +=getProductStockOutReports($data->id,$end_date);
                                        ?>
                                           
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                            <!-- <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td> -->
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;text-align:center;">{{$data->code}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:    5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:left;">{{$data->name_khr}}</td>
                                            <!-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{$data->unit_name}}</td>   -->
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{getStockOutByUnitString($data->id,$end_date,$data->client_id)}}</td>
                                        </tr>
                                        @endforeach
                                        <!-- <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;text-align:center;"><span >{{ getTotalStockOutByUnitString($end_date,$client_id) }}</span></td>

                                        </tr> -->
                                    </table>
                                     @else
                                    <tr>
                                        <td colspan="4" style="text-align:center;">No Data</td>    
                                    </tr>
                                    @endif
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
