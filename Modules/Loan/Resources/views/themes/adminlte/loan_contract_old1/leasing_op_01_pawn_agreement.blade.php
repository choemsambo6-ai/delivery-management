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
        thead{text-align: center;}
        .decription tr > th{ text-align: center;}
        .decription tr > th,
        .decription tr > td{padding: 5px; font-size: 15px; vertical-align: middle;}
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
            .bold_text_c{
                float: left;
                padding-right: 10px;
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:15px;font-weight:bold;
                font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;
            }   
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
           
     
            <table style="width:100%;">
            <tr>
                <td>
                    

                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">
                        កិច្ចសន្យាភតិសន្យាហិរញ្ញវត្ថុ       
                        </span>             
                    </p>
                    <p style="float:right;padding-right:10px;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-40px;">
                    ជំហានទី....................................<br>
                    លេខកិច្ចសន្យា: {{ $contract->contract_no }}<br>
                    លេខកូដអតិថិជន.............................<br>

                </p>
                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top:60px">
                    រវាង             
                </p>

                

                  

                    <table>
                        <tr>
                                <td width="90px">
                                    <p style="text-align: justify;text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c"> ១- </span>
                                    </p>
                                </td>
                                <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text"> 
                                    ក្រុមហ៊ុន អិលស៊ីឌីស៊ីឃែស ឯក </span>អាសយដ្ឋានផ្លូវជាតិលេខ ៦A ភូមិក្រចាប់ សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ ដែលតំណាងដោយលោក........................................មានតួរនាទី................................. ជា <span class="bold_text"> ភាគីទទួលបញ្ចាំ</span> តទៅហៅកាត់ថា <span class="bold_text"> ភាគី “ក” </span>។
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                                និង             
                                </p>

                            </td>
                        </tr>
                            
                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> ២- </span>
                                </p>
                            </td>
                            <td>
                            <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    
                                        ភាគីដែលមានព័ត៌មានលម្អិតនៅក្នុងផ្នែក ព័ត៌មានអតិថិជន នៃពាក្យស្នើសុំខ្ចីប្រាក់ ដែលមានឈ្មោះ.................................................................
                                        ជាអក្សរឡាតាំង.........................................................
                            និង ឈ្មោះ............................................................ជាអក្សរឡាតាំង...............................................................ជា ភតិកៈ តទៅនេះហៅថា <span class="bold_text"> «ភាគី ខ» </span>។
                        
                                        </p>
                        
                                        <p style="text-align: justify;text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    
                                            <span class="bold_text">  «ភាគី ក» </span>និង<span class="bold_text">  «ភាគី ខ»</span> បានព្រមព្រៀងគ្នាចុះកិច្ចសន្យាជួលទ្រព្យដោយអនុវត្តតាមរាល់ប្រការ និងខ្លឹមសារដូចតទៅ ៖
                        
                                        </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ១ </span>
                                </p>
                            </td>
                            <td>
                                <p style=" text-align: justify;text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <span class="bold_text">
                                    «ភាគី ក»</span> យល់ព្រមជួល ហើយ <span>«ភាគី ខ»</span> ទទួលយកការជួលចលនវត្ថុជួល និងយល់ព្រមបង់រាល់សោហ៊ុយផ្សេងៗដើម្បីទទួលបានចលនវត្ថុ ដែលមានបញ្ជាក់នៅក្នុងព័ត៌មានលម្អិតដូចខាងក្រោម ៖

                                </p>
                                <table class="decription" border="1" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th colspan="2">ព័ត៌មានចលនវត្ថុជួល</th>
                                            <th colspan="2">តម្លៃចលនវត្ថុ</th>
                                            <th>ថ្លៃឈ្នួល</th>
                                            <th>សោហ៊ុយសរុប</th>
                                            <th>រយៈពេលជួល</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 13px">
                                        <tr>
                                            <td>ចលនវត្ថុជួល</td>
                                            <td>តូ Honda Dream 2019 (ពណ៌ក្រហម)</td>
                                            <td>តម្លៃចលនវត្ថុ</td>
                                            <td>US$ 1,500.00</td>
                                            <td rowspan="4">យោងតាមតារាងបង់ប្រាក់</td>
                                            <td rowspan="4">យោងតាមតារាងបង់ប្រាក់</td>
                                            <td rowspan="4">........................................<br/>
                                                    គិតចាប់ពីថ្ងៃទទួលសម្ភារ
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>សម្គាល់ - ១</td>
                                            <td>លេខតួ 120239020</td>
                                            <td>ប្រាក់បង់មុន</td>
                                            <td>US$ 500.00</td>
                                        </tr>
                                       
                                        <tr>
                                            <td>សម្គាល់ - ២</td>
                                            <td>លេខម៉ាស៊ីន 20349204</td>
                                            <td>តម្លៃចលនវត្ថុជួល</td>
                                            <td>US$ 1,000.00</td>
                                        </tr>
                                        <tr>
                                            <td>សម្គាល់ - ៣</td>
                                            <td>ស្លាកលេខ 2A-0102</td>
                                            <td>ទឹកប្រាក់ជាអក្សរ</td>
                                            <td>មួយពាន់ ដុល្លារអាមេរិកគត់</td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="margin-top: 20px;text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ២ </span>
                                </p>
                            </td>
                            <td>
                                <p style="margin-top: 20px; text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                
                                    <span>	
                                    ការបើកចលនវត្ថុជួល <input type="checkbox"/>
                                     ម្នាក់ក្នុងចំណោម «ភាគី ខ», <input type="checkbox"/> 
                                     ទាំងអស់គ្នានៃ «ភាគី ខ», <input type="checkbox"/> 
                                     មានតែឈ្មោះ......................................នៃ <span class="bold_text"> «ភាគី ខ» </span>។
                                    </span>
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <td width="90px">
                                <p style="text-justify: inter-word;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៣ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span> 
                                    ករណីដែលភាគី <span class="bold_text">«កូនបំណុល»</span> ខកខានសងប្រាក់ទាន់ពេលវេលាតាមតារាងកាលវិភាគសងប្រាក់ ភាគី<span class="bold_text">«កូនបំណុល»</span> សុខចិត្ដបង់ប្រាក់ពិន័យ រាប់ចាប់ពីថ្ងៃទី ០១ (មួយ) នៃការខកខានសងឡើងទៅ ដោយអត្រាពិន័យត្រូវបានគិតស្មើនឹង ២,០០០ រៀល សម្រាប់ប្រាក់កម្ចីត្រឹម ១,០០០ ដុល្លារ ឬ ៥,០០០ រៀលក្នុងមួយកាលវិភាគសងប្រាក់ សម្រាប់ប្រាក់កម្ចីចាប់ពី ១,០០០ ដុល្លារឡើងទៅ ។ 
                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៤ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    
                                    <span>
                                    ករណីដែល <span class="bold_text">ភាគី “ខ”</span> បង្វែរសាច់ប្រាក់កម្ចីទៅឱ្យ <span class="bold_text">ភាគី “ក”</span> វិញទាំងអស់ (សងផ្តាច់ឬលោះយកទ្រព្យ មុនកាលកំណត់) ក្រុមហ៊ុនតម្រូវឱ្យបង់ការប្រាក់និងសេវា ០១(មួយ)ខែពេញ ។ ទោះជាអតិថិជន
	   បានប្រើប្រាស់ រយៈពេលប៉ុន្មានថ្ងៃក៏ដោយ (កិច្ចសន្យានូវមានសុពលភាព)។    

                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                            <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <span class="bold_text_c">ប្រការ ៥ </span>
                            </p>
                            </td>
                            <td>
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                 
                                    <span>
                                    ករណីដែល <span class="bold_text">«ភាគី ខ»</span> ខកខានសងថ្លៃឈ្នួល អ្នកធានា ឬអ្នកស្នងមរតក ដែលហៅកាត់ថាភាគី <span class="bold_text">«តតិយជន»</span> ត្រូវសងថ្លៃឈ្នួលជំនួស <span class="bold_text">«ភាគី ខ»</span> រហូតដល់ថ្លៃឈ្នួលត្រូវបានសងចប់ ។ ករណីនេះភាគី        <span class="bold_text">«តតិយជន»</span> ក្លាយទៅជាម្ចាស់បំណុលរបស់ <span class="bold_text">«ភាគី ខ»</span> ហើយ <span class="bold_text">«ភាគី ខ»</span> យល់ព្រមបង្វែរចលនវត្ថុជួលពី <span class="bold_text">«ភាគី ក»</span> ទៅជាចលនវត្ថុជួលចំពោះភាគី <span class="bold_text">«តតិយជន»</span> វិញ និងយល់ព្រមឱ្យ <span class="bold_text">«ភាគី ក»</span> ប្រគល់ឯកសារកម្មសិទ្ធិនៃចលនវត្ថុជួលនោះ ទៅឱ្យភាគី <span class="bold_text">«តតិយជន»</span> ដើម្បីយកទៅរក្សាទុកគ្រប់គ្រង និងចាត់ចែងតាមវិធីណាមួយដែលស្របតាមផ្លូវច្បាប់ ។  <span class="bold_text">«ភាគី ក»</span> មិនទទួលខុសត្រូវរាល់ការខូចខាត បាត់បង់ ឬអន្ដរាយ ឬការបាត់បង់ផលប្រយោជន៍លើទ្រព្យសម្បត្ដិខាងលើនោះឡើយ ហើយ <span class="bold_text">«ភាគី ខ»</span> យល់ព្រមមិនទាមទារ ឬតវ៉ាអ្វីជាមួយ <span class="bold_text">«ភាគី ក»</span> ឡើយ ។
                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៦ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    <span class="bold_text">«ភាគី ក»</span> អាចបញ្ឈប់កិច្ចសន្យាភតិសន្យាហិរញ្ញវត្ថុនេះ និងរឹបអូសមក វិញនូវចលនវត្ថុជួលដោយគ្មានលក្ខខណ្ឌបាន ប្រសិនបើចំណុចណាមួយដូចខាងក្រោម (ដែលហៅថា <span class="bold_text">«ព្រឹត្តិការបំពានកិច្ចសន្យា»</span>) បានកើតមានឡើង៖ (ក) <span class="bold_text">«ភាគី ខ»</span> ខកខានមិនបានសងប្រាក់សំណងរយៈពេល ០២ (ពីរ) ខែ ឬ បង់ប្រាក់យឺតយ៉ាវរយៈពេល ០១ សប្តាហ៍ចំនួន ០៣ (បី) ដងជាប់ៗគ្នា, (ខ) <span class="bold_text">«ភាគី ខ»</span> បំពានលើកាតព្វកិច្ចណាមួយនៃកិច្ចសន្យាភតិសន្យាហិរញ្ញវត្ថុ, (គ) <span class="bold_text">«ភាគី ខ»</span> ធ្វើ ឬខកខានមិនបានធ្វើអំពើណាមួយ ដែលបង្កឱ្យមានការខូចខាតដល់ <span class="bold_text">«ភាគី ក»</span> និងកេរ្តិ៍ឈ្មោះរបស់ <span class="bold_text">«ភាគី ក»</span> ឬធ្វើឱ្យប៉ះពាល់ដល់សិទ្ធិកម្មសិទ្ធិរបស់ <span class="bold_text">«ភាគី ក»</span> លើទ្រព្យជួល ឬ (ឃ) <span class="bold_text">«ភាគី ខ»</span> បានប្រគល់ត្រឡប់វិញនូវចលនវត្ថុជួលជូន <span class="bold_text">«ភាគី ក»</span> វិញ ។ ក្នុងករណីដូចរៀបរាប់នេះ <span class="bold_text">«ភាគី ខ»</span> ត្រូវមានកាតព្វកិច្ចបង្វិលចនលវត្ថុជួល មក <span class="bold_text">«ភាគី ក»</span> វិញដោយគ្មានលក្ខខណ្ឌ ។ ម្យ៉ាងវិញទៀត ករណីតម្លៃចលនវត្ថុជួលដែលនៅសល់នៅលើទីផ្សារ មិនអាចទូទាត់ថ្លៃឈ្នួលនៅសល់ក្នុងកិច្ចសន្យាបាន <span class="bold_text">«ភាគី ខ»</span> ត្រូវបន្តបង់ប្រាក់សំណងរហូតចប់សព្វគ្រប់ ។
                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៧ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    ករណីដែល <span class="bold_text">ភាគី “ខ”</span> បំពានកិច្ចសន្យាដូចបានរៀបរាប់ក្នុង <span class="bold_text">ប្រការ ៦</span> កិច្ចសន្យាទិញ-លក់យានយន្ត ឬលិខិតផ្ទេរសិទ្ធិអចលនវត្ថុនឹងមានសុពលភាពចាប់ពីថ្ងៃខកខានមិនបានសងប្រាក់សំណង ។                                   
                                 </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                               
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៨ </span>
                                </p>
                            </td>
                            <td>
                              
                            <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <span>
                                <span class="bold_text"> «ភាគី ខ»</span> មិនត្រូវប្រើចលនវត្ថុជួលក្នុងគោលបំណងណាមួយដែលបំពានលើច្បាប់ ឬបទបញ្ញត្តិពាក់ព័ន្ធណាមួយនៅក្នុងប្រទេសកម្ពុជា មិនត្រូវប្រើតាមវិធីដែលបង្កឱ្យមានការធ្វើអ្វីមួយ ដែលអាចប៉ះពាល់ធ្ងន់ធ្ងរដល់កិត្តិយស និង/ឬផលប្រយោជន៍របស់<span class="bold_text"> «ភាគី ក»</span> ។ <span class="bold_text">«ភាគី ខ»</span> មិនត្រូវធ្វើអ្វីមួយ ឬអនុញ្ញាតឱ្យមានការធ្វើអ្វីមួយ ដែលអាចប៉ះពាល់ដល់សិទ្ធិកម្មសិទ្ធិរបស់ <span class="bold_text">«ភាគី ក»</span> លើចលនវត្ថុជួល និងមិនត្រូវប្រើប្រាស់ជាប្រាតិភោគ ឬអ្វីផ្សេងទៀតដើម្បីធានាបំណុលណាមួយរបស់ <span class="bold_text">«ភាគី ខ»</span> ឬរបស់ភាគីទីបីណាមួយឡើយ ។ ករណីចលនវត្ថុជួល ត្រូវបានធ្វើឱ្យបាត់បង់ ខូចខាត បំផ្លិចបំផ្លាញ ឬ កែប្រែ 
                                <span class="bold_text">«ភាគី ខ»</span> នៅតែត្រូវបន្តមានកាតព្វកិច្ចទូទាត់ថ្លៃឈ្នួលនៅសល់រហូតដល់ចប់សព្វគ្រប់ ។    
                                </span>
                            </p>
                            </td>
                        </tr>


                        <tr>
                            <td width="90px">
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៩ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                   
                                    បន្ទាប់ពី <span class="bold_text">«ភាគី ខ»</span> បានបំពេញកាតព្វកិច្ចក្នុងការបង់ប្រាក់ឈ្នួលតាមកាលវិភាគសងប្រាក់ចប់សព្វគ្រប់<span class="bold_text"> «ភាគី ក»</span> មានកាតព្វកិច្ចផ្ទេរសិទ្ធិកាន់កាប់ចលនវត្ថុជួលនេះ ជូន <span class="bold_text">«ភាគី ខ»</span> ដោយស្របច្បាប់ ។
                                </span>
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <td width="90px">
                                <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c">ប្រការ ១០ </span>
                                     
                                    </p>
                            </td>
                            <td>
                            <p style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                   
                                    <span>
                                    <span class="bold_text">«ភាគី ក»</span> និង <span class="bold_text">«ភាគី ខ»</span> សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យានានាខាងលើ ។ ក្នុងករណីមានការអនុវត្តផ្ទុយ ឬដោយរំលោភបំពានលើលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើស ត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។ រាល់សោហ៊ុយចំណាយទាក់ទងក្នុងការដោះស្រាយលើវិវាទ ជាបន្ទុករបស់ភាគីដែលរំលោភបំពានលើកិច្ចសន្យា ។ កិច្ចសន្យានេះត្រូវបានធ្វើឡើង ដោយមានការព្រមព្រៀងពិតប្រាកដ និងដោយសេរី គ្មានការបង្ខិតបង្ខំពីសំណាក់ភាគីណាមួយឡើយ  ហើយមានប្រសិទ្ឋភាពអនុវត្តចាប់ពីថ្ងៃដែលបានផ្តិតមេដៃនេះតទៅ ។
                                    </span>
                                </p>
                            </td>
                        </tr>

                    </table>


                </td>
            </tr>   

            <tr>
                <td>
                    
               
                <div style="text-align:center;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important; text-align: center">
                   
                    <div>ធ្វើនៅរាជធានីភ្នំពេញ, ទី ០១ ខែ កុម្ភៈ ឆ្នាំ ២០២១</div>

                </div>

                </td>
            </tr>
           
            <tr>
                <td>

                    <table border="1" class="footer-print" style="width: 100%; margin-top: 20px">
                        <tr>
                            <td colspan="6">
                                <p  style="font-size:15px;margin:0px; text-align:center;">
                                ស្នាមមេដៃ និងឈ្មោះ ភាគី ភតិកៈ ឬ <span class="bold_text"> «ភាគី ខ»</span>
                                </p><br/><br/><br/>
                            </td>
                            <td rowspan="3" colspan="2" width="33%">
                                <p  style="margin-top:10px; font-size:14px; text-align:center;">
                                ភាគី ភតិបតី ឬ <span class="bold_text">«ភាគី ក» </span><br/>
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                ហត្ថលេខា និងឈ្មោះ
                                </span>

                                <br/><br/><br/><br/><br/>
                                ---------------------------------

                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" width="25%">
                                <p  style="font-size:14px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                    អ្នកដាក់ទ្រព្យធានាជំនួស
                                </p>
                                
                            </td>
                            <td colspan="2" width="25%">
                                <p  style="font-size:14px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                    អ្នកធានា
                                </p>
                            </td>
                            <td colspan="2" width="25%">
                                <p  style="font-size:14px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                សាក្សី
                                </p>    
                            </td>
                        </tr>
                        <tr>
                            <td><br/><br/><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/><br/><br/></td>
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
