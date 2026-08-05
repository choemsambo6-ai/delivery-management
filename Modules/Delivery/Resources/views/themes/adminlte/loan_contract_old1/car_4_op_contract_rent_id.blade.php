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

        .main-border{
            width:100%; 
        }
        .main-border .sub-buttom .col-md-4{
            width: 100%;
            height: 265px;
            margin-left:-1px;
            border:1px solid blue;
        }
        .border_span{
            margin-right:-215px;
            border:2px solid black; 
        }
        .sub-buttom .col-md-4 span{
            margin-top:20px
        }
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
                padding-right: 10px;
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:15px;font-weight:bold;
                font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;
            }        
            table tr td{ vertical-align: top;}  
            .table tr th{
                border: 1px solid #000;
            }    
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            
            <table style="width:100%; padding-right:10px">
            <table style="border-bottom: 2px solid #EBA24D;  width: 100%; margin-top: 0px; float: left; margin-bottom: 10px;">
                <tr>
                    <td width="150px">
                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:60%;margin-top:10px;margin-left:15px; margin-bottom: 15px;"/>
                        @endif  
                    </td>
                    <td>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">អង្គការ អង្គររុងរឿង</div>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; font-weight: bold"> {{$company_name_eng}}</div>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; font-weight: bold">Tel: , Email: </div>
                    </td>
                </tr>
            </table>
            <tr>
                <td>

                    <table style="width: 100%;">
                            <tr>
                                <td>
                                <p style="margin-top: 20px;text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:22px;">
                                    <span style="padding-left:110px;">
                                    កិច្ចសន្យាជួលយានយន្ត 
                                    </span>
                                </p>      
                                
                                </td>
                                <td width="130px">
                                    <div style="border:1px solid #000; padding:5px 10px; text-align:left;text-justify: inter-word;font-size:11.9px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        កិច្ចសន្យាលេខ៖ <span class="bold_text">{{ $contract->contract_no}}</span><br>
                                    </div>
                                </td>
                            </tr>
                        </table>
                        
                       
                    <p style="text-align:center;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <label><input type="checkbox"/> រថយន្ត</label> <label><input type="checkbox"/> ម៉ូតូ</label> <label><input type="checkbox"/> ម៉ូតូកង់បី</label>
                    </p>  
                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    រវាង             
                    </p>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                        អង្គការ អង្គររុងរឿង  <span style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        អាសយដ្ឋានផ្លូវជាតិលេខ ៦A ភូមិក្រចាប់ សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ ដែលតំណាងដោយលោក
                        <span class="bold_text">នី តាំងហ៊ី</span> មានតួរនាទី <span class="bold_text">នាយក ប្រតិបត្តិ</span>  ជា <b>ភាគីទទួលបញ្ចាំ</b> តទៅហៅកាត់ថា <b>ភាគី “ក”</b> ។              
                        </span>
                    </p>

                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    និង             
                    </p>

                    
                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    ឈ្មោះ <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                    ភេទ <span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>
                    ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $loan->client->dob }} </span>
                    សញ្ជាតិ <span class="bold_text">ខ្មែរ</span>

                   
                    អត្តសញ្ញាណប័ណ្ណលេខ  <span class="bold_text"> {{ $loan->client->external_id }} </span>  
                   

                    @foreach($loan->client->identifications as $v => $show)
                        @if($show->client_identification_type_id == 2)
                        <input value="2" type="checkbox" checked>សៀវភៅគ្រួសារ 
                        @endif
                        @if($show->client_identification_type_id == 9)
                        <input value="9" type="checkbox" checked>សៀវភៅស្នាក់នៅ 
                        @endif
                        @if($show->client_identification_type_id == 1 )
                        <input value="1" type="checkbox" checked>អត្តសញ្ញាណប័ណ្ណ 
                        @endif
                        @if($show->client_identification_type_id == 3 )
                        <input value="3" type="checkbox" checked>លិខិតឆ្លងដែន 
                        @endif

                        លេខប័ណ្ណសម្គាល់ៈ <span class="bold_text"> {{ $show->identification_value }} </span>
                        
                        ចុះថ្ងៃទី <span class="bold_text">{{ $show->created_date }} </span>

                        @if(!empty($show->description))
                            ផ្សេងៗ <span class="bold_text">{{ $show->description }} </span>
                        @endif 
                    @endforeach

                    លេខទូរស័ព្ទ <span class="bold_text"> {{ $loan->client->mobile }} </span>

                    
                    @foreach($loan->next_of_kins as $key)
                        និងឈ្មោះ <span class="bold_text"> {{ $key->first_name }}  {{ $key->last_name }} </span>
                        ភេទ  <span class="bold_text">  @if($key->gender=='female') ស្រី @else ប្រុស @endif </span>
                        ថ្ងៃខែឆ្នាំកំណើត   <span class="bold_text"> {{ $key->dob }} </span>
                        សញ្ជាតិ <span class="bold_text">ខ្មែរ</span>
                        <!-- ឯកសារអត្តសញ្ញាណ 
                        <input type="checkbox" /> សៀវភៅគ្រួសារ 
                        <input type="checkbox" />សៀវភៅស្នាក់នៅ 
                        <input type="checkbox" />អត្តសញ្ញាណប័ណ្ណ <input type="checkbox" /> -->

                        ផ្សេងៗ <span class="bold_text">{{ $key->note }}</span>
                        លេខប័ណ្ណសម្គាល់ៈ  <span class="bold_text">{{ $key->external_id }}</span> 
                        <!-- ចុះថ្ងៃទី..................................... -->

                        លេខទូរស័ព្ទ  <span class="bold_text">{{ $key->mobile }}</span>
                         ត្រូវជា  
                         <span class="bold_text">
                            @if(!empty($key->client_relationship))
                                {{$key->client_relationship->name}}
                            @endif
                        </span>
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
                        ជា ភាគីអ្នកទទួលជួល តទៅហៅកាត់ថា <span class="bold_text"> ភាគី “ខ” </span>។
                        
                    </p>


                    <p class="bold_text_c" style="text-align:center">
                     ភាគី ”ក” និង ភាគី ”ខ”  បានព្រមព្រៀងអនុវត្តតាមប្រការនានាដូចខាងក្រោម៖
                    </p>

                  

                    <table>
                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> ប្រការ ១ </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">  កម្មវត្ថុនៃកិច្ចសន្យា </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <table class="decription mb-3" border="1" style="width: 100%;">
                                    <thead style="background-color:blue;color:white">
                                        <tr>
                                            <th>បរិយាយ</th>
                                            <th>ព័ត៌មានចលនវត្ថុជួល</th>
                                            <th>បរិយាយ</th>
                                            <th>ព័ត៌មានការជួល</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>ម៉ាក/ប្រភេទ<br></td>
                                            <td> {{ $collateral->vehicles_type }} </td>
                                            <td>តម្លៃឈ្នួលសរុប</td>
                                            <td>USD<br></td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>ស្លាកលេខ/លេខពន្ធនាំចូល<br></td>
                                            <td>{{ $collateral->vehicles_plate }}</td>
                                            <td>ថ្លៃសេវាកម្មជួលយានយន្តប្រចាំខែ<br></td>
                                            <td>USD<br></td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>ឆ្នាំផលិត<br></td>
                                            <td>{{ $collateral->vehicles_year }}</td>
                                            <td>រយៈពេលជួលយានយន្ត<br></td>
                                            <td><br></td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>ព័ណ៌<br></td>
                                            <td>{{ $collateral->vehicles_color }}</td>
                                            <td>គិតចាប់ពីថ្ងៃទី<br></td>
                                            <td><br></td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>លេខម៉ាស៊ីន (Engine Number)<br></td>
                                            <td>{{ $collateral->vehicles_engine }}</td>
                                            <td><br></td>
                                            <td><br></td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>លេខតួ (Frame Number)<br></td>
                                            <td>{{ $collateral->vehicles_frame_number }}</td>
                                            <td><br></td>
                                            <td><br></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        

                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> ប្រការ ២ </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">  លក្ខខណ្ឌក្នុងការជួលបន្ត </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            
                            <td colspan="2">
                            <table class="decription mb-4" border="1" style="width: 100%;">
                                <thead style="background-color:blue;color:white">
                                    <tr>
                                        <th>បរិយាយ</th>
                                        <th>លក្ខខណ្ឌនៃការជួលយានយន្តបន្ត</th>
                                        <th>ស្នាមមេដៃស្តាំអ្នកជួល</th>
                                        <th>ស្នាមមេដៃស្តាំអ្នករួមជួល</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><b>កិច្ចសន្យាជួលបន្ត</b></td>
                                        <td>លើកទី ១</td>
                                        <td rowspan="3"></td>
                                        <td rowspan="3"></td>
                                    </tr>
                                    <tr>
                                        <td>រយៈពេលបន្ត</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ចុះថ្ងៃទី<br></td>
                                        <td><br></td>
                                    </tr>
                                    <tr>
                                        <td><b>កិច្ចសន្យាជួលបន្ត</b></td>
                                        <td>លើកទី ២</td>
                                        <td rowspan="3"></td>
                                        <td rowspan="3"></td>
                                    </tr>
                                    <tr>
                                        <td>រយៈពេលបន្ត</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ចុះថ្ងៃទី</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td><b>កិច្ចសន្យាជួលបន្ត</b></td>
                                        <td>លើកទី ៣</td>
                                        <td rowspan="3"></td>
                                        <td rowspan="3"></td>
                                    </tr>
                                    <tr>
                                        <td>រយៈពេលបន្ត</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>ចុះថ្ងៃទី</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                            </td>
                        </tr>
                        

                        <tr>
                            <td width="90px">
                                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c"> ប្រការ ៣ </span>
                                    </p>
                            </td>
                            <td>
                                <p> <span class="bold_text">ភាគី ”ក”</span> អាចបញ្ឈប់កិច្ចជួលនេះ និងរឹបអូសមកវិញនូវយានយន្តជួលដោយគ្មានលក្ខខណ្ឌបាន ប្រសិនបើចំណុចណាមួយដូចខាងក្រោម (ដែលហៅថា <span class="bold_text">«ព្រឹត្តិការបំពានកិច្ចសន្យា»</span>) បានកើតមានឡើង៖ (ក) <span class="bold_text">ភាគី ”ខ”</span> ខកខានមិនបានបង់ប្រាក់
                                        រយៈពេល ០២ (ពីរ) ខែ ឬ បង់ប្រាក់យឺតយ៉ាវរយៈពេល ០១ សប្តាហ៍ចំនួន ០៣ (បី) ដងជាប់ៗគ្នា, (ខ) <span class="bold_text">ភាគី ”ខ”</span> បំពានលើកាតព្វកិច្ចណាមួយនៃកិច្ចសន្យាជួលនេះ, (គ) <span class="bold_text">ភាគី ”ខ”</span> ធ្វើ ឬខកខានមិនបានធ្វើអំពើណាមួយ ដែលបង្កឱ្យមានការខូចខាតដល់ <span class="bold_text">ភាគី ”ក”</span> និងកេរ្តិ៍ឈ្មោះរបស់ <span class="bold_text">ភាគី ”ក”</span> ឬធ្វើឱ្យប៉ះពាល់ដល់សិទ្ធិកម្មសិទ្ធិរបស់ <span class="bold_text">ភាគី ”ក”</span>លើទ្រព្យជួល, (ឃ) <span class="bold_text">ភាគី ”ខ”</span> បានប្រគល់ត្រឡប់វិញនូវចលនវត្ថុជួលជូន <span class="bold_text">ភាគី ”ក”</span> ។ ក្នុងករណីដូចរៀបរាប់នេះ <span class="bold_text">ភាគី ”ខ”</span> ត្រូវមានកាតព្វកិច្ចបង្វិលយានយន្តជួលមក <span class="bold_text">ភាគី ”ក”</span> វិញដោយគ្មានលក្ខខណ្ឌ ។ ម្យ៉ាងវិញទៀត ករណីតម្លៃយានយន្តជួលដែលនៅសល់នៅលើទីផ្សារ មិនអាចទូទាត់ថ្លៃឈ្នួលនៅសល់ក្នុងកិច្ចសន្យាបាន <span class="bold_text">ភាគី ”ខ”</span> ត្រូវបន្តបង់ប្រាក់សំណងរហូតចប់សព្វគ្រប់ ។

                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="90px"><br/><br/>
                                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c"> ប្រការ ៤ </span>
                                    </p>
                            </td>
                            <td><br/><br/>
                                <p> 
                                <span class="bold_text">ភាគី ”ខ”</span> មិនត្រូវប្រើយានយន្តជួលក្នុងគោលបំណងណាមួយដែលបំពានលើច្បាប់ ឬបទបញ្ញត្តិពាក់ព័ន្ធណាមួយនៅក្នុងប្រទេសកម្ពុជា មិនត្រូវប្រើតាមវិធីដែលបង្កឱ្យមានការធ្វើអ្វីមួយ ដែលអាចប៉ះពាល់ធ្ងន់ធ្ងរដល់កិត្តិយស ឬផលប្រយោជន៍របស់<span class="bold_text">ភាគី ”ក” </span>។ ភាគី ”ខ” មិនត្រូវធ្វើអ្វីមួយ ឬអនុញ្ញាតឱ្យមានការធ្វើអ្វីមួយ ដែលអាចប៉ះពាល់ដល់សិទ្ធិកម្មសិទ្ធិរបស់ 
                                <span class="bold_text">ភាគី ”ក”</span> លើយានយន្តជួល និងមិនត្រូវប្រើប្រាស់ជាប្រាតិភោគ ឬអ្វីផ្សេងទៀតដើម្បីធានាបំណុលណាមួយរបស់<span class="bold_text"> ភាគី ”ខ”</span> ឬរបស់ភាគីទីបីណាមួយឡើយ ។ ករណីយានយន្តជួល ត្រូវបានធ្វើឱ្យបាត់បង់ ខូចខាត បំផ្លិចបំផ្លាញ ឬ កែប្រែ <span class="bold_text">ភាគី ”ខ”</span> នៅតែត្រូវបន្តមានកាតព្វកិច្ចទូទាត់ថ្លៃឈ្នួលនៅសល់រហូតដល់ចប់សព្វគ្រប់ ។

                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c"> ប្រការ ៥ </span>
                                    </p>
                            </td>
                            <td>
                                <p> 
                                    <span class="bold_text">ភាគី “ខ”</span> សន្យាថានឹងយកយានយន្តខាងលើមកបង្ហាញ <span class="bold_text">ភាគី “ក”</span> ដោយគ្មានលក្ខខណ្ឌនៅរៀងរាល់ខែ ពេលមកបង់ប្រាក់ថ្លៃ សេវាជួលយានយន្ត ឬក៏នៅពេលដែលមានការជូនដំណឹងពី <span class="bold_text">ភាគី “ក” </span>។
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> ប្រការ ៦​ </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c"> លក្ខខណ្ឌអវសាន្ត </span>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <ul>
                                        <li><span class="bold_text">ភាគី ”ក”</span> និង <span class="bold_text">ភាគី ”ខ” </span>សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យានានាខាងលើ ។ ក្នុងករណីមានការអនុវត្តផ្ទុយ ឬដោយរំលោភបំពានលើលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើស ត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។ រាល់សោហ៊ុយចំណាយទាក់ទងក្នុងការដោះស្រាយលើវិវាទ ជាបន្ទុករបស់ភាគីដែលរំលោភបំពានលើកិច្ចសន្យា ។ </li>
                                        <li>កិច្ចសន្យានេះត្រូវបានធ្វើឡើង ដោយមានការព្រមព្រៀងពិតប្រាកដ និងដោយសេរី គ្មានការបង្ខិតបង្ខំពីសំណាក់ភាគីណាមួយឡើយ  ហើយមានប្រសិទ្ធភាពអនុវត្តចាប់ពីថ្ងៃដែលបានផ្តិតមេដៃនេះតទៅ ។</li>
                                        <li>កិច្ចសន្យានេះធ្វើឡើង ០១ ច្បាប់ដើម ត្រូវរក្សាទុកនៅ <span class="bold_text">ភាគី “ក”</span> ។</li>
                                    </ul>

                                </p>
                            </td>
                        </tr>

                    </table>


                   
                    
                    <table style="text-align:center;border:1px solid" class="table">
                        <tr>

                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</div>
                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃម្ចាស់រថយន្ត</span></div>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>
                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <div>ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</div>
                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">សាក្សី</span></div>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>
                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <div>ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</div>
                                <div>  <span style="font-family: Khmer OS Muol Light, sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកជួល</span></div>                           
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>
                            </th>
                        </tr> 
                    </table>
                    <br/>
                    <br/>
                    <br/>
                    <br/>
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
