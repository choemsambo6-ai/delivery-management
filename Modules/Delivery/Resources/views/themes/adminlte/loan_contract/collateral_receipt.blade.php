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
                        <p style="text-align:center;">🙞🙞🙞🟔🙜🙜🙜</p>
                        <p style="text-align:right;">លេខសម្គាល់អតិថិជន.....................</p>
                        <p  style="font-weight:bold;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">បង្កាន់ដៃតម្កល់ទ្រព្យ/ទ្រព្យធានា</p>
                        <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ក.អត្ដសញ្ញាណភាគីដាក់ទ្រព្យធានា</p>
                        <p style="margin-top:-15px;">
                            ១- ឈ្មោះ......<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>............និងឈ្មោះ..........<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>.....................
                            <br/>២- ឈ្មោះ....<span class="bold_text">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span>....និងឈ្មោះ..........<span class="bold_text">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }}</span>.........ត្រូវជា.....<span class="bold_text">{{ @get_client_relationship(@$loan->guarantors[1]->client_relationship_id)->name }}</span>
                            <br/>បានដាក់ទ្រព្យតម្លល់ធានាប្រាក់កម្ចី <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ផ្ទាល់ខ្លូន <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif>ជំនួសឲ្យកូនបំណុលឈ្មោះ...........................................
                        </p>
                        <p style="margin-top:-15px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">ខ-ប្រភេទឯកសារទ្រព្យ/ទ្រព្យធានា</p>
                        <table style="width:100%;">
                            <tr>
                                <td>១-.......................................................</td>
                                <td>លេខ.....................................................</td>
                                <td>ចុះថ្ងៃទី..........ខែ............ឆ្នាំ.........................</td>
                            </tr>
                            <tr>
                                <td>២-.......................................................</td>
                                <td>លេខ.....................................................</td>
                                <td>ចុះថ្ងៃទី..........ខែ............ឆ្នាំ.........................</td>
                            </tr>
                            <tr>
                                <td>៣-.......................................................</td>
                                <td>លេខ.....................................................</td>
                                <td>ចុះថ្ងៃទី..........ខែ............ឆ្នាំ.........................</td>
                            </tr>
                            <tr>
                                <td>៤-.......................................................</td>
                                <td>លេខ.....................................................</td>
                                <td>ចុះថ្ងៃទី..........ខែ............ឆ្នាំ.........................</td>
                            </tr>
                            
                        </table>
                        <br/>
                            <table class="table table-bordered body" style="margin-top:-15px;">

                            <tr>
                                <th style="text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;width:33.33%">
                                    <span>ថ្ងៃទី {{ $dateTime->day() }}  ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                                    <br/><span>តំណាងក្រុមហ៊ុន អង្គររុងរឿង</span>
                                    <br/><span>ហត្ថលេខាអ្នកទទួល​ និងត្រា</span>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ...............................</span>

                                </th>
                                <th style="width:33.33%;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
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
                                <th style="width:33.33%;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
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
                                <td colspan="3" style="margin:0;padding:5px;text-align:center">ផ្នែកខាងក្រោមនេះសម្រាប់ប្រើប្រាស់នៅពេលដែលធ្វើការប្រគល់ឯកសារទ្រព្យ/ទ្រព្យធានាឲ្យភាគីដាក់ធានាវិញ។</td>
                            </tr>
                            <tr>
                                <th  style="text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                
                                    <span>ថ្ងៃទី.........ខែ.........ឆ្នាំ.........</span>
                                    <br/><span>តំណាងក្រុមហ៊ុន អង្គររុងរឿង</span>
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
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px;">សេចក្តីបញ្ជាក់បន្ថែម៖</span>
                            <br/>- អតិថិជនត្រូវរក្សាបង្គាន់ដៃតម្គល់ទ្រព្យ/ទ្រព្យធានា សម្រាប់ជាធ្វើការដកយកទ្រព្យរបស់ខ្លួនដែលបានតម្កល់ ត្រឡប់ទៅវិញ ពីក្រុមហ៊ុន។
                            <br/>- លក្ខខណ្ឌដកយកធានាទ្រព្យធានាត្រូវគោរពតាមលក្ខខណ្ឌដែលមានចែងក្នុង ពាក្យស្នើសុំរក្សាទុកឯកសារកម្មសិទ្ធិ។
                            <br/>- អតិថិន ឬម្ចាស់ទ្រព្យធានា អាចដកយកទ្រព្យធានានេះវិញបាន លុះត្រាតែកូចបំណុលបានជំរះបំណុលជាមួយ ក្រុមហ៊ុន អង្គររុងរឿង រួចរាល់ហើយភ្ចាប់មកជាមួយនូវបង្គាន់ដៃតម្គល់ទ្រព្យ / ទ្រព្យធានានេះ។
                            <br/>- ក្នុងករណីបាត់បង្កាន់ដៃនេះ ក្រុមហ៊ុន អង្គររុងរឿង មិនទទូលខុសត្រូវឡើយ ។ ករណីចាំបាច់ក្រុមហ៊ុន អាចតម្រូវឲ្យមានសេចក្ដីបញ្ជាក់ពីអាជ្ងាធរមានសមត្ថកិច្ច។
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
