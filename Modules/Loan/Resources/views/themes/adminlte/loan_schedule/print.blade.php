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
            height: auto;
            padding:2px;
        }
        
        @font-face {
            font-family: Battambang,'Roboto', sans-serif !important; 
            font-size:18px !important;   
            padding:2px;        
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;
            padding:2px;
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: auto;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:18px !important;
                padding:5px;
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
        <h4 class="text-center" style="font-weight:bold;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;margin-top:-18px;">តារាងកាលវិភាគសងប្រាក់</h4>
    </div>
    <div style="clear: both" >
        <div style="float: left; width: 60%;margin-top:-20px;">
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
            <table class="table" style="border-left:2px solid;border-radius: 10px 0 0 10px;border-top:2px solid;border-bottom:2px solid;padding:5px">
                <tbody style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">    
                    <tr>
                        <td colspan="2"><br/></td>
                    </tr>
                    <tr>
                        <td colspan="1"><span style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះអតិថិជន:</span> 
                            @if(!empty($loan->client))
                                {{$loan->client->first_name}} {{$loan->client->last_name}} 
                            @endif
                        </td>
                        <td colspan="1"><span>អ្នករូមខ្ចី:</span> @if(@$loan->next_of_kins[0]['first_name']) {{ @$loan->next_of_kins[0]['first_name'] }} {{ @$loan->next_of_kins[0]['last_name'] }}@endif </td> 
                    </tr>
                    <tr>
                        <?php 
                            use Modules\Loan\Entities\Loan;
                            $customer_code = DB::table("custom_fields_meta")->where('parent_id',$loan->id)->first();
                        ?>
                        <td colspan="1"><span>លេខកូដអតិថិជន:</span> LR{{ $loan->client->client_code }}
            
                        </td>                   
                        <td>
                            <span>កិច្ចសន្យាខ្ចីប្រាក់:</span> ({{ sprintf("%'.06d\n",$loan->loan_contract->contract_no) }}  @if($loan->group_id!=0) (<span> ក្រុមទី:</span> {{ $loan->group_id }} @endif)
                        </td>            
                    </tr>
            
                    <tr>
                        <td><span>ចំនួនទឹកប្រាក់ខ្ចី</span>: {{number_format($loan->principal)}} {{ $ccy }}</td>   
                        <td><span>ជាអក្សរ</span>: {{ Loan::show(number_format($loan->principal,0))}}រៀលគត់</td>                 
                    </tr>
                    <tr>
                        <td><span>រយៈពេលៈ</span> {{$loan->loan_term }} ដង ({{ $loan->repayment_frequency }} 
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
                            <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->disbursed_on_date);?>
                            <td colspan="2"><span>កាលបរិច្ឆេទខ្ចីប្រាក់ៈ</span>: {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                    
                    </tr>
                    </tr>           
                    <!-- <tr>
                        <td>
                            <br>
                        </td>
                    </tr> -->
                </tbody>
            </table>   
        </div>
        <div style="float: left; width: 40%;margin-top:-20px;">
            <table class="table" style="border-right:2px solid;border-radius:0 10px 10px 0;border-top:2px solid ;border-bottom:2px solid;padding:6px;">
                <tbody style="font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <tr>
                        <td colspan="2">
                        <span>ឈ្មោះភ្នាក់ងារ:</span> {{ $loan->loan_officer->first_name }} {{ $loan->loan_officer->last_name }} ({{ $loan->loan_officer->phone }})
                        </td>
                    </tr>
                    <tr>                   
                        <td colspan="2"><span>លេខទូរស័ព្ទអតិថិជន </span> {{ $loan->client->mobile }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">
                        <?php $provinces = DB::table('provinces')->where('province_id',$loan->client->province_id)->first();?>
                        <?php $districts = DB::table('districts')->where('district_id',$loan->client->district_id)->first();?>
                        <?php $communes = DB::table('communes')->where('commune_id',$loan->client->commune_id)->first();?>
                        <?php $villages = DB::table('villages')->where('village_id',$loan->client->village_id)->first();?>
                        <div>
                            <span>អាសយដ្ឋាន:</span>{{ @$villages->name_kh }};{{ @$communes->name_kh }};{{ @$districts->name_kh }};{{ @$provinces->name_kh }}
                        </div>
                        </td>
                    </tr>
                    <tr>
                        <td><span>ប្រភេទប្រាក់កម្ចី</span>
                            <?php 
                                switch($loan->repayment_frequency_type){
                                    case "months": 
                                        echo "ប្រចាំខែ";
                                    break;
                                    case "weeks": 
                                        echo "ប្រចាំសប្ដាហ៍";
                                    break;
                                    case "days":
                                        echo "ប្រចាំថ្ងៃ";
                                    break;
                                    case "years": "ប្រចាំឆ្នាំ";
                                    break;
                                }
                            ?>&nbsp;&nbsp;&nbsp;<span>វគ្គទីៈ </span> {{ $loan->cycle }}
                        </td>
                    </tr>  
                    <tr>
                        <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->first_payment_date);?>
                        <td colspan="2"><span>ថ្ងៃបង់ប្រាក់ដំបូង</span>: {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                    
                    </tr>      
                </tbody>
            </table>
        </div>       
    </div>    
    <div style="clear: both;">
        <table class="pretty displayschedule" id="repaymentschedule">      
            <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:15px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                <td scope="col" style="font-weight: bold;border:2px solid #00000085;">ល.រ</td>
                <td scope="col" style="font-weight: bold;border:2px solid #00000085;">កាលបរិច្ឆេទសងប្រាក់</td>   
                <th scope="col" style="font-weight: bold;border:2px solid #00000085;">ចំនួនថ្ងៃ</th>
                <td scope="col" style="font-weight: bold;border:2px solid #00000085;">សរុបប្រាក់ត្រូវបង់</td>
                <!-- <td scope="col" style="font-weight: bold;border:2px solid #00000085;">ប្រាក់ជំពាក់នៅសល់</td> -->
                <td scope="col" style="font-weight: bold;border:2px solid #00000085;width: 350px;">ផ្សេងៗ</td>                
            </tr>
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
            $balance = $loan->principal;
            $totalending = 0;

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
                $totalending = $key->balance;         
                ?>
                <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:2px solid #00000085;border-left:2px solid #00000085;border-bottom:2px solid #00000085">{{$count}}</td>
                    <?php 
                        $dateTime =\KhmerDateTime\KhmerDateTime::parse($key->due_date);                       
                        $date_now = \KhmerDateTime\KhmerDateTime::parse(Date("Y-m-d"));
                    ?>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:2px solid #00000085;border-left:2px solid #00000085;border-bottom:2px solid #00000085">{{  $dateTime->fullDay() }} , {{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:2px solid #00000085;border-left:2px solid #00000085;border-bottom:2px solid #00000085">
                        {{ $key->num_days}}
                    </td>
            
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:2px solid #00000085;border-left:2px solid #00000085;border-bottom:2px solid #00000085">
                        {{number_format(round($due,-2),$loan->decimals)}}
                    </td>
                        <!-- <td scope="row" style="text-align:center;vertical-align:top;border-right:2px solid #00000085;border-left:2px solid #00000085;border-bottom:2px solid #00000085">
                            @if($loan->currency->code=='KHR')
                                @if(substr($total_outstanding,-2)<=49 && substr($total_outstanding,-2)>=01)
                                    {{number_format(round($key->balance,-2),$loan->decimals)}}
                                @else
                                    {{number_format(round($key->balance,-2),$loan->decimals)}}
                                @endif
                            @else
                                {{number_format($key->balance,$loan->decimals)}}
                            @endif
                       
                        </td> -->
                    <td scope="row" style="text-align:center;vertical-align:top;border-right:2px solid #00000085;border-left:2px solid #00000085;border-bottom:2px solid #00000085"></td>                    
                </tr>
                <?php
                $count++;
                ?>
            @endforeach
            </tbody>
        </table>
        <div style="float: left; width: 40%;padding-top:15px">
            <table class="table">
                <tr>
                    <td style="font-size:14px;text-align:left;font-family: Khmer OS Muol,'Roboto', sans-serif !important;"><p style="margin-left:100px;">គណនេយ្យករ</p></td>
                </tr>
                <tr>
                    <td style="text-align:left;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <br/>
                        <span style="margin-left:95px;font-size:20px;">.....................</span>
                    </td>
                </tr>            
            </table>
        </div>
        <div style="float: left; width: 20%;padding-top:15px">
            <table class="table">   
                <tr>
                    <td style="font-size:14px;text-align:left;font-family: Khmer OS Muol,'Roboto', sans-serif !important;"><p style="margin-left:50px;">អតិថិជន</p></td>
                </tr>
                <tr>
                    <td style="font-size:14px;text-align:left;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <br>
                        <p style="font-size:14px;margin-left:50px;text-align:left;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">{{$loan->client->first_name}} {{$loan->client->last_name}}</p>
                    </td>
                </tr>
            </table>
        </div>
        <div style="float: left; width: 40%;">
            <table class="table">  
                <tr>
                    <td>
                        @if(!empty($qrcode))
                        @if($loan->currency_id ==2)
                            <div style="float:left;width:40%;margin-left:20px;padding-top:20px">
                                <p style="font-family: Khmer OS Muol,Roboto!important;margin-left:70px;font-size:13px;line-height:0;">ប្រាក់រៀល</p>
                                <img src="{{asset('uploads/'.$qrcode->qr_kh)}}" alt="logo"  style="width:60%;margin-left:50px;"/>
                                <p style="font-family: Khmer OS Muol,Roboto!important;margin-top:-15px;margin-left:52px;font-size:14px;">{{$qrcode->account_kh}}</p> 
                            </div>
                        @else
                            <div style="float:left;width:40%;margin-left:20px;padding-top:20px">
                                <p style="font-family: Khmer OS Muol,Roboto!important;margin-left:70px;font-size:13px;line-height: 0;">ប្រាក់ដុល្លារ</p>
                                <img src="{{asset('uploads/'.$qrcode->qr_en)}}" alt="logo"  style="width:60%;margin-left:50px;"/>
                                <p style="font-family: Khmer OS Muol,Roboto!important;margin-top:-15px;margin-left:52px;font-size:14px;">{{$qrcode->account_en}}</p> 
                            </div>
                        @endif
                    @endif
                    </td>
                </tr>
            </table>
        </div>
        <div style="width:100%;float:left">
            <div style="float:left;margin-top:-20px;width:80%">
                <p style="font-size:15px;font-family:'Battambang', 'Roboto', sans-serif !important;margin-top:-15px;">- ធ្វើការពីច័ន្ទ ដល់​ សុក្រ  និងទទួលប្រាក់រៀងរាល់ម៉ោង.....................ជាកំហិត។<p>
                <p style="font-size:15px;font-family:'Battambang', 'Roboto', sans-serif !important;margin-top:-15px;">- លេខវេរលុយ និង គណនី @if(!empty($qrcode)) @if($loan->currency_id ==2) {{$qrcode->name_kh}}  {{$qrcode->account_kh}} @else  {{$qrcode->name_en}} {{$qrcode->account_en}}  @endif @endif ។</p>
                <p style="font-size:14px;font-family: Khmer OS Muol,Roboto!important;margin-top:-15px;font-size:14px;"> "ការបង់ប្រាក់បានត្រឹមត្រូវ និងទៀងទាត់តាមពេលវេលាកំណត់​ នាំមកនូវកិត្តិយស និងសេចក្ដីថ្លៃថ្នូរជូនដល់គ្រួសាររបស់លោកអ្នក"</p>
            </div>
        </div>
    </div>
    <script type ="text/javascript">
    (function () {
        window.print();
    })();
</script>
</page>

</body>
</html>
