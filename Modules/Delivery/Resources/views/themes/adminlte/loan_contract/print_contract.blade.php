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
                        កិច្ចសន្យាខ្ចីប្រាក់                    
                    </p>
                    <p style="float:right;padding-right:10px;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-40px;">លេខកិច្ចសន្យា: {{ $contract->contract_no }}</p>

                    <p style="text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ធើ្វនៅថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                
                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                        រវាង             
                    </p>

                    <p style="text-align:left;text-align: justify;text-justify: inter-word;padding-right:15px;font-size:20px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        ១. ភាគីឲ្យខ្ចីចង់ការប្រាក់ៈ ក្រុមហ៊ុន <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">{{$company_name}}</span> ដែលមានអាស្រ័យដ្ឋានធ្វើអាជីវកម្មស្ថិតនៅ  <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ផ្ទះលេខ ផ្លូវជាតិលេខ៦A ភូមិក្រចាប់ សង្កាត់អាចារ្យលាក់ ក្រុងស្ទឹងសែន ខេត្ដកំពុងធំ</span> ។ តំណាងពេញច្បាប់ដោយលោក <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">វង់ ថាន</span>
                        តួនាទីជា នាយកប្រត្ដិបត្ដិ ក្រុមហ៊ុន។ <span class="bold_text">តទៅនេះហៅកាត់ថាភាគី (ក)</span>។ កិច្ចសន្យានេះធ្វើឡើង ផ្អែកតាមការស្ម័គ្រចិត្ដនៃភាគីទាំងសង្ខាង និងប្រើប្រាស់ជាឯកសារផ្លូវច្បាប់។
                    </p>
                    <p style="margin-top:-10px;text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">
                        និង
                    </p>
                    <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        ២. ភាគីអ្នកខ្ចីប្រាក់ ឈ្មោះលោក/លោកស្រី <span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span> ភេទ <span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span> ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $loan->client->dob }} </span> អត្តសញ្ញាណប័ណ្ណលេខ <span class="bold_text"> {{ $loan->client->external_id }} </span> ។ ទំនាក់ទំនងបណ្តាញសង្គម
                        Facebook: <span class="bold_text"> {{ $loan->client->facebook }} </span>  ទូរសព្ទលេខ <span class="bold_text"> {{ $loan->client->mobile }} </span>  ។ និងអ្នករួមខ្ចីប្រាក់ ឈ្មោះលោក/លោកស្រី <span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }} </span> ភេទ <span class="bold_text">@if(@$loan->next_of_kins[0]->gender=='female') ស្រី @endif @if(@$loan->next_of_kins[0]->gender=='male') ប្រុស @endif </span> ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ @$loan->next_of_kins[0]->dob }} </span>អត្តសញ្ញាណប័ណ្ណលេខ <span class="bold_text"> {{ @$loan->next_of_kins[0]->external_id}} </span>
                        មុខរបរ  <span class="bold_text"> {{ @Profession::getName(@$loan->next_of_kins[0]->profession_id)->name }} </span> ។ ទំនាក់ទំនងបណ្តាញសង្គម Facebook: <span class="bold_text"> {{ @$loan->next_of_kins[0]->facebook }} </span>
                        ទូរសព្ទលេខ <span class="bold_text"> {{ @$loan->next_of_kins[0]->mobile }} </span> ទីលំនៅបច្ចុប្បន្នផ្ទះលេខ  ភូមិ <span class="bold_text"> {{ Villages::getName(@$loan->client->village_id)->name_kh }} </span> ឃុំ/សង្កាត់ <span class="bold_text">  {{ Commune::getName($loan->client->commune_id)->name_kh }}  </span> ស្រុក/ខ័ណ្ឌ <span class="bold_text"> {{ District::getName($loan->client->district_id)->name_kh }} </span> ខេត្ត/ក្រុង <span class="bold_text"> {{ Province::getName(@$loan->client->province_id)->name_kh }} </span>។  ដែលតទៅនេះហៅថា<span class="bold_text">ភាគី (ខ)</span> ។
                    <br/>
                        ៣. អ្នកធានា <span class="bold_text">ភាគី(ខ)</span>: ឈ្មោះលោក/លោកស្រី  {{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }} ភេទ <span class="bold_text">@if(@$loan->guarantors[0]->gender=='female') ស្រី @endif @if(@$loan->guarantors[0]->gender=='male') ប្រុស @endif</span> ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text">{{ @$loan->guarantors[0]->dob }}</span> អត្តសញ្ញាណប័ណ្ណលេខ {{ @$loan->guarantors[0]->external_id }} មុខរបរ {{ @Profession::getName(@$loan->guarantors[0]->profession_id)->name }}
                        ទូរសព្ទលេខ {{ @$loan->guarantors[0]->mobile }} និងអ្នករួមធានា <span class="bold_text">ភាគី(ខ)</span>: ឈ្មោះលោក/លោកស្រី <span class="bold_text">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }} </span> ភេទ <span class="bold_text">@if(@$loan->guarantors[0]->gender=='female') ស្រី @endif @if(@$loan->guarantors[0]->gender=='male') ប្រុស @endif</span> ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text">{{ @$loan->guarantors[1]->dob }}</span> អត្តសញ្ញាណប័ណ្ណលេខ {{ @$loan->guarantors[1]->external_id }} មុខរបរ {{ @Profession::getName(@$loan->guarantors[1]->profession_id)->name }} 
                        អត្តសញ្ញាណប័ណ្ណលេខ   ទីលំនៅបច្ចុប្បន្នផ្ទះលេខ   ភូមិ <span class="bold_text"> {{ @Villages::getName(@$loan->guarantors[1]->village_id)->name_kh }} </span> ឃុំ/សង្កាត់ <span class="bold_text">  {{ @Commune::getName(@$loan->guarantors[1]->commune_id)->name_kh }}  </span> ស្រុក/ខ័ណ្ឌ <span class="bold_text"> {{ @District::getName(@$loan->guarantors[1]->district_id)->name_kh }} </span> ខេត្ត/ក្រុង <span class="bold_text"> {{ @Province::getName(@$loan->guarantors[1]->province_id)->name_kh }} </span>  ។ 
                        តទៅនេះហៅកាត់ថា <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ភាគី (គ) </span>ជាអ្នកធានាខ្ចីប្រាក់ ។ យើងខ្ញុំសូមធានាលើបំណុលចំនួន <span class="bold_text"> {{ number_format($loan->applied_amount,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</span> ជាអក្សរ <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ Loan::show(number_format($loan->applied_amount,0))}} </span> អោយឈ្មោះ <span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span> និងឈ្មោះ <span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }} </span> ប្រសិនបើ<span class="bold_text">ភាគី(ខ)</span>មិនបានសង់ប្រាក់តាមកិច្ចសន្យាខ្ចីប្រាក់លេខ <span class="bold_text">{{ $contract->contract_no }} </span> ដោយប្រការណាមួយនោះ យើងខ្ញុំសូមធានាចេញសងបំណុលនេះជំនួសទាំងស្រុងដោយគ្មានលក្ខខ័ណ្ឌ។ ក្នុងករណីសងមិនទាន់គ្រប់ចំនួនត្រូវបន្ដកាតព្វកិច្ចសងរហូតគ្រប់ចំនួន។  យើងខ្ញុំសុខចិត្ដទទួលខុសត្រូវចំពោះមុខច្បាប់ក្នុងករណីដែលយើងខ្ញុំមិនអនុវត្ដតាមសន្យាព្រមព្រៀងធានា។
                    </p>

                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:17px;">
                        ភាគីទាំងសង្ខាងនៃកិច្ចសន្យាបានព្រមព្រៀងគោរពតាមលក្ខខណ្ឌដូចខាងក្រោមៈ                
                    </p>
                    <p style="padding-right:15px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;float:left">ប្រការ ១ ៖ </span>
                    </p>
                    <p style="text-align: justify;text-justify: inter-word;padding-right:15px;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        ភាគី(ក) យល់ព្រមទទួលទ្រព្យបញ្ចាំពីភាគី (ខ)  រីឯភាគី(ខ)យល់ព្រមដាក់ទ្រព្យបញ្ចាំជាមួយភាគី(ក) ដោយគោរពទៅតាមលក្ខខណ្ឌដែលបានព្រៀងគ្នាដូចតទៅនេះ៖
                    </p>
                    
                    <p style="margin-top:-10px;padding-left:30px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">                       
                        <span>1. ថ្ងៃ/ខែ/ឆ្នាំខ្ចីប្រាក់ {{ $dateTime->day() }}/{{ $dateTime->fullMonth() }}/{{ $dateTime->year() }}</span>
                        <br/>
                        <span>2. ភាគី(ខ) បានខ្ចីប្រាក់ចំនួន  <span class="bold_text"> {{ number_format($loan->applied_amount,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</span> ជាអក្សរ <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ Loan::show(number_format($loan->applied_amount,0))}} </span></span>
                        <br/>
                        <span>3. សុពលភាពរយៈពេល <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$loan->loan_term }} វគ្គ ({{ $loan->repayment_frequency }} 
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
                        <br/>
                        <span>4. ឯកភាពជ្រើសរើសរបៀបសងប្រាក់បង់ប្រចាំ<span class="bold_text">{{ $loan->repayment_frequency }}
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
                       
                        នៅការិយាល័យក្រុមហ៊ុន{{$company_name}} សាខាកំពង់ធំ។</span>                      
                        <br/><span>5. អត្រាការប្រាក់៖ <span class="bold_text"> 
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
                        <!-- ជាអក្សរ (<span class="bold_text">{{ Loan::show(number_format(@$loan->charges_conllect[0]->amount,0)) }} ភាគរយ</span>) -->
                        <!-- ជាអក្សរ (<span class="bold_text">{{ Loan::show(number_format(@$loan->charges_debur[0]->amount,0))}} ភាគរយ </span>) -->
                        <br/><span>6. កម្រៃសេវាបញ្ចេញឥណទាន៖ <span class="bold_text"> {{ @$loan->charges_debur[0]->amount }}% </span> សេវារដ្ឋបាលនិងប្រតិបត្ដិការ   <span class="bold_text">{{ @$loan->charges_conllect[0]->amount }} %</span> ។</span>
                        <?php
                        $i = 7;
                       
                         $collateral=DB::table("loan_collateral")
                        ->join("loan_collateral_types","loan_collateral_types.id","loan_collateral.loan_collateral_type_id")
                        ->select("loan_collateral_types.name as collateral_type_name","loan_collateral.value","loan_collateral.collateral_owe","loan_collateral.created_at","loan_collateral.collateral_number")
                        ->where("loan_id",$loan->id)->where("status","active")->get();?>
                        @foreach($collateral as $row)
                        <p style="margin-top:-10px;padding-left:30px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $i++ }}.ទ្រព្យតម្គល់/បញ្ញើរ  <span class="bold_text"> {{ @$row->collateral_type_name }} </span> លេខទ្រព្យដាក់បញ្ចាំ  <span style="font-weight: bold;"> {{ @$row->collateral_number }} </span>  ម្ចាស់កម្មសិទ្ធ  <span style="font-weight: bold;">{{ @$row->collateral_owe }}</span> </p>
                        @endforeach
                    </p> 

                    <p style="margin-top:-10px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រការ ២ ៖ </span>ភាគី(ខ)ឯកភាពយល់ព្រមនូវវិធានផ្សេងៗចំពោះករណីដូចខាងក្រោម៖ 
                    </p>
                    <p style="margin-top:-10px;padding-left:30px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span>២.១.ករណីយឺតយ៉ាវក្នុងការសងប្រាក់ ឬមិនបានបង់ការប្រាក់ ភាគី(ខ)សុខចិត្តបង់ ប្រាក់ពិន័យ មួយថ្ងៃ <span class="bold_text">{{ @$loan->charges_penalty[0]->amount }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif({{ Loan::show(number_format(@$loan->charges_penalty[0]->amount,0))}})</span> ករណីលើសពី៥ថ្ងៃទៅគឺ ៥% (ប្រាំភាគរយ) លើចំនួនទឹកដែលយឺតយ៉ាវត្រូវបង់ជូន ភាគី(ក) ។</span>     
                        <br/><span>២.២.​ករណីភាគី(ខ)គេចវេះមិនព្រមសងបំណុលភាគី(ក)នឹងជូនដំណឹងអញ្ជើញភាគី(ខ)ឲ្យចូលខ្លួនមកដោះស្រាយបំណុលព័ត៌ មាននេះអាចនឹងត្រូវបិទផ្សាយនៅទីសាធារណៈដែលរួមមានលំនៅដ្ឋានស្នាក់ការភូមិ ឃុំ ស្រុកខេត្ត/ក្រុង កន្លែងប្រកបអាជីវកម្ម កន្លែងធ្វើការរបស់ភាគី(ខ)ឬផ្សព្វផ្សាយតាមប្រព័ន្ធព័ត៌មានសង្គមនានាដូចជាកាសែត ហ្វេសប៊ុក ជាដើម (ដោយមានភ្ជាប់រូបថតឬអត្តសញ្ញាណអ្នកខ្ចីប្រាក់ផងដែរ)។ប្រសិនបើនៅតែមិនបង្ហាញខ្លួនការអនុវត្តន៍តាមផ្លូវច្បាប់ជាធរមាននឹងត្រូវធ្វើឡើងជាបន្តបន្ទាប់ ។</span>
                        <br/><span>២.៣.ករណីបង់ផ្ដាច់</span>
                            <br/><span style="margin-left:20px;"><span style="font-weight:bold;font-size:20px;">.</span> ការបង់ផ្ដាច់មុនកាលកំណត់</span>
                            <br/><span style="margin-left:35px;">-  ឥណទានប្រចាំថ្ងៃ៖    ប្រើប្រាស់តិចជាង ៥០%នៃរយៈពេលកាលវិភាគ ពិន័យ១០% និង ប្រើប្រាស់ច្រើនជាង ៥០%ពិន័យ៨%</span>
                            <br/><span style="margin-left:35px;">-  ឥណទានប្រចាំសប្ដាហ៍៖    ប្រើប្រាស់តិចជាង ៥០%នៃរយៈពេលកាលវិភាគ ពិន័យ១០% និង ប្រើប្រាស់ច្រើនជាង ៥០%ពិន័យ៨%</span>
                            <br/><span style="margin-left:35px;">-  ឥណទានប្រចាំខែ៖    ប្រើប្រាស់តិចជាង ៥០%នៃរយៈពេលកាលវិភាគ ពិន័យ៨% និង ប្រើប្រាស់ច្រើនជាង ៥០%ពិន័យ៦%</span>
                            <br/><span style="margin-left:20px;"><span style="font-weight:bold;font-size:20px;">.</span> កម្រៃបុនហិរញ្ញប្បទាន (Top-up-Loan) 5% (ភាគរយ)</span>
                    </p>

                    <p style="margin-top:-10px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;">ប្រការ ៣ ៖</span> ភាគី(ខ) ធានាថាទ្រព្យដែលដាក់បញ្ចាំជាទ្រព្យផ្ទាល់ខ្លួនមិនមានពាក់ព័ន្ធនឹងអំពើឆរបោក ឬជាទ្រព្យ ក្លែងបន្លំឡើយ។ បើមានបញ្ហាអំពីទ្រព្យបញ្ចាំឬការមិនគោរពកិច្ចសន្យាខ្ចីប្រាក់ខាងលើភាគី(ខ) សុខចិត្តទទួល ខុសត្រូវសងប្រាក់ និងទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន។
                    </p>
                    <p style="margin-top:-10px;padding-left:50px;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                           <span>៣.១.</span>    <span style="text-align: justify;text-justify: inter-word;">ភាគី(ក)មានសិទ្ធិគ្រប់គ្រាន់ក្នុងការបញ្ចប់កិច្ចសន្យាមុនកាលកំណត់ក្នុងករណីដែលភាគី(ខ)មិនអនុវត្ដបានពេញលេញ តាមប្រការនានាដែលមានចែងខាងលើដោយតម្រូវឲ្យភាគី(ខ)បង់ប្រាក់ត្រឡប់មកក្រុមហ៊ុនវិញទាំងប្រាក់ដើមការប្រាក់ និងប្រាក់ពិន័យរហូតដល់ចប់កិច្ចន្យា។</span>
                        <br/><span>៣.២.</span>    <span style="text-align: justify;text-justify: inter-word;">ករណីភាគី(ខ) មានការយឺតយ៉ាវឬខកខានក្នុងការសងប្រាក់ ឬមិនបានបង់ការប្រាក់តាមកាលកំណត់ដោយមូលហេតុណាក៏ដោយភាគី(ខ)សុខចិត្តឲ្យភាគី(ក)លក់ទ្រព្យដែលបានដាក់បញ្ចាំដើម្បីយកប្រាក់មកសងបំណុលដែលជំពាក់ទាំង ស្រុងរួមទាំងប្រាក់ដើមប្រាក់ការ ថ្លៃសេវានិងប្រាក់ពិន័យផ្សេងៗទៀត។ បន្ទាប់ពីការទូទាត់បំណុលសងជូន ភាគី(ខ) រួចទាំង ស្រុងហើយ បើសល់ប្រាក់ពីការទូទាត់នឹងត្រូវប្រគល់ជូន ភាគី(ខ)វិញ។ក្នុងករណីការទូទាត់សងមិនទាន់គ្រប់ចំនួនភាគី(ខ) មានកាតព្វកិច្ចសងបំណុលដែលនៅសេសសល់បន្ថែមរហូតទាល់តែគ្រប់ចំនួន ។ ភាគី(ក) មិនទទួលខុសត្រូវលើតម្លៃនៃទ្រព្យដែលបានលក់នោះឡើយ។ </span>
                        <br/><span class="bold_text">បញ្ជាក់៖</span>   <span style="text-align: justify;text-justify: inter-word;">គ្មានភាគីដទៃណាមួយ រួមទាំងកូនបំណុលផងមានសិទ្ធិរារាំង ភាគី (ក) មិនឲ្យលក់ឡាយឡុង ទ្រព្យ ដាក់បញ្ចាំដូចបានរៀបរាប់ខាងលើឡើយ។ ប្រសិនបើមិនទាន់សងគ្រប់ទេ ភាគី(ខ)ត្រូវបន្ដកាតព្វកិច្ចសងបំណុលដែលនៅ សល់បន្ថែម ទៀតរហូត ទាល់តែ គ្រប់ចំនួន។</span>
                    </p>

                    <p style="margin-top:-10px;text-align: justify;text-justify: inter-word;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;">ប្រការ ៤ ៖</span> ភាគីទាំងសង្ខាងត្រូវសន្យាគោរពយ៉ាងខ្ជាប់ខ្ជួននូវរាល់ប្រការខាងលើនៃកិច្ចសន្យា។ ក្នុងករណីមាន
                        ការអនុវត្តន៍ផ្ទុយ ឬរំលោភលក្ខខណ្ឌណាមួយនៃកិច្ចសន្យា ភាគីដែលល្មើសសុខចិត្តទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន 
                        ហើយរាល់សោហ៊ុយចំណាយក្នុងការដោះស្រាយវិវាទតាមផ្លូវច្បាប់ជាបន្ទុករបស់ភាគីដែលរំលោភបំពានកិច្ចសន្យា។ 
                    </p>

                    <p style="margin-top:-10px;text-align: justify;text-justify: inter-word;text-align:left;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="font-weight: bold;">ប្រការ ៥ ៖</span>  អ្នកខ្ចីប្រាក់ អ្នករួមខ្ចីប្រាក់ និងអ្នកធានា អ្នករួមធានា ត្រូវបានអាន យល់ដឹង និងព្រមទទួលនូវលក្ខខណ្ឌ
                        ទាំងឡាយដែលមានចែងក្នុងកិច្ចសន្យាទទួលប្រាតិភោគដោយអនុប្រទាននិងព្រមចុះផ្តិតមេដៃទុកជាភស្តុតាង។
                    </p>
                    <p style="margin-top:-10px;font-weight: bold;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span>កិច្ចសន្យានេះត្រូវបានធ្វើឡើងជាពីរច្បាប់ដើម ជាភាសាខ្មែរដោយរក្សាទុកនៅភាគីទាំងពីរម្នាក់មួយច្បាប់ដើម។</span>                    
                        <br/><span>ឯកសារនេះមានសុពលភាពនិងប្រសិទ្ធភាពចាប់ពីថ្ងៃផ្តិតមេដៃនេះតទៅ ៖</span>
                    </p>

                </td>
            </tr>   
            <tr>
                <td style="padding:10px;">
                    <table style="text-align:center;border:1px solid" class="table table-bordered">
                        <tr>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្នាមមេដៃអ្នកខ្ចីប្រាក់
                            
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្នាមមេដៃអ្នករូមខ្ចីប្រាក់
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>
                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្នាមមេដៃអ្នកធានា
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span>
                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្នាមមេដៃរួម    អ្នកធានា
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }}</span>
                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">តំណាងភាគីឲ្យខ្ចីប្រាក់<br/>
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">នាយកសាខា</span>
                                <br/> <span>ហត្ថលេខា និងត្រា</span>
                            </th>
                        </tr>                        
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                <table style="text-align:center;" class="table table-borderless">
                        <tr>
                            <td>
                            <!-- <p style="font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px !important;">
                                <span>លេខៈ.........</span>
                                <br/><span>បានឃើញ និង បញ្ជាក់ថា៖ ហត្ថលេខា ឬស្នាមមេដៃនៅខាងលើនេះ</span>
                                <br/><span>ពិតជាហត្ថលេខា ឬស្នាមមេដៃរបស់លោក..........</span>
                                <br/><span class="bold_text">ជាមេភូមិ........................ប្រាកដមែន។</span>
                                <br/><span> ថ្ងៃ.................ខែ.........ឆ្នាំ.........ព.ស........</span>
                                <br/><span> ថ្ងៃទី......ខែ.........ឆ្នាំ.........</span>
                                
                            </p>                            -->
                           
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                            
                            </td>
                            <td style="float:right;margin-right:50px;">
                            <p style="text-align:center;font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px !important;">
                                <span>បានឃើញ និងបញ្ជក់ថាស្នាមមេដៃស្តាំខាងលើនេះពិតជាស្នាមមេដៃ</span>
                                <br/><span>ភាគី ខ ពិតប្រាកដមែនហើយភាគី ខ បានយល់ព្រមដាក់</span>
                                <br/><span>ទ្រព្យបញ្ចាំធានាឲ្យភាគី កពិតប្រាកដមែន។</span>
                                <br/><span>ធ្វើនៅថ្ងៃទី..........ខែ.........ឆ្នាំ.........</span>
                                <br/><span>មេភូមិឬអាជ្ញាធរពាក់ព័ន្ធ........</span>
                                <br/><span class="bold_text">ហត្ថលេខានិងត្រា</span>
                            </P>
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
