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
            width: 27cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            margin: 0 auto;
        }
        thead{text-align: center;}
        .decription tr > th{ text-align: center;}
        .decription tr > th,
        .decription tr > td{padding: 5px; font-size: 16px;}
        tr > td{ vertical-align: top;}
        .footer-print td{padding: 5px;}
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
            font-size:16px !important; 
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:16px !important;
                margin-top:10px;
                padding:5px;        
                }
            /* ... the rest of the rules ... */
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }     
            .bold_text_c{
               
                padding-right: 10px;
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px;font-weight:bold;
                font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;
            }  
            .table-area{width: 100%;}
            .table-area tr th,
            .table-area tr td{
                border: 1px solid #000;
                padding: 3px 8px;
            } 
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            <table style="width:100%;">
                <tr>
                    <td>
                        <table>
                            <tr style="text-align:center;font-family: Khmer OS Muol Light,'Roboto'">
                                <td>ព្រះរាជាណាចក្រកម្ពុជា</td>
                            </tr>
                            <tr style="text-align:center;font-family: Khmer OS Muol Light,'Roboto'">
                                <td>ជាតិ សាសនា ព្រះមហាក្សត្រ</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>🙞🙞🙞&#128214;🙜🙜🙜</td>
                            </tr>
                            <tr style="text-align:center;font-family: Khmer OS Muol Light,'Roboto'">
                                <td>កិច្ចសន្យាដាក់បញ្ចាំ</td>
                            </tr>
                            <tr style="text-align:center;font-family: Khmer OS Muol Light,'Roboto'">
                                <td>រវាង</td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td>
                                    ១.ភាគីអោយខ្ចីប្រាក់ៈតំណាងដោយលោក/លោកស្រី......................តទៅនេះហៅម្ចាស់បំណុល ឬភាគី (ក)
                                </td>
                            </tr>
                            <tr style="text-align:center">
                                <td>និង</td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td>
                                    ២.ភាគីសុំខ្ចីប្រាក់៖
                                </td>
                            </tr>                           
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">២.១ ឈ្មោះ...<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>..ភេទ..<span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>.ថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ $loan->client->dob }} </span>..កាន់ប័ណ្ណសម្គាល់លេខ...<span class="bold_text">{{ $loan->client->external_id }}</span>..ប្រភេទប័ណ្ណសម្គាល់..<span class="bold_text">@if($loan->client->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif($loan->client->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->client->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>..ចុះថ្ងៃទី...................និងឈ្មោះ...<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>..ភេទ..<span class="bold_text"> @if(@$loan->next_of_kins[0]->gender=='female') ស្រី @endif @if(@$loan->next_of_kins[0]->gender=='male') ប្រុស @endif </span>..ថ្ងៃខែឆ្នាំកំណើត
                                ..<span class="bold_text"> {{ @$loan->next_of_kins[0]->dob }} </span>.កាន់ប័ណ្ណសម្គាល់លេខ...<span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span>..ប្រភេទប័ណ្ណសម្គាល់..<span class="bold_text">@if(@$loan->next_of_kins[0]->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>..ចុះថ្ងៃទី...............ត្រូវជា...<span class="bold_text">{{ @get_client_relationship(@$loan->next_of_kins[0]->client_relationship_id)->name }}</span>.មានអាសយដ្ឋានបច្ចុប្បន្ន៖ ផ្ទះលេខ.........ផ្លូវលេខ..........ក្រុមទី.......ភូមិ................ឃុំ-សង្កាត់..............ក្រុង-ស្រុក-ខណ្ឌ................ខេត្ដ-រាជធានី..................។និង
                                <br/>
                                ២.២ ឈ្មោះ..................ភេទ.........ថ្ងៃខែឆ្នាំកំណើត............កាន់ប័ណ្ណសម្គាល់លេខ..................ប្រភេទប័ណ្ណសម្គាល់.............ចុះថ្ងៃទី..................និងឈ្មោះ.............ភេទ................ថ្ងៃខែឆ្នាំកំណើត........................កាន់ប័ណ្ណសម្គាល់លេខ......................ប្រភេទប័ណ្ណសម្គាល់.........................ចុះថ្ងៃទី....................ត្រូវជា...................
                                មានអាសយដ្ឋានបច្ចុប្បន្ន៖ផ្ទះលេខ.........ផ្លូវលេខ.............ក្រុមទី.............ភូមិ..............ឃុំ-សង្កាត់.................ក្រុង-ស្រុក-ខណ្ឌ...........ខេត្ដ-រាជធានី.............ភាគីខ្ចីប្រាក់ តទៅនេះហៅកាត់ថា កូនបំណុល ឬភាគី (ខ)។
                                <br/>ភាគី (ក) និង ភាគី (ខ) បានព្រមព្រៀងចុះកិច្ចសន្យាដាក់ទ្រព្យបញ្ចាំ ដោយអនុវត្ដតាមប្រការដូចខាងក្រោម៖
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td><span style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ប្រការ ១ : អំពីលក្ខខណ្ឌរូម</span></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    ភាគី (ក) យល់ព្រមទទួលយកការដាក់ទ្រព្យបញ្ចាំ ហើយភាគី (ខ) យល់ព្រមដាក់បញ្ចាំដោយស្ម័គ្រចិត្ដនូវ ចលនទ្រព្យ/អចលនទ្រព្យ ដូចមានបញ្ចាក់នៅក្នុងព័ត៌មានខាងក្រោម ដើម្បីបញ្ចាំ៖
                                    <br/>២.៥ ក្នុងករណីដែលភាគី (ខ) ខកខានមិនបានបង់សងប្រាក់ទៅតាមពេលវេលាដែលបានកំណត់តាមតារាងកាលវិភាគបង់សងប្រាក់កម្ចីនោះភាគី (ខ) យល់ព្រមបង់ប្រាក់ពិន័យលើការបង់សងយឺតយ៉ាវចំនួន.......................
                                    <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif>ទ្រព្យផ្ទាល់ខ្លួន 
                                    <br/><input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif>ទ្រព្យដាក់បញ្ចាំជំនួស ឈ្មោះម្ចាស់ទ្រព្យ.................និងឈ្មោះ..........................
                                    <br/><span class="bold_text_c">ប្រភេទអចលនទ្រព្យ និង/ឬចលនទ្រព្យដែលមានឯកសារកម្ចសិទ្ធិ៖</span>
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">                                    
                                    <table class="table-area">
                                        <tr>
                                            <th colspan="2">ប្រភេទអចលនទ្រព្យ</th>
                                            <th>ទី០១</th>
                                            <th>ទី០២</th>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ប្រភេទទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ប័ណ្ណសម្គាល់ទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">លេខសម្គាល់ទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ទំហំទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ទីតាំងទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                         
                                        <tr>
                                            <td rowspan="5" style="vertical-align: middle;">ព្រំប្រទល់</td>                                            
                                        </tr> 
                                        <tr>
                                            <td>ខាងជើង</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ខាងត្បូង</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ខាងលិច</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ខាងកើត</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">សមត្ថកិច្ចចេញប័ណ្ណ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ចុះថ្ងៃទីខែឆ្នាំ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>  
                                        <tr>
                                            <td colspan="2">តម្លៃប៉ានស្មាននៃទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>    
                                        <tr>
                                            <th colspan="2">ប្រភេទចលនទ្រព្យ</th>
                                            <th>ទី១</th>
                                            <th>ទី២</th>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ម៉ាក់</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ស៊េរី</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ស្លាក់លេខ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">លេខតួ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">លេខម៉ាស៊ីន</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ពណ៍</td>
                                            <td></td>
                                            <td></td>
                                        </tr>     
                                        <tr>
                                            <td colspan="2">តម្លៃប៉ានស្មាននៃទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>                                            
                                    </table>                                    
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td><span style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ប្រការ ២ : ការធានាអះអាង</span></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    <table>
                                        <tr>
                                            <td>២.១</td>
                                            <td> ភាគី <span class="bold_text_c">(ខ)</span> អះអាងថាទ្រព្យសម្បត្ដិដែលបានដាក់បញ្ចាំដូចមានបញ្ចាក់ក្នុង ប្រការ ១ ខាងលើ ពិតជាកម្មសិទ្ធិផ្ទាល់ខ្លួន ឬដាក់បញ្ចាំជំនួស ដោយពុំជាប់ពាក់ព័ន្ធនិងបញ្ហាអ្វីមួយ ឬជនណាមួយ ដែលអាចធ្វើឲ្យបាត់បង់កាតព្វកិច្ចកម្មសិទ្ធិករឡើយ បើផ្ទុយពីនេះ ភាគី (ខ) ត្រូវទទួលខុសត្រូវ ចំពោះមុខច្បាប់។</td>
                                        </tr>
                                        <tr>
                                            <td>២.២</td>
                                            <td> ភាគី (ខ) ធានាអះអាងថា ក្នុងអំឡុងពេលដាក់បញ្ចាំខាងលើ ភាគី (ខ) មិនមានសិទ្ធិធ្វើការបែងចែក ធ្វើអំណោយ ផ្ទេរសិទ្ធិ ឬលក់ដូរ ដោយមិនមានការយល់ព្រមលាយលក្ឋណ៏អក្សរពី ភាគី (ក) ឬធ្វើឲ្យបាត់បង់តម្លៃដើមរបស់ទ្រព្យសម្បត្ដិដែលបានដាក់បញ្ចាំឡើយ។ ភាគី (ខ) ត្រូវមានកាតព្វកិច្ចថែរក្សាអចលនទ្រព្យ/ចលនទ្រព្យដាក់បញ្ចាំខាងលើឲ្យបានគង់វង្សល្អ រហូតដល់ទូទាត់បំណុលរួចរាល់។ ក្នុងករណីអចលនទ្រព្យ/ចលនទ្រព្យដាក់បញ្ចាំត្រូវបានបាត់បង់ ឬតម្លៃដើមត្រូវបានថយចុះ ទោះបីក្នុងករណីណាក៍ដោយ ភាគី(ខ) យល់ព្រម ដោយស្ម័គ្រចិត្ដថាខ្លូននិងរកទ្រព្យផ្សេងដែលមានតម្លៃស្មើគ្នា ឬលើសមកដាក់បញ្ចាំជំនួស ហើយត្រូវមានការព្រមព្រៀងពីភាគី (ក)។ ករណីបណ្ណកម្មសិទ្ធិនៃ ទ្រព្យដាក់បញ្ចាំត្រូវបានចេញថ្មី ឬផ្លាស់ប្ដូរថ្មី
                                                ហើយត្រូវមានការព្រមព្រៀងពីភាគី (ក) ។ ករណីបណ្ណកម្មសិទ្ធិនៃ ទ្រព្យដាក់បញ្ចាំត្រូវបានចេញថ្មី ឬផ្លាស់ប្ដូរថ្មី ហើយប័ណ្ណចាស់អស់សុពលភាព នោះភាគី (ខ) ត្រូវមានកាតព្វកិច្ចយកប័ណ្ណថ្មីនោះ មកចុះបញ្ជីដាក់បញ្ចាំអោយក្រុមហ៊ុន។
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>២.៣</td>
                                            <td> ក្នុងករណីភាគី(ខ) គ្មានលទ្ធភាពសងបំណុលតាមកិច្ចសន្យាខ្ចីបរិភោគណាមួយ ភាគី(ខ) សុខចិត្ដយល់ព្រមឲ្យភាគី (ក) រឹបអូសទ្រព្យសម្បត្ដិដាក់បញ្ចាំ មកលក់ឡៃឡុង ដើម្បីទូទាត់សងបំណុលទាំងអស់ រូមទាំងប្រាក់ដើម ការប្រាក់ និងប្រាក់ពិន័យឲ្យបានគ្រប់ចំនួន ក្នុងករណីទឹកប្រាក់ទូទាត់សងមិនគ្រប់ចំនួនភាគី (ខ) ត្រូវបន្ដនូវកាតព្វកិច្ចសងបំណុលដែលនៅសល់បន្ថែមទៀតរហូតទាល់តែគ្រប់ចំនួន។
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>២.៤ </td>
                                            <td>  ក្នុងករណីទ្រព្យដាក់បញ្ចាំត្រូវបានលក់ ឬដាក់បញ្ចាំបំណុលផ្សេងទៀត ដោយប្រការណាមួយ ភាគី(ខ) យល់ព្រមទូទាត់គ្រប់បំណុលទាំងអស់ដែលបានដាក់បញ្ចាំដោយទ្រព្យនោះឲ្យភាគី(ក) រូមទាំងប្រាក់ដើម ការប្រាក់ និងប្រាក់ពិន័យទាំងអស់ឲ្យបានគ្រប់ចំនួនដោយឥតលក្ខខណ្ឌ។
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>២.៥ </td>
                                            <td> ម្ចាស់អចលនទ្រព្យ /ចលនទ្រព្យ ឈ្មោះខាងលើធានាយល់ព្រមគ្រប់ប្រការនៅក្នុងកិច្ចសន្យាដាក់បញ្ចាំ រវាងភាគី(ក) និងភាគី(ខ)។
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td><span style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ប្រការ ៣ : អំពីលក្ខខណ្ឌចុងក្រោយ</span></td>                                        
                            </tr>
                           
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                <table>
                                    <tr>
                                        <td>៣.១</td>
                                        <td> កិច្ចសន្យាដាក់បញ្ចាំនេះមានសុពលភាពអនុវត្ដបន្ដរហូតពេលភាគី(ខ) ចុះកិច្ចសន្យាខ្ចីបរិភោគ ឬកិច្ចសន្យាណាមួយ ដើម្បីប្រើប្រាស់ឥណទានជាមួយភាគី(ក)។</td>
                                    </tr>
                                    <tr>
                                        <td>៣.២ </td>
                                        <td>ភាគី(ក) និង ភាគី(ខ) សន្យាគោពយ៉ាងម៉ីងម៉ាត់ចំពោះប្រការនានានៃកិច្ចសន្យាខាងលើ ។ ក្នុងករណីអនុវត្ដផ្ទុយពីលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើសត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន។ រាល់សោហ៊ុយចំណាយទាក់ទងទៅនឹងដំណោះស្រាយវិវាទ គឺជាបន្ទុករបស់ភាគីរំលោគលើកិច្ចសន្យា។
                                        <br/>កិច្ចសន្យានេះត្រូវបានធ្វើឡើងដោយមានការព្រមព្រៀងយ៉ាងពិតប្រាកដ និងដោយសេរីគ្មានការបង្ខិតបង្ខំពីភាគីណាមួយឡើយ ហើយមានប្រសិទ្ថិភាពចាប់ពីថ្ងៃចុះហត្ថលេខា និងផ្ដិចមេដៃស្ដាំនេះតទៅ។
                                        <br/>កិច្ចសន្យានេះធ្វើជា ០៣ ច្បាប់ដើម ជាភាសាខ្មែរ ដើម្បីតម្កល់ទុកនៅ៖
                                        <ul>
                                            <li>ភាគី (ក) (ម្ចាស់បំណុល)........................................................................................................................................................................០១ច្បាប់ដើម</li>
                                            <li>ភាគី (ខ) (កូនបំណុល)..........................................................................................................................................................................០១ច្បាប់ដើម</li>
                                            <li>អាជ្ងាធរ................................................................................................................................................................................................០១ច្បាប់ដើម</li>
                                        </ul>
                                        <table style="width:100%;">
                                            <tr>
                                                <td style="text-align:center">
                                                    ភាគី(ខ)(កូនបំណុល)
                                                    <br/>ស្នាមមេដៃស្ដាំ
                                                    <br/>
                                                    <br/>
                                                    <br/>
                                                    <br/>ឈ្មោះ.................................
                                                    <br/>លេខ៖............................
                                                </td>
                                                <td style="width:60%"></td>
                                                <td style="text-align:center">
                                                    តំណាងភាគី (ក) (ម្ចាស់បំណុល)
                                                    <br/>(ហត្ថលេខា និងត្រា)
                                                    <br/>
                                                    <br/>
                                                    <br/>
                                                    <br/>
                                                    .....................................
                                                </td>
                                            </tr>
                                        </table>
                                        </td>
                                    </tr>
                                </table>                                
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                            </tr>
                            <tr>
                                <td>
                                <br/> 
                                <table  style="width:100%;margin-top:-15px"> 
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="text-align:center;height:200px">
                                            <span>ថ្ងៃទី...............ខែ................ឆ្នាំ..................</span>                                            
                                            <br/>
                                            <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> មេឃុំ 
                                            <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ចៅសង្កាត់........................
                                            <br/>(ហត្ថលេខា និងឈ្មោះ) 
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ................</span> <span>ឈ្មោះ..............</span>
                                        </td>
                                        <td style="width:50%;text-align:center">
                                        </td>
                                        <td style="text-align:center">
                                            <span>...........................................</span>
                                            <br/>............................................
                                            <br/>............................................
                                            <br/><span>ថ្ងៃទី...............ខែ................ឆ្នាំ............</span>     
                                            <br/>មេភូមិ..........................................
                                            <br/>(ហត្ថលេខា និងឈ្មោះ) 
                                            <br/>
                                            <br/>
                                            <br/>
                                           
                                            <br/><span>..........................................................</span>
                                        </td>
                                    </tr>
                                </td>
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
