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
                                <td>លិខិតបញ្ជាក់កម្មសិទ្ធិលើចលនទ្រព្យ (ម៉ូតូ/ឡាន)</td>
                            </tr>                           
                            <tr style="font-size:12px;text-align:center">
                                <td style="text-align:center">
                                    (ប្រើប្រាស់ក្នុងការករណីកាត់គ្រីម៉ូតូ,ឡាន ដែលដាក់ធានា មិនទាន់បានផ្ទេរឈ្មោះកម្មសិទ្ធិ ឬមិនមានកិច្ចសន្យាទិញ លក់ លើកលែងករណីការដាក់ធានាជំនួស)
                                </td>
                            </tr>                 
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">- ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ...<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>...ភេទ....<span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>..ថ្ងៃខែឆ្នាំកំណើត...<span class="bold_text"> {{ $loan->client->dob }} </span>..កាន់ប័ណ្ណសម្គាល់លេខ...<span class="bold_text">{{ $loan->client->external_id }}</span>..ប្រភេទប័ណ្ណសម្គាល់...<span class="bold_text">@if($loan->client->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif($loan->client->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->client->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>..ចុះថ្ងៃទី...................
                                <br/>- និងឈ្មោះ..<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>...ភេទ...<span class="bold_text"> @if(@$loan->next_of_kins[0]->gender=='female') ស្រី @endif @if(@$loan->next_of_kins[0]->gender=='male') ប្រុស @endif </span>..ថ្ងៃខែឆ្នាំកំណើត..<span class="bold_text"> {{ @$loan->next_of_kins[0]->dob }}</span>..កាន់ប័ណ្ណសម្គាល់លេខ...<span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span>..ប្រភេទប័ណ្ណសម្គាល់....<span class="bold_text">@if(@$loan->next_of_kins[0]->client_identification_type_id=='1') អត្ដសញ្ញាណប័ណ្ណ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='2') សៀវភៅគ្រួសារ @elseif(@$loan->next_of_kins[0]->client_identification_type_id=='9') សៀវភៅស្នាក់នៅ @else ផ្សេងៗ @endif</span>..ចុះថ្ងៃទី...............ត្រូវជា.<span class="bold_text">{{ @get_client_relationship(@$loan->client->client_relationship_id)->name }}</span>
                                <br/>- អាសយដ្ឋានបច្ចុប្បន្ន៖ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ផ្ទះផ្ទាល់ខ្លួន,<input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ផ្ទះឪពុកម្ដាយ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ផ្ទះសាច់ញាតិ / មិត្ដភ័ក្រ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif>ផ្ទះ/បន្ទប់ជូល ដែលមានទីតាំង៖
                                 ផ្ទះលេខ.........ផ្លូវលេខ..........ក្រុមទី.......ភូមិ................ឃុំ-សង្កាត់..............ក្រុង-ស្រុក-ខណ្ឌ................ខេត្ដ-រាជធានី..................។
                                </td>
                            </tr>                           
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">
                                    យើងខ្ញុំសូមបញ្ជាក់ និងធានាអះអាងថា ចលនទ្រព្យដែលមានភិនភាគ ដូចខាងក្រោម៖
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px;">                                    
                                    <table class="table-area">   
                                        <tr>
                                            <th colspan="2">ទ្រព្យ</th>
                                            <th>ទី១</th>
                                            <th>ទី២</th>
                                        </tr>                                                                       
                                        <tr>
                                            <td colspan="2" style="text-align:center">ប្រភេទចលនទ្រព្យ</td>
                                            <td><input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ម៉ូតូ,<input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ឡាន</td>
                                            <td><input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ម៉ូតូ,<input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ឡាន</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ម៉ាក់</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ឆ្នាំផលិត</td>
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
                                    ពិតជាកម្មសិទ្ធិផ្ទាល់ខ្លួនរបស់យើងខ្ញុំពិតប្រាកដមែន។
                                    <br/>ប្រសិនបើពុំពិតប្រាកដដូចសេចក្ដីបញ្ជាក់ និងធានាអះអាងខាងលើនេះទេ យើងខ្ញុំសូមទទួលខុសត្រូវចំពោះមុខច្បាប់ ។ យើងខ្ញុំសូមផ្ដិតមេដៃស្ដាំទុកជាភស្ដុតាង។
                                    <span style="text-align:center">ធ្វើនៅ ថ្ងៃទី..................ខែ..................ឆ្នាំ...................</span>
                                </td>
                            </tr>
                            <tr>
                                <td style="width:100%;">
                                    <table style="width:100%;"> 
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center;width:50%;">
                                                <span>ស្នាមមេដៃសាក្សី</span>                                            
                                                <br/>                                            
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/><span>ឈ្មោះ................</span> <span>ឈ្មោះ..............</span>
                                            </td>
                                            
                                            <td style="text-align:center;width:50%;">
                                                <span>ស្នាមមេដៃភាគីម្ចាស់ទ្រព្យ</span>
                                                <br/>                                            
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>                                           
                                                <br/><span>ឈ្មោះ................</span> <span>ឈ្មោះ..............</span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="width:100%">
                                    <table  style="width:100%;"> 
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center;width:50%">
                                                <span>លេខៈ.........................</span>      
                                                <br/>បានឃើញ និងបញ្ជាក់ថាៈ សេចក្ដីបញ្ជាក់របស់លោកមេភូមិ..................
                                                <br/>ខាងលើនេះ ពិតជាត្រឹមត្រូវប្រាកដមែន                                           
                                                <br/>ថ្ងៃទី.................ខែ....................ឆ្នាំ.................    
                                                <br/>មេឃុំ/ចៅសង្កាត់                                       
                                                <br/>ហត្ថលេខា និងត្រា
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                            </td>
                                            
                                            <td style="text-align:center;width:50%">
                                                <span>បានឃើញ និងបញ្ជាក់ថា៖</span>
                                                <br/>ឈ្មោះខាងលើនេះ ពិតជាម្ចាស់កម្មសិទ្ធិលើចលទ្រព្យដែលបានរៀបរាប់ខាងលើពិតប្រាកដមែន                                       
                                                <br/>ថ្ងៃទី.................ខែ....................ឆ្នាំ.................    
                                                <br/>មេភូមិ........................................................                                      
                                                <br/>ហត្ថលេខា និងត្រា
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>                                           
                                                <br/>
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
    <!-- <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script> -->
</html>
