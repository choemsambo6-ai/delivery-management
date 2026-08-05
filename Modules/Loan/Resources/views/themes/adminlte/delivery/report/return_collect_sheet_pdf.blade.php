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
        {{-- <?php 
            use KhmerDateTime\KhmerDateTime;
            if(!empty($start_date)){
                $start_date = date("d-m-Y",strtotime($start_date));
                $dateTime_end = date("d-m-Y",strtotime($end_date));
            }else{
                $start_date = date("d-m-Y",strtotime(now()));  
                $end_date = date("d-m-Y",strtotime(now()));     
            }
            use Modules\Loan\Entities\Loan; 
        ?> --}}
    <style>
       body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 38cm;          
            margin: auto;
            background: rgb(204,204,204); 
        }
        page {
            background: white;
            display: block;
            margin: 0 auto;
            size: A4 landscape;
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
            width: 29.7cm !important;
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
            }  
        </style>
    </head>
    <body>
        
        <table style="width:100%;">
            <tr>
                <td>
                    <table style="width:100%;">                                    
                        <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                            <td>   
                                <table style="width:100%;">  
                                <tr style="margin-top:-10px;">
                                    <td colspan="17" style="text-align:center;">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                            {{$company_name}}
                                        </span>
                                    </td>                               
                                </tr>
                                <tr>              
                                    <td colspan="17" style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td colspan="17" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            {{trans_choice('loan::general.return_collect_sheet',1)}}           
                                    </td>
                                </tr>                                         
                                <tr>
                                    <td colspan="17">   
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                        @endif 
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td colspan="17"> សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>   </td>
                                </tr>
                                <tr>
                                    <td colspan="17">
                                        <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី 
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="17"> 
                                        <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះភ្មាក់ងារដឹកជញ្ជូន៖</span> </span>                   
                                            
                                    </td>                                                           
                                 </tr>
                                <table style="width:100%">
                                    <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">ល.រ</th>
                                        <th class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">លេខកូដ</th>
                                        <th class="border" style="text-align:center;white-space: nowrap;margin:0;padding:5px;border:1px solid;">ភ្នាក់ងារ</th>
                                        <th class="border" style="text-align:center;white-space: nowrap;margin:0;padding:5px;border:1px solid;">{{trans_choice('client::general.client',1)}}</th> 
                                        <th class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">លេខអ្នកទទួល</th>
                                        <th class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">កាលបរិច្ឆេទ</th>
                                        <th class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">តំបន់</th>
                                        <th class="border" style="margin:0;padding:5px;border:1px solid;text-align:center;white-space: nowrap">សេវាដឹក</th>
                                        <th class="border" style="margin:0;padding:5px;border:1px solid;margin:0;padding:5px;border:1px solid;text-align:center;white-space: nowrap">ហេតុផល</th>
                                    </tr>
                                    <?php $i =1; ?>
                                    @foreach($data as $key)
                                      <tr style="background-color: ;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$i++}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->delivery_number}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->delivery_name}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->client_name}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->destination_phone}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->update_status_date}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->zone_name_kh}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;">{{$key->service_fee}}</td>
                                        <td class="border" style="text-align:center;margin:0;padding:5px;border:1px solid;"></td>
                                      </tr>
                                    @endforeach
                                </table>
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
