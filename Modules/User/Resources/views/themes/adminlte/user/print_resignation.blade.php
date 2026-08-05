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
  
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:18px !important;
            width: 21cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            background: rgb(204,204,204); 
        }
        page {
        background: white;
        display: block;
        margin-bottom: 5px;
        margin-top:20px;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        padding:5px;
        font-size:20px !important; 
        }
        @media print {
        footer {page-break-after: always;}
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:20px;
            padding:5px;
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:18px !important; 
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:18px !important;
                margin-top:10px;
                padding:5px;        
                }
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }        
    </style>
    </head>
    <body>
    <page size="A4" style="padding:50px;">   
        <table style="width:100%;">
                    <tr >
                        <td >
                           <p>
                                @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                    <img src="{{ asset('uploads/'.$logo) }}" 
                                        alt="logo" 
                                        class="text-center" 
                                        style="width: 120px; height: 120px; margin-left: 75px; border-radius: 50%; object-fit: cover;" />
                                @endif 
                            </p>
                        </td> 
                    </tr>
              
            </table>
            <br/>  
            <table style="width:100%;margin-top:-108px;">
                <tr>
                    <td>
                        <p style="text-align:center">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                {{$company_name}}
                            </span>
                        </p>
                        <p style="text-align:center">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                សំណើអនុញ្ញាតលាឈប់ពីការងារ
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                🙞🙞🙞❃🙜🙜🙜
                            </span>
                        
                        </p>
                        <p style="text-align:center;">
                            <span style="font-size:20px !important">
                                ខ្ញុំបាទ/នាងខ្ញុំ {{ $contract->employee_name }} មានតួនាទីៈ អ្នកដឹក នាយកដ្ឋាន/សាខាៈ {{ $contract->branch }}
                            </span>
                        </p>
                        
                        <p style="text-align:center">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                សូមគោរពជូន
                            </span>
                        </p>
                        <p style="text-align:center">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                លោកប្រធាននាយកប្រតិបត្តិ
                            </span>
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                តាមរយៈ
                            </span>
                            <span class="center10">
                                លោកប្រធានតំបន់
                            </span>
                            <span class="center0">
                                លោកប្រធាននាយកដ្ឋានសាម៉ី
                            </span>
                            <span class="center0">
                                លោកអនុប្រធាននាយកប្រតិបត្ដិ
                            </span>
                            <span class="center0">
                                លោកប្រធាននាយកដ្ឋានធនធានមនុស្ស
                            </span>
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                កម្មវត្ថុៈ
                            </span>
                            <span class="center10">
                                ស្នើសុំអនុញ្ញាតលាឈប់ការងាររបស់លោក .............................................
                            </span>
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                យោងៈ លិខិតលាឈប់កាលពីថ្ងៃទី .......... ខែ ........... ឆ្នាំ ................ និង របាយការណ៌ផ្ទេរការងារកាលពីថ្ងៃទី .......... ខែ ........... ឆ្នាំ ................ <br>
                            </span>
                            <span class="center01">
                            ដោយផ្អែកទៅលើឯកសារយោងដែលបានបញ្ជាក់ខាងលើ និង លទ្ឋផលការផ្ទេរផ្ទង់ដូចខាងក្រោម៖<br>
                            </span>
                        </p>

                        <p>
                            <span class="center8" style="text-align:center">
                                -   
                            </span>
                            <span class="center011">
                                <b>ទឹកប្រាក់សកម្មៈ</b> ......................................................................................................................................................................................<br>
                            </span>
                            
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                -   
                            </span>
                            <span class="center011">
                               <b>អតិថិជនចំនួនៈ</b>.........................................................................................................................................................................................<br>
                            </span>
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                -   
                            </span>
                            <span class="center011">
                            	<b>អតិថិជនយឺតចំនួនៈ</b>................................................................................................................................................................................... <br>                            
                            </span>
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                -   
                            </span>
                            <span class="center011">
                            	<b>ឯកសារឥណទានរបស់អតិថិជនដែលខ្វះ:</b>.....................................................................................................................................................<br>                            
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                -   
                            </span>
                            <span class="center011">
                            <b>ទ្រព្យធានាអតិថិជនដែលខ្វះ:</b>......................................................................................................................................................................<br>                            
                        </p>
                        <p>
                            <span class="center01">
                               ប្រគល់ជូនលោក............................................... និងពុំបានអនុវត្តន៍ខុសចាកពីគោលការណ៍បុគ្គលិក គោលការណ៍ស្ថាប័ន រឺ ការក្លែងបន្លំ ។ <br>
                               ខ្ញុំបាទ/នាងខ្ញុំ ស្នើសុំអនុញ្ញាតលាឈប់ពីការងាររបស់ លោក/លោក.....................................................ទៅតាមពេលវេលាដ៏សមគួរ។<br>
                               ហេតុដូចជម្រាបជូនខាងលើសូមលោកស្រីប្រធាននាយកប្រតិបត្តិមេត្តាសម្រេច និង អនុម័តឱ្យលាឈប់ពី<br>
                               ការងាររបស់លោក/..................................................ដោយក្តីអនុគ្រោះ និង សូមទទួលការគោរពដ៏ខ្ពង់ខ្ពស់ពីខ្ញុំបាទ/នាងខ្ញុំ។<br>
                            </span>
                        </p>
                        <p>
                            <span class="center" style="text-align:center;margin-left:558px;">
                                ធ្វើនៅ..........................ថ្ងៃទី............ខែ.................ឆ្នាំ.............
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                            </span>
                        </p>
                    </td>
                </tr> 
           
            <table style="text-align:center;" class="table table-borderless">
                <tr>
                    <td style="width:50%" align="center">
                        <div>
                            <div class="text-center" >
                                <span style="font-size:20px !important;margin-left:-74px; ">  ប្រធាននាយកប្រតិបត្តិ </span><br>
                                <span style="font-size:20px !important;margin-left:10px;">ពិនិត្យ និង ឯកភាពទៅតាមសំណើរ</span><br>
                                <span style="font-size:20px !important;margin-left:5px;">កាលបរិច្ឆេទៈ...............................</span><br>
                                <br/>
                                <br/>
                              
                            </div>
                        </div>
                    </td>
                    <td style="width:50%" align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:20px !important;margin-left:-25px;">អ្នកស្នើសុំដោយ..................................</span><br/>
                                <span style="font-size:20px !important;margin-left:-25px;">កាលបរិច្ឆេទៈ.....................................</span><br/>
                                <br/>
                                <br/>
                            </div>
                        </div>
                    </td>
                </tr>
            </table> 
          

        </table>           
        </page>
    </body>
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
