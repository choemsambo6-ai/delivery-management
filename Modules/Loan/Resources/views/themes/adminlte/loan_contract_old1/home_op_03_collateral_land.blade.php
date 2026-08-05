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
            .table tr th{
                border: 1px solid #000;
            }       
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            <table style="border-bottom: 2px solid red;  width: 100%; margin-top: 0px; float: left; margin-bottom: 10px;">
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
            
     
            <table style="width:100%;">
            <tr>
                <td>
                    

                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    បង្កាន់ដៃប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ (អចលនទ្រព្យ)             
                    </p>

                  
                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    ១. ព័ត៌មានអតិថិជន             
                    </p>


                 

                    <table class="decription" border="1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>កូដអតិថិជន</th>
                                <th>កិច្ចសន្យា</th>
                                <th>ឈ្មោះអតិថិជន</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td align="center">{{ $loan->client_id}}</td>
                                <td align="center">{{ $contract->contract_no}}</td>
                                <td align="center">{{ $loan->client->first_name }} {{ $loan->client->last_name }} </td>
                            </tr>
                            
                        </tbody>
                    </table>

                    
                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ២. ព័ត៌មានអ្នកដាក់ធានាជំនួស             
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
                        ឯកសារអត្តសញ្ញាណ 
                        <input type="checkbox" /> សៀវភៅគ្រួសារ 
                        <input type="checkbox" /> សៀវភៅស្នាក់នៅ 
                        <input type="checkbox" /> អត្តសញ្ញាណប័ណ្ណ 

                        @if(!empty($key->note)) ផ្សេងៗ <span class="bold_text">{{ $key->note }}</span> @endif
                        លេខប័ណ្ណសម្គាល់ៈ  <span class="bold_text">{{ $key->external_id }}</span> 
                        ចុះថ្ងៃទី.....................................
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

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ៣. ព័ត៌មានទ្រព្យ និងឯកសារដាក់បញ្ចាំ             
                    </p>


                    <table class="decription" border="1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th colspan="3">ព័ត៌មានទ្រព្យបញ្ចាំ</th>
                                <th colspan="3">ទ្រព្យ និងឯកសារដាក់បញ្ចាំ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="2">ប្រភេទទ្រព្យដាក់បញ្ចាំ</td>
                                <td></td>
                                <td>វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ</td>
                                <td><input type="checkbox" @if($collateral->reo_certificate == 1) checked @endif/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td colspan="2">ប្រភេទឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                <td></td>
                                <td>ប័ណ្ណសម្គាល់សិទ្ធិកាន់កាប់ប្រើប្រាស់ដីធ្លី</td>
                                <td><input type="checkbox" @if($collateral->land_deed == 1) checked @endif/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td colspan="2">កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                <td></td>
                                <td>{{ $collateral->property_date_of_issue }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">ចេញដោយ</td>
                                <td></td>
                                <td>{{ $collateral->property_issue_by }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">ទំហំក្រឡាផ្ទៃ</td>
                                <td></td>
                                <td>{{ $collateral->property_area }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td rowspan="4">ព្រំប្រទល់</td>
                                <td>ខាងជើងទល់នឹង</td>
                                <td></td>
                                <td>{{ $collateral->property_north }}</td>
                                <td></td>
                               
                            </tr>
                            <tr>
                                <td>ខាងត្បួងទល់នឹង</td>
                                <td></td>
                               
                                <td>{{ $collateral->property_south }}</td>
                                <td></td>
                                <td></td>
                                
                            </tr>
                            <tr>
                                <td>ខាងកើតទល់នឹង</td>
                                <td></td>
                                
                                <td>{{ $collateral->property_east }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>ខាងលិចទល់នឹង</td>
                                <td></td>
                               
                                <td>{{ $collateral->property_west }}</td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td colspan="2">តម្លៃទីផ្សារ (Market Price)</td>
                                <td></td>
                               
                                <td>{{ $collateral->property_market_price }}</td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td colspan="2">តម្លៃលក់បន្ទាន់ (Hot Sale)</td>
                                <td></td>
                               
                                <td>{{ $collateral->property_hot_sale }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2">តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)</td>
                                <td></td>
                                
                                <td>{{ $collateral->property_pawn_amount }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                           
                            
                            <tr>
                              <td colspan="6">លក្ខខណ្ឌនៃការដាក់បញ្ចាំសែកបន្ថែម</td>
                            </tr>
                            <tr>
                                <td colspan="2">ដាក់បញ្ចាំ</td>
                                <td>ធនាគារ</td>
                                <td>តម្លៃ</td>
                                <td>លេខ</td>
                                <td>ថ្ងៃខែផុតកំណត់</td>

                            </tr>
                            <tr>
                                <td colspan="2">មូលប្បទានប័ត្រ</td>
                                <td>{{ $collateral->property_bank }}</td>
                                <td>{{ $collateral->property_price }}</td>
                                <td>{{ $collateral->property_number }}</td>
                                <td>{{ $collateral->property_expire_date }}</td>

                            </tr>
                            
                        </tbody>
                    </table>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ៤. ភាពមិនប្រក្រតីនៃទ្រព្យ             
                    </p>
                    
                    <table class="decription" border="1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>1.	រហែក <input type="checkbox" @if($collateral->property_torn == 1) checked @endif /> </th>
                                <th>2.	កឹប <input type="checkbox" @if($collateral->property_clamp == 2) checked @endif /> </th>
                                <th>3.	ស្នាមឆូត <input type="checkbox" @if($collateral->property_scratch == 3) checked @endif /> </th>
                                <th>4.	ចោះ <input type="checkbox" @if($collateral->property_pierce == 4) checked @endif /> </th>
                                <th>5.	ទ្រួក <input type="checkbox" @if($collateral->property_troks == 5) checked @endif /> </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5">6.	ផ្សេងៗ {{$collateral->property_other}} ។</td>
                               
                            </tr>
                            
                        </tbody>
                    </table>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ៥. ការប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ             
                    </p>


                    
                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <input type="checkbox" @if($collateral->property_only_pawn == 1) checked @endif/> ម្នាក់ក្នុងចំណោមភាគី<span class="bold_text">«ដាក់បញ្ជាំ»</span>  
                    <input type="checkbox" @if($collateral->property_all_pawn == 2) checked @endif/> ទាំងអស់គ្នានៃភាគី<span class="bold_text">«ដាក់បញ្ជាំ» </span> 
                    <input type="checkbox" @if($collateral->property_name_pawn == 3) checked @endif/> មានតែឈ្មោះ <span class="bold_text">{{$collateral->has_name }}</span> នៃភាគី <span class="bold_text">«ដាក់បញ្ជាំ»</span>
                    </p>

                </td>
            </tr>   

            <tr>
                <td style="padding:10px;"><br/><br/>
                    <table style="text-align:center;border:1px solid" class="table">
                        <tr>

                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }} </div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាតំណាងក្រុមហ៊ុន</span></div>
                          
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                            <div>ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }} </div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាអ្នកទទួល</span></div>
                            
                              
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                            <div>ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }} </div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកប្រគល់</span></div>

                                <br/>
                                <br/>
                                 <br/>
                                 <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                           
                        </tr>  
                        <tr>
                            
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាតំណាងក្រុមហ៊ុន</span></div>
                            
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាអ្នកប្រគល់</span></div>
                          
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ  <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span> </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកទទួល</span></div>

                             
                                <br/>
                                <br/>
                                 <br/>
                                 <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                           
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
