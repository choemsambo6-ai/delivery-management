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
                <tr>
                    <td>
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
            <table style="width:100%;margin-top:-120px;">
                <tr>
                    <td>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            ព្រះរាជាណាចក្រកម្ពុជា
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            ជាតិ សាសនា ព្រះមហាក្សត្រ
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                លិខិតសុំអនុញ្ញាតច្បាប់
                            </span>
                            <br>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                🙞🙞🙞❃🙜🙜🙜
                            </span>
                        </p>
                        <br/>
                        <p class="center">
                            <span class="center5">
                               ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ {{ $contract->employee_name }} តួនាទី អ្នកដឹក អត្តលេខការងារ {{ $contract->staff_id }} នៃ លោក ជឹម​​ សំបូរ ។
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important">
                                សូមគោរពជូន
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important">
                            លោកនាយកប្រតិបត្តិ  លោក ជឹម​​ សំបូរ
                            </span>
                        </p>
                        <p>
                            <span class="center8" style="text-align:center">
                                កម្មវត្ថុ ​៖ សំណើរសុំច្បាប់ឈប់សម្រាក ចំនួន ............ ថ្ងៃចាប់ពីថ្ងៃទី .......... ខែ ............... រហូតដល់ថ្ងៃទី .......... ខែ ................ ឆ្នាំ២០......... ។
                            </span><br>
                            <span class="center8" style="text-align:center">
                                ប្រភេទច្បាប់ ៖
                            </span>
                            <span class="center10">
                                <input type="checkbox" name="vehicle2" value="Car"> ច្បាប់ប្រចាំឆ្នាំ <input type="checkbox" name="vehicle2" value="Car"> ច្បាប់ឈប់សម្រាកពិសេស <input type="checkbox" name="vehicle2" value="Car"> ឈប់សម្រាកមានជំងឺ
                                <input type="checkbox" name="vehicle2" value="Car"> ច្បាប់សម្រាកគ្មានប្រាក់បៀវត្សរ៍ <input type="checkbox" name="vehicle2" value="Car"> ច្បាប់សម្រាកលំហែមាតុភាព
                            </span><br>
                            <span class="center8" style="text-align:center">
                            មូលហេតុ  ​​​​​​​​​​​​​​​​​​៖ ...................................................................................................................................................។
                            </span>
                        </p>
                        <p class="center">
                            <span class="center5">
                                សេចក្តីដូចមានចែងក្នុងកម្មវត្ថុខាងលើ ខ្ញុំបាទ/នាងខ្ងុំសូមគោរពស្នើសុំ .......................................................<br>
                            </span>
                        </p>
                        <span class="center8" style="text-align:center">
                            នាយក ​​​​​​​​​​​​​​​​​​៖ 
                        </span>
                        <span class="center10">
                            មេត្តាអនុញ្ញាតច្បាប់ឈប់សម្រាកដល់រូបខ្ញុំបាទ/នាងខ្ញុំ ដោយក្តីអនុគ្រោះ ។ <br>                            
                        </span>
                        <p class="center">
                            <span class="center5">
                                សូម<span class="center11" style="text-align:center">លោកប្រធាននាយក</span>   មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ងុំ ។<br>
                            </span>
                        </p>
                    </td>
                </tr> 
               
            </table>
             <table style="text-align:center;" class="table table-borderless">
                <tr>
                    <td style="width:50%;  " align="center">
                        <div>
                            <div class="text-center">
                                <h6 style="font-size:19px !important;">ថ្ងៃ............ខែ............ឆ្នាំ............ព.ស. ២៥............</h6>
                                <span style="font-size:21px !important;">បានឃើញ និងឯកភាព</span><br>
                                <span style="font-size:21px !important;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ប្រធាននាយក</span><br>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                            </div>
                        </div>
                    </td>
                    <td style="width:50%" align="center">
                        <div>
                            <div class="text-center">
                                <h6 style="font-size:22px !important;">ថ្ងៃ............ខែ............ឆ្នាំ............ព.ស. ២៥............</h6>
                                <span style="font-size:21px !important;">ហត្ថលេខា</span>
                                <br/>
                                <br/>
                                <br/>
                                <span ></span>
                            </div>
                        </div>
                    </div>
                </tr>
            </table>             
        </page>
    </body>
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
