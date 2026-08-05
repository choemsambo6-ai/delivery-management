<!DOCTYPE html>
<html lang="en">
<link rel="preload" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer"></noscript>
<link href="//db.onlinewebfonts.com/c/98074c2952cf712f03204967c998d2ca?family=Khmer+OS+Muol" rel="stylesheet" type="text/css"/>
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">   
<head>
    <title>{{ trans_choice('loan::general.repayment',1) }}  {{ trans_choice('loan::general.schedule',1) }}</title>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:14px !important;
            width: 29.7cm;
            height: 21cm;
            padding:5px;
        }
        
        @font-face {
            font-family: Battambang,'Roboto', sans-serif !important; 
            font-size:18px !important;   
            padding:5px;        
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;
            padding:5px;
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:18px !important;
                padding:12px;
                }
            /* ... the rest of the rules ... */
            }
        .table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 20px;
            display: table;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-justify {
            text-align: justify;
        }

        .pull-right {
            float: right !important;
        }

        span {
            font-weight: bold;
        }

        .col {
            margin-bottom: -99999px;
            padding-bottom: 99999px;
            font-weight: bold;
        }

        .col-wrap {
            overflow: hidden;
        }

        table.pretty {
            width: 100%;
            border-collapse: collapse;
        }

        table.pretty th, table.pretty td {
            border: 1px solid gainsboro;
            padding: 0.2em;
        }

        table.pretty caption {
            font-style: italic;
            font-weight: bold;
            margin-left: inherit;
            margin-right: inherit;
        }

        table.pretty thead tr th {
            border-bottom: 2px solid;
            font-weight: bold;
            text-align: center;
        }

        table.pretty thead tr th.empty {
            border: 0 none;
        }

        table.pretty tfoot tr th {
            border-bottom: 2px solid;
            border-top: 2px solid;
            font-weight: bold;
            text-align: center;
        }

        table.pretty tbody tr th {
            text-align: center;
        }

        table.pretty tbody tr td {
            border-top: 1px solid;
            text-align: center;
        }

        table.pretty tbody tr.odd td {
            background: none repeat scroll 0 0 #EBF4FB;
        }

        table.pretty tbody tr.even td {
            background: none repeat scroll 0 0 #BCEEEE;
        }

        table.pretty thead tr th.highlightcol {
            border-color: #2E6E9E #2E6E9E gainsboro;
            border-style: solid;
            border-width: 2px 2px 1px;
        }

        table.pretty tfoot tr th.highlightcol {
            border-left: 2px solid #2E6E9E;
            border-right: 2px solid #2E6E9E;
        }

        table.pretty thead tr th.lefthighlightcol, table.pretty tbody tr td.lefthighlightcol, table.pretty tfoot tr th.lefthighlightcol {
            border-left: 2px solid #2E6E9E;
        }

        table.pretty thead tr th.righthighlightcol, table.pretty tbody tr td.righthighlightcol, table.pretty tfoot tr th.righthighlightcol {
            border-right: 2px solid #2E6E9E;
        }

        table.pretty thead tr th.lefthighlightcolheader, table.pretty tbody tr td.lefthighlightcolheader, table.pretty tfoot tr th.lefthighlightcolheader {
            border-left: 2px solid #2E6E9E;
        }

        table.pretty thead tr th.righthighlightcolheader, table.pretty tbody tr td.righthighlightcolheader, table.pretty tfoot tr th.righthighlightcolheader {
            border-right: 2px solid #2E6E9E;
        }

        .strikethrough {
            text-decoration: line-through;
            color: red;
        }

        .month, .year {
            margin: 2px;
        }

        caption, th {
            text-align: left;
        }


        .font-11 {
            font-size: 11px;
        }

        .style-0 {
            empty-cells: show;
            table-layout: fixed;
            width: 1315pt
        }

        .style-1 {
            color: white;
            padding-left: 10pt;
            font-size: 14pt;
            font-family: "Arial";
            font-weight: bold;
            font-style: normal;
            text-decoration: none;
            text-align: left;
            word-spacing: 0pt;
            letter-spacing: 0pt;
            background-color: #339933
        }


        .opacity-75 {
            opacity: 0.75;
            filter: alpha(opacity=75);
        }

        .opacity-50 {
            opacity: 0.5;
            filter: alpha(opacity=50);
        }

        .opacity-25 {
            opacity: 0.25;
            filter: alpha(opacity=25);
        }

        .opacity-0 {
            opacity: 0;
            filter: alpha(opacity=0);
        }

        .no-edge-top {
            top: 0;
        }

        .no-edge-bottom {
            bottom: 0;
        }

        .no-edge-left {
            left: 0;
        }

        .no-edge-right {
            right: 0;
        }
    </style>
    
</head>
<body>
<page size="A4">
    <div>       
        <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;float:left; "/>
        @endif -->
        <!-- <h3 class="text-center" style="font-weight:bold;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px;">{{$company_name}}</h3>
        <h3 class="text-center" style="font-weight:bold;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px;margin-top:-20px;">LSK Finance</h3> -->
        <h2 class="text-center" style="font-weight:bold;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;margin-top:-20px;">តារាងបង់ប្រាក់</h2>
    </div>
    <div style="clear: both" >
        <div style="float: left; width: 60%">
        <?php 
               
                $ccy = "";
                switch($loan->currency->code){
                    case "USD":
                        $ccy = "ដុល្លារ";
                    break;
                    case "KHR":
                        $ccy = "រៀល";
                    break;
                }
                $productType = \DB::table("loan_products")
                                ->join("loans","loans.loan_product_id","=","loan_products.id")
                                ->first();
                
            ?>
            <table class="table" style="border-left:2px solid #00000085;border-radius: 10px 0 0 10px;border-top:2px solid #00000085;border-bottom:2px solid #00000085;padding:10px">
                <tbody>    
                <tr>
                    <td><span>ប្រភេទរូបិយប័ណ្ណ</span>: <span style="font-weight:bold">ប្រាក់{{ $ccy }}</span></td>                   
                    <td>
                        @if(!empty($loan->group->group_name_kh))
                        <span>ឈ្មោះក្រុមៈ</span> {{ $loan->group->group_name_kh }}
                        <!-- <span>ប្រភេទកម្ចីៈ</span> {{ $loan->loan_product->short_name }} -->
                        @endif
                    </td>                   
                </tr>           
                <tr>
                    <td><span>យោងៈ </span> កិច្ចសន្យាលេខ <span style="font-weight:bold">{{ sprintf("%'.04d\n",$loan->loan_contract->contract_no) }}</span></td>                   
                    <td>
                        @if(!empty($loan->group->group_name_kh))
                        <span>លេខក្រុមៈ</span> {{ sprintf("%'.04d\n",$loan->group->id) }}
                        <!-- <span>ប្រភេទកម្ចីៈ</span> {{ $loan->loan_product->short_name }} -->
                        @endif
                    </td>                   
                </tr>
                <tr>
                    <?php 
                        $customer_code = DB::table("custom_fields_meta")->where('parent_id',$loan->id)->first();
                    ?>
                    <td colspan="2"><span>លេខកូដអតិថិជន:</span> {{ $loan->account_number }}
                    <!-- {{ $loan->loan_product->product_code}}-{{trim(sprintf("%'.04d\n",$loan->client->id))}} -->
                    <!-- @if(@$loan->product_cycle!="")-{{trim(sprintf("%'.03d\n",$loan->product_cycle))}}@endif  -->
                    </td>                   
                                      
                </tr>
                <tr>
                    <td colspan="2"><span>ឈ្មោះអតិថិជន:</span> 
                        @if(!empty($loan->client))
                            {{$loan->client->first_name}} {{$loan->client->last_name}} @if(@$loan->next_of_kins[0]['first_name']) និង {{ @$loan->next_of_kins[0]['first_name'] }} {{ @$loan->next_of_kins[0]['last_name'] }}@endif
                        @endif
                    </td>
                   
                </tr>
                <tr>
                    <td colspan="2"><span>លេខទូរស័ព្ទអតិថិជន:</span> 
                        @if(!empty($loan->client))
                            {{ $loan->client->mobile }} @if($loan->client->phone!="") / {{ $loan->client->phone }} @endif
                        @endif
                    </td>                    
                </tr>
                <tr>
                    <td colspan="2">
                    <?php $provinces = DB::table('provinces')->where('province_id',$loan->client->province_id)->first();?>
                    <?php $districts = DB::table('districts')->where('district_id',$loan->client->district_id)->first();?>
                    <?php $communes = DB::table('communes')->where('commune_id',$loan->client->commune_id)->first();?>
                    <?php $villages = DB::table('villages')->where('village_id',$loan->client->village_id)->first();?>
                    <div>
                        <span>អាសយដ្ឋាន:</span>{{ $villages->name_kh }};{{ $communes->name_kh }};{{ $districts->name_kh }};{{ $provinces->name_kh }}
                    </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                     <span>មន្ត្រីឥណទាន:</span> {{ $loan->loan_officer->first_name }} {{ $loan->loan_officer->last_name }} ({{ $loan->loan_officer->phone }})
                    </td>
                </tr>
                </tbody>
            </table>   
        </div>
        <div style="float: left; width: 40%;">
            <table class="table" style="border-right:2px solid #00000085;border-radius:0 10px 10px 0;border-top:2px solid #00000085;border-bottom:2px solid #00000085;padding:10px;">
                <tbody>
                <tr>
                    <td colspan="2"><span style="font-family: Khmer OS Muol,'Roboto', sans-serif !important;font-size:12px;">ឧបសម្ពន័១</td>                   
                </tr>
                <tr>                   
                    <td colspan="2"><span>វដ្តទីៈ </span> {{ $loan->cycle }}</td>
                    <!-- <td><span>រូបិយបណ្ណៈ</span>{{ $ccy }}</td> -->
                </tr>
                <tr>
                    <td colspan="2"><span>ចំនួនទឹកប្រាក់ខ្ចី</span>: {{number_format($loan->principal,2)}} {{ $ccy }}</td>                    
                </tr>
                <!-- <tr>
                    <td colspan="2"><span>គោលបំណង</span>: {{ $loan->loan_purpose->name }}</td>                    
                </tr> -->
                <tr>
                    <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->disbursed_on_date);?>
                    <td colspan="2"><span>ថ្ងៃបើកប្រាក់</span>: {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                    
                </tr>
                <tr>
                    <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->expected_first_payment_date);?>
                    <td colspan="2"><span>ថ្ងៃបង់ប្រាក់ដំបូង</span>: {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                    
                </tr>
                <tr>
                    <td colspan="2"><span>អត្រាការប្រាក់ៈ</span> 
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
                       
                    </td>   
                </tr>
                <tr>
                    <td><span>រយៈពេលៈ</span> {{$loan->loan_term }} វគ្គ ({{ $loan->repayment_frequency }} 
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
                        ?>ម្ដង)
                        </td>
                    <td id="penalties"></td>
                </tr>               
                </tbody>
            </table>
        </div>       
    </div>    
    <div style="clear: both;margin-top: 20px">
        <table class="pretty displayschedule" id="repaymentschedule" style="margin-top: 20px;">
            <colgroup span="3"></colgroup>
            <colgroup span="3">
                <col class="lefthighlightcol">
                <col>
                <col class="righthighlightcol">
            </colgroup>
            <colgroup span="3">
                <col class="lefthighlightcol">
                <col>
                <col class="righthighlightcol">
            </colgroup>
            <colgroup span="3"></colgroup>
            <thead>            
            <tr>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ល.រ</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ថ្ងៃ</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ថ្ងៃទី</th>   
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ចំនួនថ្ងៃ</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ប្រាក់ដើម</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ការប្រាក់</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">សេវាត្រួតពិនិត្យ</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">សរុបប្រាក់ត្រូវបង់</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ប្រាក់ដើមនៅសល់</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ថ្ងៃបានបង់</th>
                <th scope="col" style="font-weight: bold;border:1px solid #00000085;">ផ្សេងៗ</th>                
            </tr>
            </thead>
            <tbody>
            <?php
            $count = 1;
            $total_days = 0;
            $total_principal = 0;
            $total_interest = 0;
            $total_fees = 0 + $loan->disbursement_charges;
            $total_penalties = 0;
            $total_due = 0;
            $total_paid = 0 + $loan->disbursement_charges;
            $total_outstanding = 0;
            $balance = $loan->principal
            ?>
            @foreach($loan->repayment_schedules as $key)
                <?php
                $days = \Carbon\Carbon::parse($key->due_date)->diffInDays(\Illuminate\Support\Carbon::parse($key->from_date));
                if($days==0){
                    $total_days = $total_days + 1;
                } else {
                    $total_days = $total_days + $days;
                }
                
                $balance = $balance - $key->principal;
                $principal = $key->principal - $key->principal_waived_derived - $key->principal_written_off_derived;
                $interest = $key->interest - $key->interest_waived_derived - $key->interest_written_off_derived;
                $fees = $key->fees - $key->fees_waived_derived - $key->fees_written_off_derived;
                $penalties = $key->penalties - $key->penalties_waived_derived - $key->penalties_written_off_derived;
                $due = $principal + $interest + $fees + $penalties;
                $paid = $key->principal_repaid_derived + $key->interest_repaid_derived + $key->fees_repaid_derived + $key->penalties_repaid_derived;
                $outstanding = $due - $paid;
                $total_principal = $total_principal + $principal;
                $total_interest = $total_interest + $interest;
                $total_fees = $total_fees + $fees;
                $total_penalties = $total_penalties + $penalties;
                $total_due = $total_due + $due;
                $total_paid = $total_paid + $paid;
                $total_outstanding = $total_outstanding + $outstanding;               
                ?>
                <tr>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{$count}}</td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085"><?php 
                        $dateTime =\KhmerDateTime\KhmerDateTime::parse($key->due_date);
                        echo $dateTime->fullDay();
                        $date_now = \KhmerDateTime\KhmerDateTime::parse(Date("Y-m-d"));
                    ?></td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">
                        {{ $key->num_days}}
                    </td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">
                        @if($loan->currency->code=='KHR')
                            @if(substr($principal,-2)<=49 && substr($principal,-2)>=01)
                             {{number_format(round($principal+100,-2),$loan->decimals)}}
                             @else
                             {{number_format(round($principal,-2),$loan->decimals)}}
                             @endif
                            
                        @else
                            {{ number_format($principal,$loan->decimals)}}
                        @endif
                    </td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">
                        @if($loan->currency->code=='KHR')
                            @if(substr($interest,-2)<=49 && substr($interest,-2)>=01)
                             {{number_format(round($interest+100,-2),$loan->decimals)}}
                             @else
                             {{number_format(round($interest,-2),$loan->decimals)}}
                             @endif
                            
                        @else
                            {{ number_format($interest,$loan->decimals)}}
                        @endif
                    </td>
                    <td style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{number_format($fees,$loan->decimals)}}</td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">
                        @if($loan->currency->code=='KHR')
                            @if(substr($due,-2)<=49 && substr($due,-2)>=01)
                             {{number_format(round($due+100,-2),$loan->decimals)}}
                             @else
                             {{number_format(round($due,-2),$loan->decimals)}}
                             @endif
                        @else
                            {{number_format($due,$loan->decimals)}}
                        @endif
                        </td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">
                            @if($loan->currency->code=='KHR')
                                @if(substr($balance,-2)<=49 && substr($balance,-2)>=01)
                                    {{number_format(round($balance+100,-2),$loan->decimals)}}
                                @else
                                    {{number_format(round($balance,-2),$loan->decimals)}}
                                @endif
                            @else
                                {{number_format($balance,$loan->decimals)}}
                            @endif
                       
                        </td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085"></td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085"></td>                    
                </tr>
                <?php
                $count++;
                ?>
            @endforeach
            </tbody>
            <!-- <tfoot class="ui-widget-header">
            <tr>
                <th colspan="2">{{trans_choice('loan::general.total',1)}}</th>
                <th></th>
                <th>{{$total_days}}</th>
                <th>
                    @if($loan->currency->code=='KHR')
                        {{number_format(round($total_principal,-2),$loan->decimals)}}
                    @else
                        {{number_format($total_principal,$loan->decimals)}}
                    @endif
                </th>
                <th>
                    @if($loan->currency->code=='KHR')
                        {{number_format(round($total_due,-2),$loan->decimals)}}
                    @else
                        {{number_format($total_due,$loan->decimals)}}
                    @endif
                </th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            </tfoot> -->
        </table>
        <div class="float: right;width: 100%">
            <table class="table" width="100%">
                <tr>
                    <td style="float:right;margin-right:75px;">ធ្វើនៅ <span style="font-weight:bold;font-family: 'Battambang', 'Roboto', sans-serif !important;">ភ្នំពេញ</span> ថ្ងៃទី {{ $date_now->day() }} ខែ {{ $date_now->fullMonth() }} ឆ្នាំ {{ $date_now->year() }}</td>
                </tr>
            </table>
        </div>
        <div style="float: left; width: 40%">
            <table class="table">
                <tr>
                    <td style="text-align:center;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">ហត្ថលេខានិងត្រា</td>
                </tr>
                <tr>
                    <td style="text-align:center;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">គណនេយ្យករ</td>
                </tr>
                <tr>
                    <td style="text-align:center;font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:23px;">
                        <br/> 
                        <br/>   
                                                                
                        .....................
                          
                    </td>
                </tr>            
            </table>
        </div>
        
        <div style="float: right; width: 40%">
            <table class="table">                
                <tr>
                    <td style="text-align:center;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">ស្នាមមេដៃអ្នកទទួលប្រាក់</td>
                </tr>
                <tr>
                    <td style="text-align:center;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">អតិថិជន</td>
                </tr>
                <tr>
                    <td style="text-align:center;font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:23px;">
                        <br/>        
                        <br/>      
                                                           
                        {{$loan->client->first_name}} {{$loan->client->last_name}}
                    </td>
                </tr>
            </table>
        </div>
        <div style="float:left">
            <!-- <P style="font-family:'Battambang', 'Roboto', sans-serif !important;">បញ្ជាក់៖</p> -->
                <p style="font-family:'Battambang', 'Roboto', sans-serif !important;margin-top:-15px;">- មានតែឈ្មោះម្នាក់ក្នុងចំណោមអ្នកទាំងពីរ(ប្ដី/ប្រពន្ធ)មានសិទ្ធក្នុងការទទួលប្រាក់ ឬដកប្រាក់ និងដកយកឯកសារបាន។<p>
                <!-- <p style="font-family:'Battambang', 'Roboto', sans-serif !important;margin-top:-15px;">- ទទួលប្រាក់ចាប់ពីម៉ោង 8:00 នាទីព្រឹករហូតដល់ 3:00នាទីល្ងាចរៀងរាល់ម៉ោងធ្វើការគឺចាប់ពីថ្ងៃច័ន្ទទៅដល់ថ្ងៃសៅរ៍មួយព្រឹក។</p>
                <p style="font-family:'Battambang', 'Roboto', sans-serif !important;margin-top:-15px;">- ការទូរទាត់បញ្ចាំ អតិថិជនអាចធ្វើការទូទាត់តាមការិយាល័យ {{$company_name}} និងភ្ងាក់ងារវេរប្រាក់តាមរយៈលេខ ០៦៧ ៤៤៤ ២៧៨</p> -->
                <p style="font-family:'Battambang', 'Roboto', sans-serif !important;margin-top:-15px;">- រាល់ពេលបង់ប្រាក់ សូមទទួលយកវិក័យបត្របង់ប្រាក់ពីបុគ្គលិករក្សាទុកជៀសវាងបញ្ហាថ្ងៃក្រោយ ហើយរាល់ការតវ៉ាត្រូវមានវិក័យបត្របង្ហាញ។</p>
                <p style="font-family: Khmer OS Muol,Roboto!important;margin-top:-15px;font-size:14px;"> "ការបង់ប្រាក់បានត្រឹមត្រូវ និងទៀងទាត់តាមពេលវេលាកំណត់​ នាំមកនូវកិត្តិយស និងសេចក្ដីថ្លៃថ្នូរជូនដល់គ្រួសាររបស់លោកអ្នក"</p>
        </div>
    </div>
    <script type ="text/javascript">
    (function () {
        // document.getElementById("interest").innerHTML = "{{number_format($total_interest,$loan->decimals)}}";
        // document.getElementById("fees").innerHTML = "{{number_format($total_fees,$loan->decimals)}}";
        // document.getElementById("penalties").innerHTML = "{{number_format($total_penalties,$loan->decimals)}}";
        // document.getElementById("due").innerHTML = "{{number_format($total_due,$loan->decimals)}}";
        // document.getElementById("paid").innerHTML = "{{number_format($total_paid,$loan->decimals)}}";
        // document.getElementById("balance").innerHTML = "{{number_format($total_outstanding,$loan->decimals)}}";
        window.print();
    })();
</script>
</page>

</body>

</html>
