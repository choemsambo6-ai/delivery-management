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
        <page size="A4" style="padding:50px;margin-top:-60px;">   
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
        <br/>  
        <table style="width:100%;">
            <tr>
                <td>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                        លិខិតលាឈប់ពីការងារ
                        </span>
                    </p>
                    <br/>
                    <p class="center" >
                        បាទ/នាងខ្ញុំឈ្មោះ {{ $contract->employee_name }} ភេទ <span class="bold_text"> {{ $contract->gender == 'male' ? 'ប្រុស' : 'ស្រី' }} </span> កាតបុគ្គលិកលេខ {{ $contract->staff_id }} 
                        មានមុខងារជា (អ្នកដឹក) នាយកដ្ឋាន/សាខា {{ $contract->branch }}
                        <br>ថ្ងៃចូលបំរើការងារ 2025-10-02 ហានិភ័យកម្ចី(%)ក្នុង៣០ថ្ងៃ ....................... ទឹកប្រាក់សកម្ម ............................... <br> ចប់កុងត្រា <input type="checkbox" name="vehicle2" value="Car">                                                                     
                        មិនទាន់ចប់កុងត្រា <input type="checkbox" name="vehicle2" value="Car">សំណង៖........................ខែ ចំនួនប្រាក់.......................................
                    </p>
                    <p style="text-align:center">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            សូមគោរពជូន
                        </span>
                    </p>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important">
                            ប្រធាននាយិកាប្រតិបត្តិ
                        </span>
                    </p>
                    <p class="center">
                        តាមរយៈ.......................................................តួនាទីៈ........................................................................................................<br>
                        បាទ/នាងខ្ញុំ ស្នើសុំលាឈប់ពីតួនាទីជា អ្នកដឹក ពី {{$company_name}} <br>
                        មូលហេតុ.........................................................................................................................................................................<br>
                        អនុញ្ញាតិឱ្យឈប់ជាផ្លូវការនៅថ្ងៃទី៖.................................
                    </p>
                    <p class="center1">
                            អាស្រ័យដូចបានជម្រាបជូន និង មូលហេតុខាងលើ សូមប្រធាននាយិកាប្រតិបត្តិ សម្រេច និងអនុញ្ញាតដោយក្តីអនុគ្រោះ ផង។ <br>
                            សូមប្រធាននាយិកាប្រតិបត្តិ មេត្តាទទួលនូវការគោរពដ៍ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។<br>
                    </p>
                    <span class="center" style="text-align:center">
                        ធ្វើនៅ..........................ថ្ងៃទី............ខែ.................ឆ្នាំ.............
                    </span>
                </td>
            </tr>
        </table> 
        <table style="text-align:center;" class="table table-borderless">
            <tr>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center" >
                            <h6 style="font-size:20px !important;">១. ហត្ថលេខា និងឈ្មោះបុគ្គលិក</h6>
                            <span></span>
                            <br/>
                            <br/>
                            <br/>
                            ..........................................
                        </div>
                    </div>
                </td>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center">
                            <h6 style="font-size:20px !important;">៤.នាយកប្រតិបតិ្ដ	</h6>
                            <span style="font-size:20px !important;">បានឃើញនិងបញ្ជូនបន្ដ</span>
                            <br/>
                            <br/>
                            <br/>
                            <span > .......................................... </span>
                        </div>
                    </div>
                </td>
                
            </tr>
        </table> 
        <table style="text-align:center;margin-top:-33px" class="table table-borderless">
            <tr>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center">
                            <h6 style="font-size:20px !important;">២.បានឃើញនិងបញ្ជូនមកប្រធានសាម៉ី</h6>
                            <span></span>
                            <br/>
                            <br/>
                            <br/>
                            ..........................................
                        </div>
                    </div>
                </td>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center">
                            <h6 style="font-size:20px !important;">៥.ប្រធាននាយកដ្ឋានធនធានមនុស្ស</h6>
                            <span style="font-size:20px !important;">បានឃើញនិងបញ្ជូនបន្ដ</span>
                            <br/>
                            <br/>
                            <br/>
                            <span > .......................................... </span>
                        </div>
                    </div>
                </td>
                
            </tr>
        </table> 
        <table style="text-align:center;margin-top:-33px" class="table table-borderless">
            <tr>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center">
                            <h6 style="font-size:20px !important;">៣.ប្រធានតំបន់សាម៉ី</h6>
                            <span style="font-size:20px !important;">បានឃើញនិងបញ្ជូនបន្ដ</span>
                            <br/>
                            <br/>
                            <br/>
                            ..........................................
                        </div>
                    </div>
                </td>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center">
                            <!-- <h6 style="font-size:20px !important;">៧. បានឃើញនិងសំរេចដោយ</h6>
                            <span style="font-size:20px !important;">ប្រធាននាយិកាប្រតិបត្តិ</span>
                            <br/>
                            <br/>
                            <br/>
                            <span > .......................................... </span> -->
                        </div>
                    </div>
                </td>
            </tr>
        </table> 
        <table style="text-align:center;" class="table table-borderless">
            <tr>
                <td style="width:100%" align="center">
                    <b>
                        <i style="font-size:20px !important;">
                            បញ្ជាក់ៈ ទម្រង់ស្នើសុំលាឈប់គ្រាន់តែជាទម្រង់ជូនដំណឹងក្នុងការលាលែងពីការងារមិនមែនជាលិខិតបញ្ជាក់ពីការកំនត់ថ្ងៃចុងក្រោយបំពេញការងារ<br>
                            របស់ សាម៉ីខ្លួននោះទេ។សាម៉ីបុគ្គលិកអាចឈប់បានលុះត្រាតែមានលិខិតអនុញ្ញាតបញ្ជាក់ថ្ងៃចុងក្រោយដោយប្រធាននាយិកាប្រតិបត្តិ រឺ អ្នកមានសិទ្ឋិ។
                        </i>
                    </b>
                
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






























































