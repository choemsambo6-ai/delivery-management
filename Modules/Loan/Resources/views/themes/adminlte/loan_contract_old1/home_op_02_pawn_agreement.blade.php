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
            height: 323px;
            
        }
        .main-border .main-left{
            width:70%;
            height:100%;
            float:left;
        }
        .main-border .main-right{
            width:29.5%;
            height:304px;
            float:right;
            border:1px solid black;

        }
        .main-border .main-left .sub-top{
            width:100%;
            height: 150px;
            border:1px solid black;
        }
        .main-border .main-left  .sub-buttom{
            width:100%;
            height: 300px;
            margin-top:4.5px;
        }
        .main-border .main-left  .sub-border{
            width:32.8%;
            height:150px;
            float:left;
            border:1px solid black;
        }
        .main-border h5{
            font-weight: 900;
            font-size: 18px;
        }
        .sub-buttom .sub-border .the{
            border-left: 1px solid blue;
            height: 68%;
            margin-left: 86px;
        }
        .sub-buttom .sub-border .why{
            border-bottom:1px solid blue;
        }
        .sub-buttom .sub-border .why p{
            font-weight: 900;
            font-size: 16px;
            padding-top: 10px;
            text-align: center;
        }
        .text {
            border:1px solid black;
        }
        table tr td{ vertical-align: top;}
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:16px !important;
            width: 21cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            background: rgb(204,204,204); 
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
            
            body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:16px !important;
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
        
            
            <table style="width:100%; padding-right:10px">
            
            <table style="border-bottom: 2px solid #EBA24D;  width: 100%; margin-top: 0px; float: left; margin-bottom: 10px;">
                <tr>
                    <td width="150px">
                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:60%;margin-top:10px;margin-left:15px; margin-bottom: 15px;"/>
                        @endif  
                    </td>
                    <td>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">អង្គការ អង្គររុងរឿង</div>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; font-weight: bold"> {{$company_name_eng}}</div>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; font-weight: bold">Tel: , Email: </div>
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
                                កិច្ចសន្យាបញ្ចាំ និងប្រាតិភោគដោយអនុប្បទាន​​​​​​ 
                                </span>
                            </p>      
                            
                            </td>
                            <td width="120px">
                                <div style="text-align:left;text-justify: inter-word;font-size:11.9px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    ជំហានទី <span class="bold_text">{{ $loan->cycle}}</span><br>
                                    លេខកិច្ចសន្យា <span class="bold_text">{{ $loan->client_id}}</span><br>
                                    លេខកូដអតិថិជន <span class="bold_text">{{ $contract->contract_no}}</span>
                                </div>
                            </td>
                        </tr>
                    </table>

                    
                    
                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                    រវាង             
                    </p>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                        អង្គការ អង្គររុងរឿង  <span style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        អាសយដ្ឋានផ្លូវជាតិលេខ ៦A ភូមិក្រចាប់ សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ ដែលតំណាងដោយលោក
                        <span class="bold_text">នី តាំងហ៊ី</span> មានតួរនាទី <span class="bold_text">នាយក ប្រតិបត្តិ</span>  ជា <b>ភាគីទទួលបញ្ចាំ</b> តទៅហៅកាត់ថា <b>ភាគី “ក”</b> ។              
                        </span>
                    </p>
                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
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
                            

                        ជា ភាគីដាក់បញ្ចាំ តទៅហៅកាត់ថា <span class="bold_text"> ភាគី “ខ” </span>។
                        
                    </p>

                    

                    <b>ប្រការ ១	ភាគី “ក” </b>និង <b>ភាគី “ខ” </b>បានព្រមព្រៀងដាក់ និងទទួលបញ្ចាំឬប្រាតិភោគដោយអនុប្បទានដែលមានអត្ដសញ្ញាណ ដូចខាងក្រោម៖
                    </p>
                     
                    <table class="decription mb-2" border="1" style="width: 100%; margin-bottom: 23px !important;float: left;">
                        <thead style="background-color:blue;color:white">
                            <tr>
                                <th>ល.រ</th>
                                <th>ប្រភេទទ្រព្យបញ្ចាំ</th>
                                <th>លេខ</th>
                                <th>ឈ្មោះកម្មសិទ្ធ</th>
                                <th>ចុះថ្ងៃទី</th>
                            </tr>
                        </thead>
                        <tbody align="center">
                            <tr>
                                <td>1</td>
                                <td>{{ $collateral->type_of_collateral_1 }}</td>
                                <td>{{ $collateral->proof_of_ownership_num_1 }}</td>
                                <td>{{ $collateral->collateral_owe }}</td>
                                <td>{{ $collateral->date_of_issue_1 }}</td>
                            </tr>
                        @if(!empty($collateral->type_of_collateral_2))
                            <tr>
                                <td>2</td>
                                <td>{{ $collateral->type_of_collateral_2 }}</td>
                                <td>{{ $collateral->proof_of_ownership_num_2 }}</td>
                                <td>{{ $collateral->collateral_owe }}</td>
                                <td>{{ $collateral->date_of_issue_2 }}</td>
                            </tr>
                        @endif  
                        </tbody>
                       
                    </table>

                    <p style="text-align:left;text-justify: inter-word;font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    ដើម្បីធានាបំណុលៈ 
                    <label>ផ្ទាល់ខ្លួន <input type="checkbox" value="1" @if($collateral->debt_guarantee == 1) checked @endif/></label> 
                    <label>  បញ្ចាំជំនួស  <input type="checkbox" value="2" @if($collateral->debt_guarantee == 2) checked @endif/> </label> 
                   
                   
                 
                    ឲ្យឈ្មោះ <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                    ភេទ <span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>
                    ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $loan->client->dob }} </span>

                    @foreach($loan->next_of_kins as $key)
                        និងឈ្មោះ <span class="bold_text"> {{ $key->first_name }}  {{ $key->last_name }} </span>
                        ភេទ  <span class="bold_text">  @if($key->gender=='female') ស្រី @else ប្រុស @endif </span>
                        ថ្ងៃខែឆ្នាំកំណើត   <span class="bold_text"> {{ $key->dob }} </span>
                        សញ្ជាតិ <span class="bold_text">ខ្មែរ</span>

                        ផ្សេងៗ <span class="bold_text">{{ $key->note }}</span>
                        លេខប័ណ្ណសម្គាល់ៈ  <span class="bold_text">{{ $key->external_id }}</span> 
                    

                        លេខទូរស័ព្ទ  <span class="bold_text">{{ $key->mobile }}</span>
                         ត្រូវជា  
                         <span class="bold_text">
                            @if(!empty($key->client_relationship))
                                {{$key->client_relationship->name}}
                            @endif
                        </span>

                        អាសយដ្ឋានបច្ចុប្បន្នៈ 
                        {{$key->address}}

                        ភូមិ 
                            <span class="bold_text">
                                @if(!empty($key->village))
                                    {{$key->village->name_kh}}
                                @endif
                            </span>

                        ឃុំ/សង្កាត់
                            <span class="bold_text">
                                @if(!empty($key->commune))
                                    {{$key->commune->name_kh}}
                                @endif
                            </span>

                        ក្រុង/ស្រុក/ខណ្ឌ
                            <span class="bold_text">
                                @if(!empty($key->district))
                                    {{$key->district->name_kh}}
                                @endif
                            </span>
                        រាជធានី/ខេត្ត 
                            <span class="bold_text">
                                @if(!empty($key->province))
                                    {{$key->province->name_kh}}
                                @endif
                            </span>
                        ។
                        @endforeach
                 
                    <br/>
                    <table>
                        <tr>
                                <td width="90px">
                                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c"> ប្រការ ២ </span>
                                    </p>
                                </td>
                                <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    ទំហំប្រាក់កម្ចីដែលភាគី <span class="bold_text">ភាគី “ខ”</span>
                                    បានទទួល ត្រូវបានបើកជាសាច់ប្រាក់ផ្ទាល់ និងយល់ព្រមបង់រាល់សោហ៊ុយផ្សេងៗដើម្បីទទួលបាន
                                    ប្រាក់កម្ចី តាមតារាងកាលវិភាគសងប្រាក់ដូចខាងក្រោម ៖

                                    ប្រាក់ចំនួន <span class="bold_text"> {{ number_format($loan->applied_amount,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</span>
                     ជាអក្សរ <span style="font-weight: bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ Loan::show(number_format($loan->applied_amount,0))}} </span>
                      សុពលភាពរយៈពេល
                      <span style="font-weight: bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$loan->loan_term }} វគ្គ ({{ $loan->repayment_frequency }} 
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
                        ?>ម្ដង)</span> </span>
                        
                        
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
                        </span>
                        កម្រៃសេវាបញ្ចេញឥណទាន៖ <span class="bold_text">@if(!empty(@$loan->charges_debur[0]->amount)) {{ @$loan->charges_debur[0]->amount }} @else 0 @endif %</span>
                    សេវារដ្ឋបាលនិងប្រតិបត្ដិការ <span class="bold_text">@if(!empty(@$loan->charges_debur[0]->amount)) {{ @$loan->charges_conllect[0]->amount }} @else 0 @endif %</span>

                    ថ្ងៃ/ខែ/ឆ្នាំខ្ចីប្រាក់ <span class="bold_text">{{ $dateTime->day() }}/{{ $dateTime->fullMonth() }}/{{ $dateTime->year() }}</span>
                      របៀបសងប្រាក់បង់ប្រចាំ  <span class="bold_text">{{ $loan->repayment_frequency }}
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

                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td width="90px">
                                <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c"> ប្រការ ៣ </span>
                                </p>
                            </td>
                            <td>
                                <p style="text-align: justify;text-justify: inter-word;font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    
                                ការបើកជាសាច់ប្រាក់ </label><input type="checkbox"/></label> ម្នាក់ក្នុងចំណោម <b>«ភាគី ខ», </b></label><input type="checkbox"/></label> ទាំងអស់គ្នានៃ <b>«ភាគី ខ»,</b> </label><input type="checkbox"/></label> មានតែឈ្មោះ........................................................នៃ <b>«ភាគី ខ»</b> ។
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
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    
                                    <span>
                                    ករណីដែលភាគី <span class="bold_text">ភាគី “ខ”</span> ខកខានសងប្រាក់មិនបានទាន់ពេលវេលាតាមតារាងកាលវិភាគសងប្រាក់ ភាគី <span class="bold_text">ភាគី “ខ” </span>សុខចិត្ដបង់ប្រាក់ពិន័យ មកក្រុមហ៊ុនដោយ ការពិន័យត្រូវគណនាដូចខាងក្រោម ៖ 
            ករណីដែលភាគី <span class="bold_text">«កូនបំណុល»</span> ខកខានសងប្រាក់ទាន់ពេលវេលាតាមតារាងកាលវិភាគសងប្រាក់ ភាគី<span class="bold_text">«កូនបំណុល»</span> សុខចិត្ដបង់ប្រាក់ពិន័យ រាប់ចាប់ពីថ្ងៃទី ០១ (មួយ) នៃការខកខានសងឡើងទៅ ដោយអត្រាពិន័យត្រូវបានគិតស្មើនឹង ២,០០០ រៀល សម្រាប់ប្រាក់កម្ចីបញ្ចាំត្រឹម ១,០០០ ដុល្លារ ឬ ៥,០០០ រៀលក្នុងមួយកាលវិភាគសងប្រាក់ សម្រាប់ប្រាក់កម្ចីចាប់ពី ១,០០០ ដុល្លារឡើងទៅ ។ 

                                    </span>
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
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                 
                                    <span>
                                    ករណីដែល <span class="bold_text">ភាគី “ខ”</span> បង្វែរសាច់ប្រាក់កម្ចីទៅឱ្យ <span class="bold_text">ភាគី “ក”</span> វិញទាំងអស់ (សងផ្តាច់ឬលោះយកទ្រព្យ មុនកាលកំណត់) ក្រុមហ៊ុនតម្រូវឱ្យបង់ការប្រាក់និងសេវា ០១(មួយ)ខែពេញ ។ ទោះជាអតិថិជនបាន
                ប្រើប្រាស់ រយៈពេលប៉ុន្មានថ្ងៃក៏ដោយ (កិច្ចសន្យានូវមានសុពលភាព)។ <span class="bold_text">ករណីកិច្ចសន្យាផុតកំណត់ៈ</span> យឺតយ៉ាវពី ១-៤ថ្ងៃ ត្រូវបានគិតប្រាក់ពិន័យស្មើនឹងការប្រាក់ ០១ (មួយ) ខែ។ ហើយអតិថិជនអាចស្នើ
                ដាក់បញ្ចាំឬប្រាតិភោគដោយអនុប្បទានជាមួយក្រុមហ៊ុនវិញបាន ក្នុងករណីអតិថិជនគោរពតាមលក្ខខណ្ឌនិងគោលការណ៍របស់ក្រុមហ៊ុន។ យឺតយ៉ាវពី ៤-១៥ថ្ងៃ ត្រូវបានគិតប្រាក់ពិន័យស្មើនឹងការប្រាក់ ០១ 
                (មួយ) ខែ។ ហើយក្រុមហ៊ុនតម្រូវឲ្យអតិថិជនលោះចេញ ដោយមិនអនុញ្ញាតិឲ្យអតិថិជនស្នើដាក់បញ្ចាំឬប្រាតិភោគដោយអនុប្បទានទៀតឡើយ។ យឺតយ៉ាវ លើសពី ១៥ថ្ងៃ ក្រុមហ៊ុននឹងធ្វើការដោះស្រាយតាម
                            និតិវិធីផ្លូវច្បាប់។ រាល់សោហ៊ុយចំណាយក្នុងការដោះស្រាយវិវាទជាបន្ទុករបស់ភាគីដែលល្មើសបំពានកិច្ចសន្យា។

                                    </span>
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
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    ករណីដែល <span class="bold_text">ភាគី “ខ”</span> ខកខានមិនបានបង់ប្រាក់ អ្នកធានា ឬអ្នកស្នងមរតក ដែលហៅកាត់ថាភាគី<span class="bold_text"> «តតិយជន» </span>ត្រូវសងប្រាក់ជំនួស <span class="bold_text">ភាគី “ខ”</span> រហូតដល់ប្រាក់កម្ចីត្រូវបានសងចប់ ។ ករណីនេះ ភាគី<span class="bold_text"> «តតិយជន»</span> ក្លាយទៅជាម្ចាស់បំណុលរបស់ <span class="bold_text">ភាគី “ខ”</span> ហើយ <span class="bold_text">ភាគី “ខ”</span> យល់ព្រមបង្វែរទ្រព្យដាក់បញ្ចាំពី <span class="bold_text">ភាគី “ក”</span> ទៅជាទ្រព្យដាក់បញ្ចាំចំពោះភាគី <span class="bold_text">«តតិយជន»</span> វិញ និងយល់ព្រមឱ្យ <span class="bold_text">ភាគី “ក”</span> ប្រគល់ឯកសារកម្មសិទ្ធិនៃទ្រព្យដាក់បញ្ចាំនោះ ទៅឱ្យភាគី <span class="bold_text">«តតិយជន»</span> ដើម្បីយកទៅរក្សាទុកគ្រប់គ្រង និងចាត់ចែងតាមវិធីណាមួយដែលស្របតាមផ្លូវច្បាប់ ។ 
                                    </span>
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
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    ក្នុងករណីដែល <span class="bold_text">ភាគី “ខ”</span> យកទ្រព្យដាក់បញ្ចាំដែលជាប់ពាក់ព័ន្ធនឹងអំពើចោរកម្ម ឬអំពើឆបោក <span class="bold_text">ភាគី “ក”</span> មានសិទ្ធិក្នុងការចាត់វិធានការណ៍ទៅតាមនីតិវិធីច្បាប់ ហើយ <span class="bold_text">ភាគី “ខ”</span> ត្រូវធានាអះអាងថា ខ្លួនពិតជាម្ចាស់កម្មសិទ្ធិស្របច្បាប់នៃទ្រព្យដែលដាក់បញ្ចាំពិតប្រាកដមែន ។ កិច្ចសន្យាដាក់បញ្ចាំមានរយៈពេលយ៉ាងយូរ ៤ ខែ (ចាប់ពីកាលបរិច្ឆេទដាក់បញ្ចាំ) និងអាចបន្តសុពលភាពបាន ។                        
                                    </span>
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
                              
                            <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <span>
                                អ្នកដាក់ទ្រព្យ ឬ <span class="bold_text">ភាគី “ខ”</span> ត្រូវបង្ហាញកិច្ចសន្យាដាក់បញ្ចាំដោយផ្ទាល់ ឬធ្វើលិខិតប្រគល់សិទ្ធិស្របច្បាប់ឱ្យបុគ្គលណាមួយជំនួសនៅពលដែលលោះទ្រព្យរបស់ខ្លួន ។ ក្នុងករណី <span class="bold_text">ភាគី “ខ”</span> បានធ្វើបាត់កិច្ចសន្យាដាក់បញ្ចាំ <span class="bold_text">ភាគី “ខ”</span> ត្រូវជូនដំណឹងជាបន្ទាន់មក<span class="bold_text"> ភាគី “ក”</span>ឬមកដល់ទីកន្លែងទទួលដាក់បញ្ចាំ ។ រាល់ការផ្លាស់ប្តូរព័ត៌មានណាមួយនៅក្នុងកិច្ចសន្យាដាក់បញ្ចាំ <span class="bold_text">ភាគី “ក”</span>  និង <span class="bold_text">ភាគី “ខ”</span> ត្រូវជូនដំណឹងឱ្យគ្នាទៅវិញទៅមកជាបន្ទាន់ ។                        </span>
                            </p>
                            </td>
                        </tr>


                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ៩ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    ករណី<span class="bold_text">«កូនបំណុល»</span> គេចវេះមិនព្រមសងបំណុល <span class="bold_text">«ម្ចាស់បំណុល»</span> នឹងជូនដំណឹងអញ្ជើញ ឲ្យចូលខ្លួនមកដោះស្រាយបំណុល ព័ត៌មាននេះ អាចនឹងត្រូវបិទផ្សាយនៅទីសាធារណៈដែលរួមមានលំនៅដ្ឋាន ស្នាក់ការភូមិ ឃុំ កន្លែងធ្វើការរបស់<span class="bold_text">«កូនបំណុល»</span>ឬផ្សព្វផ្សាយតាមប្រព័ន្ធព័ត៌មានសង្គមនានាជាដើម (ដោយមានភ្ជាប់រូបថត ឬអត្តសញ្ញាណអ្នកខ្ចីប្រាក់ផងដែរ) ។ ប្រសិនបើនៅតែមិន បង្ហាញខ្លួនការអនុវត្តន៍តាមផ្លូវច្បាប់ជាធរមាននឹងត្រូវធ្វើឡើងជាបន្តបន្ទាប់។                       
                                </span>
                                </p>
                            </td>
                        </tr>
                       
                        <tr>
                            <td width="90px"><br/><br/>
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <span class="bold_text_c">ប្រការ ១០ </span>
                                     
                                    </p>
                            </td>
                            <td><br/><br/>
                            <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                   
                                    <span>
                                    <span class="bold_text" style="height: 100px">ភាគី “ក”</span> អាចបញ្ឈប់កិច្ចសន្យាដាក់បញ្ចាំនេះ និងអាចរឹបអូសនូវទ្រព្យដាក់បញ្ចាំឬជាទ្រព្យដាច់ដោយគ្មានលក្ខខណ្ឌបាន ប្រសិនបើចំណុចណាមួយដូចខាងក្រោម (ដែលហៅថា <span class="bold_text">«ព្រឹត្តិការបំពានកិច្ចសន្យា»</span>) បានកើតមានឡើង៖ (ក) <span class="bold_text">ភាគី “ខ”</span>ខកខានមិនបានសងប្រាក់សំណងរយៈពេល ០២ (ពីរ) ខែឬ បង់ប្រាក់យឺតយ៉ាវរយៈពេល ០១ សប្តាហ៍ក្នុងមួយកាលវិភាគសងចំនួន ០៣ (បី) ដងជាប់ៗគ្នាក្នុងមួយកិច្ចសន្យា, (ខ) <span class="bold_text">ភាគី “ខ”</span> បំពានលើកាតព្វកិច្ចណាមួយនៃកិច្ចសន្យាដាក់បញ្ចាំ, (គ)<span class="bold_text"> ភាគី “ខ”</span> ធ្វើ ឬខកខានមិនបានធ្វើអំពើណាមួយ ដែលបង្កឱ្យមានការខូចខាតដល់ <span class="bold_text">ភាគី “ក”</span> និងកេរ្តិ៍ឈ្មោះរបស់ <span class="bold_text">ភាគី “ក”</span> ឬធ្វើឱ្យប៉ះពាល់ដល់សិទ្ធិកម្មសិទ្ធិរបស់ <span class="bold_text">ភាគី “ក”</span> លើទ្រព្យដាក់បញ្ចាំ ។ ម្យ៉ាងវិញទៀត ករណីតម្លៃទ្រព្យដាក់បញ្ចាំឬប្រាតិភោគដោយអនុប្បទាន ដែលនៅសល់នៅលើទីផ្សារ មិនអាចទូទាត់ថ្លៃដែលនៅសល់ក្នុងកិច្ចសន្យាបាន <span class="bold_text">ភាគី “ខ”</span> ត្រូវបន្តបង់ប្រាក់សំណងរហូតចប់សព្វគ្រប់ ។                       
                                </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ១១ </span>
                                   
                                </p>
                            </td>
                            <td>
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    ករណីដែល <span class="bold_text">ភាគី “ខ”</span> បំពានកិច្ចសន្យាដូចបានរៀបរាប់ក្នុង ប្រការ ៨ កិច្ចសន្យាទិញ-លក់យានយន្ត ឬលិខិតផ្ទេរសិទ្ធិអចលនវត្ថុនឹងមានសុពលភាពចាប់ពីថ្ងៃខកខានមិនបានសងប្រាក់សំណង ។                   
                                    </span>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ១២ </span>
                                   
                                </p>
                            </td>
                            <td>
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                   
                                    <span>
                                    បន្ទាប់ពី <span class="bold_text">ភាគី “ខ”</span>បានបំពេញកាតព្វកិច្ចក្នុងការបង់ប្រាក់កម្ចីតាមកាលវិភាគសងប្រាក់ចប់សព្វគ្រប់ <span class="bold_text">ភាគី “ក”</span> មានកាតព្វកិច្ចក្នុងការប្រគល់ទ្រព្យបញ្ចាំនេះ ជូន <span class="bold_text">ភាគី “ខ”</span> ដោយស្របច្បាប់។                    
                                    </span>
                                </p>
                            </td>
                        </tr>

  

                        <tr>
                            <td width="90px">
                                <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span class="bold_text_c">ប្រការ ១៣ </span>
                                </p>
                            </td>
                            <td>
                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>
                                    <span class="bold_text">ភាគី “ក”</span> និង <span class="bold_text">ភាគី “ខ”</span> សន្យាគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការនៃ ខ សន្យានានាខាងលើ ។ ក្នុងករណីមានការអនុវត្តផ្ទុយ ឬដោយរំលោភបំពានលើលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើស ត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។ រាល់សោហ៊ុយចំណាយទាក់ទងក្នុងការដោះស្រាយលើវិវាទ ជាបន្ទុករបស់ភាគីដែលរំលោភបំពានលើកិច្ចសន្យា ។ កិច្ចសន្យានេះត្រូវបានធ្វើឡើង ដោយមានការព្រមព្រៀងពិតប្រាកដ និងដោយសេរី គ្មានការបង្ខិតបង្ខំពីសំណាក់ភាគីណាមួយឡើយ  ហើយមានប្រសិទ្ឋភាពអនុវត្តចាប់ពីថ្ងៃដែលបានផ្តិតមេដៃនេះតទៅ ។                    
                                    </span>
                                </p>
                            </td>
                        </tr>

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
                            <td colspan="2">

                                <table border="1" class="footer-print" style="width: 100%; margin-top: 20px">
                                    <tr>
                                        <td colspan="6">
                                            <p  style="padding-top:17px; font-size:14px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                                ស្នាមមេដៃ និងឈ្មោះ ភាគីដាក់បញ្ចាំ ឬ «ភាគី ខ»
                                                
                                            </p>

                                            <p style="text-align:center">
                                            <br/><br/><br/><br/>
                                            <span class="bold_text">  {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                                                @if(!empty($loan->next_of_kins[0]->first_name)) <span class="bold_text" style="margin-left: 20px;">  {{ $loan->next_of_kins[0]->first_name }} {{ $loan->next_of_kins[0]->last_name }} </span> @endif

                                            </p>
                                            
                                            
                                        </td>
                                        <td rowspan="3" colspan="2" width="33%">
                                            <p  style="margin-top:10px; font-size:17px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                                ភាគីទទួលបញ្ចាំ ឬ «ភាគី ក»
                                                <br/>
                                                ហត្ថលេខា និងឈ្មោះ

                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" width="25%">
                                            <p  style="font-size:17px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                                អ្នកដាក់ទ្រព្យធានាជំនួស
                                            </p>
                                            
                                        </td>
                                        <td colspan="2" width="25%">
                                            <p  style="font-size:17px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                                អ្នកធានា
                                            </p>
                                        </td>
                                        <td colspan="2" width="25%">
                                            <p  style="font-size:17px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                            សាក្សី
                                            </p>    
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><br/><br/><br/><br/><br/><br/></td>
                                        <td><br/><br/><br/><br/><br/><br/></td>
                                        <td colspan="2" align="center">
                                            <br/><br/><br/><br/>
                                            <span class="bold_text">@if(!empty($loan->guarantors[0]->first_name)) {{$loan->guarantors[0]->first_name}} {{$loan->guarantors[0]->last_name}} @endif</span>
                                        </td>
                                        <td><br/><br/><br/><br/><br/><br/></td>
                                        <td><br/><br/><br/><br/><br/><br/></td>
                                    </tr>
                                </table>

                            </td>
                        </tr>

                            <tr>
                                <td colspan="2">
                                    <table width="50%" style="float: right; text-align: center; margin-top: 20px">
                                        <tr>
                                            <td>
                                            <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            បានឃើញនិងបញ្ជាក់ថា : ស្នាមមេដៃស្ដាំខាងលើនេះពិតជារបស់ភាគី<span class="bold_text">«ខ»</span> ពិតប្រាកដមែន ។ ទ្រព្យសម្បត្ដិ ដូចខាងលើពុំមានពាក់ព័ន្ធនឹងបញ្ហាអ្វីឡើយ ហើយភាគី<span class="bold_text">«ខ»</span> បានយល់ព្រមដាក់បញ្ចាំកម្ចីឬប្រាតិភោគដោយអនុប្បទានឱ្យក្រុមហ៊ុន អិលស៊ីឌីស៊ីឃែស  ពិតប្រាកដមែន ។                             
                                            </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    ថ្ងៃទី...................ខែ...................ឆ្នាំ................... 
                                                </p>
                                            
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                មេភូមិ............................................
                                                </p>
                                            
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size:17px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                                ហត្ថលេខា
                                                </p>

                                                <br/><br/><br/><br/><br/><br/><br/><br/>
                                            
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                        
                    </table>


               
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
