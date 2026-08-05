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
                $maturity_date = KhmerDateTime::parse($loan->expected_maturity_date);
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
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px;font-weight:bold;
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
                            <tr style="text-align:center">
                                <td>ព្រះរាជាណាចក្រកម្ពុជា</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>ជាតិ សាសនា ព្រះមហាក្សត្រ</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>🙝🙝🙝🙟🙟🙟</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>កិច្ចសន្យាខ្ចីបរិភោគ</td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td>
                                    ១.ភាគីអោយខ្ចីប្រាក់ៈតំណាងដោយលោក/លោកស្រី......................ប័ណ្ណសម្គាល់លេខ................ប្រភេទប័ណ្ណសម្គាល់................អាសយដ្ឋានៈ ផ្ទះលេខ........ផ្លូវ...........ក្រុមទី
                                    ..........ភូមិ...................ឃុំ/សង្កាត់..............ស្រុក/ខណ្ឌ/ក្រុង.............ខេត្ដ/រាជធានី........ជាអ្នកអោយខ្ចីប្រាក់តទៅនេះហៅថាភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span>
                                </td>
                            </tr>
                            <tr style="text-align:center">
                                <td>និង</td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td>
                                    ២.ភាគីខ្ចីប្រាក់ឈ្មោះ.<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>.ភេទ..<span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>...សញ្ជាតិខ្មែរ ថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ $loan->client->dob }} </span>..ប័ណ្ណសម្គាល់លេខ..<span class="bold_text">{{ $loan->client->external_id }}</span>...ប្រភេទប័ណ្ណសម្គាល់. @if($loan->client->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif($loan->client->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->client->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif.និងឈ្មោះ..<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>.  ភេទ  <span class="bold_text"> @if(@$loan->next_of_kins[0]->gender=='female') ស្រី @endif @if(@$loan->next_of_kins[0]->gender=='male') ប្រុស @endif </span>
                                    សញ្ជាតិខ្មែរថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ @$loan->next_of_kins[0]->dob }} </span>..ប័ណ្ណសម្គាល់លេខ..<span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span>.ប្រភេទប័ណ្ណសម្គាល់...<span class="bold_text">@if(@$loan->next_of_kins[0]->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>
                                    ត្រូវជា.<span class="bold_text">{{ @get_client_relationship(@$loan->next_of_kins[0]->client_relationship_id)->name }}</span>..អាសយដ្ឋានៈ ផ្ទះលេខ........ផ្លូវ...........ក្រុមទី..........ភូមិ...<span class="bold_text"> {{ @Villages::getName(@$loan->next_of_kins[0]->village_id)->name_kh }} </span>..ឃុំ/សង្កាត់..<span class="bold_text">  {{ @Commune::getName($loan->next_of_kins[0]->commune_id)->name_kh }}  </span>..ស្រុក/ខណ្ឌ/ក្រុង..<span class="bold_text"> {{ @District::getName(@$loan->next_of_kins[0]->district_id)->name_kh }} </span>.ខេត្ដ/រាជធានី... <span class="bold_text">{{ @Province::getName(@$loan->next_of_kins[0]->province_id)->name_kh }}</span>.....ជាអ្នកអោយខ្ចីប្រាក់តទៅនេះហៅថាភាគី <span class="bold_text">(ខ)</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px">ប្រការ ១ : អំពីលក្ខខណ្ឌរួម</span></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">១.១ ភាគី <span class="bold_text"><span class="bold_text">(ខ)</span></span> បានយល់ព្រមខ្ចីប្រាក់ពីភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> ចំនួន...<span class="bold_text">{{ number_format(@$loan->applied_amount,2) }}</span>...(ជាអក្សរ...<span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ Loan::show(number_format(@$loan->applied_amount,0))}} </span>..)
                                ក្នុងរយៈពេល..{{ @$loan->loan_term }}..<input value="1" type="checkbox" style="margin-top:2px;" @if($loan->repayment_frequency_type=="days") checked="checked" @endif>ថ្ងៃ
                                <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->repayment_frequency_type=="weeks") checked="checked" @endif>មួយសប្ដាហ៍ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->repayment_frequency_type=="weeks" && $loan->repayment_frequency==2) checked="checked" @endif>ពីរសប្ដាហ៍ 
                                <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->repayment_frequency_type=="months") checked="checked" @endif>ខែ ក្នុងអត្រាការប្រាក់..<span class="bold_text">{{ number_format(@$loan->interest_rate,2) }} % </span>..ភាគរយៈដោយគិតចាប់ពីថ្ងៃទី..<span class="bold_text">{{ $dateTime->day() }}</span>.ខែ..<span class="bold_text">{{ $dateTime->fullMonth() }}</span>..ឆ្នាំ..<span class="bold_text">{{ $dateTime->year() }}</span>.រហូតដល់ថ្ងៃទី.<span class="bold_text">{{ $maturity_date->day() }}</span>.ខែ..<span class="bold_text">{{ $maturity_date->fullMonth() }}</span>..ឆ្នាំ..<span class="bold_text">{{ $maturity_date->year() }}</span>.
                                <br/>១.២ ភាគី <span class="bold_text"><span class="bold_text">(ខ)</span></span> យល់ព្រមបង់សងប្រាក់មកភាគិ <span class="bold_text"><span class="bold_text"><span class="bold_text">(ក)</span></span></span> វិញ ដោយអនុវត្ដទៅតាមតារាងកាលវិភាគបង់សងប្រាក់កម្ចី
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ប្រការ ២ : អំពីលក្ខខណ្ឌពិសេស</span></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    ២.១ ភាគី <span class="bold_text"><span class="bold_text">(ខ)</span></span> ត្រូវប្រើប្រាក់កម្ចីសម្រាប់តែគោលបំណងដែលមានបរិយាយនៅក្នុងសម្រង់ព័ត៌មានអតិថិជនខ្ចីប្រាក់តែប៉ុណ្ណោះក្នុងករណីដែលភាគី <span class="bold_text">(ខ)</span> 
                                    ប្រើប្រាស់ខុសគោលបំណង នោះភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> មានសិទ្ធិទាមទារយកប្រាក់ដែលនៅជំពាក់ទាំងអស់ត្រឡប់មកវិញបានភ្លាមៗ។
                                    <br/>២.២ ភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> មានសិទ្ធិពេញលេញក្នុងការពិនិត្យមើលស្ថានភាពជាក់ស្ដែងលើទីតាំងប្រកបរបបអាជិវកម្មនិងផ្ទះរបស់ភាគី <span class="bold_text">(ខ)</span>
                                    <br/>២.៣ ភាគី <span class="bold_text">(ខ)</span> យល់ព្រមបង់ប្រាក់ទូទាត់កម្រៃសេវារដ្ឋបាលសម្រាប់ការខ្ចីប្រាក់ចំនួន....ភាគរយៈលើប្រាក់កម្ចីអនុម័តសរុបជូនភាគិ <span class="bold_text"><span class="bold_text">(ក)</span></span> នៅពេលប្រគល់ និងទទួលប្រាក់កម្ចីលើកដំបូងរួមទាំងសេវាផ្សេងៗទៀតតាមការព្រមព្រៀងរវាងភាគីទាំងពីរ។
                                    <br/>២.៤ ភាគី <span class="bold_text">(ខ)</span> យល់ព្រមបង់ប្រាក់កម្រៃសេវារប្រតិបត្ដិការណ៍ចំនួន.......ភាគរយៈជូនដល់ភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> នៅថ្ងៃប្រមូលកម្ចី
                                    <br/>២.៥ ក្នុងករណីដែលភាគី <span class="bold_text">(ខ)</span> ខកខានមិនបានបង់សងប្រាក់ទៅតាមពេលវេលាដែលបានកំណត់តាមតារាងកាលវិភាគបង់សងប្រាក់កម្ចីនោះភាគី <span class="bold_text">(ខ)</span> យល់ព្រមបង់ប្រាក់ពិន័យលើការបង់សងយឺតយ៉ាវចំនួន.......................
                                    <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif>រៀល <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif>ដុល្លារ ក្នុងមួយថ្ងៃជូនដល់ភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> ដោយគ្មានលក្ខខណ្ឌ។
                                    <br/>២.៦ ក្នុងករណីដែលភាគី <span class="bold_text">(ខ)</span> បង់ផ្ដាច់ប្រាក់កម្ចី មុនឬស្មើនិងពាក់កណ្ដាលនៃរយៈពេលក្នុងកិច្ចសន្យាដែលមានចែងក្នុងប្រការ ១.១ ខាងលើ នោះភាគី <span class="bold_text">(ខ)</span> យល់ព្រមបង់ប្រាក់ពិន័យចំនួន ៣០% (សាមសិបភាគរយ) នៃប្រាក់ដើមដែលនៅសល់ជូនភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> ។ ប្រសិនបើភាគី <span class="bold_text">(ខ)</span> បានបង់សងធំជាងពាក់កណ្ដាលនៃរយៈពេលក្នុងកិច្ចសន្យាដេលមានចែងក្នុងប្រការ ១.១ ខាងលើ នោះភាគី<span class="bold_text">(ខ)</span> មិនតម្រូវឲ្យបង់សងនូវប្រាក់ពិន័យនោះឡើង។
                                    <br/>២.៧ ភាគី <span class="bold_text">(ខ)</span> យល់ព្រមដាក់ទ្រព្យដើម្បីធានាកម្ចី ដែលទ្រព្យធានាមានដូចខាងក្រោមៈ 
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    <span class="bold_text">ក.អចលនទ្រព្យ</span>
                                    <table class="table-area">
                                        <tr>
                                            <th>ទ្រព្យ</th>
                                            <th>ទី១</th>
                                            <th>ទី២</th>
                                        </tr>
                                        <tr>
                                            <td>ប្រភេទទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ប្រភេទប័ណ្ណសម្គាល់ទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>លេខសម្គាល់ទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ទំហំសរុប</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ទីតាំងនៃទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>សមត្ថកិច្ចចេញប័ណ្ណ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ចុះថ្ងៃទីខែឆ្នាំ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>                                                
                                    </table>
                                    <span class="bold_text">២.ចលនទ្រព្យ</span>
                                    <table class="table-area">
                                        <tr>
                                            <th>ទ្រព្យ</th>
                                            <th>ទី១</th>
                                            <th>ទី២</th>
                                        </tr>
                                        <tr>
                                            <td>ម៉ាក់</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ស៊េរី</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ស្លាក់លេខ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>លេខតួ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>លេខម៉ាស៊ីន</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>ពណ៍</td>
                                            <td></td>
                                            <td></td>
                                        </tr>                                    
                                    </table>
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    ២.៧.១ ភាគី <span class="bold_text"><span class="bold_text">(ខ)</span></span> មិនមានសិទ្ធិធ្វើការបែងចែក ធ្វើអំណោយ ផ្ទេរសិទ្ធិ ឬលក់ដូរ ទ្រព្យដែលដាក់ធានាកម្ចីជាមួយភាគី <span class="bold_text"><span class="bold_text"><span class="bold_text">(ក)</span></span></span> ក្នុងអំឡុងពេលដែលមិនទាន់បានទូទាត់បំណុលគ្រប់ចំនួនជូនភាគី <span class="bold_text"><span class="bold_text"><span class="bold_text">(ក)</span></span></span> នោះឡើយ។
                                    <br/> ២.៧.២ ភាគី <span class="bold_text"><span class="bold_text">(ខ)</span></span> យល់ព្រមប្រគល់ប័ណ្ណកម្មសិទ្ធិ ឬប័ណ្ណសម្គាល់ចលនវត្ថុដែលបានដាក់ធានាកម្ចីជូន ភាគី <span class="bold_text"><span class="bold_text"><span class="bold_text">(ក)</span></span></span> ដើម្បីទុកតម្កល់នៅការិយាល័យរបស់ក្រុមហ៊ុនរបស់ភាគី <span class="bold_text"><span class="bold_text"><span class="bold_text">(ក)</span></span></span> ។
                                    <br/> ២.៨ អំពីអ្នកធានាកម្ចី
                                    <br/> ឈ្មោះ...<span class="bold_text">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span>.ភេទ..<span class="bold_text"> @if(@$loan->guarantors[0]->gender=='female') ស្រី @endif @if(@$loan->guarantors[0]->gender=='male') ប្រុស @endif </span>...សញ្ជាតិខ្មែរ ថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ @$loan->guarantors[0]->dob }} </span>..ប័ណ្ណសម្គាល់លេខ..<span class="bold_text">{{ @$loan->guarantors[0]->external_id }}</span>...ប្រភេទប័ណ្ណសម្គាល់. @if(@$loan->guarantors[0]->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif(@$loan->guarantors[0]->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->guarantors[0]->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif.និងឈ្មោះ..<span class="bold_text">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }}</span>.  ភេទ  <span class="bold_text"> @if(@$loan->guarantors[1]->gender=='female') ស្រី @endif @if(@$loan->guarantors[1]->gender=='male') ប្រុស @endif </span>
                                    សញ្ជាតិខ្មែរថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ @$loan->guarantors[1]->dob }} </span>..ប័ណ្ណសម្គាល់លេខ..<span class="bold_text">{{ @$loan->guarantors[1]->external_id }}</span>.ប្រភេទប័ណ្ណសម្គាល់...@if(@$loan->guarantors[1]->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif(@$loan->guarantors[1]->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->guarantors[1]->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif
                                    ត្រូវជា.<span class="bold_text">{{ @get_client_relationship(@$loan->guarantors[1]->client_relationship_id)->name }}</span>..អាសយដ្ឋានៈ ផ្ទះលេខ........ផ្លូវ...........ក្រុមទី..........ភូមិ...<span class="bold_text"> {{ @Villages::getName(@$loan->guarantors[0]->village_id)->name_kh }} </span>..ឃុំ/សង្កាត់..<span class="bold_text">  {{ @Commune::getName(@$loan->guarantors[0]->commune_id)->name_kh }}  </span>..ស្រុក/ខណ្ឌ/ក្រុង..<span class="bold_text"> {{ @District::getName(@$loan->guarantors[0]->district_id)->name_kh }} </span>.ខេត្ដ/រាជធានី... <span class="bold_text">{{ @Province::getName(@$loan->guarantors[0]->province_id)->name_kh }}</span>...........យល់ព្រមធានាបង់សងប្រាក់ជំនួនឈ្មោះ....{{ $loan->client->first_name }} {{ $loan->client->last_name }}...ដែលបានខកខានបង់សងដោយមូលហេតុណាមួយ ទាំងប្រាក់ដើមទាំងការប្រាក់ និងប្រាក់ពិន័យជូនភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span> ដោយគ្មានលក្ខខណ្ឌ។
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td><span class="bold_text">ប្រការ ៣ : អំពីលក្ខខណ្ឌអវសាន</span></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">៣.១ ក្នុងករណី ភាគី <span class="bold_text">(ខ)</span> ខកខានមិនបានសងប្រាក់តាមលក្ខខណ្ឌ ឬប្រការដែលមានចែងក្នុងកិច្ចសន្យាខ្ចីបរិភោគខាងលើនោះទេ ភាគី<span class="bold_text">(ខ)</span> សុខចិត្ដលក់ ឬអនុញ្ញាតឲ្យ ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> យលទៅលក់នូវទ្រព្យដែលបានដាក់ធានា ដើម្បីយលប្រាក់មកសង ភាគី
                                    <span class="bold_text"><span class="bold_text">(ក)</span></span> វិញឲ្យគ្រប់ចំនួនទាំងអស់រួមមាន ប្រាក់ដើម ការប្រាក់ និងប្រាក់ពិន័យ (ប្រសិនបើមាន) ព្រមទាំងផ្លៃចំណាយជាយថាហេតុផ្សេងៗទៀតរបស់ ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> ទាក់ទងនិងការដោះស្រាយវិវាទដែលកើតចេញពី ឬទាក់ទិននិងកិច្ចសន្យាខ្ចីបរិភោគ ឬទាក់ទងនិងការបង្ខំឲ្យអនុវត្ដកាតព្វកិច្ចរបស់កូនបំណុលនៃកិច្ចសន្យាខ្ចីបរិភោគនេះ ។ ក្នុងករណីលក់ទ្រព្យលក់ទ្រព្យដែលបានដាក់ធានាមិនទាន់គ្រប់ចំនួនសម្រាប់សងបំណុលទេនោះ ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> រក្សាសិទ្ធិទាមទារឲ្យ ភាគី<span class="bold_text">(ខ)</span> សងបំណុលដែលនៅសល់បន្ថែមទៀតរហូតទាល់តែគ្រប់ចំនួនតាមជម្រើសរបស់ ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> នៅក្នុងពេលជាមួយគ្នា ឬដាច់
                                    ដោយឡែកពីគ្នា ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span>មានសិទ្ធិទាមទានូវការសងប្រាក់ជំនួសចំពោះអ្នកធានា ភាគី<span class="bold_text">(ខ)</span> ផងដែរ ។ ក្នុងករណីដែល ភាគី <span class="bold_text">(ខ)</span> មានបំណងគេចវេសមិនចូលខ្លួនដោះស្រាយបំណុល ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> មានសិទ្ធិឲ្យបងប្អូន សាច់ញាតិ ឬអ្នកធានារបស់ ភាគី<span class="bold_text">(ខ)</span> ចេញមុខលក់ទ្រព្យដែលបានដាក់ធានាមកសង ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> វិញឲ្យគ្រប់ចំនួនទាំងអស់រូមមាន ប្រាក់ដើម ការប្រាក់ និងប្រាក់ពិន៏យ (ប្រសិនបើមាន) ។
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">៣.២ ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> និងភាគី<span class="bold_text">(ខ)</span> សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យាខាងលើ ។ ក្នុងរកណីមានការអនុវត្ដន៏ផ្ទុយឬដោយរំលោភបំពាន់លើលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើសត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។
                                រាល់សាហ៊ុយចំណាយទាក់ទងក្នុងការដោះស្រាយលើវិវាទ ជាបន្ទុករបស់ភាគីដែលរំលោភបំពានលើកិច្ចសន្យា ។
                                កិច្ចសន្យានេះធ្វើឡើងដោយស្ម័គ្រចិត្ដរវាង ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> ភាគី<span class="bold_text">(ខ)</span> និងអ្នកធានាកម្ចីដោយគ្មានការបង្ខិតបង្ខំពីភាគីណាមួយឡើយ។
                                កិច្ចសន្យានេះធ្វើឡើងជាំបីច្បាប់ ដែលមួយច្បាប់ដើមតម្គល់នៅ ភាគី<span class="bold_text"><span class="bold_text">(ក)</span></span> មួយច្បាប់ថតចំលងតម្លល់នៅ ភាគី<span class="bold_text">(ខ)</span> និងមួយច្បាប់ថតចំលងទៀតកម្កល់នៅភាគីអ្នកធានាកម្ចី ។
                                កិច្ចសន្យានេះត្រូវមានសុពលភាពចាប់ពីថ្ងៃដែលគូរភាគីបានផ្ដិតមេដៃ និង/ឬុ ចុះហត្ថលេខានេះតទៅ។
                                </td>
                            </tr>
                            <tr>
                                <td>
                                <br/> 
                                <table  style="width:100%;margin-top:-15px"> 
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="text-align:center;height:200px">
                                            <span>ស្នាមមេដៃអ្នកស្នើសុំខ្ចីប្រាក់ ភាគី <span class="bold_text">(ខ)</span></span>
                                            <br/><span style="margin-left:30px;">អ្នកខ្ចី</span> <span style="padding:50px;">អ្នករួមកម្ចី</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ....<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>..</span> <span>ឈ្មោះ....<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>.....</span>
                                        </td>
                                        <td style="width:50%;text-align:center">ស្នាមមេដៃអ្នកធានាកម្ចី
                                            <br/><span style="margin-left:50px;">អ្នកទី១</span> <span style="padding:50px;">អ្នកទី២</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ....<span class="bold_text">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span>...</span> <span>ឈ្មោះ...<span class="bold_text">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }}</span>..</span>
                                        </td>
                                        <td style="text-align:center">
                                            <span>តំណាងអ្នកអោយខ្ចីប្រាក់ ភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span></span>
                                            <br/><span>ហត្ថលេខា និងត្រា</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                           
                                            <br/><span>..............</span>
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
