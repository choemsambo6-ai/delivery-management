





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
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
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
                                    របាការណ៍ប្រាក់បៀវត្ស            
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
                        <tr>
                            <td>      
                                <span  style="margin-top:20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                                </span>                                  
                            </td>
                        </tr>      
                        </table>
                        <table class="table table-bordered table-condensed table-hover body">
                            <thead>
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;">{{trans_choice('core::general.id',1)}}</th>
                                    <th style="text-align:center;">ឈ្មោះបុគ្គលិក</th>
                                    <th style="text-align:center;">ភេទ</th>                         
                                    <th style="text-align:center;">តួនាទី</th>
                                    <th style="text-align:center;">ថ្ងៃខែឆ្នាំកំណើត</th>
                                    <th style="text-align:center;">អត្តសញ្ញាណប័ណ្ណ</th>
                                    <th style="text-align:center;">លេខទូរស័ព្ទ</th>
                                    <th style="text-align:center;">រូបិយប័ណ្ណ</th>
                                    <th style="text-align:center;">កាលបរិច្ឆេទ</th>
                                    <th style="text-align:center;">ប្រាក់ខែ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1;
                                ?>
                                @foreach($payroll as $key)
                                <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="margin:0;padding:5px;text-align:center">{{$i++}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->fullName}}</td>                                    
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->gender}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->position_name}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->dob}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->id_card}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->phone_number}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->currency_name}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->date}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->gross_amount}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>               
                    </td>
                </tr>               
            </table>           
        </page>
        <br class="pagebreak"/>  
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

