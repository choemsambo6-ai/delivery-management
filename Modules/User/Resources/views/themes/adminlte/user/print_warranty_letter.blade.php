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
                    <p>@if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:13%;margin-left:75px; border-radius: 10px;"/>
                        @endif 
                    </p>
                    <p style="text-align:center; margin-top:-100px;" >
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
                        លិខិតធានា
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
                        <span class="center2">
                        ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ
                        </span>
                        ...........{{ $contract[0]->employee_name }}...........ភេទ.......@if($contract[0]->gender == 'female') ស្រី @else ប្រុស @endif.......កើតថ្ងៃទី....................ខែ........................ឆ្នាំ......................<br>
                        កាន់អត្តសញ្ញាណបណ្ណសញ្ជាតិខ្មែរលេខ.............................មុខរបរ......................................បច្ចុប្បន្នរស់នៅផ្ទះលេខ.......................<br>
                        ផ្លូវ..............................ភូមិ ........{{ $contract[0]->villages_name }}........ ឃុំ/សង្កាត់ ........{{ $contract[0]->communes_name }}........ ស្រុក/ខណ្ឌ ........{{ $contract[0]->district_name }}........ ខេត្ដ/ក្រុង {{ $contract[0]->provinces_name }}........<br> 
                        និងឈ្មោះ......{{ $contract[1]->employee_name }}.......ភេទ...@if(isset($contract[1]) && $contract[1]->gender == 'female') ស្រី @else ប្រុស @endif...កើតថ្ងៃទី.........ខែ.............ឆ្នាំ.......................កាន់អត្តសញ្ញាណបណ្ណសញ្ជាតិ<br>
                        លេខ....................................មុខរបរ..................................បច្ចុប្បន្នរស់នៅផ្ទះលេខ....................ផ្លូវ................ភូមិ ........{{ $contract[1]->villages_name }}........ <br>
                        ឃុំ/សង្កាត់ ..........{{ $contract[1]->communes_name }}.......... ស្រុក/ខណ្ឌ ..........{{ $contract[1]->district_name }}.......... ខេត្ដ/ក្រុង ..........{{ $contract[1]->provinces_name }}.......... ត្រូវជា........................ <br>
                        និង.........................របស់ឈ្មោះ............................................។
                    </p>
                    <p class="center">
                        <span class="center2">
                        យើងខ្ញុំទាំងពីរនាក់សូមធានា 
                        </span>
                        និងសន្យាទទួលខុសត្រូវចំពោះឈ្មោះ............................ ភេទ...........កើតថ្ងៃទី..................ខែ............... <br>
                        ឆ្នាំ.................. ដូចខាងក្រោម៖<br>
                    </p>
                    <p>
                        <span class="center6" style="text-align:center">
                            1.  
                        </span>
                        <span class="center7" >
                            ឈ្មោះ...............................ពិតជា.......................... របស់យើងទាំងពីរប្រាកដមែន។<br>
                        </span>
                        <span class="center6" style="text-align:center">
                            2.  
                        </span>
                        <span class="center7" >
                            ឈ្មោះ...............................ពិតជាមនុស្សមានអាកប្បកិរិយាត្រឹមត្រូវ ស្លូតបូត និងស្មោះត្រង់ប្រាកដមែន។<br>
                        </span>

                        <span class="center6" style="text-align:center">
                            3.  
                        </span>
                        <span class="center7" >
                            ក្នុងករណីឈ្មោះ .................ប្រព្រឹត្តិនូវអំពើមិនគប្បី លួច កេងបន្លំទ្រព្យសម្បត្តិ ឬប្រាក់កាស របស់ស្ថាប័ន <br>
                        </span>
                        <span class="center0">
                            ឬរបស់អ្នកដែលពាក់ព័ន្ធ យើងខ្ញុំនឹងធ្វើការទូទាត់សងជំនួសរាល់ការខូចខាតទាំងឡាយណាដែល <br>
                        <span class="center0">
                            ឈ្មោះ............................... បានលួច គៃបន្លំ ឬធ្វើខុសប្រាសចាកពីគោលការណ៍ក្នុងមុខតំណែង មកស្ថាប័នវិញ <br>
                        </span>
                        <span class="center0">
                            មិនឱ្យលើសពី០៧ថ្ងៃបន្ទាប់ពីថ្ងៃដែលស្ថាប័នរកឃើញកំហុសនោះ។<br>
                        </span>
                        </span>
                        
                        <span class="center" style="text-align:center;margin-left:535px;">
                            ធ្វើនៅ........................ថ្ងៃទី............ខែ.................ឆ្នាំ.............
                            <br/>
                            
                        </span>
                        <span class="center" style="text-align:center;margin-left:558px;">
                            <b>ស្នាមមេដៃអ្នកធានាទី១ / ស្នាមមេដៃអ្នកធានាទី២</b><br/>
                            <br/>
                            
                        </span>
                        <br>
                        <br>
                    </p>
                </td>
            </tr> 
        </table>
        <table style="text-align:center;margin-top:-33px;margin-left: -30px" class="table table-borderless">
            <tr>

                <td style="width:50%; " align="center">
                    <div>
                        <div class="text-center">
                            <span style="font-size:20px !important;">លេខ៖..............<span><br>
                            <span style="font-size:20px !important;"><b>ឈ្មោះ .....................ភេទ.............. </b></span><br>
                            <span style="font-size:20px !important;">ពិតជាប្រធានភូមិ.............. ប្រាកដមែន។</span><br>
                            <span style="font-size:20px !important;"><b>ហត្ថលេខា និងត្រាមេឃុំ/ចៅសង្កាត់</b></span><br>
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
                            <span style="font-size:20px !important;"><b>បានឃើញ និងបញ្ជាក់ថា</b></span><br>
                            <span style="font-size:20px !important;">ស្នាមមេដៃខាងលើនេះពិតជារបស់ឈ្មោះ </span><br>
                            <span style="font-size:20px !important;">..............និង ឈ្មោះ.................</span>
                            <span style="font-size:20px !important;"><b>ដែលរស់នៅក្នុងភូមិ..............ប្រាកដមែន។</b></span><br>
                            <span style="font-size:20px !important;"><b>ហត្ថលេខា និងឈ្មោះប្រធានភូមិ</b></span><br>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                        </div>
                    </div>
                </td>
                
            </tr>
        </table>  
        <table style="text-align:center;margin-top:-3px;   margin-left: -450px;" class="table table-borderless">
            <tr>
                <td>
                    <span class="center5" style="text-align:center">
                        <b>សូមភ្ជាប់ជាមួយនូវ៖ </b><br>  
                    </span>
                        <p>
                            
                            <span class="center012">
                            -	អត្តសញ្ញាណប័ណ្ណសញ្ជាតិខ្មែររបស់អ្នកធានាថតចម្លង ឬ<br>
                            </span>
                            <span class="center011">
                            -	សៀវភៅគ្រួសាររបស់អ្នកធានាថតចម្លង ឬ<br>
                            </span>
                            <span class="center011">
                                -	សៀវភៅស្នាក់នៅរបស់អ្នកធានាថតចម្លង<br>
                            </span>
                            
                        </p>
                        
                </td>  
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
