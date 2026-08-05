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
            width: 27cm;           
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
            background: white;
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:16px !important;
                margin-top:10px;
                padding:5px;     
                background: white;   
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
                <tr>
                    <td>
                            <tr>
                                <table style="width: 100%;">
                                    <tr>
                                        <td>
                                            <p style="margin-top: 18px;text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:22px;">
                                                <span style="padding-left:110px;">
                                                សម្រង់ព័ត៌មានអតិថិជនខ្ចីប្រាក់
                                                </span>
                                                <br/>
                                                <span style="padding-left:110px;">🙥🙥❆🙧🙧</span>
                                                
                                            </p>      
                                    
                                        </td>                                        
                                    </tr>
                                    <tr>
                                        <td>
                                            <div style="float:right;margin-top:-75px;text-justify: inter-word;font-size:11.9px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                លេខសម្គាល់អតិថិជនៈ <span class="bold_text" style="font-size:11.9px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{  sprintf("%'.04d\n",$loan->client_id) }}</span><br>
                                                ជំហ៊ានទីៈ <span class="bold_text" style="font-size:11.9px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $loan->cycle }}</span><br>
                                                
                                                    <table width="100%">
                                                        <tr><td>រូបិយវត្ថុ៖ </td><td style="vertical-align: middle;"><input value="1" type="checkbox" @if($loan->currency->code=='KHR') checked="checked" @endif style="margin-top:2px;"></td><td>ប្រាក់រៀល</td>
                                                            <td><input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif></td><td>ប្រាក់ដុល្លា</td>
                                                        <tr>
                                                    </table>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                <td colspan="2">
                                    <table>
                                        <tr>
                                            <td colspan="2" style="border-top:1px solid;border-left:1px solid;border-right:1px solid;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;"><span style="background-color: #d0d0d0;">I.ព័ត៌មានអតិថិជន</span> <span style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ភាគីស្នើសុំខ្ចីប្រាក់ ជាភាគី <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;"> “កូនបំណុល”</span> ដែលមានព័ត៌មានដូចខាងក្រោម៖</span> </td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-justify: inter-word;border-left:1px solid;padding-left:15px;"><span class="bold_text">១</span>-</td>
                                            <td style="border-right:1px solid">
                                                ឈ្មោះអ្នកខ្ចី  <span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span> ឡាតាំង   <span class="bold_text">{{ $loan->client->name_eng }}</span>  ឈ្មោះហៅក្រៅ  <span class="bold_text">{{ $loan->client->middle_name }}</span>  ភេទ  <span class="bold_text"> @if($loan->client->gender=='female') ស្រី @else ប្រុស @endif </span>សញ្ញាតិ ខ្មែរ ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ $loan->client->dob }} </span> ឯកសារអត្ដសញ្ញាណៈ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->client_identification_type_id=='1') checked="checked" @endif>
                                                អត្ដសញ្ញាណប័ណ្ណ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->client_identification_type_id=='2') checked="checked" @endif> សៀវភៅគ្រួសារ
                                                <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->client_identification_type_id=='9') checked="checked" @endif> សៀវភៅស្នាក់នៅ, <input value="1" type="checkbox" style="margin-top:2px;"> ផ្សេងៗ ............លេខ <span class="bold_text">{{ $loan->client->external_id }}</span> ។
                                                <p>- ស្ថានភាពគ្រូសារៈ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->marital_status=='single') checked="checked" @endif> នៅលីវ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->marital_status=='married') checked="checked" @endif> មានគ្រួសារ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->marital_status=='divorced') checked="checked" @endif> មេម៉ាយ/ពោះម៉ាយ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->client->marital_status=='widowed') checked="checked" @endif> ផ្សេងៗ...........ចំនួនសមាជិកក្នុងបន្ទុកគ្រួសារ {{ $loan->client->member }} នាក់ អ្នករកចំណូលបាន {{ number_format($loan->client->monthly_income,0) }}</p>
                                                <p style="margin-top:-10px;">- ទីកន្លែងកំណើតៈ ខេត្ដ/ក្រុងកំណើត <span class="bold_text"> {{ Province::getName(@$loan->client->province_id)->name_kh }} </span> លេខទូរស័ព្ទ <span class="bold_text">{{ $loan->client->mobile }}</span>  រយៈពេលរស់នៅ  <span class="bold_text">{{ $loan->client->duration }}</span> មុខរបប  <span class="bold_text">{{ @Profession::getName(@$loan->client->profession_id)->name }} </span></p>
                                                <p style="margin-top:-10px;">- <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->first_name!='') checked="checked" @endif> មាន <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->first_name=='') checked="checked" @endif> គ្មាន </p>
                                            </td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="border-left:1px solid;padding-left:15px;"><span class="bold_text">២</span>-</td>
                                            <td style="border-right:1px solid">                                             
                                                ឈ្មោះរួមខ្ចី  <span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span> ឡាតាំង   <span class="bold_text">{{ @$loan->next_of_kins[0]->name_eng }}</span>  ឈ្មោះហៅក្រៅ  <span class="bold_text">{{ @$loan->next_of_kins[0]->middle_name }}</span>  ភេទ  <span class="bold_text"> @if(@$loan->next_of_kins[0]->gender=='female') ស្រី @endif @if(@$loan->next_of_kins[0]->gender=='male') ប្រុស @endif </span>សញ្ញាតិ ខ្មែរ ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ @$loan->next_of_kins[0]->dob }} </span> ឯកសារអត្ដសញ្ញាណៈ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->client_identification_type_id=='1') checked="checked" @endif>
                                                អត្ដសញ្ញាណប័ណ្ណ, <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->client_identification_type_id=='2') checked="checked" @endif> សៀវភៅគ្រួសារ
                                                <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->client_identification_type_id=='9') checked="checked" @endif> សៀវភៅស្នាក់នៅ, <input value="1" type="checkbox" style="margin-top:2px;"> ផ្សេងៗ ............លេខ <span class="bold_text">{{ @$loan->next_of_kins[0]->external_id }}</span> ។
                                                <p>- ស្ថានភាពគ្រូសារៈ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->marital_status=='single') checked="checked" @endif> នៅលីវ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->marital_status=='married') checked="checked" @endif> មានគ្រួសារ, <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->marital_status=='divorced')  checked="checked" @endif> មេម៉ាយ/ពោះម៉ាយ, <input value="1" type="checkbox" style="margin-top:2px;"> ផ្សេងៗ...........ចំនួនសមាជិកក្នុងបន្ទុកគ្រួសារ {{ @$loan->next_of_kins[0]->member }} នាក់ អ្នករកចំណូលបាន {{ number_format(@$loan->next_of_kins[0]->monthly_income,0) }}</p>
                                                <p style="margin-top:-10px;">- ទីកន្លែងកំណើតៈ ខេត្ដ/ក្រុងកំណើត <span class="bold_text"> {{ @Province::getName(@$loan->next_of_kins[0]->province_id)->name_kh }} </span> លេខទូរស័ព្ទ <span class="bold_text">{{ @$loan->next_of_kins[0]->mobile }}</span>  រយៈពេលរស់នៅ  <span class="bold_text">{{ @$loan->next_of_kins[0]->duration }}</span> មុខរបប  <span class="bold_text">{{ @Profession::getName(@$loan->next_of_kins[0]->profession_id)->name }} </span></p>
                                            </td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="border-left:1px solid;border-bottom:1px solid;padding-left:15px;"><span class="bold_text">៣</span>-</td>
                                            <td style="border-right:1px solid;border-bottom:1px solid">                                             
                                            អាសយដ្ឋានបច្ចុប្បន្នៈ ផ្ទះលេខ............ផ្លូវលេខ...........ក្រុមទី..............ភូមិ.....................ឃុំ/សង្កាត់.............................ក្រុង/ស្រុក/ខណ្ឌ....................រាជធានី/ខេត្ដ...........................។
                                            </td>
                                        </tr>
                                    </table>
                                    <table style="width:100%;margin-top:5px">
                                        <tr style="background-color: #d0d0d0;"><td colspan="2" style="padding-left:10px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;">II.ព័ត៌មានឥណទាន និងទ្រព្យសម្បត្ដិអតិថិជន</td></tr>
                                    </table>
                                    <br/>
                                    <table style="margin-top:-20px;">
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-right:1px solid;border-top:1px solid;border-bottom:1px solid;">
                                            <td style="width:50%;border-top:1px solid;border-left:1px solid;border-right:1px solid;padding-left:15px;">
                                                <table style="width:100%;">
                                                    <tr>
                                                        <td colspan="2"><span style="background-color: #d0d0d0;margin-left:-15px;padding-right:10px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;">១.ព័ត៌មានឥណទាន</span>
                                                        <span style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">( <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->repayment_frequency_type=='days' && @$loan->repayment_frequency=='1') checked="checked" @endif>កម្ចីថ្ងៃ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->repayment_frequency_type=='weeks' && @$loan->repayment_frequency=='1') checked="checked" @endif>កម្ចី១សប្ដាហ៏
                                                        <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->repayment_frequency_type=='weeks' && @$loan->repayment_frequency=='2') checked="checked" @endif>កម្ចី២សប្ដាហ៏ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->repayment_frequency_type=='months' && @$loan->repayment_frequency=='1') checked="checked" @endif>កម្ចីខែ)</span>
                                                        <span style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;float:right;margin-right:15px;"><input value="1" type="checkbox" style="margin-top:2px;" checked="checked"> ការស្នើសុំឥណទានថ្មី <input value="1" type="checkbox" style="margin-top:2px;"> ការស្នើបុនហិរញ្ញប្បទាន</span>
                                                    </td>
                                                    </tr>
                                                    <tr>
                                                        <td>- ទំហំប្រាក់កម្ចី</td>
                                                        <td>{{ number_format(@$loan->principal,2)}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- រយៈពេលខ្ចី</td>
                                                        <td>{{ @$loan->loan_term }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- អត្រាការប្រាក់</td>
                                                        <td>{{ number_format(@$loan->interest_rate,2) }} %</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- សោហ៊ុយប្រតិបត្ដិការ</td>
                                                        <td>{{ @$loan->charges_conllect_po[0]->amount }} %</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- សេវាធានារ៉ាប់រងកម្ចី <input value="1" type="checkbox" style="margin-top:2px;"> ម្នាក់ <input value="1" type="checkbox" style="margin-top:2px;"> គ្រូសារ</td>
                                                        <td>...................</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- របៀបសងប្រាក់</td>
                                                        <td>@if($loan->repayment_frequency_type=="days") បង់ប្រចាំថ្ងៃ @elseif($loan->repayment_frequency_type=="weeks") បង់ប្រចាំសប្ដាហ៍ @elseif($loan->repayment_frequency_type=="weeks" && $loan->repayment_frequency==2) បង់២សប្ដាហ៍ @else ប្រចាំខែ @endif</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- គោលចំណងប្រើប្រាស់</td>
                                                        <td>{{ $loan->loan_purpose->name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- ថ្ងៃខែបញ្ចេញ</td>
                                                        <td>{{ date('d/m/Y',strtotime($loan->disbursed_on_date)) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>- ថ្ងៃខែសងប្រាក់លើកទី១</td>
                                                        <td>{{ date('d/m/Y',strtotime($loan->first_payment_date))}}</td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td style="width:50%;padding-left:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <table  style="padding-left:15px;width:100%;">
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td colspan="2" style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;padding-left:15px;"><span style="padding-left:5px;background-color: #d0d0d0;margin-left:-15px;padding-right:10px;font-size:12px;"> ២.ព័ត៌មានឥណទាន</span></td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;">បរិយាយ</td>
                                                        <td style="border-right:1px solid;padding-left:5px;padding-right:5px">ឯកត្ដា</td>
                                                        <td style="border-right:1px solid;padding-left:5px;padding-right:5px">ចំនួនឯកត្ដា</td>
                                                        <td style="border-right:1px solid;padding-left:5px;padding-right:5px;white-space: nowrap;">តម្លៃ/ឯកត្ដា</td>
                                                        <td style="padding-left:5px;padding-right:5px;white-space: nowrap;">តម្លៃសរុប</td>
                                                    </tr>
                                                   
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;">ដីកសិកម្ម</td>
                                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">{{ @$loan->clients_assets[0]->units }}</td>
                                                        <td style="border-right:1px solid;text-align:center">{{ number_format(@$loan->clients_assets[0]->qty_units,2) }}</td>
                                                        <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_assets[0]->price_in_units,2) }}</td>
                                                        <td style="text-align:right">{{ number_format(@$loan->clients_assets[0][0]->total_price,2) }}</td>
                                                    </tr>
                                
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;">ផ្ទះ</td>
                                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">{{ @$loan->clients_assets[1]->units }}</td>
                                                        <td style="border-right:1px solid;text-align:center">{{ number_format(@$loan->clients_assets[1]->qty_units,2) }}</td>
                                                        <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_assets[1]->price_in_units,2) }}</td>
                                                        <td style="text-align:right">{{ number_format(@$loan->clients_assets[1]->total_price,2) }}</td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;">ស្ថានភាពផ្ទះ</td>
                                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">{{ @$loan->clients_assets[2]->units }}</td>
                                                        <td style="border-right:1px solid;text-align:center">{{ number_format(@$loan->clients_assets[2]->qty_units,2) }}</td>
                                                        <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_assets[2]->price_in_units,2) }}</td>
                                                        <td style="text-align:right">{{ number_format(@$loan->clients_assets[2]->total_price,2) }}</td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;">ម៉ូតូ</td>
                                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">{{ @$loan->clients_assets[3]->units }}</td>
                                                        <td style="border-right:1px solid;text-align:center">{{ number_format(@$loan->clients_assets[3]->qty_units,2) }}</td>
                                                        <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_assets[3]->price_in_units,2) }}</td>
                                                        <td style="text-align:right">{{ number_format(@$loan->clients_assets[3]->total_price,2) }}</td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;">ឡាន</td>
                                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">{{ @$loan->clients_assets[4]->units }}</td>
                                                        <td style="border-right:1px solid;text-align:center">{{ number_format(@$loan->clients_assets[4]->qty_units,2) }}</td>
                                                        <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_assets[4]->price_in_units,2) }}</td>
                                                        <td style="text-align:right">{{ number_format(@$loan->clients_assets[4]->total_price,2) }}</td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;white-space: nowrap;">សត្វចិញ្ចឹមផ្សេងៗ</td>
                                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">{{ @$loan->clients_assets[5]->units }}</td>
                                                        <td style="border-right:1px solid;text-align:center">{{ number_format(@$loan->clients_assets[5]->qty_units,2) }}</td>
                                                        <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_assets[5]->price_in_units,2) }}</td>
                                                        <td style="text-align:right">{{ number_format(@$loan->clients_assets[5]->total_price,2) }}</td>
                                                    </tr>
                                                    
                                                    <tr style="border-top:1px solid;border-left:1px solid;">
                                                        <td style="padding-left:5px;border-right:1px solid;border-bottom:1px solid;text-align:right" class="bold_text">សរុប</td>
                                                        <td style="border-right:1px solid;border-bottom:1px solid;"></td>
                                                        <td style="border-right:1px solid;border-bottom:1px solid;"></td>
                                                        <td style="border-right:1px solid;border-bottom:1px solid;"></td>
                                                        <td style="border-bottom:1px solid;"></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table> 
                                    <table style="width:100%;margin-top:15px">
                                        <tr style="background-color: #d0d0d0;"><td colspan="2" style="padding-left:10px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;">III.ព័ត៌មានលំហូរសាច់ប្រាក់របស់អតិថិជន</td></tr>
                                    </table>    
                                    <br/>
                                    <table style="width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-20px;">
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">ល.រ</td>
                                            <td style="border-right:1px solid;text-align:center">ប្រភពចំណូល</td>
                                            <td style="border-right:1px solid;text-align:center">ឯកត្ដា</td>
                                            <td style="border-right:1px solid;text-align:center">សរុប</td>
                                            <td style="border-right:1px solid;text-align:center">ការចំណាយ</td>
                                            <td style="border-right:1px solid;text-align:center">ឯកត្ដា</td>
                                            <td style="border-right:1px solid;text-align:center">សរុប</td>
                                        </tr>
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">១</td>
                                            <td style="border-right:1px solid;padding-left:5px">មុខរបរទី១</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_cash_flow[0]->units }}</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow[0]->total_price,2) }}</td>
                                            <td style="border-right:1px solid;padding-left:5px">ចំណាយលើមុខរបរទី១</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_expenses[0]->units }}</td>
                                            <td style="text-align:right">{{ number_format(@$loan->clients_expenses[0]->total_price,2) }}</td>
                                        </tr>
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">២</td>
                                            <td style="border-right:1px solid;padding-left:5px">មុខរបរទី២</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_cash_flow[1]->units }}</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow[1]->total_price,2) }}</td>
                                            <td style="border-right:1px solid;padding-left:5px">ចំណាយលើមុខរបរទី២</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_expenses[1]->units }}</td>
                                            <td style="text-align:right">{{ number_format(@$loan->clients_expenses[1]->total_price,2) }}</td>
                                        </tr>
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">៣</td>
                                            <td style="border-right:1px solid;padding-left:5px">មុខរបរទី៣</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_cash_flow[2]->units }}</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow[2]->total_price,2) }}</td>
                                            <td style="border-right:1px solid;padding-left:5px">ចំណាយលើមុខរបរទី៣</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_expenses[2]->units }}</td>
                                            <td style="text-align:right">{{ number_format(@$loan->clients_expenses[2]->total_price,2) }}</td>
                                        </tr>
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">៤</td>
                                            <td style="border-right:1px solid;padding-left:5px">មុខរបរទី៤</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_cash_flow[3]->units }}</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow[3]->total_price,2) }}</td>
                                            <td style="border-right:1px solid;padding-left:5px">ចំណាយលើមុខរបរទី៤</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_expenses[3]->units }}</td>
                                            <td style="text-align:right">{{ number_format(@$loan->clients_expenses[3]->total_price,2) }}</td>
                                        </tr>
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">៥</td>
                                            <td style="border-right:1px solid;padding-left:5px">មុខរបរទី៥</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_cash_flow[4]->units }}</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow[4]->total_price,2) }}</td>
                                            <td style="border-right:1px solid;padding-left:5px">ចំណាយលើមុខរបរទី៤</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_expenses[4]->units }}</td>
                                            <td style="text-align:right">{{ number_format(@$loan->clients_expenses[4]->total_price,2) }}</td>
                                        </tr>
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:center">៦</td>
                                            <td style="border-right:1px solid;padding-left:5px">មុខរបរទី៦</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_cash_flow[5]->units }}</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow[5]->total_price,2) }}</td>
                                            <td style="border-right:1px solid;padding-left:5px">ចំណាយអាហារគ្រូសារ(គិត៣០ថ្ងៃ)</td>
                                            <td style="border-right:1px solid;text-align:center">{{ @$loan->clients_expenses[5]->units }}</td>
                                            <td style="text-align:right">{{ number_format(@$loan->clients_expenses[5]->total_price,2) }}</td>
                                        </tr>
                                       
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;">
                                            <td style="border-right:1px solid;text-align:right" colspan="3">សរុបចំណូល(ក)</td>
                                            <td style="border-right:1px solid;text-align:right">{{ number_format(@$loan->clients_cash_flow->sum('total_price'),2) }}</td>
                                            <td style="border-right:1px solid;text-align:right" colspan="2">សរុបចំណាយ(ខ)</td>
                                            <td STYLE="text-align:right">{{ number_format(@$loan->clients_expenses->sum('total_price'),2)}}</td>
                                        </tr>
                                        <tr>
                                            <td style="border-left:1px solid;border-right:1px solid;text-align:right;border-top:1px solid;border-bottom:1px solid;" colspan="6">ទឹកប្រាក់ចំណេញសុទ្ធ(គ)=(ក-ខ)</td>                                        
                                            <td style="border-right:1px solid;text-align:right;border-top:1px solid;border-bottom:1px solid;"> {{ number_format(@$loan->clients_cash_flow->sum('total_price') - @$loan->clients_expenses->sum('total_price'),2) }}</td>
                                        </tr>
                                    </table> 
                                    <table style="width:100%;margin-top:15px">
                                        <tr style="background-color: #d0d0d0;"><td colspan="2" style="padding-left:10px;font-size:12px;"><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">IV.ព័ត៌មានបំណុល</span> <span style="font-style: italic;">(ចំណាំៈសម្រាប់ព័ត៌មានបំណុលសូមដាក់បញ្ចូលទាំងបំណុលដែលបានស្នើសុំខ្ចីពីស្ថាប័នយើងចូលផងដែរ)</span></td></tr>
                                    </table> 
                                    <br/>
                  
                                    <table style="margin-top:-20px;width:100%;">
                                        <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><td>
                                            <p>- ឈ្មោះស្ថាប័ន...{{ $company_name }}...ទំហំកម្ចី.....{{ number_format(@$loan->principal,2) }}.... រយៈពេលខ្ចី....{{ number_format(@$loan->loan_term,2) }}...ប្រាក់សំណង់ប្រចាំខែ ....{{ number_format(@$loan->repayment_schedules[0]->total_due,2) }}... ប្រាក់ដើមនៅសល់...{{ number_format(@$loan->repayment_schedules[0]->total_due,2) }}......</p>
                                            @foreach(@$loan->clients_debt as $row)
                                                @if($row->company!="0")
                                                    <p style="margin-top:-20px;">- ឈ្មោះស្ថាប័ន...{{ @$row->company }}...ទំហំកម្ចី.....{{ number_format(@$row->amount_aproval,2) }}.... រយៈពេលខ្ចី....{{ number_format(@$row->inst_ending,2) }}...ប្រាក់សំណង់ប្រចាំខែ ....{{ number_format(@$row->monthly_payment,2) }}... ប្រាក់ដើមនៅសល់...{{ number_format(@@$row->balance,2) }}......</p>
                                                @endif
                                            @endforeach
                                        </td></tr>
                                        <tr style="border-top:1px solid;border-bottom:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center"><span style="background-color: #d0d0d0;">សរុបប្រាក់សំណងប្រចាំខែ(ង)......{{ number_format(@$loan->clients_debt->sum('monthly_payment')+@$loan->repayment_schedules[0]->total_due,2) }}............</span></td>
                                        </tr>
                                    </table>   
                                    <br/>
                                    <table style="margin-top:-20px;width:100%;height:50px;">
                                        <tr style="background-color: #d0d0d0;">
                                            <td style="padding:10px;width:40%;padding-left:10px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;">អនុបាតលទ្ធភាពសង = (គ) X 70 %(ង)=.....................</td>
                                            <td style="padding:10px;width:60%;padding-left:10px;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px;">(<input value="1" type="checkbox" style="margin-top:2px;">< បដិសេធ <input value="1" type="checkbox" style="margin-top:2px;"> >=1 អនុម័ត)</td>
                                        </tr>
                                    </table>  
                                    <br/>  
                                    <table style="width:100%;margin-top:-20px;">
                                        <tr style="background-color: #d0d0d0;"><td colspan="2" style="padding-left:10px;font-size:12px;"><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">V ព័ត៌មានទ្រព្យដាក់ធានាប្រាក់កម្ចី៖</span> <input value="1" type="checkbox" style="margin-top:2px;"> មាន, <input value="1" type="checkbox" style="margin-top:2px;">គ្មាន</td></tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="width:5%"></td><td><input value="1" type="checkbox" style="margin-top:2px;"> កម្មសិទ្ធិផ្ទាល់ខ្លួន, <input value="1" type="checkbox" style="margin-top:2px;">អ្នកដាក់ធានាជំនួស</td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:right;padding-right:15px;">ក-</td><td><input value="1" type="checkbox" style="margin-top:2px;"> ចលនទ្រព្យៈ</td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td></td><td>.កាត់គ្រី <input value="1" type="checkbox" style="margin-top:2px;"> ម៉ូតូ/<input value="1" type="checkbox" style="margin-top:2px;"> ឡាន ស្លាកលេខ...............................ម៉ាក................................ឆ្នាំផលិត.....................ពណ៍.........................លេខម៉ាស៊ីន............តម្លៃ.................</td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td></td><td>.កាត់គ្រី <input value="1" type="checkbox" style="margin-top:2px;"> ម៉ូតូ/<input value="1" type="checkbox" style="margin-top:2px;"> ឡាន ស្លាកលេខ...............................ម៉ាក................................ឆ្នាំផលិត.....................ពណ៍.........................លេខម៉ាស៊ីន............តម្លៃ.................</td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td></td><td>.ផ្សេងៗ ...................................................................................................................................................................................................................................</td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:right;padding-right:15px;">ខ-</td><td><input value="1" type="checkbox" style="margin-top:2px;"> អចលនទ្រព្យ៖</td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:right;padding-right:15px;"></td>
                                            <td>
                                                <table style="width:100%;">
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;text-align:center">ប្រភេទអចសនទ្រព្យ</td>
                                                        <td style="border-right:1px solid;text-align:center">ទី១</td>
                                                        <td style="text-align:center">ទី២</td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;padding-left:10px;">.ប្រភេទទ្រព្យ</td>
                                                        <td style="border-right:1px solid;"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;padding-left:10px;">.លិខិតកម្មសិទ្ធិ</td>
                                                        <td style="border-right:1px solid;"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;padding-left:10px;">.ទីតាំងនៃទ្រព្យ</td>
                                                        <td style="border-right:1px solid;"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;padding-left:10px;">.ភាពជាម្ចាស់កម្មសិទ្ធិនៃទ្រព្យ</td>
                                                        <td style="border-right:1px solid;padding-left:10px;"><input value="1" type="checkbox" style="margin-top:2px;"> របស់អ្នកខ្ចី,<input value="1" type="checkbox" style="margin-top:2px;"> របស់អ្នកដាក់ធានាជំនួស</td>
                                                        <td style="padding-left:10px;"><input value="1" type="checkbox" style="margin-top:2px;"> របស់អ្នកខ្ចី,<input value="1" type="checkbox" style="margin-top:2px;"> របស់អ្នកដាក់ធានាជំនួស</td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;padding-left:10px;">.ទំហំសរុប</td>
                                                        <td style="border-right:1px solid;"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="border-top:1px solid;border-left:1px solid;border-right:1px solid;width:100%;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="border-right:1px solid;border-bottom:1px solid;padding-left:10px;">.តម្លៃប៉ាន់ស្មាននៃទ្រព្យ</td>
                                                        <td style="border-right:1px solid;border-bottom:1px solid;"></td>
                                                        <td style="border-left:1px solid;border-right:1px solid;text-align:right;border-top:1px solid;border-bottom:1px solid;"></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table> 
                                </td>   
                                <table style="width:100%;margin-top:15px;" border="1">
                                    <tr style="background-color: #d0d0d0;"><td colspan="2" style="padding-left:10px;font-size:12px;"><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">VI.គំនូសប្ដង់បង្ហាញទីតាំងលំនៅឋាន/អាជីវកម្មរបស់អតិថិជន</span> </td></tr>
                                    <tr><td style="height:200px;"></td></tr>
                                </table>                             
                                <table style="width:100%;margin-top:15px;">
                                    <tr style="background-color: #d0d0d0;"><td colspan="2" style="padding-left:10px;font-size:12px;border-left:1px solid;border-bottom:1px solid;border-top:1px solid;border-right:1px solid;"><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">VII.ព័ត៌មានអ្នកធានា </span><span style="margin-left:40px;"><input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[0]->first_name!="") checked="checked" @endif> មាន,<input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[0]->first_name=="") checked="checked" @endif> គ្មាន </span></td></tr>
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-justify: inter-word;padding-left:15px;border-left:1px solid;border-top:1px solid;"><span class="bold_text">១</span>-</td>
                                            <td style="border-right:1px solid;">
                                                ឈ្មោះអ្នកធានា  <span class="bold_text">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span> ឡាតាំង   <span class="bold_text">{{ @$loan->guarantors[0]->name_eng }}</span>  ឈ្មោះហៅក្រៅ  <span class="bold_text">{{ @$loan->guarantors[0]->middle_name }}</span>  ភេទ  <span class="bold_text"> @if(@$loan->guarantors[0]->gender=='female') ស្រី @endif @if(@$loan->guarantors[0]->gender=='male') ប្រុស @endif </span>សញ្ញាតិ ខ្មែរ ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ @$loan->guarantors[0]->dob }} </span> ឯកសារអត្ដសញ្ញាណៈ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[0]->client_identification_type_id=='1') checked="checked" @endif>
                                                អត្ដសញ្ញាណប័ណ្ណ, <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[0]->client_identification_type_id=='2') checked="checked" @endif> សៀវភៅគ្រួសារ
                                                <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[0]->client_identification_type_id=='9') checked="checked" @endif> សៀវភៅស្នាក់នៅ, <input value="1" type="checkbox" style="margin-top:2px;"> ផ្សេងៗ ............លេខ <span class="bold_text">{{ @$loan->guarantors[0]->external_id }}</span> ។
                                                <br/><span>- ស្ថានភាពគ្រូសារៈ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->marital_status=='single') checked="checked" @endif> នៅលីវ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->marital_status=='married') checked="checked" @endif> មានគ្រួសារ, <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->next_of_kins[0]->marital_status=='divorced') checked="checked" @endif> មេម៉ាយ/ពោះម៉ាយ, <input value="1" type="checkbox" style="margin-top:2px;"> ផ្សេងៗ...........ចំនួនសមាជិកក្នុងបន្ទុកគ្រួសារ {{ @$loan->guarantors[0]->member }} នាក់ អ្នករកចំណូលបាន {{ number_format(@$loan->guarantors[0]->monthly_income,0) }}</span>
                                                <br/><span style="margin-top:-20px;">- លេខទូរស័ព្ទ <span class="bold_text">{{ $loan->client->mobile }}</span>  មុខរបរ.............ចំណូលសរុប/ខែ................ត្រូវជា</span>
                                                <br/><span style="margin-top:-20px;">- អាសយដ្ឋានបច្ចុប្បន្នៈ ផ្ទះលេខ............ផ្លូវលេខ...........ក្រុមទី..............ភូមិ.....................ឃុំ/សង្កាត់.............................ក្រុង/ស្រុក/ខណ្ឌ....................រាជធានី/ខេត្ដ...........................។</span>                                        
                                            </td>
                                        </tr>
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="padding-left:15px;border-left:1px solid;vertical-align: top;border-bottom:1px solid"><span class="bold_text">២</span>-</td>
                                            <td style="border-right:1px solid;border-bottom:1px solid"> 
                                                <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[1]->first_name!="") checked="checked" @endif> មាន <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[1]->first_name=="") checked="checked" @endif> គ្មាន                                            
                                                <br/>ឈ្មោះអ្នករូមធានា  <span class="bold_text">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }}</span> ឡាតាំង   <span class="bold_text">{{ @$loan->guarantors[1]->name_eng }}</span>  ឈ្មោះហៅក្រៅ  <span class="bold_text">{{ @$loan->guarantors[1]->middle_name }}</span>  ភេទ  <span class="bold_text"> @if(@$loan->guarantors[1]->gender=='female') ស្រី @endif @if(@$loan->guarantors[1]->gender=='male') ប្រុស @endif </span>សញ្ញាតិ ខ្មែរ ថ្ងៃខែឆ្នាំកំណើត <span class="bold_text"> {{ @$loan->guarantors[1]->dob }} </span> ឯកសារអត្ដសញ្ញាណៈ <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[1]->client_identification_type_id=='1') checked="checked" @endif>
                                                អត្ដសញ្ញាណប័ណ្ណ, <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[1]->client_identification_type_id=='9') checked="checked" @endif> សៀវភៅគ្រួសារ
                                                <input value="1" type="checkbox" style="margin-top:2px;" @if(@$loan->guarantors[1]->client_identification_type_id=='9') checked="checked" @endif> សៀវភៅស្នាក់នៅ, <input value="1" type="checkbox" style="margin-top:2px;"> ផ្សេងៗ ............លេខ <span class="bold_text">{{ @$loan->guarantors[1]->external_id }}</span> ។
                                                <br/><span>- ស្ថានភាពគ្រូសារៈ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> នៅលីវ <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> មានគ្រួសារ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> មេម៉ាយ/ពោះម៉ាយ, <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> ផ្សេងៗ...........ចំនួនសមាជិកក្នុងបន្ទុកគ្រួសារ {{ @$loan->guarantors[1]->member }} នាក់ អ្នករកចំណូលបាន {{ number_format(@$loan->guarantors[1]->monthly_income,0) }}</span>
                                                <br/><span style="margin-top:-20px;">- លេខទូរស័ព្ទ <span class="bold_text">{{ $loan->client->mobile }}</span>  មុខរបរ.............ចំណូលសរុប/ខែ................ត្រូវជា</span>
                                                <br/><span style="margin-top:-20px;">- អាសយដ្ឋានបច្ចុប្បន្នៈ ផ្ទះលេខ............ផ្លូវលេខ...........ក្រុមទី..............ភូមិ.....................ឃុំ/សង្កាត់.............................ក្រុង/ស្រុក/ខណ្ឌ....................រាជធានី/ខេត្ដ...........................។</span>                                        
                                            </td>
                                        </tr>
                                </table>
                                <br/> 
                                <table  style="width:100%;margin-top:-15px"> 
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="text-align:center;height:200px">
                                            <span>ថ្ងៃទី...........ខែ............ឆ្នាំ</span>
                                            <br/><span>ស្នាមមេដៃអ្នកស្នើសុំខ្ចីប្រាក់</span>
                                            <br/><span style="margin-left:50px;">អ្នកខ្ចី</span> <span style="padding:50px;">អ្នករួមកម្ចី</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ...<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span></span>     <span>ឈ្មោះ...<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span></span>
                                        </td>
                                        <td style="width:60%;"></td>
                                        <td style="text-align:center">
                                            <span>រៀបចំដោយមន្ដ្រីឥណទាន</span>
                                            <br/><span>ថ្ងៃទី.......ខែ.........ឆ្នាំ........</span>
                                            <br/>ហត្ថលេខាមន្រ្ដីឥណទាន
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ..............</span>
                                        </td>
                                    </tr>
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td></td>
                                        <td style="text-align:center;">សេចក្ដីបញ្ជាក់របស់អ្នកអនុម័តកម្ចី ( <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> អនុម័ត <input value="1" type="checkbox" style="margin-top:2px;" @if($loan->currency->code=='USD') checked="checked" @endif> បដិសេធ)
                                            <br>.........................................................................
                                            <br>.........................................................................
                                            <br/>ថ្ងៃទី............ខែ..............ឆ្នាំ........
                                            <br/>ហត្ថលេខាអ្នកអនុម័តកម្ចី
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            </td>
                                        <td></td>
                                    </tr>
                                </table>
                            </tr>
                        </table>
                    </td>
                </tr>   
            </table>           
        </page>
    </body>
    <script type ="text/javascript">
    (function () {       
        // window.print();
    })();
</script>
</html>
