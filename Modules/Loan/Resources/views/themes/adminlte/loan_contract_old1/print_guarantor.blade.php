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
                                    កិច្ចសន្យាធានា       
                                    </span>             
                                </p>
                            </td>
                            <td width="30%">
                                
                            </td>
                        </tr>
                    </table>
                    

                <p style="text-align: center">ធ្វើឡើងនៅថ្ងៃទី <span class="bold_text"> {{ $dateTime->day() }} </span> ខែ <span class="bold_text"> {{ $dateTime->fullMonth() }} </span> ឆ្នាំ <span class="bold_text">{{ $dateTime->year() }}</span> </p>
                 
                   

                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; margin-top:30px">
                    រវាង             
                </p>


                    <table>
                       

                        <tr>
                           
                            <td colspan="2">
                                <p>
                                @foreach($loan->guarantors as $k => $gl)
                                @if($k==0)
                                        - អ្នកធានាឈ្មោះ <span class="bold_text"> {{ $gl->first_name }} {{ $gl->last_name }} </span>
                                        ភេទ <span class="bold_text">  @if($gl->gender=='female') ស្រី @else ប្រុស @endif </span> 
                                        ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $gl->dob}} </span> 
                                        សញ្ជាតិ <span class="bold_text"> ខ្មែរ </span>
                                        អត្តសញ្ញាណប័ណ្ណលេខ  <span class="bold_text"> {{ $gl->external_id}} </span>  
                                        ចុះថ្ងៃទីខែឆ្នាំ <span class="bold_text"> {{ $gl->dob}} </span> 
                                        លេខទូរស័ព្ទ <span class="bold_text"> {{ $gl->mobile}} </span> 
                                        
                                        @if(!empty($gl->profession))
                                            មុខរបរ  <span class="bold_text">{{$gl->profession->name}}</span>
                                        @endif
                                        @if(!empty($gl->client_relationship))
                                            ត្រូវជា  <span class="bold_text">{{$gl->client_relationship->name}}</span>
                                        @endif
                                @else
                                        និងឈ្មោះ  <span class="bold_text"> {{ $gl->first_name }} {{ $gl->last_name }} </span>
                                        ភេទ <span class="bold_text">  @if($gl->gender=='female') ស្រី @else ប្រុស @endif </span> 
                                        ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $gl->dob}} </span> 
                                        សញ្ជាតិ <span class="bold_text"> ខ្មែរ </span>
                                        អត្តសញ្ញាណប័ណ្ណលេខ <span class="bold_text"> {{ $gl->external_id}} </span>  
                                        ចុះថ្ងៃទីខែឆ្នាំ.......................
                                        លេខទូរស័ព្ទ <span class="bold_text"> {{ $gl->mobile}} </span> 
                                        @if(!empty($gl->profession))
                                            មុខរបរ  <span class="bold_text">{{$gl->profession->name}}</span>
                                        @endif
                                        @if(!empty($gl->client_relationship))
                                            ត្រូវជា  <span class="bold_text">{{$gl->client_relationship->name}}</span>
                                        @endif
                                @endif
                                @endforeach
                               

                                <!-- ទីលំនៅផ្ទះលេខ.........ផ្លូវលេខ.........ក្រុមទី.......... -->
                                ភូមិ <span class="bold_text"> {{ Villages::getName(@$loan->guarantors[0]->village_id)->name_kh }} </span>
                                ឃុំ/សង្កាត់ <span class="bold_text">{{ Commune::getName($loan->guarantors[0]->commune_id)->name_kh }} </span> 
                                ក្រុង/ស្រុក/ខណ្ឌ <span class="bold_text">{{ District::getName($loan->guarantors[0]->district_id)->name_kh }}</span>
                                ខេត្ត/រាជធានី <span class="bold_text">{{ Province::getName(@$loan->guarantors[0]->province_id)->name_kh }}</span> </span> ។

                                (តទៅហៅថា ភាគី”ក”) ។


                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2">
                                <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px; margin-top:30px">
                                    និង             
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                               <p>
                               - ម្ចាស់បំណុល៖ អង្គការ អង្គររុងរឿង ឯ.ក ខាសា <span class="bold_text">ការិយាល័យកណ្ដាល</span> តំណាងស្របច្បាប់ដោយ លោក/លោកស្រី <span class="bold_text"> នី តាំងហ៊ី </span>
                                មានតូនាទីជា <span class="bold_text"> នាយក ប្រតិបត្តិ </span>
                                 <!-- មានទីស្នាក់ការនៅអគារលេខ............. ផ្លូវ............. -->
                                 អាសយដ្ឋានផ្លូវជាតិលេខ <span class="bold_text">៦A </span>
                                 ភូមិ <span class="bold_text">ក្រចាប់</span> 
                                 ឃុំ/សង្កាត់ <span class="bold_text">អាចារ្យលាក់ </span>
                                  ក្រុង/ស្រុក/ខណ្ឌ <span class="bold_text">ស្ទឹងសែន</span>
                                  ខេត្ត/រាជធានី <span class="bold_text">កំពង់ធំ</span> (តទៅហៅថា ភាគី”ខ”) ។
                               </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                               <p>ភាគី”ក” បានព្រមព្រៀងធ្វើជាអ្នកធានា និង ភាគី”ខ”បានព្រមព្រៀងទទួលយក ភាគី”ក” ធ្វើជាអ្នកធានាបំណុលដែលមានចែងដូចតទៅ ៖</p>
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="2">
                               <p class="bold_text">១- បំណុលដែលត្រូវបានធានាដោយ ភាគី”ក”</p>
                                <table style="width: 100%;  margin-left: 25px;">
                                <tr>
                                        <td>១-១-</td>
                                        <td>កូនបំណុលឈ្មោះ <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                                         ភេទ <span class="bold_text">  @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span> 
                                         ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $loan->client->dob}} </span> សញ្ជាតិ <span class="bold_text"> ខ្មែរ </span>
                                        </td>
                                    </tr>
                                @foreach($loan->guarantors as $k => $gl)
                                    <tr>
                                        <td> </td>
                                        <td>
                                            និងឈ្មោះ <span class="bold_text"> {{ $gl->first_name }} {{ $gl->last_name }} </span>
                                            ភេទ <span class="bold_text">  @if($gl->gender=='female') ស្រី @else ប្រុស @endif </span> 
                                            ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $gl->dob}} </span> 
                                            សញ្ជាតិ <span class="bold_text"> ខ្មែរ </span>
                                        </td>
                                    </tr>
                               
                                @endforeach
                                </table>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2">
                                <table style="width: 100%;  margin-left: 25px;">
                                    <tr>
                                        <td>
                                        <p>
                                            <!-- ទីលំនៅផ្ទះលេខ........... ផ្លូវលេខ.............. -->
                                             ភូមិ <span class="bold_text"> {{ Villages::getName(@$loan->client->village_id)->name_kh }} </span>
                                             ឃុំ/សង្កាត់ <span class="bold_text">{{ Commune::getName($loan->client->commune_id)->name_kh }} </span> 
                                             ក្រុង/ស្រុក/ខណ្ឌ <span class="bold_text">{{ District::getName($loan->client->district_id)->name_kh }}</span>
                                             ខេត្ត/រាជធានី <span class="bold_text">{{ Province::getName(@$loan->client->province_id)->name_kh }}</span> </span> ។
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <table style="width: 100%;  margin-left: 25px;">
                                    <tr>
                                        <td>១-២- </td>
                                        <td>បំណុលដែលត្រូវបានធានាដោយ ភាគី”ក” ដូចមានបញ្ជាក់ក្នុងកិច្ចសន្យាខ្ចីប្រាក់ចុះថ្ងៃទី <span class="bold_text">{{ $dateTime->day() }} </span> ខែ <span class="bold_text">{{ $dateTime->fullMonth() }}</span> ឆ្នាំ  <span class="bold_text">{{ $dateTime->year() }}</span> រវាងកូនបំណុលខាងលើ និងអង្គការ អង្គររុងរឿង ឯ.ក ៖</td>
                                      
                                    </tr>
                                    <tr>
                                        <td> </td>
                                        <td>- ចំនួនប្រាក់ខ្ចី <span class="bold_text"> {{ number_format($loan->applied_amount,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</span> 
                                        សរសេរជាអក្សរ <span class="bold_text">{{ Loan::show(number_format($loan->applied_amount,0))}} </span></td>
                                    </tr>
                                    <tr>
                                        <td> </td>
                                        <td>- អត្រាការប្រាក់ 
                                        <span class="bold_text"> 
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
                                                 (សរសេរជាអក្សរ).................</td>
                                    </tr>
                                    <tr>
                                        <td> </td>
                                        <td>- សេវារដ្ឋបាលនិងប្រតិបត្តិការ​​ 
                                            <span class="bold_text">@if(!empty(@$loan->charges_debur[0]->amount)) {{ @$loan->charges_conllect[0]->amount }} @else 0 @endif %</span> 
                                        (សរសេរជាអក្សរ)...................</td>
                                    </tr>
                                    <tr>
                                        <td> </td>
                                        <td>- សំណងការខូចខាតស្មើនឹង ២៧% (ម្ផៃប្រាំពីរភារយ)ក្នុងមួយឆ្នាំ នៃចំនួនប្រាក់ខ្ចី និងរាល់ថ្លៃសេវាសោហ៊ុយ និងចំណាយផ្សេងៗ នៅតុលាការ ។</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                               <p class="bold_text">២- ការធានាអះអាងរបស់គូ ភាគី</p>
                                <table style="width: 100%;  margin-left: 25px;">
                                    <tr>
                                        <td>២-១-</td>
                                        <td>
                                        ភាគី”ខ” អះអាងថាខ្លួនបានផ្តល់នូវព័ត៌មានសំខាន់ៗស្តីពីកាតព្វកិច្ចរបស់អ្នកធានាជូន ភាគី”ក” និងបានទុកពេលវេលាឱ្យ ភាគី”ក” គិតពិចារណាឱ្យបានហ្មត់ចត់។ ភាគី”ក” អះអាងថាខ្លួនពិតជាមានបំណងធ្វើជាអ្នកធានា និងបានគិតពិចារណាយ៉ាងហ្មត់ចត់ក្នុងការធានាបំណុលដូចការបញ្ជាក់អះអាងរបស់ ភាគី”ខ” ។
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>២-២-</td>
                                        <td>
                                        ភាគី”ក” ធានាអះអាងថា ខ្លួនមានសាធនភាពគ្រប់គ្រាន់ក្នុងការធានាបំណុលក្នុងចំណុច ១ខាងលើ ។
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>២-៣-</td>
                                        <td>
                                        ភាគី”ក” ធានាអះអាង និងយល់ព្រមដោយស្ម័គ្រចិត្តថា ខ្លួនសុខចិត្តធានាសងបំណុលដូចមានក្នុងចំនុច ១ខាងលើនេះទាំងស្រុងដោយគ្មានលក្ខខណ្ឌជូន អង្គការ អង្គររុងរឿង ឯ.ក ប្រសិនបើកូនបំណុលខាងលើ មិនអនុវត្តកាតព្វកិច្ច ឬអនុវត្តមិនបានពេញលេញ ទោះបីជាក្នុងហេតុផលអ្វីក៏ដោយ ។
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២-៤-</td>
                                        <td>
                                        ភាគី”ខ” នឹងរក្សារាល់ព័ត៌មានរបស់ ភាគី”ក” និងមិនចែករំលែកទៅ ភាគីទីបី ដោយមិនមានការអនុញ្ញាតពី ភាគី  ”ក” ឡើយ មានចែងក្នុងប្រកាសស្តីពីការចែករំលែកព័ត៌មានឥណទាន ឬមានការស្នើសុំពី៖ -អាជ្ញាធរមានសមត្ថកិច្ច -សវនករ -អ្នកផ្តល់ជំនួយ ឬ ភ្នាក់ងាររបស់ ភាគី”ខ” ។
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២-៥-</td>
                                        <td>
                                        ក្នុងករណីកូនបំណុលយឺតយ៉ាវចាប់ពី ០១ថ្ងៃឡើងទៅ ក្នុងការសងប្រាក់ដើម និង/ឬ ការប្រាក់តាមតារាងកាលវិភាគសងប្រាក់ ភាគី”ខ” មានសិទ្ធជួលភាគីទីបី ឬភ្នាក់ងាររបស់ ភាគី”ខ” ដើម្បីដោះស្រាយបញ្ហាបំណុលយឺតយ៉ាវរបស់ ភាគី”ខ” ។ ភាគី”ក” យល់ព្រម និងអះអាងទទួលស្គាល់ភាគីទីបី បី និងលក្ខខណ្ឌផ្សេងៗទៀត ហើយ ភាគី”ក”សុខចិត្តចេញសងរាល់ការចំណាយនានាដែលកើតចេញពីការដោះស្រាយបញ្ហាបំណុលយឺតយ៉ាវនេះ។
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២-៦-</td>
                                        <td>
                                        ភាគី”ក” យល់ព្រមផ្តល់ព័ត៌មានរាល់ការផ្លាស់ប្តូរផ្សេងទាក់ទងនិងស្ថានភាពគ្រួសារ ទ្រព្យសម្បត្តិ និងការផ្លាស់ប្តូរទីលំនៅជូន ភាគី”ខ” ។ ករណី ភាគី”ខ” មិនអាចទាក់ទងទៅ ភាគី”ក”បាន នោះ ភាគី”ខ” និង/ឬ ភ្នាក់ងាររបស់ខ្លួនមានសិទ្ធស្វែងរកព័ត៌មានដែលពាក់ព័ន្ធជាមួយ ភាគី”ក” តាមប្រភពផ្សេងៗ ដែលអាចរកបាន និងធ្វើការទំនាក់ទំនងចុះជួប ឬស្វែងរក ភាគី”ក” បានគ្រប់ពេលវេលា និងគ្រប់ទីកន្លែង ។
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>២-៧-</td>
                                        <td>
                                        ភាគី”ក” អះអាងថា ខ្លួនបានអាន បានស្តាប់ និងយល់យ៉ាងច្បាស់លាស់អំពីកាតព្វកិច្ចនានា ដែលកើតចេញពី ការធានាបំណុល ដូចមានបញ្ជាក់ក្នុងកិច្ចសន្យានេះ ។
                                        </td>
                                    </tr>
                                  
                                </table>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2">
                               <p class="bold_text">៣- ការអនុវត្តន៍កិច្ចសន្យា</p>
                                <table style="width: 100%;  margin-left: 25px;">
                                    <tr>
                                        <td>៣-១-</td>
                                        <td>គូភាគី នៃកិច្ចសន្យានេះអះអាងថា និងគោរពយ៉ាងម៉ឺងម៉ាត់តាមរាល់ប្រការ នៃកិច្ចសន្យាខាងលើ ។ ករណីភាគីណាមួយអនុវត្តផ្ទុយពីកិច្ចសន្យានេះ ភាគីនោះត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន ។</td>
                                    </tr>
                                    <tr>
                                        <td>៣-២-</td>
                                        <td> រាល់សោហ៊ុយចំណាយទាក់ទងនិងការដោះស្រាយវិវាទជាបន្ទុករបស់ ភាគីដែលរំលោភបំពានកិច្ចសន្យា ។</td>
                                    </tr>
                                    <tr>
                                        <td>៣-៣-</td>
                                        <td> កិច្ចសន្យានេះមានប្រសិទ្ធិភាព និងអានុភាពអនុវត្តចាប់ពីកាលបរិច្ឆេទខាងលើ ។</td>
                                    </tr>
                                  
                                </table>
                                <p>ដើម្បីជាសក្ខីភាព ចំពោះមុខច្បាប់ ភាគី ទាំងពីរបានផ្តិតមេដៃ និង/ឬ ចុះហត្ថលេខា ដូចខាងក្រោម ។</p>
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
                                ស្នាមមេដៃស្តាំ ភាគី”ក”
                                </p>
                            </td>
                            <td width="30%">
                            <p class="bold_text">
                                ស្នាមមេដៃស្តាំ
                                </p>
                            </td>
                            <td  width="30%">
                                <p  style="font-size:16px;margin:0px; text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                ហត្ថលេខាតំណាង
                                </p>    
                            </td>
                        </tr>
                        <tr>
                            <td  align="center" style="width: 25%">
                                <p class="bold_text_c">ប្ដី</p>
                                <br><br>
                                <span class="bold_text"> {{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }} </span>
                            </td>
                            <td  align="center"  style="width: 25%">
                                <p class="bold_text_c">ប្រពន្ធ</p>
                                <br><br>
                                @if(!empty(@$loan->guarantors[1]->first_name))
                                <span class="bold_text"> {{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }} </span>
                                @else 
                                .........................

                                @endif
                            </td>
                            <td  align="center"  style="width: 25%">
                                <p class="bold_text_c">សាក្សី</p>
                                <br><br>
                                <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span>
                            </td>
                            <td  align="center"  style="width: 25%">
                                <p class="bold_text_c">ភាគី “ខ”</p>
                                <br><br>
                                .........................
                            </td>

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
                                        <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <b>បានឃើញ និងបញ្ជាក់ថា :</b> ហត្ថលេខា ឬស្នាមមេដៃនៅខាងលើនេះ
                                        <br>ពិតជាហត្ថលេខា ឬស្នាមមេដៃរបស់លោក ..................................
                                        <br>ជាមេភូមិ........................................................... ប្រាកដមែន ។
                                        </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style=" font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            ថ្ងៃ..................ខែ........... ឆ្នាំ............ ព.ស..............

                                            </p>
                                        
                                        </td>
                                       
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style=" font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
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
                                         <span class="bold_text">បានឃើញ និង បញ្ជាក់ថា៖</span> ឈ្មោះ <span class="bold_text"> {{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }} </span>
                                        </p>
                                        <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            
                                        និងឈ្មោះ 
                                        @if(!empty(@$loan->guarantors[1]->first_name))
                                        <span class="bold_text"> {{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }} </span>
                                        @else .................... @endif ពិតជានបានព្រមព្រៀង ធានាបំណុលរបស់ឈ្មោះ <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span> និងឈ្មោះ <span class="bold_text"> {{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }} </span>  ចំពោះ អង្គការ អង្គររុងរឿង ឯ.ក ប្រាកដមែន ។
                                        </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            ថ្ងៃ..................ខែ........... ឆ្នាំ............ ព.ស..............
                                            </p>
                                        
                                        </td>
                                    </tr>
                                    <tr align="center">
                                        
                                        <td>
                                            <p style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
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
    <script type ="text/javascript">
    (function () {       
        window.print();
        window.onafterprint = function() {
         history.go(-1);
         };
    })();
</script>
</html>
