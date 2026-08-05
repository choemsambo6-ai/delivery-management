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
                                            របាយការណ៍ដឹកជញ្ជូន
                                    </span>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>   
                                    @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key', 'core.company_logo')->first()->setting_value))
                                        <img src="{{ asset('uploads/' . $logo) }}" 
                                            alt="logo" 
                                            class="text-center" 
                                            style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-top:-100px;"/>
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
                                <tr style="background-color:;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center">{{trans_choice('core::general.id',1)}}</th>
                                    <th style="text-align:center">លេខកូដ</th>
                                    <th style="text-align:center">កាលបរិច្ឆេទ</th>
                                    <th style="text-align:center">អ្នកដឹក</th>
                                    <th style="text-align:center">{{trans_choice('client::general.client',1)}}</th>
                                    <th style="text-align:center">លេខអ្នកទទួល</th>
                                    <th style="text-align:center">តំបន់</th>
                                    <th style="text-align:center">ទឹកប្រាក់ដើម</th>
                                    <th style="text-align:center">ប្រាក់ទទួលបាន</th>
                                    <th style="text-align:center">សេវាដឹក</th>
                                    <th style="text-align:center">ចំណាំ</th>
                                </tr>
                               
                                <tbody>
                                
                               

                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;text-align:center"></td>
                                        <td style="margin:0;padding:5px;"></td>
                                        <td style="margin:0;padding:5px;"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                    </tr>
                              
                                </tbody>
                               
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="3" style="margin:0;padding:5px;text-align:center"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                    </tr>
                               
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
