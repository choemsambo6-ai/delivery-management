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
                            <tr style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                <td>ព្រះរាជាណាចក្រកម្ពុជា</td>
                            </tr>
                            <tr style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                <td>ជាតិ សាសនា ព្រះមហាក្សត្រ</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>🙞🙞🙞🟔🙜🙜🙜</td>
                            </tr>
                            <tr style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;text-align:center">
                                <td>ពាក្យស្នើសុំរក្សាទុកឯកសារកម្មសិទ្ធិ</td>
                            </tr>                           
                            <tr style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">
                                <td style="text-align:center">
                                    យោងលើកិច្ចសន្យាដាក់បញ្ចាំ ចុះថ្ងៃទី............ខែ.............ឆ្នាំ.......................
                                </td>
                            </tr>                 
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">- ឈ្មោះ...<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>...ភេទ...<span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>..ថ្ងៃខែឆ្នាំកំណើត...<span class="bold_text"> {{ $loan->client->dob }} </span>..កាន់ប័ណ្ណសម្គាល់លេខ...<span class="bold_text">{{ $loan->client->external_id }}</span>..ប្រភេទប័ណ្ណសម្គាល់...<span class="bold_text">@if($loan->client->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif($loan->client->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->client->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>..ចុះថ្ងៃទី...................
                                <br/>- និងឈ្មោះ...<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>...ភេទ...<span class="bold_text"> @if(@$loan->next_of_kins[0]->gender=='female') ស្រី @endif @if(@$loan->next_of_kins[0]->gender=='male') ប្រុស @endif </span>..ថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ @$loan->next_of_kins[0]->dob }}</span>..កាន់ប័ណ្ណសម្គាល់លេខ...<span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span>..ប្រភេទប័ណ្ណសម្គាល់....<span class="bold_text">@if(@$loan->next_of_kins[0]->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>..ចុះថ្ងៃទី...............ត្រូវជា...<span class="bold_text">{{ @get_client_relationship(@$loan->client->client_relationship_id)->name }}</span>
                                <br/>- អាសយដ្ឋានបច្ចុប្បន្ន៖ ផ្ទះលេខ.........ផ្លូវលេខ..........ក្រុមទី.......ភូមិ................ឃុំ-សង្កាត់..............ក្រុង-ស្រុក-ខណ្ឌ................ខេត្ដ-រាជធានី..................។
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">
                                <td><span style="font-size:16px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">សូមគោរពជូន</span></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    លោកនាយក / លោកស្រីនាយិកា <span class="bold_text">ក្រុមហ៊ុន អិលស៊ីឌីស៊ី ខេធីភី សាខា.........................................</span>មេត្ដាជ្រាបថា ដើម្បីការពារហានិភ័យផ្សេងៗដែលអាចកើតមាន ចៀសវាងការបាត់បង់ឯកសារកម្មសិទ្ធិដែលបានដាក់ធានា និងការបញ្ចាក់អះអាងបន្ថែមលើការខ្ចីប្រាក់ 
                                    <span class="bold_text">ក្រុមហ៊ុន អិលស៊ីឌីស៊ី ខេធីភី</span> យើងខ្ញុំសូមស្នើសុំប្រគល់ដោយស្ម័គ្រចិត្ដជូន <span class="bold_text">ក្រុមហ៊ុន អិលស៊ីឌីស៊ី ខេធីភី</span> ដើម្បីរក្សាទុកនូវឯកសារកម្មសិទ្ធិអចលនទ្រព្យ/ចលនទ្រព្យ រហូតដល់សង់បំណុលទាំងឡាយដែលមានជាមួយ <span class="bold_text">ក្រុមហ៊ុន អិលស៊ីឌីស៊ី ខេធីភី</span> រូចរាល់ ដូចមានបញ្ជាក់នៅចំណុចខាងក្រោម៖
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">                                    
                                    <table class="table-area">
                                        <tr>
                                            <th colspan="2" style="text-align:center">ប្រភេទអចលនទ្រព្យ</th>
                                            <th>ទី០១</th>
                                            <th>ទី០២</th>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ប្រភេទទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ប័ណ្ណសម្គាល់ទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">លេខសម្គាល់ទ្រព្យ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>                                        
                                        <tr>
                                            <th colspan="2" style="text-align:center">ប្រភេទចលនទ្រព្យ</th>
                                            <th>ប្រភេទ...................................................................</th>
                                            <th>ប្រភេទ...................................................................</th>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ម៉ាក់</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ស៊េរី</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ស្លាក់លេខ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">លេខតួ</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">លេខម៉ាស៊ីន</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ពណ៍</td>
                                            <td></td>
                                            <td></td>
                                        </tr>     
                                                                                   
                                    </table>                                    
                                </td>
                            </tr>
                            
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    យើងខ្ញុំ សូមអះអាងថាឯកសារកម្មសិទ្ធិខាងលើនេះ ពិតជាកម្មសិទ្ធិរបស់យើងខ្ញុំពិតប្រាកដ ដោយពុំមានពាក់ព័ន្ថនិងបញ្ហាអ្វីមួយ ឬជនណាមួយដែលធ្វើឲ្យបាត់បង់នូវភាពជាកម្មសិទ្ធិករឡើយ បើផ្ទុយពីនេះយើងខ្ញុំសូមទទួលខុសត្រូវចំពោះមុខច្បាប់។
                                    <br/> អាស្រ័យដូចបានជម្រាប់ជូនខាងលើ សូម លោកនាយក / លោកស្រីនាយិកា មេត្ដាទទួល និងរក្សាទុកនូវឯកសារកម្មសិទ្ធិរបស់យើងខ្ញុំដោយក្ដីអនុគ្រោះ
                                </td>
                            </tr>
                            <tr>
                                <td>
                                <br/> 
                                <table  style="width:100%;margin-top:-15px"> 
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="text-align:center;height:200px">
                                            <span>បានឃើញ និងយល់ព្រម</span>                                            
                                            <br/>ទទូលយកឯកសារកម្មសិទ្ធិរបស់ឈ្មោះ.................................
                                            <br/>មករក្សាទុកនៅក្រុមហ៊ុន អិលស៊ីឌីស៊ី ខេធីភី ការិយាល័យ.............តាមការស្នើសុំ 
                                            <br/>ថ្ងៃទី...........ខែ..............ឆ្នាំ...............
                                            <br/>ហត្ថលេខា និងត្រា
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                           
                                        </td>
                                        <td style="width:30%;text-align:center">
                                            <span>ស្នាមមេដៃសាក្សី</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>ឈ្មោះ..................................
                                        </td>
                                        <td style="text-align:center">
                                            <span>ធ្វើនៅថ្ងៃទី...............ខែ.............ឆ្នាំ....................</span>
                                            <br/>ស្នាមមេដៃភាគីអ្នកស្នើសុំរក្សាទុកឯកសារកម្មសិទ្ធិ
                                            <br/>............................................
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                           
                                            <br/><span>ឈ្មោះ................</span> <span>ឈ្មោះ..............</span>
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
