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
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 34cm;          
            margin: auto;
            background: rgb(204,204,204); 
           
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding:5px;           
            font-family: Battambang,'Roboto', sans-serif !important; 
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                 
                page-break-after: always;   
                page-break-after: avoid;
                page-break-before: avoid;   
                display: block;         
                }
            /* ... the rest of the rules ... */
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            }  
            th {
                white-space: nowrap;
            }  
            .pagebreak {page-break-after: always;}       
    </style>
    </head>
    <body>
         <?php 
            if($loan_officer_id_array==''){
                $loan_officer_id_array = '';
            }else{
                $loan_officer_id_array = json_encode($loan_officer_id_array);
            }
        ?>
        
            <page size="A4 landscape" style="padding:10px;">  
                <table style="width:100%;">
                    <tr>
                        <td> 
                            <table style="width:100%">
                                <tr>
                                    <td style="text-align:center;">                       
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                            {{$company_name}}
                                        </span>
                                    </td>                               
                                </tr>
                                <tr>                    
                                    <td style="text-align:center;">
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                            {{$company_name_eng}}
                                        </span>
                                        <br/><span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            របាយការណ៍សមតុល្យនៅសល់               
                                        </span>  
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td>   
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                        @endif 
                                    </td>
                                </tr>    
                                <tr>
                                    <td>      
                                        <span  style="margin-top:20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name_kh }}</span>                
                                        </span> 
                                        <br/><span  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                                        </span>                
                                            
                                                            
                                    </td>
                                </tr>      
                            </table>
                            <table style="width:100%">
                            <thead>
                            
                            <tr style="background-color: #D1F9FF">
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">លេខគណនី</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">លេខអតិថិជន</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ឈ្មោះអតិថិជន</th>                                                       
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ទំនាក់ទំនង</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">អាស័យដ្ឋាន</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ប្រភេទកម្ជី</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ការប្រាក់(%)</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ដើមនៅសល់</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ការនៅសល់</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">សរុប</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">រូបិយបណ្ណ</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $data_users = DB::table('users')
                                    ->where('users.branch_id',auth::user()->branch_id)
                                    ->join('loans','loans.loan_officer_id','users.id')
                                    ->where('loans.status','active')  
                                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id));
                                    })            
                                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                                    ->distinct()->get();
                                    $total_all_balAmt = 0;
                                    $total_all_intAmt = 0 ;
                                    $total_all_os = 0;
                                    $countnum =0;
                                ?>
                                @foreach($data_users as $officer)
                                    <tr>
                                        <td colspan="11" style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left">ភ្នាក់ងារឥណទាន  :  {{ $officer->name }}</td>
                                    </tr> 
                                    <?php 
                                        $total_balAmt = 0;
                                        $total_intAmt = 0;
                                        $total_os = 0;
                                        $total_client = 0;
                                        $group = DB::select("
                                                SELECT 
                                                distinct(lg.id) as group_id,
                                                lg.`group_name_kh`,
                                                lg.group_no
                                                FROM loans l
                                                INNER JOIN `clients` c ON c.id = l.client_id
                                                LEFT JOIN `provinces` p ON p.province_id = c.province_id
                                                LEFT JOIN `districts` d ON d.district_id = c.district_id
                                                LEFT JOIN `communes` cc ON cc.commune_id = c.commune_id
                                                LEFT JOIN `villages` v ON v.village_id = c.village_id
                                                LEFT JOIN `loan_group` lg ON lg.id = l.group_id
                                                LEFT JOIN users u ON u.id = l.loan_officer_id
                                                WHERE l.status='active' and l.loan_officer_id='".$officer->id."'
                                                and l.branch_id='".$_GET['branch_id']."'
                                                and c.branch_id='".$_GET['branch_id']."'
                                                group by lg.group_name_kh,lg.id
                                            ");
                                        ?>
                                        @foreach($group as $gr)
                                    <?php
                                        if(empty($start_date)){
                                            $data = DB::select("
                                            SELECT 
                                            l.loan_officer_id,
                                            CONCAT(u.first_name,' ',u.last_name) AS COName,
                                            l.account_number,
                                            c.reference,
                                            CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                            c.mobile,
                                            c.address AS address,
                                            l.repayment_frequency_type,
                                            l.`interest_rate`,
                                            `GetBalAmt`(l.id) AS BalanceAmount,
                                            `GetIntAmt`(l.id) AS InterestAmount,
                                            `GetBalAmt`(l.id)+`GetIntAmt`(l.id)+GetFeeAmt(l.id,l.currency_id) AS Balance,
                                            lg.`group_name_kh`,
                                            lg.id as group_id,
                                            CASE WHEN l.currency_id=1 THEN 'USD' ELSE 'KHR' END AS ccy_name
                                        FROM loans l
                                        INNER JOIN clients c ON c.id = l.client_id
                                        LEFT JOIN `loan_group` lg ON lg.id = l.group_id
                                        LEFT JOIN users u ON u.id = l.loan_officer_id
                                        WHERE l.status='active' and l.loan_officer_id='".$officer->id."'
                                        and l.branch_id='".$_GET['branch_id']."'
                                        and c.branch_id='".$_GET['branch_id']."'
                                        and l.group_id='".$gr->group_id."'
                                        ");
                            
                                    }else{
                                        $data = DB::select("
                                            SELECT 
                                            l.loan_officer_id,
                                            CONCAT(u.first_name,' ',u.last_name) AS COName,
                                            l.account_number,
                                            c.reference,
                                            CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                            c.mobile,
                                            c.address AS address,
                                            l.repayment_frequency_type,
                                            l.`interest_rate`,
                                            `GetBalAmt`(l.id) AS BalanceAmount,
                                            `GetIntAmt`(l.id) AS InterestAmount,
                                            `GetBalAmt`(l.id)+`GetIntAmt`(l.id)+GetFeeAmt(l.id,l.currency_id) AS Balance,
                                            lg.`group_name_kh`,
                                            lg.id as group_id,
                                            CASE WHEN l.currency_id=1 THEN 'USD' ELSE 'KHR' END AS ccy_name
                                        FROM loans l
                                        INNER JOIN clients c ON c.id = l.client_id
                                        LEFT JOIN `loan_group` lg ON lg.id = l.group_id
                                        LEFT JOIN users u ON u.id = l.loan_officer_id
                                        WHERE l.status='active' and l.loan_officer_id='".$officer->id."'
                                        and l.disbursed_on_date between '".$start_date."'and '".$end_date."'
                                        and l.branch_id='".$_GET['branch_id']."'
                                        and c.branch_id='".$_GET['branch_id']."'
                                        and l.group_id='".$gr->group_id."'
                                        ");
                                    }
                                    ?>
                                    <tr>
                                    <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left" colspan="11">ក្រុមឥណទាន : @if($gr->group_no=="" && $gr->group_name_kh=="") Private @else @if($gr->group_no=="") {{ $gr->group_name_kh }} {{ $gr->group_id }} @else {{ $gr->group_name_kh }} @endif @endif</td>
                                    </tr>
                                    @foreach($data as $loans)
                                    <?php 
                                        $total_balAmt = $total_balAmt + $loans->BalanceAmount;
                                        $total_intAmt = $total_intAmt + $loans->InterestAmount;
                                        $total_os     = $total_os + $loans->Balance;
                                        $total_client = $total_client+1;
                                    ?>
                                        <tr>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->account_number }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->reference }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left">{{ $loans->client_name }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->mobile }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left">{{ $loans->address }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->repayment_frequency_type }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->interest_rate }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->BalanceAmount }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->InterestAmount }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->Balance }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->ccy_name }}</td>

                                        </tr>
                                    @endforeach
                                    @endforeach
                                    <tr>                             
                                        <td colspan="2" style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">សរុបចំនួនអតិថិជនតាមភ្នាក់ងារ ៖ {{ $total_client }}</td>
                                        <td  colspan="5"style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">សរុបទឹកប្រាក់ តាមភ្នាក់ងារ(f):</td>  
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_balAmt }}</td>
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_intAmt }}</td>
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_os }}</td> 
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->ccy_name }}</td>                                      
                                    </tr>
                                   <?php 
                                    $total_all_balAmt = $total_all_balAmt+$total_balAmt;
                                    $total_all_intAmt = $total_all_intAmt + $total_intAmt;
                                    $total_all_os = $total_all_os +$total_os;
                                    $countnum = $countnum + $total_client;
                                   ?>
                                    
                                @endforeach  
                                <tr>                             
                                    <td colspan="6" style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">សរុបទឹកប្រាក់</td>  
                                    <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $countnum }}</td>  
                                    <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{$total_all_balAmt}}</td>
                                    <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{$total_all_intAmt}}</td>
                                    <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_all_os}}</td> 
                                    <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center"></td>                                      
                                </tr>    
                            </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </page>
             <br class="pagebreak" />  
    </body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        $( document ).ready(function() {

            window.print();
            window.onafterprint = function() {
            };
            
        });
    </script>
</html>

    