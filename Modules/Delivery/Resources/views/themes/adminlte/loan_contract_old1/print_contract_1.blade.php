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
                float: left;
                padding-right: 10px;
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px;font-weight:bold;
                font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;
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
                                    កិច្ចសន្យាខ្ចីបរិភោគ     
                                    </span>             
                                </p>
                            </td>
                            <td width="30%">
                                <div style="margin-top:23px; padding: 5px 25px;
                                    border: 1px solid #000;
                                    padding-right: 10px;
                                    text-align: left;
                                    font-size: 14px;">
                                    <div>ជំហានទី <span class="bold_text">{{ $loan->cycle}}</span></div>
                                    <div>លេខកិច្ចសន្យា: <span class="bold_text">{{ $contract->contract_no }} </span></div>
                                    <div>លេខកូដអតិថិជន <span class="bold_text">{{ $contract->contract_no}}</span></div>
                                </div>
                            </td>
                        </tr>
                    </table>
                    

                    
                 
                   

                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; margin-top:30px">
                    រវាង             
                </p>


                    <table>
                        <tr>
                            <td width="90px">
                                <p style="text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> ១- </span>
                                </p>
                            </td>
                            <td>
                                <p style="margin:0px; text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text"> ក្រុមហ៊ុន អិលស៊ីឌីស៊ីឃែស​ ឯ.ក </span> អាសយដ្ឋានផ្លូវជាតិលេខ ៦A ភូមិក្រចាប់ សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ ដែលតំណាងដោយលោក <span class="bold_text"> នី តាំងហ៊ី </span> មានតួរនាទី <span class="bold_text"> នាយក ប្រតិបត្តិ </span> ជា <span class="bold_text">ភាគីទទួលបញ្ចាំ</span> តទៅហៅកាត់ថា <span class="bold_text">ភាគី “ក” </span>។
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                            <p style="margin-top:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; margin-top:30px">
                            និង             
                            </p>

                            </td>
                        </tr>
                        

                        <tr>
                            <td width="90px">
                                <p style="text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c" > ២- </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important; ">
                                    
                                ភាគីដែលមានព័ត៌មានលម្អិតនៅក្នុងផ្នែក<span class="bold_text">ព័ត៌មានអតិថិជន</span>នៃពាក្យស្នើសុំខ្ចីប្រាក់ដែលមានឈ្មោះ
                                <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                                <!-- ជាអក្សរឡាតាំង................................................ -->
                                ភេទ <span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span> 
                                ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $loan->client->dob }} </span>
                                អត្តសញ្ញាណប័ណ្ណលេខ <span class="bold_text"> {{ $loan->client->external_id }} </span> 

                                @foreach($loan->next_of_kins as $key)
                                    និងឈ្មោះ <span class="bold_text"> {{ $key->first_name }}  {{ $key->last_name }} </span>
                                    <!-- ជាអក្សរឡាតាំង.......................................... -->
                                    ភេទ <span class="bold_text">  @if($key->gender=='female') ស្រី @else ប្រុស @endif </span>
                                    ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $key->dob }} </span>
                                    អត្តសញ្ញាណប័ណ្ណលេខ <span class="bold_text">{{ $key->external_id }}</span> 
                                @endforeach    

                                @if (!empty($loan->client->address))
                                    អាសយដ្ឋានបច្ចុប្បន្នៈ 
                                    <span class="bold_text">{{$loan->client->address}}</span>
                                @endif
                                

                                ភូមិ 
                                    <span class="bold_text">{{ Villages::getName(@$loan->client->village_id)->name_kh }}</span>

                                ឃុំ/សង្កាត់
                                    <span class="bold_text">{{ Commune::getName($loan->client->commune_id)->name_kh }} </span>

                                ក្រុង/ស្រុក/ខណ្ឌ
                                    <span class="bold_text">{{ District::getName($loan->client->district_id)->name_kh }}</span>
                                រាជធានី/ខេត្ត 
                                    <span class="bold_text">
                                        {{ Province::getName(@$loan->client->province_id)->name_kh }}</span>
                                    </span>
                                        
                              
                                <span class="bold_text<span>">ជាអ្នកខ្ចី/ដាក់បញ្ចាំ</span> តទៅនេះហៅថា <span class="bold_text">«កូនបំណុល</span>។ ភាគី <span class="bold_text">«កូនបំណុល»</span> និង ភាគី   <span class="bold_text">«ម្ចាស់បំណុល»</span> 
                                បានព្រមព្រៀងគ្នាចុះកិច្ចសន្យាខ្ចីប្រាក់ដោយអនុវត្តតាមរាល់ប្រការ និងខ្លឹមសារដូចតទៅ ៖

                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ១ </span>
                                </p>
                            </td>
                            <td>
                                <p style=" text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                
                                    <span>	
                                        ទំហំប្រាក់កម្ចីដែលភាគី <span class="bold_text">«កូនបំណុល» </span>បានទទួល ត្រូវបានបើកជាសាច់ប្រាក់ផ្ទាល់ និងយល់ព្រមបង់រាល់សោហ៊ុយផ្សេងៗដើម្បីទទួលបានប្រាក់កម្ចី តាមតារាងកាលវិភាគសងប្រាក់ដូចខាងក្រោម ៖
                                        ប្រាក់ចំនួន  <span class="bold_text"> {{ number_format($loan->applied_amount,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</span>
                                        ជាអក្សរ <span class="bold_text">{{ Loan::show(number_format($loan->applied_amount,0))}} </span>
                                        សុពលភាពរយៈពេល <span class="bold_text">{{$loan->loan_term }} វគ្គ ({{ $loan->repayment_frequency }} 
                                                    <?php 
                                                        switch($loan->repayment_frequency_type){
                                                            case "months": 
                                                                echo "ខែ";
                                                            break;
                                                            case "weeks": 
                                                                echo "សប្ដាហ៍";
                                                            break;
                                                            case "days":
                                                                echo "ថ្ងៃ";
                                                            break;
                                                            case "years": "ឆ្នាំ";
                                                            break;
                                                        }
                                                    ?>ម្ដង)</span> 
                                        អត្រាការប្រាក់៖ <span class="bold_text"> 
                                                    <?php 
                                                        switch($loan->repayment_frequency_type){
                                                            case "months": 
                                                                if($loan->interest_rate_type=='month'){
                                                                    echo number_format($loan->interest_rate,2);
                                                                }else{
                                                                    echo number_format($loan->interest_rate/12,2);
                                                                }
                                                                
                                                            break;
                                                            case "weeks": 
                                                                if($loan->repayment_frequency==2){
                                                                    echo number_format($loan->interest_rate/2,2);
                                                                }else{
                                                                    echo number_format($loan->interest_rate/4,2);
                                                                }
                                                            break;
                                                            case "days":
                                                                echo number_format($loan->interest_rate/30,2);
                                                            break;
                                                            case "years": "ឆ្នាំ";
                                                            break;
                                                        }
                                                    ?> %
                                                    ។</span>
                                        កម្រៃសេវាបញ្ចេញឥណទាន៖ <span class="bold_text">@if(!empty(@$loan->charges_debur[0]->amount)) {{ @$loan->charges_debur[0]->amount }} @else 0 @endif %</span>
                                        សេវារដ្ឋបាលនិងប្រតិបត្ដិការ <span class="bold_text">@if(!empty(@$loan->charges_debur[0]->amount)) {{ @$loan->charges_conllect[0]->amount }} @else 0 @endif %</span>
                                        ថ្ងៃ/ខែ/ឆ្នាំខ្ចីប្រាក់ <span class="bold_text">{{ $dateTime->day() }}/{{ $dateTime->fullMonth() }}/{{ $dateTime->year() }}</span>
                                        របៀបសងប្រាក់បង់ប្រចាំ <span class="bold_text">{{ $loan->repayment_frequency }}
                        <?php
                                                            switch($loan->repayment_frequency_type){
                                                                case "months": 
                                                                    echo "ខែ";
                                                                break;
                                                                case "weeks": 
                                                                    echo "សប្ដាហ៍";
                                                                break;
                                                                case "days":
                                                                    echo "ថ្ងៃ";
                                                                break;
                                                                case "years": "ឆ្នាំ";
                                                                break;
                                                            }
                                                        ?>ម្ដង</span>
                                        នៅការិយាល័យអង្គការ អង្គររុងរឿង សាខាកំពង់ធំ ។
                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ២ </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>	
                                    ការបើកប្រាក់ <input type="checkbox"/> ម្នាក់ក្នុងចំណោមភាគី«កូនបំណុល», <input type="checkbox"/> ទាំងអស់គ្នានៃភាគី «កូនបំណុល», <input type="checkbox"/> មានតែឈ្មោះ....................................................................នៃភាគី «កូនបំណុល» ។
                                    </span>
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <td width="90px">
                                <p style="text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៣ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span> 
                                    ករណីដែលភាគី <span class="bold_text">«កូនបំណុល»</span> ខកខានសងប្រាក់ទាន់ពេលវេលាតាមតារាងកាលវិភាគសងប្រាក់ ភាគី<span class="bold_text">«កូនបំណុល» </span>សុខចិត្ដបង់ប្រាក់ពិន័យ រាប់ចាប់ពីថ្ងៃទី ០១ (មួយ) នៃការខកខានសងឡើងទៅ ដោយអត្រាពិន័យត្រូវបានគិតស្មើនឹង ២,០០០ រៀល សម្រាប់ប្រាក់កម្ចីត្រឹម ១,០០០ ដុល្លារ ឬ ៥,០០០ រៀលក្នុងមួយកាលវិភាគសងប្រាក់ សម្រាប់ប្រាក់កម្ចីចាប់ពី ១,០០០ ដុល្លារឡើងទៅ ។ 
                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៤ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    
                                ករណីដែលភាគី <span class="bold_text">«កូនបំណុល»</span> បង្វែរប្រាក់ខ្ចីទៅឱ្យម្ចាស់បំណុលវិញទាំងអស់ (សងផ្តាច់មុនកាលកំណត់) អត្រាការប្រាក់ និងសេវាផ្សេងនឹងត្រូវពិន័យស្មើរ០១(មួយ)ខែពេញ។ យល់ព្រមបង់ប្រាក់ពិន័យស្មើនឹង ២០% (ម្ភៃភាគរយ) នៃការប្រាក់ និងសោហ៊ុយផ្សេងៗ ដែលនៅសល់ ជូនមកភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> ក្នុងករណីសងរំលស់ប្រាក់តិចជាង ៥០% (ហាសិបភាគរយ) នៃកាលវិភាគសងប្រាក់ ។ 
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                            <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <span class="bold_text_c">ប្រការ ៥ </span>
                            </p>
                            </td>
                            <td>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                ករណី<span class="bold_text">«កូនបំណុល»</span> គេចវេះមិនព្រមសងបំណុល <span class="bold_text">«ម្ចាស់បំណុល»</span> នឹងជូនដំណឹងអញ្ជើញ ឲ្យចូលខ្លួនមកដោះស្រាយបំណុល ព័ត៌មាននេះ អាចនឹងត្រូវបិទផ្សាយនៅទីសាធារណៈដែលរួមមានលំនៅដ្ឋាន ស្នាក់ការភូមិ ឃុំ កន្លែងធ្វើការរបស់<span class="bold_text">«កូនបំណុល»</span>ឬផ្សព្វផ្សាយតាមប្រព័ន្ធព័ត៌មានសង្គមនានាជាដើម (ដោយមានភ្ជាប់រូបថត ឬអត្តសញ្ញាណអ្នកខ្ចីប្រាក់ផងដែរ) ។ ប្រសិនបើនៅតែមិន បង្ហាញខ្លួនការអនុវត្តន៍តាមផ្លូវច្បាប់ជាធរមាននឹងត្រូវធ្វើឡើងជាបន្តបន្ទាប់។ករណីដែលខកខានសងបំណុលតាមកំណត់ដូចមានចែងក្នុងតារាងកាលវិភាគសងប្រាក់ កន្លងផុតរយៈពេល ០២ខែ ភាគី <span class="bold_text">«កូនបំណុល»</span> សុខចិត្ដលក់ទ្រព្យសម្បត្តិរបស់ខ្លួន ដើម្បីទូទាត់បំណុល ឬឱ្យអ្នកធានាបំណុលរបស់ខ្លួនដែលបានសងជំនួស ឬឱ្យភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> កាត់កង ឬប្ដឹងទៅតុលាការ ឬអាជ្ញាធរដើម្បីរឹបអូសទ្រព្យសម្បត្ដិដែលដាក់ធានា ឬទ្រព្យសម្បត្ដិផ្សេងទៀតដូចជាសន្និធិ ចលនទ្រព្យ ឬអចលនទ្រព្យដែលភាគី <span class="bold_text">«កូនបំណុល»</span> មាន ក្រៅពីទ្រព្យដាក់ធានា លក់ឡាយឡុងដើម្បីកាត់យកមកទូទាត់ប្រាក់សំណងដែលបានសងជួស ឬទូទាត់បំណុលដែលនៅជំពាក់ ភាគី<span class="bold_text">«ម្ចាស់បំណុល»</span> ឱ្យបានគ្រប់ចំនួនទាំងប្រាក់ដើម សោហ៊ុយប្រាក់កម្ចី និងប្រាក់ពិន័យផងដែរ ។ ក្នុងករណីសងមិនទាន់គ្រប់ ភាគី <span class="bold_text">«កូនបំណុល»</span> ត្រូវមានកាតព្វកិច្ចសងបំណុលដែលនៅសល់បន្ថែមទៀត រហូតទាល់តែគ្រប់ចំនួន ។
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៦ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                ករណីដែលភាគី <span class="bold_text">«កូនបំណុល»</span> បំពានកិច្ចសន្យាដូចបានរៀបរាប់ក្នុង <span class="bold_text">ប្រការ ៦</span> កិច្ចសន្យាទិញ-លក់យានយន្ត កិច្ចសន្យាទិញ-លក់អចលនវត្ថុ កិច្ចសន្យាលក់ផ្តាច់ ឬលិខិតផ្ទេរសិទិ្ធអចលនវត្ថុនឹងមានសុពលភាពចាប់ពីថ្ងៃខកខានមិនបានសងប្រាក់សំណង ។
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៧ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                ក្នុងករណីដែលភាគី<span class="bold_text"> «កូនបំណុល»</span> ខកខានសងបំណុលតាមការកំណត់ណាមួយក្នុងអាយុកាលនៃកិច្ចសន្យា ហើយភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> យល់ឃើញថាបំណុលនឹងត្រូវបាត់បង់ នោះភាគី <span class="bold_text">«កូនបំណុល»</span> យល់ព្រមឱ្យអាជ្ញាធរ ឬតុលាការរំលាយកិច្ចសន្យាខ្ចីប្រាក់នេះមុនកាលកំណត់ តាមបណ្ដឹងរបស់ភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> ដោយឥតលក្ខខណ្ឌ ។ ករណីនេះភាគី «កូនបំណុល» មានកាតព្វកិច្ចសងទៅភាគី «ម្ចាស់បំណុល» វិញនូវទឹកប្រាក់ទាំងអស់រួមមាន ប្រាក់ដើម អត្រាការប្រាក់ និងប្រាក់ពិន័យ ដែលភាគី <span class="bold_text">«កូនបំណុល»</span> នៅជំពាក់ ។ ករណីភាគី «កូនបំណុល» ពុំមានលទ្ធភាពសងប្រាក់គ្រប់ចំនួន ភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> មានសិទ្ធិកាត់កង ឬប្ដឹងទៅអាជ្ញាធរ/តុលាការ សុំអនុវត្ដជាបណ្ដោះអាសន្ន និងសុំរឹបអូសទ្រព្យសម្បត្ដិ ដែលដាក់ធានា ឬទ្រព្យសម្បត្ដិផ្សេងទៀត ដែលជាកម្មសិទ្ធិស្របច្បាប់របស់ភាគី <span class="bold_text">«កូនបំណុល»</span> ដើម្បីលក់ឡាយឡុងយកប្រាក់មកទូទាត់បំណុលដែលនៅជំពាក់ភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> ។ ករណីសងមិនទាន់គ្រប់ ភាគី <span class="bold_text">«កូនបំណុល»</span> ត្រូវមានកាតព្វកិច្ចសងបំណុលដែលនៅជំពាក់រហូតទាល់តែគ្រប់ចំនួន ។ ការចំណាយលើការដោះស្រាយបញ្ហាខាងលើ ជាបន្ទុករបស់ភាគី <span class="bold_text">«កូនបំណុល»</span> ។
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                               
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៨ </span>
                                </p>
                            </td>
                            <td>
                              
                            <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                               
                            ករណីដែលភាគី <span class="bold_text">«កូនបំណុល» </span>ខកខានសងបំណុល អ្នកធានាបំណុល ឬអ្នកស្នងមរតក ដែលហៅកាត់ថាភាគី«តតិយជន»ត្រូវសងបំណុលជំនួសភាគី<span class="bold_text">«កូនបំណុល»</span> រហូតដល់បំណុលត្រូវបានសងចប់ ។ ករណីនេះភាគី <span class="bold_text">«តតិយជន»</span> ក្លាយទៅជាម្ចាស់បំណុលរបស់ភាគី <span class="bold_text">«កូនបំណុល»</span> ហើយភាគី <span class="bold_text">«កូនបំណុល»</span> យល់ព្រមបង្វែរទ្រព្យដែលបានដាក់ធានាចំពោះភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> ទៅជាទ្រព្យដាក់ធានាចំពោះភាគី <span class="bold_text">«តតិយជន»</span> វិញ និងយល់ព្រមឱ្យភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> ប្រគល់ឯកសារកម្មសិទ្ធិនៃទ្រព្យដែលបានដាក់ធានានោះ ទៅឱ្យភាគី <span class="bold_text">«តតិយជន»</span> ដើម្បីយកទៅរក្សាទុកគ្រប់គ្រង និងចាត់ចែងតាមវិធីណាមួយដែលស្របតាមផ្លូវច្បាប់ ។ ភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> មិនទទួលខុសត្រូវរាល់ការខូចខាត បាត់បង់ ឬអន្ដរាយឬការបាត់បង់ផលប្រយោជន៍លើទ្រព្យសម្បត្ដិខាងលើនោះឡើយហើយភាគី <span class="bold_text">«កូនបំណុល»</span> យល់ព្រមមិនទាមទារ ឬតវ៉ាអ្វីជាមួយភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> ឡើយ ។
                            </p>
                            </td>
                        </tr>


                        <tr>
                            <td width="90px"><br/><br/>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៩ </span>
                                </p>
                            </td>
                            <td><br/><br/>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                ភាគី <span class="bold_text">«ម្ចាស់បំណុល»</span> និងភាគី <span class="bold_text">«កូនបំណុល»</span> សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យានានាខាងលើ ។ ក្នុងករណីមានការអនុវត្តផ្ទុយ ឬដោយរំលោភបំពានលើ កិច្ចសន្យានេះ ភាគីដែលល្មើស ត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។ រាល់សោហ៊ុយចំណាយទាក់ទងក្នុងការដោះស្រាយលើវិវាទ ជាបន្ទុករបស់ភាគីដែលរំលោភ
                                    បំពានលើកិច្ចសន្យា ។ កិច្ចសន្យានេះត្រូវបានធ្វើឡើង ដោយមានការព្រមព្រៀងពិតប្រាកដ និងដោយសេរី គ្មានការបង្ខិតបង្ខំពីសំណាក់ភាគីណាមួយឡើយ  ហើយមានប្រសិទ្ឋភាពអនុវត្តចាប់ពីថ្ងៃដែលបានផ្តិតមេដៃនេះតទៅ ។

                                </p>
                            </td>
                        </tr>

                    </table>


                </td>
            </tr>   

            <!-- <tr>
                <td><br/><br/>
                    
                <div style="text-align:center;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important; text-align: center">
                    
                    <div>ធ្វើនៅកំពង់ធំ, ថ្ងៃទី.................. ខែ................. ឆ្នាំ........................</div>

                </div>

                </td>
            </tr> -->

            <tr>
                <td colspan="2">
                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:17px;">
                        កិច្ចសន្យានេះធ្វើឡើងជា ២ច្បាប់ (១ច្បាប់ដើម និង ១ច្បាប់ថតចម្លង) ដើម្បីតម្កល់ទុកនៅ៖             
                    </p>
                    <div style="text-align:center;font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important; text-align: center">
                        <div>ភាគី ”ក”  ............................................................................................... ០១ច្បាប់</div>
                        <div>ភាគី “ខ” .................................................................................... ០១ច្បាប់ថតចម្លង</div>
                        <div>ថ្ងៃទី.....................................ខែ......................ឆ្នាំ..............ពស...........</div>
                        <div>ធ្វើនៅ កំពង់ធំ, ថ្ងៃទី............ខែ............ឆ្នាំ២០......</div>

                    </div>

                </td>
            </tr>
            
           
            <tr>
                <td>

                    <table border="1" class="footer-print" style="width: 100%; margin-top: 20px">
                        <tr>
                            <td colspan="6" align="center">
                                <p  style="font-size:16px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                    ស្នាមមេដៃ និងឈ្មោះ ភាគីដាក់បញ្ចាំ ឬ «ភាគី ខ»
                                </p>
                                <br/><br/><br/><br/>
                                <span class="bold_text">  {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                                @if(!empty($loan->next_of_kins[0]->first_name)) <span class="bold_text" style="margin-left: 20px;">  {{ $loan->next_of_kins[0]->first_name }} {{ $loan->next_of_kins[0]->last_name }} </span> @endif
                            </td>
                            <td rowspan="3" colspan="2" width="30%">
                                <p  style="margin-top:10px; font-size:16px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                ភាគី «ម្ចាស់បំណុល» ឬ «ភាគី ក»
                                    <br/>
                                    ហត្ថលេខា និងឈ្មោះ
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" width="26%">
                                <p  style="font-size:16px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                    អ្នកដាក់ទ្រព្យធានាជំនួស
                                </p>
                                
                            </td>
                            <td colspan="2" width="26%">
                                <p  style="font-size:16px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                    អ្នកធានា
                                </p>
                                
                            </td>
                            <td colspan="2" width="26%">
                                <p  style="font-size:16px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                សាក្សី
                                </p>    
                            </td>
                        </tr>
                        <tr>
                            <td><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/></td>

                            <td colspan="2" align="center">
                                <br/><br/><br/><br/>
                                <span class="bold_text">@if(!empty($loan->guarantors[0]->first_name)) {{$loan->guarantors[0]->first_name}} {{$loan->guarantors[0]->last_name}} @endif</span>
                            </td>
                           
                            <td><br/><br/><br/><br/></td>
                            <td><br/><br/><br/><br/></td>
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
                                        <br><br><br><br><br>
                                        <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">លេខៈ........................................</p>
                                        <p style="margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <b>បានឃើញ និងបញ្ជាក់ថា :</b> ហត្ថលេខានិងឈ្មោះខាងលើពិតជាឈ្មោះរបស់លោក...............................................................................................
                                        <br/> ជាមេភូមិ.....................................................ពិតប្រាកដមែន ។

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
                                            <p style="margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            មេឃុំ-ចៅសង្កាត់.........................................
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                            ហត្ថលេខា និងត្រា  
                                            </p>

                                            <br/><br/><br/><br/><br/><br/><br/><br/>
                                        
                                        </td>
                                    </tr>
                                </table>
                            

                            </td>
                            <td style="width:50%">
                                 
                                <table width="80%" style="text-align:center; float: right; margin-top: 20px">
                                    <tr>
                                        <td><br/><br/><br/>
                                        <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">លេខៈ........................................</p>
                                        <p style="margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        បានឃើញនិងបញ្ជាក់ថា : ស្នាមមេដៃស្ដាំខាងលើនេះពិតជារបស់ភាគី<span class="bold_text">«ខ»</span> ពិតប្រាកដមែន ។ ទ្រព្យសម្បត្ដិ ដូចខាងលើពុំមានពាក់ព័ន្ធនឹងបញ្ហាអ្វីឡើយ ហើយភាគី<span class="bold_text">«ខ»</span> បានយល់ព្រមដាក់បញ្ចាំកម្ចីឬប្រាតិភោគដោយអនុប្បទានឱ្យក្រុមហ៊ុន អិលស៊ីឌីស៊ីឃែស  ពិតប្រាកដមែន ។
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
                                            <p style="margin:0px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            មេភូមិ............................................
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    <tr align="center">
                                        <td>
                                            <p style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                            ហត្ថលេខា
                                            </p>

                                            <br/><br/><br/><br/><br/><br/><br/><br/>
                                        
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
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
