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
        use Modules\Client\Entities\Province;
        use Modules\Client\Entities\District;
        use Modules\Client\Entities\Commune;
        use Modules\Client\Entities\Villages;
        use Modules\Client\Entities\Profession;
            if($loan->disbursed_on_date){
                $dateTime = KhmerDateTime::parse($loan->disbursed_on_date);
                $dd = KhmerDateTime::parse($loan->disbursed_on_date);
            }else{
                $dateTime = KhmerDateTime::parse($loan->created_at);
                $dd = KhmerDateTime::parse($loan->created_at);
            }
           
    ?>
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
        thead{background-color: #3e3c87; color: #fff; text-align: center;}
        .decription tr > th{ text-align: center;}
        .decription tr > th,
        .decription tr > td{padding: 5px; font-size: 16px;}
        .table-bordered-food td, .table-bordered-food th{border: 0px !important;}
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
            /* ... the rest of the rules ... */
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }        
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:15px;"/>
            @endif           -->
            <table style="width:100%;">
            <tr>
                <td>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;">
                            ព្រះរាជាណាចក្រកម្ពុជា
                        </span>
                    </p>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;margin-top:-15px;">
                            ជាតិ សាសនា ព្រះមហាក្សត្រ
                        </span>
                    </p>
                    <br/>
                    <p  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">
                    កិច្ចសន្យាទិញ-លក់អចលនវត្ថុ                    
                    </p>
                    <p style="float:right;padding-right:10px;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-40px;">លេខកិច្ចសន្យា: {{ $contract->contract_no }}</p>

                    <p style="text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ធើ្វនៅថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                
                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                        រវាង             
                    </p>

                    <p style="text-align:left;text-align: justify;text-justify: inter-word;padding-right:15px;font-size:20px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> ក្រុមហ៊ុន អិលស៊ីឌីស៊ីឃែស</span>
                        អាសយដ្ឋាន ផ្ទះលេខ...ផ្លូវជាតិលេខ ៦A សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ ជាភាគីអ្នកទិញ តទៅហៅកាត់ថា 
                        <span class="bold_text">ភាគី “ក” ។</span>
                    </p>

                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                        និង             
                    </p>

                    <p style="text-align:left;text-align: justify;text-justify: inter-word;padding-right:15px;font-size:20px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    ឈ្មោះ..................................
                    ភេទ.............ថ្ងៃខែឆ្នាំកំណើត............./.........../.............
                    សញ្ជាតិ....... 
                    ឯកសារអត្តសញ្ញាណ​ 
                    <input type="checkbox"> សៀវភៅគ្រួសារ
                    <input type="checkbox"> សៀវភៅស្នាក់នៅ
                    <input type="checkbox"> អត្តសញ្ញាណប័ណ្ណ
                    <input type="checkbox"> ផ្សេងៗ.................................
                     លេខប័ណ្ណសម្គាល់ៈ............................
                    ចុះថ្ងៃទី............................................
                    លេខទូរស័ព្ទ.......................................... 
                    និងឈ្មោះ..............................................................
                    ភេទ.............
                    ថ្ងៃខែឆ្នាំកំណើត................../........../..............
                    សញ្ជាតិ...............
                    ឯកសារអត្តសញ្ញាណ
                    <input type="checkbox">សៀវភៅគ្រួសារ
                    <input type="checkbox">សៀវភៅស្នាក់នៅ
                    <input type="checkbox">អត្តសញ្ញាណប័ណ្ណ
                    <input type="checkbox">ផ្សេងៗ..................................... 
                    លេខប័ណ្ណសម្គាល់ៈ..................................ចុះថ្ងៃទី...........................................
                    លេខទូរស័ព្ទ........................................... 
                    ត្រូវជា..............អាសយដ្ឋានបច្ចុប្បន្នៈផ្ទះលេខ.................
                    ផ្លូវលេខ...............ក្រុមទី......................
                    ភូមិ................................ 
                    ឃុំ/សង្កាត់....................ក្រុង/ស្រុក/ខណ្ឌ.....................
                    រាជធានី/ខេត្ត...............ជាភាគីអ្នកលក់ តទៅហៅកាត់ថា 
                    <span class="bold_text"> ភាគី “ខ” </span>។
                    </p>

                     <p style="text-align:center;text-justify: inter-word;padding-right:15px;font-size:20px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> 
                            ភាគី ”ក” 
                        </span>
                        និង 
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> 
                            ភាគី ”ខ” 
                        </span>
                          បានព្រមព្រៀងអនុវត្តតាមប្រការនានាដូចខាងក្រោម៖
                    </p>



                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                        ប្រការ ១	កម្មវត្ថុនៃកិច្ចសន្យា             
                    </p>


                    <p style="text-align:center;text-justify: inter-word;padding-right:15px;font-size:20px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        យោងកិច្ចសន្យា 
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> 
                            ភាគី ”ខ” 
                        </span>
                        បានយល់ព្រមក្នុងការលក់អចលនវត្ថុដែលមានខ្លឹមសារដូចខាងក្រោម៖
                    </p>

                    <table class="decription" border="1" style="width: 100%">
                        <thead>
                            <tr>
                                <th colspan="2">បរិយាយ</th>
                                <th>ទ្រព្យដាក់បញ្ចាំ (១)</th>
                                <th>ទ្រព្យដាក់បញ្ចាំ (២)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="2">ប្រភេទទ្រព្យដាក់បញ្ចាំ</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">ប្រភេទឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">លេខឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">ចេញដោយ</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">ទំហំក្រឡាផ្ទៃដី</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td rowspan="4">ព្រំប្រទល់</td>
                                <td>ខាងជើងទល់នឹង</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>ខាងត្បូងទល់នឹង</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>ខាងកើតទល់នឹង</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>ខាងលិចទល់នឹង</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">តម្លៃទិញ-លក់</td>
                                <td>USD</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">កាលបរិច្ឆេទទិញ-លក់</td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>



                    <p style="margin-top:10px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    ប្រការ ២	ការប្រគល់-ទទួលប្រាក់ និងការផ្ទេរសិទ្ធិកាន់កាប់             
                    </p>

                    <p style="text-justify: inter-word;padding-right:15px;font-size:20px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> 
                            ភាគី ”ក” 
                        </span>
                        និង
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> 
                            ភាគី ”ខ” 
                        </span>
                       បានយល់ព្រមប្រគល់-ទទួលប្រាក់តាមវិធីដូចខាងក្រោម៖

                    </p>

                    <p style="margin-top:10px;padding-left:30px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <ul style="font-size: 16px">
                            <li>
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> ភាគី ”ក” </span>
                                បានប្រគល់ប្រាក់ថ្លៃទិញ-លក់អចលនវត្ថុ នូវទំហំទឹកប្រាក់ដូចមានរៀបរាប់លម្អិតនៅក្នុង ប្រការ ១ ខាងលើ ។
                            </li>
                            <li>
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី ”ខ” </span> យល់ព្រមក្នុងការផ្ទេរសិទ្ធិកាន់កាប់អចលនវត្ថុដែលបានដាក់បញ្ចាំ ក្នុងករណីដែល <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> ភាគី”ខ” </span> បង់សងមានការយឺតយ៉ាវ ឬមិនបានបង់សងដែលមានចែងនៅក្នុងគោលការណ៍ និងកិច្ចសន្យាកម្ចី ។
                            </li>
                            <li>
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី”ខ” </span> ជាអ្នកទទួលចេញប្រាក់ថ្លៃសេវាកាត់ឈ្មោះផ្ទេរសិទ្ធិ និងបង់ពន្ធដែលពាក់ព័ន្ធគ្រប់ប្រភេទ ក្នុងការទិញ-លក់អចលនវត្ថុនេះ ។
                            </li>
                        </ul>
                    </p>



       

                    <p style="margin-top:-10px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រការ ៣	ការអនុវត្តកិច្ចសន្យា </span> 
                    </p>
                    

                    <p style="margin-top:10px;padding-left:30px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <ul style="font-size: 16px">
                            <li>
                                
                                ករណីដល់ថ្ងៃកំណត់ <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> ភាគី "ខ" </span>
                                មិនអាចអនុវត្តបាន ឬមិនមកទិញលស់យកវិញ នូវអចលនវត្ថុដែលបានទិញ-លក់ដូច <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ប្រការ ១</span> និង 
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> ប្រការ ២ </span>ខាងលើនោះសិទ្ធិលល់នឹងត្រូវរលត់ ហើយកម្មសិទ្ធិនឹងក្លាយជារបស់ <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ក” </span> ជាស្ថាពរ ។ 
                            </li>
                            <li>
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ខ”  </span> 
                                យល់ព្រមធ្វើលិខិតផ្ទេរសិទ្ធិប្រើប្រាស់កាន់កាប់ដីធ្លី និងផ្ទះសម្បែងជាមួយ <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ក”</span> ទុកជាមុន
                            </li>
                            <li>
                                
                                ហើយលិខិតនេះនឹងរលត់ទៅវិញនៅពេលដែល <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ខ” </span>បានសងចប់មិនមានការយឺតយ៉ាវតាមកិច្ចសន្យាខ្ចីប្រាក់ ។ ករណី <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ខ”</span> មិនបានអនុវត្តតាមកិច្ចសន្យា <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ក” </span>មានសិទ្ធិក្នុងការលក់អចលនវត្ថុនោះ ។
                            </li>
                        </ul>
                    </p>

                    <p style="margin-top:-10px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រការ ៤	លក្ខខណ្ឌអវសាន្ត </span> 
                    </p>

                    <p style="margin-top:10px;padding-left:30px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <ul style="font-size: 16px">
                            <li>
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> «ភាគី ក»</span> និង <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;"> «ភាគី ខ»</span> សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យានានាខាងលើ ។ ក្នុងករណីមានការអនុវត្តផ្ទុយ ឬដោយរំលោភបំពានលើលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើស ត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។ រាល់សោហ៊ុយចំណាយទាក់ទងក្នុងការដោះស្រាយលើវិវាទ ជាបន្ទុករបស់ភាគីដែលរំលោភបំពានលើកិច្ចសន្យា ។ 
                            </li>
                            <li>
                                កិច្ចសន្យានេះត្រូវបានធ្វើឡើង ដោយមានការព្រមព្រៀងពិតប្រាកដ និងដោយសេរី គ្មានការបង្ខិតបង្ខំពីសំណាក់ភាគីណាមួយឡើយ  ហើយមានប្រសិទ្ឋភាពអនុវត្តចាប់ពីថ្ងៃដែលបានផ្តិតមេដៃនេះតទៅ ។
                            </li>
                            <li>
                                កិច្ចសន្យានេះធ្វើឡើង  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">០១</span> ច្បាប់ដើម ត្រូវរក្សាទុកនៅ <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ភាគី “ក”</span>។ 
                            </li>
                        </ul>
                    </p>
                    

                </td>
            </tr>   
            <tr>
                <td style="padding:10px;">
                    <table style="text-align:center;border:1px solid" class="table table-bordered">
                        <tr>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកទិញ</span></div>
                            
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">សាក្សី</span></div>
                            
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកលក់</span></div>

                                <table class="table-bordered-food" style="width:100%">
                                    <tr>
                                        <td> ម្ចាស់កម្មសិទ្ធិ</td>
                                        <td>សហកម្មសិទ្ធិ</td>
                                    </tr>
                                </table>
                            
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                               
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                           
                        </tr>                        
                    </table>
                </td>
            </tr>
           
        </table>           
        </page>
    </body>
    <!-- <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script> -->
</html>
