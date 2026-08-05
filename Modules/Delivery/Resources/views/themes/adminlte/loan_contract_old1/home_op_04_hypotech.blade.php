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
                    <table style="width: 100%">
                        <tr>
                            <td width="30%"></td>
                            <td width="40%">
                            <h1 style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif ;font-size:22px!important;">
                                ព្រះរាជាណាចក្រកម្ពុជា         
                            </h1>
                            <h1 style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif ;font-size:22px!important;">
                                ជាតិ សាសនា ព្រះមហាក្សត្រ        
                            </h1>
                                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important; margin-top: 10px">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px;">
                                    កិច្ចសន្យាបញ្ចាំ       
                                    </span>             
                                </p>
                            </td>
                            <td width="30%">
                                
                            </td>
                        </tr>
                    </table>
                    

                <p style="text-align: center">ធ្វើនៅថ្ងៃទី <span class="bold_text"> {{ $dateTime->day() }} </span> ខែ <span class="bold_text"> {{ $dateTime->fullMonth() }} </span> ឆ្នាំ <span class="bold_text">{{ $dateTime->year() }}</span> </p>
                 
                   

                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; margin-top:30px">
                    រវាង             
                </p>


                    <table>
                       

                        <tr>
                           
                            <td colspan="2">
                                <p style="text-align: justify;text-justify: inter-word;font-family: 'Battambang', 'Roboto', sans-serif !important; ">
                                    
                                ១-	ភាគីទទួលយកការបញ្ចាំ:<span class="bold_text_c">អង្គការ អង្គររុងរឿង</span> អាសយដ្ឋាន ផ្ទះលេខ ផ្លូវជាតិលេខ ៦A សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ តំណាងពេញច្បាប់ដោយ <span class="bold_text_c">លោក នី តាំងហ៊ី</span> នាទីជា <span class="bold_text_c">អគ្គនាយក</span> តទៅនេះហៅកាត់ថា ភាគី <span class="bold_text_c">«ក»</span>
                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2">
                                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important; margin-top:30px">
                                    និង             
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                               <p>
                               ២-ភាគីដាក់បញ្ចាំឈ្មោះ........................................................ភេទ...................សញ្ជាតិ.................ថ្ងៃខែឆ្នាំកំណើត............................. សៀវភៅគ្រួសារ សៀវភៅស្នាក់នៅ អត្តសញ្ញាណប័ណ្ណ លិខិតបញ្ជាក់ ផ្សេងៗ:.....................លេខ...................................... ចុះថ្ងៃទី..............................និងឈ្មោះ.................................ភេទ...............សញ្ជាតិ............ថ្ងៃខែឆ្នាំកំណើត.................................. សៀវភៅគ្រួសារ សៀវភៅស្នាក់នៅ អត្តសញ្ញាណប័ណ្ណ លិខិតបញ្ជាក់ ផ្សេងៗ:.....................លេខ....................... ចុះថ្ងៃទី..............................ត្រូវជា...................។អាសយដ្ឋានបច្ចុប្បន្ន:ផ្ទះលេខ............ក្រុមទី...........ផ្លូវលេខ...........ភូមិ.................. ឃុំ-សង្កាត់...................... ក្រុង-ស្រុក-ខណ្ឌ........................... រាជធានី-ខេត្ដ................................ ។
                               <br>
                               ភាគីដាក់បញ្ចាំ តទៅនេះហៅកាត់ថាភាគី«ខ» ដែលដាក់បញ្ចាំក្នុងនាមជា រូបវន្ដបុគ្គល ។
                               <br>
	                            ភាគី«ក» និងភាគី«ខ» បានព្រមព្រៀងចុះកិច្ចសន្យាបញ្ចាំ ដោយអនុវត្ដតាមរាល់ប្រការដូចខាងក្រោម ៖

                               </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <table style="width: 100%;">
                                    <tr>
                                        <td width="30%"><p class="bold_text_c">ប្រការ ១ :</p></td>
                                        <td width="40%"><p class="bold_text_c" style="text-align: center;">អំពីលក្ខខណ្ឌរួម</p></td>
                                        <td width="30%"></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <p style="margin-left: 10px;">
                                &nbsp; &nbsp; យោងលើមូលដ្ឋាននៃសំណុំឯកសារស្នើសុំឥណទានភាគី«ក» យល់ព្រមទទួលយកការបញ្ចាំ ហើយភាគី«ខ» ក៏ព្រមការដាក់បញ្ចាំ ដោយស្ម័គ្រចិត្ដ ដូចមានបញ្ជាក់នៅក្នុងចំណុចខាងក្រោម ដើម្បីបង្កើតហ៊ីប៉ូតែក ដូចមានចែងក្នុងកិច្ចសន្យាខ្ចីប្រាក់ពាក់ព័ន្ធ ៖
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="2">
                                <p>
                                    ១- អចលនទ្រព្យដែលមានឯកសារកម្មសិទ្ធិ :
                                </p>
                            </td>
                        </tr>
                        

                        <tr>
                            <td colspan="2">
                                <table class="table-area">
                                    <tr>
                                        <th></th>
                                        <th>ប្រភេទទី១</th>
                                        <th>ប្រភេទទី២</th>
                                    </tr>
                                    <tr>
                                        <td>ប្រភេទទ្រព្យដាក់បញ្ចាំ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ប្រភេទឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>លេខឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ចេញដោយ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ទីតាំងទ្រព្យ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ទទឹង</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>បណ្តោយ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ទំហំ</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ព្រំប្រទល់ខាងជើងទល់នឹង</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ព្រំប្រទល់ខាងត្បូងទល់នឹង</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ព្រំប្រទល់ខាងកើតទល់នឹង</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ព្រំប្រទល់ខាងលិចទល់នឹង</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                   
                                </table>
                            </td>
                        </tr>
                        

                        <tr>
                            <td colspan="2">
                                <p>
                                ដើម្បីធានាបំណុលៈផ្ទាល់ខ្លួនបញ្ចាំជំនួសឲ្យឈ្មោះ............................ភេទ.........ថ្ងៃខែឆ្នាំកំណើត........................និងឈ្មោះ............................ភេទ...........ថ្ងៃខែឆ្នាំកំណើត..........................ត្រូវជា........................មានទីលំនៅផ្ទះលេខ.........ក្រុមទី......ភូមិ....................................ឃុំ/សង្កាត់...............................ស្រុក/ខណ្ឌ................................ខេត្ត/ក្រុង..................................។
២- ទ្រព្យសម្បត្តិផ្សេងទៀតដែលដាក់ធានាប្រាក់កម្ចី....................................
.................................................................................................................................................
..............................................................

                                </p>
                            </td>
                        </tr>
                        


                        <tr>
                            <td colspan="2">
                                <table style="width: 100%;">
                                    <tr>
                                        <td width="30%"><p class="bold_text_c">ប្រការ ២ :</p></td>
                                        <td width="40%"><p class="bold_text_c" style="text-align: center;">អំពីលក្ខខណ្ឌពិសេស</p></td>
                                        <td width="30%"></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2">
                                <table>
                                    <tr>
                                        <td>២.១-	</td>
                                        <td>
                                            <p>
                                                ភាគី«ខ» អះអាងថាទ្រព្យសម្បត្ដិដែលបញ្ចាំ ពិតជាកម្មសិទ្ធិស្របច្បាប់របស់ខ្លួន ដោយពុំមានពាក់ព័ន្ធនឹងបញ្ហាអ្វី ឬជនណាមួយដែលធ្វើឱ្យបាត់បង់កាតព្វកិច្ចជាកម្មសិទ្ធិករឡើយ បើផ្ទុយពីនេះខ្លួនហ៊ានទទួលខុសត្រូវចំពោះមុខច្បាប់ ។
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>២.២-	</td>
                                        <td>
                                            <p>
                                            ភាគី«ខ» សន្យាដោយស្ម័គ្រចិត្ដថា ធានាមិនចាត់វិធានការណាមួយ ដើម្បីអនុវត្ដសិទ្ធិលើទ្រព្យបញ្ចាំដោយធ្វើការដោះដូរ លក់ ផ្ទេរ ហើយសន្យាថែរក្សា ជួសជុល គ្រប់គ្រង ឱ្យបានគង់វង្សល្អរហូតដល់បំណុលត្រូវបានសងចប់ទើបភាគី«ខ» មានសិទ្ធិពេញលេញលើកម្មសិទ្ធិឡើងវិញ ។
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២.៣-	</td>
                                        <td>
                                            <p>
                                            ក្នុងករណីដែលទ្រព្យបញ្ចាំដូចមានបញ្ជាក់ក្នុងប្រការ១ ខាងលើ ត្រូវបានអាជ្ញាធរចុះវាស់វែងឡើងវិញ តាមរយៈការចុះបញ្ជីមានលក្ខណៈដាច់ដោយដុំ ឬការចុះបញ្ជីមានលក្ខណៈជាប្រព័ន្ធ ភាគី«ខ» យល់ព្រមដោយស្ម័គ្រចិត្ត និងត្រូវជូនដំណឹងទៅភាគី«ក» ដើម្បីធ្វើការដោះដូរប្លង់ដែលកំពុងដាក់ធានាឥណទានមកជាបង្កាន់ដៃ L-Mapដើម្បីធ្វើជាឯកសារយោងក្នុងការដាក់ធានាឥណទានបន្ត។ ក្នុងករណីដែលតំបន់ត្រូវបានអាជ្ញាធរប្រកាសចែកប័ណ្ណកម្មសិទ្ធិ ភាគី«ខ» យល់ព្រមដោយស្ម័គ្រចិត្ត និងត្រូវជូនដំណឹងទៅភាគី«ក» សុំការសហការគ្នាក្នុងការប្តូរពីបង្កាន់ដៃ L-Map មកជាប័ណ្ណកម្មសិទ្ធិ(ប្លង់រឹង) ដើម្បីដាក់ធានាឥណទានបន្តទៀតរហូតដល់ឥណទានត្រូវបានសងចប់ជាស្ថាពរ ។
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២.៤-	</td>
                                        <td>
                                            <p>
                                            ក្នុងករណីភាគី«កូនបំណុល» គ្មានលទ្ធភាពសងបំណុលតាមកិច្ចសន្យាខ្ចីប្រាក់ដោយប្រការណាមួយ ភាគី«ខ» សុខចិត្ដយល់ព្រមឱ្យភាគី«ក» ប្ដឹងទៅអាជ្ញាធរមានសមត្ថកិច្ច ឬតុលាការរឹបអូសទ្រព្យសម្បត្ដិដែលបញ្ចាំលក់ឡាយឡុងដើម្បីទូទាត់សងគ្រប់បំណុលទាំងអស់ ដែលភាគី«កូនបំណុល» បានខ្ចីពីភាគី«ក» រួមទាំងប្រាក់ដើម ការប្រាក់ និងប្រាក់ពិន័យ ឱ្យបានគ្រប់ចំនួន ។ គ្មានភាគីដទៃណាមួយ រួមទាំងកូនបំណុលផងមានសិទ្ធិរារាំង ភាគី«ក» មិនឲ្យលក់ឡាយឡុង ទ្រព្យ ដាក់បញ្ចាំដូចបានរៀបរាប់ខាងលើឡើយ។ករណីទឹកប្រាក់ទូទាត់សងមិនទាន់គ្រប់ចំនួន ភាគី«ខ» ត្រូវបន្តកាតព្វកិច្ចសងបំណុលដែលនៅសល់បន្ថែមទៀត រហូតទាល់តែសងគ្រប់ចំនួន ។
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២.៥-	</td>
                                        <td>
                                            <p>
                                            ក្នុងករណីទ្រព្យដែលបានដាក់បញ្ចាំត្រូវបានលក់ ឬបង្កើតហ៊ីប៉ូតែកបំណុលផ្សេងដោយប្រការណាមួយ ភាគី«ខ»យល់ព្រមទូទាត់គ្រប់បំណុលទាំងអស់ឱ្យភាគី«ក» រួមទាំងប្រាក់ដើម ការប្រាក់ និងប្រាក់ពិន័យ ទាំងអស់ឱ្យបានគ្រប់ចំនួនដោយឥតលក្ខខណ្ឌ ។                                            
                                             </p>
                                        </td>
                                    </tr>
                                    
                                </table>
                            </td>
                        </tr>
                     
                        <tr>
                            <td colspan="2">
                                <table style="width: 100%;">
                                    <tr>
                                        <td width="30%"><p class="bold_text_c">ប្រការ ៣ :</p></td>
                                        <td width="40%"><p class="bold_text_c" style="text-align: center;">អំពីលក្ខខណ្ឌអវសាន</p></td>
                                        <td width="30%"></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2">
                                <table>
                                    <tr>
                                        <td> &nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;	</td>
                                        <td>
                                            <p>
                                            ភាគី«ក» និងភាគី«ខ» សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យានានាខាងលើ ។ ក្នុងករណីមានការអនុវត្ដផ្ទុយ ឬ ដោយរំលោភលើលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើសត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។ រាល់សោហ៊ុយចំណាយក្នុងការដោះស្រាយលើវិវាទជាបន្ទុករបស់ភាគីរំលោភបំពានលើកិច្ចសន្យា ។ កិច្ចសន្យានេះ មានប្រសិទ្ធភាពចាប់ពីថ្ងៃចុះហត្ថលេខា និងផ្ដិតមេដៃតទៅ  ។                                             
                                            </p>
                                            <p>
                                            កិច្ចសន្យានេះត្រូវបានធ្វើឡើងចំនួន ០២ច្បាប់ ជាភាសាខ្មែរ ( ១ច្បាប់ដើម និង ១ច្បាប់ថតចម្លង) ដើម្បីតម្កល់ទុកនៅ ៖
                                            <div>-	ភាគី«ក»........................................................	០១ច្បាប់ដើម </div>
                                            <div> -	ភាគី«ខ»........................................................	០១ច្បាប់ថតចម្លង </div>

                                            </p>
                                        </td>
                                    </tr>
                                  
                                    
                                </table>
                            </td>
                        </tr>

          
           
            <tr>
                <td>

                    <table style="width: 100%; margin-top: 20px; text-align:center">
                        
                        <tr>
                            <td colspan="2" width="40%">
                                <p class="bold_text">
                                ស្នាមមេដៃស្ដាំ ភាគី«ខ»
                                </p>
                            </td>
                            <td width="30%">
                                <p class="bold_text">
                                សាក្សី
                                </p>
                            </td>
                            <td  width="30%">
                                <p  style="font-size:16px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                តំណាងភាគី«ក» <br>
                                ហត្ថលេខា និងត្រា
                                </p>    
                            </td>
                        </tr>
                       <tr>
                        <td colspan="3"><br><br><br>ឈ្មោះ..................................................................................................</td>
                        <td><br></td>
                       </tr>
                       
                    </table>

                </td>
            </tr>

            <tr>
                <td>
                    <table>
                        <tr>
                            <td style="width:50%">
                            <table width="100%" style="text-align:center;float: right; margin-top: 20px">
                                    <tr>
                                        <td>
                                        <br>
                                        <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">លេខៈ........................................</p>
                                        <p style="margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <b>បានឃើញ និងបញ្ជាក់ថា :</b> ហត្ថលេខា ឬស្នាមមេដៃនៅខាងលើនេះ
                                        <br>ពិតជាហត្ថលេខា ឬស្នាមមេដៃរបស់លោក ..................................
                                        <br>ជាមេភូមិ........................................................... ប្រាកដមែន ។
                                        </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="margin:0px; font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            ថ្ងៃ...........................ខែ........... ឆ្នាំ............ ព.ស..............

                                            </p>
                                        
                                        </td>
                                       
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="margin:0px; font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            ថ្ងៃទី...................ខែ...................ឆ្នាំ...................
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                            <span>ចៅសង្កាត់/មេឃុំ </span>.........................................
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    
                                </table>
                            

                            </td>
                            <td style="width:50%">
                                 
                                <table width="80%" style="text-align:center; float: right; margin-top: 20px">
                                    <tr>
                                        <td>
                                        <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                         <span class="bold_text">បានឃើញ និង បញ្ជាក់ថា៖</span> ឈ្មោះ..............................
                                        </p>
                                        <p style=" text-align: justify;margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            
                                        និងឈ្មោះ.................................... ពិតជានបានព្រមព្រៀង ធានាបំណុលរបស់ឈ្មោះ............................................ និងឈ្មោះ..........................................................................ចំពោះ អង្គការ អង្គររុងរឿង ឯ.ក ប្រាកដមែន ។
                                        </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="margin:0px; font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            ថ្ងៃ...........................ខែ........... ឆ្នាំ............ ព.ស..............
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    <tr align="center">
                                        
                                        <td>
                                            <p style="margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                ថ្ងៃទី...................ខែ...................ឆ្នាំ................... 
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    <tr align="center">
                                        <td>
                                            <p style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                            មេភូមិ............................................
                                            </p>
                                        
                                        </td>
                                    </tr>
                                   
                                </table>
                                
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
