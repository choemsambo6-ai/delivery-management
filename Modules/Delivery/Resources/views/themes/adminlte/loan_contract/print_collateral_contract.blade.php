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
       
            $dateTime = KhmerDateTime::parse(Now());
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 29.7cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            margin-left: 5px;
            margin-right: 5px;
            zoom:100%;
            background: white;
            font-size:20px !important;
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        margin-bottom: 5px;
        margin-top:20px;
        margin-left: 5px;
        margin-right: 5px;
        zoom:100%;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        padding:5px;
        font-size:20px !important; 
        }
        @page {
            size: A4;
            background: white;
            margin-bottom: 5;
            margin-left: 5px;
            margin-right: 5px;
            margin-top:20px;
            zoom:100%;
            padding:5px;
            font-size:20px !important; 
            }
            @media print {
            html, body {
                width: 29.7cm;
                margin-bottom: 5px;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:20px !important;
                margin-top:20px;
                margin-left: 5px;
                margin-right: 5px;
                zoom:100%;
                padding:5px;          
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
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
            <?php 
              
              $provinces = DB::table("provinces")->where('province_id',$loan->client->province_id)->first();
              $districts = DB::table("districts")->where('district_id',$loan->client->district_id)->first();
              $communes = DB::table("communes")->where('commune_id',$loan->client->commune_id)->first();
              $villages = DB::table("villages")->where('village_id',$loan->client->village_id)->first();
            
          ?>
            <table style="width:100%">
                
                <tr>
                    <td style="text-align: justify;text-justify: inter-word;font-size:18px;">
                        <p style="text-align:center;margin-top:-5px;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;margin-top:-15px;">
                                ព្រះរាជាណាចក្រកម្ពុជា
                            </span>
                        </p>
                        <p style="text-align:center;margin-top:-15px;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;">
                                ជាតិ សាសនា ព្រះមហាក្សត្រ
                            </span>
                        </p>
                        <p  style="font-weight:bold;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span>កិច្ចសន្យាដាក់បញ្ចាំ</span>
                            
                        </p>                        
                        <p style="font-weight:bold;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-10px;">កិច្ចសន្យានេះត្រូវបានដាក់ធ្វើឡើងរវាង៖</p> 
                        <p style="float:right;padding-right:10px;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-70px;">លេខកិច្ចសន្យា: {{ $contract->contract_no }}</p>       
                        <span style="text-align: justify;text-justify: inter-word;">១. ភាគីទទួលបញ្ចាំ៖ក្រុមហ៊ុន <span class="bold_text">អិលស៊ីឌីស៊ី ឃែស សាខា កំពង់ធំ </span> តំណាងពេញច្បាប់ដោយលោក <span class="bold_text">នី តាំងហ៊ី</span> ក្នុងឋានៈជា នាយក ប្រតិបត្តិ ទៅនេះហៅឈ្មោះថា<span class="bold_text">ភាគី (ក)</span> ។</span>
                        <br/><p style="text-align:center" class="bold_text">និង</p>
                        
                        <span>២.	ភាគីដាក់បញ្ចាំឈ្មោះ <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span> ភេទ  <span class="bold_text">@if($loan->client->gender=='female') ស្រី @else ប្រុស @endif</span> ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text">{{ $loan->client->dob }}</span> កាន់អត្តសញ្ញាប័ណ្ណ <span class="bold_text"> {{ $loan->client->external_id }} </span>ចុះថ្ងៃទី    {{ @$loan->identifications[0]->created_date }} ចេញដោយ ក្រសួងមហាផ្ទៃ
                        និងឈ្មោះ <span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span> ភេទ <span class="bold_text">@if(@$loan->next_of_kins[0]->gender=='female') ស្រី @else ប្រុស @endif</span> ថ្ងៃខែឆ្នាំកំណើតថ្ងៃទី <span class="bold_text">{{ @$loan->next_of_kins[0]->dob }}</span> កាន់អត្ដសញ្ញាណប័ណ្ណលេខ  <span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span> ចេញដោយ ក្រសួងមហាផ្ទៃ មានអាសយដ្ឋានបច្ចុប្បន្ន ភូមិ <span class="bold_text">{{ @$villages->name_kh }}</span> ឃុំ/សង្កាត់ <span class="bold_text"> {{ @$communes->name_kh }} </span> ស្រុក/ក្រុង <span class="bold_text"> {{ @$districts->name_kh }} </span> ខេត្ត/ក្រុង <span class="bold_text"> {{ @$provinces->name_kh }} </span> ត្រូវជា <span class="bold_text">{{ @get_client_relationship(@$loan->next_of_kins[0]->client_relationship_id)->name }}</span> តទៅនេះហៅឈ្មោះថា <span class="bold_text">ភាគី (ខ)</span>។</span>
                             <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ភាគី ក និង ភាគី ខ បានព្រមព្រៀងអនុវត្ដតាមប្រការនានាដូចខាងក្រោម៖</p>
                            <p>
                                <span style="font-size:18px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ប្រការ១៖ អំពីលក្ខខណ្ឌរួម</span>
                                <br/><span >១.១	<span class="bold_text">ភាគី (ក)</span> និង <span class="bold_text">ភាគី (ខ)</span> បានព្រមព្រៀងដាក់ និងទទួលបញ្ចាំទ្រព្យដែលមានអត្ដសញ្ញាណ ដូចខាងក្រោម៖</span>
                                
                            </p>
                            <table class="table table-bordered body">
                                <tr>
                                    <td style="font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                    <td style="font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រភេទទ្រព្យបញ្ចាំ</td>
                                    <td style="font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">លេខ</td> 
                                    <td style="font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះម្ចាស់កម្មសិទ្ធ</td>  
                                    <td style="font-weight:600;sfont-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ចុះថ្ងៃទី</td>                      
                                </tr>
                                <?php $collateral=DB::table("loan_collateral")
                                ->join("loan_collateral_types","loan_collateral_types.id","loan_collateral.loan_collateral_type_id")
                                ->select("loan_collateral_types.name as collateral_type_name","loan_collateral.collateral_number","loan_collateral.value","loan_collateral.collateral_owe","loan_collateral.collateral_date_create","loan_collateral.created_at")
                                ->where("client_id",$loan->client_id)->where("status","active")->get();
                                
                                ?>

                                @foreach($collateral as $row)
                                <tr style="font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="text-align:center">1</td>
                                    <td>{{ $row->collateral_type_name }}</td>
                                    <td>{{ $row->collateral_number }}</td>
                                    <td>{{ $row->collateral_owe }}</td>
                                    <td style="text-align:center">{{ date('d-m-Y', strtotime($row->collateral_date_create)) }}</td>
                                </tr>
                                @endforeach                        
                            </table>
                            <span>១.២ 	តម្លៃដាក់បញ្ចាំចំនួន៖  <span class="bold_text">{{ number_format($loan->applied_amount,2) }}</span> @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif ចំនួនជាអក្សរ <span class="bold_text">{{ Loan::show(number_format($loan->applied_amount,0))}} </span></span>
                            <br/><span>១.៣ 	រយៈពេលទទួលបញ្ចាំ៖ <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$loan->loan_term }} វគ្គ ({{ $loan->repayment_frequency }} 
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
                                ?>ម្ដង)</span> គិតចាប់ពីថ្ងៃចុះហត្ថលេខានេះតទៅ និងផុតកំណត់ថ្ងៃទី  <span>{{$loan->expected_maturity_date}}</span>។</span>
                            <br/><span>១.៤ 	របៀបសងប្រាក់៖ <span class="bold_text">{{ $loan->repayment_frequency }}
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
                        ?>ម្ដង</span>នៅការិយាល័យក្រុមហ៊ុនអិលស៊ីឌីស៊ី ឃែស សាខាកំពង់ធំ។</span>
                            <br/><span>១.៥	អត្រាការប្រាក់៖ <span class="bold_text"> 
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
                            ?> %។</span>
                            <!-- ជាអក្សរ (<span class="bold_text">{{ Loan::show(number_format(@$loan->charges_conllect[0]->amount,0)) }} ភាគរយ</span>) -->
                            <!-- ជាអក្សរ (<span class="bold_text">{{ Loan::show(number_format(@$loan->charges_debur[0]->amount,0))}} ភាគរយ </span>) -->
                            <br/><span>១.៦	កម្រៃសេវាបញ្ចេញឥណទាន៖៖ <span class="bold_text"> {{ @$loan->charges_debur[0]->amount }}% </span> សេវារដ្ឋបាលនិងប្រតិបត្ដិការ   <span class="bold_text">{{ @$loan->charges_conllect[0]->amount }} %</span> ។</span>
                            <br/><span>១.៧ 	អតិថិជនត្រូវបង់ប្រាក់ឲ្យបានទៀងទាត់តាមកាលបរិច្ឆេទដែលបានកំណត់សង (តាមតារាងបង់ប្រាក់មានភ្ជាប់)។ ក្នុងករណី មានការ បង់សងយឺតយាវ អតិថិជនត្រូវបង់ពិន័យ ដូចខាងក្រោម៖</span>
                                <br/><span> - បង់សងយឺត ពី១-៥ថ្ងៃ ត្រូវពិន័យ <span class="bold_text">{{ @$loan->charges_penalty[0]->amount }}</span> ក្នុងមួយថ្ងៃ ។</span>
                                <br/><span> - ករណីលើសពី៥ថ្ងៃទៅ ភាគី(ខ)សុខចិត្តបង់ប្រាក់ពិន័យ ៥% (ប្រាំភាគរយ) លើចំនួនទឹកដែលយឺតយ៉ាវត្រូវបង់ជូន ភាគី(ក) ។ ក្រុមហ៊ុននឹងធ្វើការដោះស្រាយតាមនិតិវិធីផ្លូវច្បាប់។</span>
                            <br/><span>១.៨	ករណីដែលអតិថិជនត្រូវលោះយកទ្រព្យដែលបានដាក់បញ្ចាំទៅវិញមុនថ្ងៃកំណត់ ការរប្រាក់នឹងត្រូវបានគណនា ០១ (មួយ) ខែ ទោះជា អតិថិជនបានប្រើប្រាស់រយៈពេលប៉ុន្មានថ្ងៃក៏ដោយ (កិច្ចសន្យានូវមានសុពលភាព)។</span>
                            <br/><span>១.៩ ករណីកិច្ចសន្យាផុតកំណត់៖</span>
                                <br/><span>  -   យឺតយ៉ាវពី ១-៤ថ្ងៃ ត្រូវបានគិតប្រាក់ពិន័យស្មើនឹងការប្រាក់ ០១ (មួយ) ខែ។ ហើយអតិថិជនអាចស្នើដាក់បញ្ចាំជាមួយក្រុមហ៊ុនវិញបាន ក្នុងករណីអតិថិជនគោរពតាមលក្ខខណ្ឌនិងគោលការណ៍របស់ក្រុមហ៊ុន។</span>
                                <br/> <span> -  យឺតយ៉ាវពី ៤-១០ថ្ងៃ ត្រូវបានគិចប្រាក់ពិន័យស្មើនឹងការប្រាក់ ០១ (មួយ) ខែ។ ហើយក្រុមហ៊ុនតម្រូវឲ្យអតិថិជនលោះចេញ ដោយមិនអនុញ្ញាតិឲ្យអតិថិជនស្នើដាក់បញ្ចាំទៀតឡើយ។</span>
                                <br/><span>  -   យឺតយ៉ាវ លើសពី ១០ថ្ងៃ ក្រុមហ៊ុននឹងធ្វើការដោះស្រាយតាមនិតិវិធីផ្លូវច្បាប់។ រាល់សោហ៊ុយចំណាយក្នុងការដោះស្រាយវិវាទជាបន្ទុករបស់ភាគីដែលល្មើសបំពានកិច្ចសន្យា។</span>
                            <p>
                                <span style="font-size:18px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ប្រការ២៖ អំពិលក្ខខណ្ឌពិសេស</span>
                                <br/><span>២.១	កិច្ចសន្យាដាក់បញ្ចាំនេះ គឺមានរយៈពេលតែ
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$loan->loan_term }} វគ្គ ({{ $loan->repayment_frequency }} 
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
                                ?>ម្ដង)</span> ប៉ុណ្ណោះ យោងលើប្រការ ១ ចំណុច ១.៣ ខាងលើ។</span>
                                <br/><span>២.២	ភាគី”ខ” ព្រមព្រៀងដាក់បញ្ចាំដោយស្ម័គ្រចិត្ដ និងធានាអះអាងថា ទ្រព្យ ដែលដាក់បញ្ចាំនេះពិតជាស្របច្បាប់ផ្ទាល់ដោយពុំមានពាក់ព័ន្ធនឹងអំពើឆរបោក ឬជាទ្រព្យ ក្លែងបន្លំឡើយអ្វីមួយ ឬជនណាមួយដែលធ្វើឲ្យបាត់បង់កាតព្វកិច្ចជាកម្មសិទ្ធិករឡើយ បើផ្ទុយពីនេះភាគី(ខ) ទទួលខុស ត្រូវ ចំពោះមុខច្បាប់។</span>
                                <br/><span>២.៣	ភាគី(ក)មានសិទ្ធិគ្រប់គ្រាន់ក្នុងការបញ្ចប់កិច្ចសន្យាមុនកាលកំណត់ក្នុងករណីដែល ភាគី(ខ) មិនអនុវត្ដបានពេញលេញតាមប្រការនានាដែលមានចែងខាងលើដោយតម្រូវឲ្យភាគី(ខ)បង់ប្រាក់ត្រឡប់មកក្រុមហ៊ុនវិញទាំងប្រាក់ដើម ការប្រាក់និងប្រាក់ពិន័យរហូតដល់ចប់កិច្ចន្យា។</span>
                                <br/><span>២.៤	ក្នុងករណីគ្មានលទ្ធផលសងបំណុលតាមការសន្យាសងប្រាក់ទេនោះ ភាគី(ខ)យល់ព្រមឲ្យភាគី (ក) លក់ឡាយឡុងទ្រព្យដែលបានដាក់បញ្ចាំដើម្បីយកប្រាក់មកសងបំណុលដែលជំពាក់ទាំងស្រុងរួមទាំងប្រាក់ដើមប្រាក់ការថ្លៃសេវានិងប្រាក់ពិន័យផ្សេងៗទៀត។បន្ទាប់ពីការទូទាត់បំណុលសងជូនភាគី(ក)រួចទាំងស្រុង បើសល់ប្រាក់ពីការទូទាត់នឹងត្រូវប្រគល់ជូនភាគី(ខ)វិញ ។</span>
                                <br/><span>បញ្ជាក់៖ 	គ្មានភាគីដទៃណាមួយ រួមទាំងកូនបំណុលផងមានសិទ្ធិរារាំង ភាគី (ក) មិនឲ្យលក់ឡាយឡុង ទ្រព្យ ដាក់បញ្ចាំដូចបានរៀបរាប់ខាងលើឡើយ។ ប្រសិនបើមិនទាន់សងគ្រប់ទេ ភាគី (ខ) ត្រូវបន្ដកាតព្វកិច្ចសងបំណុលដែលនៅ សល់បន្ថែម ទៀតរហូត ទាល់តែ គ្រប់ចំនួន។
                           
                                <br/> <span style="font-size:18px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ប្រការ៣៖ លក្ខខណ្ឌអវសាន្ដ</span>
	                            <br/><span>ភាគី (ក)និងភាគី(ខ) សន្យាគោរពយ៉ាងម៉ឹងម៉ាត់តាមប្រការ និងខសន្យានានាខាងលើ។ ក្នុងករណីមានការអនុវត្ដផ្ទុយ ឬ ដោយ រំលោភលើ លក្ខខណ្ឌណាមួយនៃកិច្ចសន្យានេះ ភាគីដែលល្មើសត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន។ រាល់សោហ៊ុយ ចំណាយក្នុងការដោះស្រាយវិវាទជាបន្ទុករបស់ភាគី ដែលល្មើសបំពានកិច្ចសន្យា។ កិច្ចសន្យានេះមាន ប្រសិទ្ធភាពអនុវត្ដចាប់ពីថ្ងៃចុះហត្ថលេខា និង ផ្ដិតមេដៃស្ដាំ នេះតទៅ៖</span>


                            </p>
                    </td>
                </tr>           
                <tr>
                    <td style="padding:10px;">
                        <p style="text-align:center;font-size:18px;">
                            <span style="font-weight:600;font-family: 'Battambang', 'Roboto', sans-serif !important">កិច្ចសន្យានេះធ្វើឡើងជា ២ច្បាប់ (១ច្បាប់ដើម និង ១ច្បាប់ថតចម្លង) ដើម្បីតម្កល់ទុកនៅ៖</span>
                            <br/><span>-	ភាគី ”ក”  ............................................................................................... ០១ច្បាប់</span>
                            <br/><span>-	ភាគី “ខ” .................................................................................... ០១ច្បាប់ថតចម្លង</span>
                            <br/><span>ធ្វើនៅ កំពង់ធំ, ថ្ងៃទី.............ខែ...................ឆ្នាំ២០.........</span>
                        </p>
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
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្នាមមេដៃសាក្សីទី១
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span>
                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្នាមមេដៃសាក្សីទី២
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
                                    <br/><span>ធ្វើនៅថ្ងៃទី..........ខែ..........ឆ្នាំ.........</span>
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
