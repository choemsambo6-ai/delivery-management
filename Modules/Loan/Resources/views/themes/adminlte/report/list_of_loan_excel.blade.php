<?php 
    use KhmerDateTime\KhmerDateTime;
        $dateTime = KhmerDateTime::parse(Now());
    use Modules\Loan\Entities\Loan;
        
?>
<table class="table table-bordered table-condensed table-hover">
    <thead>
        <tr style="background-color: #D1F9FF">
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">លេខគណនី</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">លេខអតិថិជន</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">ឈ្មោះអតិថិជន</th>                                                       
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">ទំនាក់ទំនង</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">អាស័យដ្ឋាន</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">ប្រភេទកម្ជី</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">ការប្រាក់(%)</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">ដើមនៅសល់</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">ការនៅសល់</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">សរុប</th>
            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">រូបិយបណ្ណ</th>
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
                <td colspan="11" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;">ភ្នាក់ងារឥណទាន  :  {{ $officer->name }}</td>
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
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="11">ក្រុមឥណទាន : @if($gr->group_no=="" && $gr->group_name_kh=="") Private @else @if($gr->group_no=="") {{ $gr->group_name_kh }} {{ $gr->group_id }} @else {{ $gr->group_name_kh }} @endif @endif</td>
            </tr>
            @foreach($data as $loans)
                <?php 
                    $total_balAmt = $total_balAmt + $loans->BalanceAmount;
                    $total_intAmt = $total_intAmt + $loans->InterestAmount;
                    $total_os     = $total_os + $loans->Balance;
                    $total_client = $total_client+1;
                ?>
                <tr>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $loans->account_number }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $loans->reference }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $loans->client_name }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $loans->mobile }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $loans->address }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $loans->repayment_frequency_type }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $loans->interest_rate }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $loans->BalanceAmount }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $loans->InterestAmount }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $loans->Balance }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $loans->ccy_name }}</td>
                </tr>
            @endforeach
            @endforeach
                <tr>
                    <td colspan="2" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សរុបចំនួនអតិថិជនតាមភ្នាក់ងារ ៖ {{ $total_client }}</td>
                    <td colspan="5" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">សរុបទឹកប្រាក់ តាមភ្នាក់ងារ(f):</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $total_balAmt }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $total_intAmt }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $total_os }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $loans->ccy_name }}</td>
                </tr>
                <?php 
                    $total_all_balAmt = $total_all_balAmt+$total_balAmt;
                    $total_all_intAmt = $total_all_intAmt + $total_intAmt;
                    $total_all_os = $total_all_os +$total_os;
                    $countnum = $countnum + $total_client;
                ?>
            @endforeach  
                <tr>                                 
                    <td colspan="6" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">សរុបទឹកប្រាក់</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;">{{$countnum}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{$total_all_balAmt}}</td>  
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{$total_all_intAmt}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;">{{ $total_all_os}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;"></td>                                      
                </tr>
    </tbody>
</table>