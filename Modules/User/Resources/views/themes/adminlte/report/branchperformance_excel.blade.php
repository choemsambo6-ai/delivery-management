<table>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លរ</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះភ្នាក់ងារ</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អតិ.សកម្ម</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សរុបប្រាក់ដើម</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សរុបការប្រាក់</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អតិ.បញ្ចេញសរុប</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់បញ្ចេញសរុប</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ដើមបានប្រមូល</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ការប្រាក់បានប្រមូល</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ពិន័យប្រមូលបាន</td>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់យឺត១៥ថ្ងៃ</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់យឺត៩០ថ្ងៃ</th>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អតិ.យឺតសរុប</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សរុបប្រាក់យឺត</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ភាគរយយឺត</td>
    </tr>
    
    <?php
        $client_disburment = 0;
        $new_client_disburment = 0;
        $disburment_amount= 0;
        $new_client_disburment_amount = 0;
        $client_active = 0;
        $client_inactive = 0;
        $Outstanding = 0;
        $interestAmt = 0;
        $client_arrea = 0;
        $amount_clientarrea = 0;
        $client_arrea = 0;
        $percentage_clientarrea = 0;
        $principalPaided = 0;
        $FeePaid = 0;
        $InteratPaid = 0;
        $PenaltyPaid = 0;
        $client_notrenew = 0;
        $Amount_arrea90day = 0;
        $Amount_arrea15plusday = 0;
        $i=1;
        ?>

        <?php 
                 $start_date = $_GET["start_date"];
                 $end_date = $_GET["end_date"];
                 $currency_id = 2;
                 if($branch_id!=0){
                    $loan = DB::select("
                    SELECT
                    b.`name_kh`,
                    CONCAT(u.`first_name` ,' ',u.`last_name`)co_name, 
                    sum(IFNULL(GetDisburmentClientByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_disburment,
                    sum(IFNULL(GetNewClientDisburment(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment,
                    sum(IFNULL(GetDisburmentAmountByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS disburment_amount,
                    sum(IFNULL(GetNewClientDisburmentAmount(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment_amount,
                    sum(IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0)) AS client_active,
                    sum(IFNULL(GetClientInActiveByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_inactive,
                    sum(IFNULL(GetClientNotRenew(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_notrenew,
                    sum(IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0)) AS Outstanding,
                    sum(IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0)) AS client_arrea,
                    sum(IFNULL(GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id'),0)) AS amount_clientarrea,
                    sum(IFNULL((GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0)) AS percentage_clientarrea,
                    sum(IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS principalPaided,
                    sum(IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0)) AS InteratPaid,
                    sum(IFNULL(GetIntAmtCo(u.id,'$currency_id'),0)) AS interestAmt,

                    SUM(IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0)) AS PenaltyPaid,
                    sum(IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS FeePaid,
                    IFNULL(GetLoanAmountArreaByLoanOfficer15plusday(b.id,'$currency_id'),0) AS Amount_arrea15plusday,
                    IFNULL(GetLoanAmountArreaByLoanOfficer90day(b.id,'$currency_id'),0) AS Amount_arrea90day
                    
                    FROM users u
                    INNER JOIN branches b ON b.`id` = u.`branch_id`
                    where u.branch_id='$branch_id' 
                    GROUP BY u.`branch_id`
                    
                ");
                    }else{

                        $loan = DB::select("
                    SELECT
                    b.`name_kh`, 
                    sum(IFNULL(GetDisburmentClientByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_disburment,
                    sum(IFNULL(GetNewClientDisburment(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment,
                    sum(IFNULL(GetDisburmentAmountByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS disburment_amount,
                    sum(IFNULL(GetNewClientDisburmentAmount(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment_amount,
                    sum(IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0)) AS client_active,
                    sum(IFNULL(GetClientInActiveByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_inactive,
                    sum(IFNULL(GetClientNotRenew(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_notrenew,
                    sum(IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0)) AS Outstanding,
                    sum(IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0)) AS client_arrea,
                    sum(IFNULL(GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id'),0)) AS amount_clientarrea,
                    sum(IFNULL((GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0)) AS percentage_clientarrea,
                    sum(IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS principalPaided,
                    sum(IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0)) AS InteratPaid,
                    sum(IFNULL(GetIntAmtCo(u.id,'$currency_id'),0)) AS interestAmt,

                    SUM(IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0)) AS PenaltyPaid,
            
                    sum(IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS FeePaid,
                    IFNULL(GetLoanAmountArreaByLoanOfficer15plusday(b.id,'$currency_id'),0) AS Amount_arrea15plusday,
                    IFNULL(GetLoanAmountArreaByLoanOfficer90day(b.id,'$currency_id'),0) AS Amount_arrea90day
                    
                    FROM users u
                    INNER JOIN branches b ON b.`id` = u.`branch_id`
                    WHERE b.`active`=1
                    GROUP BY u.`branch_id`");
                    }
            

            ?>
            @foreach($loan as $key)
                <?php
                    $Amount_arrea15plusday = $Amount_arrea15plusday + $key->Amount_arrea15plusday;
                    $Amount_arrea90day = $Amount_arrea90day + $key->Amount_arrea90day;
                    $client_disburment = $client_disburment + $key->client_disburment;
                    $new_client_disburment = $new_client_disburment + $key->new_client_disburment;
                    $disburment_amount=$disburment_amount + $key->disburment_amount;
                    $new_client_disburment_amount= $new_client_disburment_amount + $key->new_client_disburment_amount;
                    $client_active =$client_active + $key->client_active;
                    $client_inactive =$client_inactive + $key->client_inactive;
                    $Outstanding =$Outstanding + $key->Outstanding;                                            
                    $amount_clientarrea =$amount_clientarrea + $key->amount_clientarrea;
                    $client_arrea =$client_arrea + $key->client_arrea;
                    $percentage_clientarrea = $percentage_clientarrea + $key->percentage_clientarrea;
                    $principalPaided =$principalPaided + $key->principalPaided;
                    $FeePaid =$FeePaid + $key->FeePaid;
                    $InteratPaid =$InteratPaid + $key->InteratPaid;
                    $interestAmt =$interestAmt + $key->interestAmt;
                    $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                    $client_notrenew = $client_notrenew + $key->client_notrenew;
                ?>
                <tr>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ $i++ }}</span>
                    </td>
                   
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{$key->name_kh}}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->client_active,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->Outstanding,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->interestAmt,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->client_disburment,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->disburment_amount,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->principalPaided,2) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->InteratPaid,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->PenaltyPaid,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format($key->Amount_arrea15plusday,0) }}</td>    
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format($key->Amount_arrea90day,0) }}</td> 
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->client_arrea,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->amount_clientarrea,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format(($key->amount_clientarrea/$key->Outstanding)*100,2) }} %</span>
                    </td>
                    
                    
                </tr>
            @endforeach
</table>
        