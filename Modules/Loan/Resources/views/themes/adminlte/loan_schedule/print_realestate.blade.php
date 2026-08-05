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
            width: 14.8cm;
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
                font-family: Battambang,'Roboto', sans-serif !important;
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
        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;float:left; border-radius: 50%;"/>
        @endif
        <h3 class="text-center" style="font-weight:bold;font-family: Khmer OS Muol,'Roboto', sans-serif !important;font-size:20px;!important">{{$company_name}}</h3>
        <h3 class="text-center" style="font-weight:bold;font-family: Khmer OS Muol,'Roboto', sans-serif !important;font-size:20px;!important;margin-top:-30px;">SP Finance</h3>
        <h4 class="text-center" style="font-weight:bold;font-family: Khmer OS,'Roboto', sans-serif !important;font-size:16px;!important;margin-top:-30px;">តារាងបង់ប្រាក់</h4>
    </div>
    <div style="clear: both">
        <div style="float: left; width: 60%">
        <?php 
                $ccy = "";
                switch($loan->currency->code){
                    case "USD":
                        $ccy = "ដុល្លារ";
                    break;
                    case "KHM":
                        $ccy = "រៀល";
                    break;
                }
                $productType = \DB::table("loan_products")
                                ->join("loans","loans.loan_product_id","=","loan_products.id")
                                ->first();
                
            ?>
            <table class="table">
                <tbody>                
                <tr>
                    <td><span>យោងៈ</span> កិច្ចសន្យា</td>                   
                    <td></td>                   
                </tr>
                <tr>
                    <td><span>លេខកូដអតិថិជនៈ</span> {{ $loan->loan_product->product_code }}{{ sprintf("%'.03d\n",$loan->id);}}</td>                   
                    <td><span>ប្រភេទកម្ចីៈ</span> {{ $loan->loan_product->short_name }}</td>                   
                </tr>
                <tr>
                    <td colspan="2"><span>ឈ្មោះអតិថិជនៈ</span> 
                        @if(!empty($loan->client))
                            {{$loan->client->first_name}} {{$loan->client->last_name}}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><span>លេខទូរស័ព្ទអតិថិជនៈ</span> 
                        @if(!empty($loan->client))
                            {{ $loan->client->mobile }} / {{ $loan->client->phone }}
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
                        <span>អាសយដ្ឋានៈ</span>ខេត្ដ៖ {{ $provinces->name_kh }};ខណ្ខ/ស្រុក៖ {{ $districts->name_kh }};ឃុំ៖ {{ $communes->name_kh }};ភូមិ៖ {{ $villages->name_kh }};
                    </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                     <span>ឈ្មោះមន្ទ្រីឥណទានៈ</span> {{ $loan->loan_officer->first_name }} {{ $loan->loan_officer->last_name }} ({{ $loan->loan_officer->phone }})
                    </td>
                </tr>
                </tbody>
            </table>   
        </div>
        <div style="float: left; width: 40%">
            <table class="table">
                <tbody>
                <tr>
                    <td​ colspan="2"><span style="font-family: Khmer OS Muol,'Roboto', sans-serif !important;font-size:12px;">ឧបសម្ពន័១</td>                   
                </tr>
                <tr>
                    <td colspan="2"><span>ទឹកប្រាក់កកៈ </span> 
                    <?php 
                        $customer=DB::table('custom_fields_meta')->where('parent_id',$loan->id)->where('custom_field_id',1)->first();
                        echo @$customer->value;
                    ?> {{ $ccy }}
                </td>
                    <!-- <td><span>រូបិយបណ្ណៈ</span>{{ $ccy }}</td> -->
                </tr>
                <tr>
                    <td colspan="2"><span>ទឹកប្រាក់កម្ចី</span>: {{number_format($loan->principal,2)}} {{ $ccy }}</td>                    
                </tr>
                <tr>
                    <td colspan="2"><span>គោលបំណង</span>: {{ $loan->loan_purpose->name }}</td>                    
                </tr>
                <tr>
                    <td colspan="2"><span>កាលបរិច្ឆេទៈ</span> {{$loan->disbursed_on_date}}</td>                    
                </tr>
                <tr>
                    <!-- <td colspan="2"><span>អត្រាការប្រាក់ៈ</span> 
                    <?php 
                          /*  switch($loan->repayment_frequency_type){
                                case "months": 
                                    echo number_format($loan->interest_rate,1);
                                break;
                                case "weeks": 
                                    echo number_format($loan->interest_rate/4,1);
                                break;
                                case "days":
                                    echo number_format($loan->interest_rate/30,1);
                                break;
                                case "years": "ឆ្នាំ";
                                break;
                            }
                        */?> %
                        </td>        -->
                </tr>
                <tr>
                    <td><span>រយៈពេលៈ</span> {{$loan->loan_term}} 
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
                        ?>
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
                <th scope="col">ល.រ</th>
                <th scope="col">ថ្ងៃ</th>
                <th scope="col">ថ្ងៃទី</th>   
                <th scope="col">ចំនួនថ្ងៃ</th>
                <th scope="col">ប្រាក់ដើម</th>
                <th scope="col">សរុបប្រាក់ត្រូវបង់</th>
                <th scope="col">ប្រាក់ដើមនៅសល់</th>
                <th scope="col">ថ្ងៃបានបង់</th>
                <th scope="col">ផ្សេងៗ</th>                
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
                    <td scope="row">{{$count}}</td>
                    <td><?php 
                        $dateTime =\KhmerDateTime\KhmerDateTime::parse($key->due_date);
                        echo $dateTime->fullDay();
                    ?></td>
                    <td>{{ $key->due_date }}</td>
                    <td>
                        {{ $key->num_days}}
                        
                    </td>
                    <td>
                        @if($loan->currency->code=='KHR')
                            {{number_format(round($principal,-2),$loan->decimals)}}
                        @else
                            {{ number_format($principal,$loan->decimals)}}
                        @endif
                    </td>
                    <td>
                        @if($loan->currency->code=='KHR')
                            {{number_format(round($due,-2),$loan->decimals)}}
                        @else
                            {{number_format($due,$loan->decimals)}}
                        @endif
                        </td>
                    <td>
                        @if($loan->currency->code=='KHR')
                            {{number_format(round($balance,-2),$loan->decimals)}}
                        @else
                            {{number_format($balance,$loan->decimals)}}
                        @endif
                        </td>
                    <td></td>
                    <td></td>                    
                </tr>
                <?php
                $count++;
                ?>
            @endforeach
            </tbody>
            <tfoot class="ui-widget-header">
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
            </tfoot>
        </table>
        <div style="float: left; width: 40%">
            <table class="table">
                <tr>
                    <td><span style="font-weight:bold;">ស្នាមមេដៃស្ដាំអ្នកខ្ចីប្រាក់</span></td>
                </tr>
                <tr>                    
                    <td>
                    <br/>
                    <br/>
                    ....................................
                    </td>
                </tr>                
            </table>
        </div>
        <div style="float: right; width: 40%">
            <table class="table">
                <tr>
                    <td><span style="font-family:'Khmer OS Muol'">ប្រធានរដ្ឋបាលនិងហិរញ្ញវត្ថុ</span></td>
                </tr>
            </table>
        </div>
        <div style="float:left">
            <span style="font-weight:bold;font-style: italic;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">បញ្ជាក់៖</span>
            <span style="font-style: italic;">អ្នកខ្ចីប្រាក់ត្រូវមានប្រាក់សម្រាប់ការបង់សង់ត្រឡប់វិញឲ្យបានគ្រប់ចំនួន និងទាន់ពេលវេលាកំណត់។<span>
                <br/> <span style="margin-left:50px;">បើពុំនោះទេ និងទទូលរងការពិន័យ ដូចមានចែងក្នុងកិច្ចសន្យា។</span>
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
