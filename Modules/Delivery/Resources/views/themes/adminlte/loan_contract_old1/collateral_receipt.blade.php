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
            width: 29.7cm;           
            page-break-after: avoid;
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
        page-break-after: always;
        margin: 0;
        zoom:100%;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        font-size:20px !important; 
        }
        @page {
            size: A4;
            background: white;
            margin: 10px;
            margin-top:10px;
            zoom:100%;
            font-size:20px !important; 
            page-break-after: always;
            }
            @media print {
            html, body {
                width: 29.7cm;
                margin-bottom: 5px;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                margin: 0;
                page-break-after: always;
                zoom:100%;  
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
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
                        <br/>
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
                        <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">បង្កាន់ដៃទ្រព្យតម្កល់/បញ្ញើរ</p>
                        <p class="bold_text" style="float:left;padding-right:10px;font-weight:bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-70px;">លេខកូដសាខា: KTH{{ sprintf("%'.03d\n",$loan->branch_id) }}</p>
                        <p class="bold_text" style="float:right;padding-right:10px;font-weight:bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-70px;">លេខកូដអតិថិជន: {{ $loan->client->id }}</p>
                        <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ពត៍មានអតិថិជនៈ</p>
                        <p style="margin-top:-15px;">
                            <span>ឈ្មោះ <span class="bold_text"> {{ $loan->client->first_name }} {{ $loan->client->last_name }} </span> ភេទ  <span class="bold_text">@if($loan->client->gender=='female') ស្រី @else ប្រុស @endif</span> ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text">{{ $loan->client->dob }}</span> កាន់អត្តសញ្ញាប័ណ្ណ <span class="bold_text"> {{ $loan->client->external_id }} </span>ចុះថ្ងៃទី    {{ @$loan->identifications[0]->created_date }} ចេញដោយ ក្រសួងមហាផ្ទៃ
                            និងឈ្មោះ <span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span> ភេទ <span class="bold_text">@if(@$loan->next_of_kins[0]->gender=='female') ស្រី @else ប្រុស @endif</span> ថ្ងៃខែឆ្នាំកំណើតថ្ងៃទី <span class="bold_text">{{ @$loan->next_of_kins[0]->dob }}</span> កាន់អត្ដសញ្ញាណប័ណ្ណលេខ  <span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span> ចេញដោយ ក្រសួងមហាផ្ទៃ មានអាសយដ្ឋានបច្ចុប្បន្ន ភូមិ <span class="bold_text">{{ @$villages->name_kh }}</span> ឃុំ/សង្កាត់ <span class="bold_text"> {{ @$communes->name_kh }} </span> ស្រុក/ក្រុង <span class="bold_text"> {{ @$districts->name_kh }} </span> ខេត្ត/ក្រុង <span class="bold_text"> {{ @$provinces->name_kh }} </span> ត្រូវជា <span class="bold_text">{{ @get_client_relationship(@$loan->next_of_kins[0]->client_relationship_id)->name }}</span>។ ដែលជាអ្នកទទួលបន្ទុកប្រគល់ទ្រព្យតម្កល់មកស្ថាប័ន និងជាអ្នកដក់ទ្រព្យតម្កល់ពីស្ថាប័នទៅវិញ ។</span>
                        </p>
                        <p style="margin-top:-15px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ព័ត៌មានទ្រព្យបញ្ជាំ</p>
                           
                            <table class="table table-bordered body" style="margin-top:-15px;">
                                <tr>
                                    <td style="width:40px;font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                    <td style="font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រភេទទ្រព្យបញ្ចាំ</td>
                                    <td style="width:400px;font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">លេខលិខិត និងថ្ងៃចុះ សំគាល់ទ្រព្យតម្កល់</td> 
                                    <td style="width:360px;font-weight:600;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះម្ចាស់កម្មសិទ្ធ</td>  
                                    
                                </tr>
                                <?php $collateral=DB::table("loan_collateral")
                                ->join("loan_collateral_types","loan_collateral_types.id","loan_collateral.loan_collateral_type_id")
                                ->select("loan_collateral_types.name as collateral_type_name","loan_collateral.collateral_number","loan_collateral.value","loan_collateral.collateral_owe","loan_collateral.collateral_date_create","loan_collateral.created_at")
                                ->where("client_id",$loan->client_id)->where("status","active")->get();
                                
                                ?>

                                @foreach($collateral as $row)
                                <?php 
                                        if($row->collateral_date_create){
                                            $collateral_date_create = KhmerDateTime::parse($row->collateral_date_create);
                                        }else{
                                            $collateral_date_create = "";
                                        }
                                    ?>
                                <tr style="font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="text-align:center">1</td>
                                    <td>{{ $row->collateral_type_name }}</td>
                                    @if($row->collateral_date_create)
                                    <td style="white-space: nowrap;">លេខ {{ $row->collateral_number }} ចុះថ្ងៃទី {{ $collateral_date_create->day() }} ខែ {{ $collateral_date_create->fullMonth() }} ឆ្នាំ {{ $collateral_date_create->year() }} </td>                                   
                                    @else
                                    <td style="white-space: nowrap;">លេខ {{ $row->collateral_number }} ចុះថ្ងៃទី N/A </td>                                   
                                    @endif
                                    <td>{{ $row->collateral_owe }}</td>
                                </tr>
                                @endforeach         
                                               
                            
                            <tr>
                                <th colspan="2" style="text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                
                                    <span>ថ្ងៃទី {{ $dateTime->day() }}  ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                                    <br/><span>តំណាងអិល ស៊ីឌីស៊ី ឃែស</span>
                                    <br/><span>ហត្ថលេខាអ្នកទទួល​ និងត្រា</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ...............................</span>

                                </th>
                                <th style="width:200px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>ថ្ងៃទី {{ $dateTime->day() }}  ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                                    <br/><span>ហត្ថលេខាអ្នកទទួល</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ...............................</span>
                                </th>
                                <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>ថ្ងៃទី {{ $dateTime->day() }}  ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                                    <br/><span>ស្នាមមេដៃស្ដាំអ្នកប្រគល</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ឈ្មោះ  {{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>
                                </th>
                                
                            </tr>                            
                            <tr style="margin:0;padding:5px;">
                                <td colspan="4" style="margin:0;padding:5px;">ផ្នែកខាងក្រោមនេះសំរាប់ប្រើប្រាស់នៅពេលអតិថិជនសងបំណុលចប់ ហើយដកយកឯកសារបញ្ជាក់កម្មសិទ្ធិរបស់ខ្លួនវិញ</td>
                            </tr>
                            <tr>
                                <th colspan="2" style="text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                
                                    <span>ថ្ងៃទី.........ខែ.........ឆ្នាំ.........</span>
                                    <br/><span>តំណាងអិល ស៊ីឌីស៊ី ឃែស</span>
                                    <br/><span>ហត្ថលេខាអ្នកទទួល​ និងត្រា</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ...............................</span>

                                </th>
                                <th style="width:200px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>ថ្ងៃទី.........ខែ.........ឆ្នាំ.........</span>
                                    <br/><span>ហត្ថលេខាអ្នកប្រគល</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ...............................</span>
                                </th>
                                <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <span>ថ្ងៃទី.........ខែ.........ឆ្នាំ.........</span>
                                    <br/><span>ស្នាមមេដៃស្ដាំអ្នកទទួល</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ...............................</span>
                                </th>
                                
                            </tr>
                           
                        </table>
                        <p>
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">សេចក្តីបញ្ជាក់ៈ</span>
                            <span>អតិថិជនអាចដកឯកសារទ្រព្យធានាយកទៅគ្រប់គ្រង និងរក្សាទុកវិញបាន ក្រោយពីបានសងផ្តាច់ ២  “ពីរ”ថ្ងៃ នៃថ្ងៃធ្វើការ។ ម្ចាស់កម្មសិទ្ធិត្រូវតែរក្សាទុកបង្កាន់ដៃនេះ សំរាប់ដកទ្រព្យតម្កល់របស់ខ្លួន មានតែអ្នកដែលផ្តិតមេដៃដាក់ទ្រព្យកម្កល់ទេដែលអាច ដកវិញបាន។ ហើយម្ចាស់កម្មសិទ្ធិឬកូនបំណុលអាចដកយកវិញបាន លុះត្រាតែសងបំណុលរួចពី អង្គការ អង្គររុងរឿង ហើយភ្ជាប់មកជាមួយនូវបង្កាន់ដៃ តម្កល់ទ្រព្យ។ ក្នុងករណីបាត់បង្កាន់ដៃនេះ អង្គការ អង្គររុងរឿង មិនទទួលខុសត្រូវឡើយ។ ករណីចាំបាច់ អង្គការ អង្គររុងរឿង តម្រូវអោយ ម្ចាស់កម្មសិទ្ធិបញ្ជាក់ពីអាជ្ញាធរ មូលដ្ឋាន ភូមិ ឃុំ/សង្កាត ។</span>
                        </p>
                    </td>
        
               
            </table>         
            </page>
            <footer></footer>  
    </body>
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
