
<?php 
    use KhmerDateTime\KhmerDateTime;
    $dateTime = KhmerDateTime::parse(Now());if($loan_officer_id_array==null){                               
        $loan_officer_id_arrays = '';
    }else{
        $loan_officer_id_arrays = json_encode($loan_officer_id_array);
    }
    if(is_array(json_decode($loan_officer_id_arrays))==true){
        $officer_list = DB::table('users')
        ->join('loans','loans.loan_officer_id','users.id')
        ->where('loans.status','active')   
        ->where('loans.branch_id',$_GET['branch_id']) 
        ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
            $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
        })    
        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
        ->distinct()->get();
        
    }else{
        if(Auth::user()->is_report_assign==1){
            $officer_list = DB::table('users')
            ->join('loans','loans.loan_officer_id','users.id')
            ->where('loans.status','active')   
            ->whereIn('loans.loan_officer_id',get_member())
            ->where('loans.branch_id',@$_GET['branch_id'])     
            ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
            })     
            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
            ->distinct()->get();
        }else{
            $officer_list = DB::table('users')
            ->join('loans','loans.loan_officer_id','users.id')
            ->where('loans.status','active')   
            ->where('loans.branch_id',@$_GET['branch_id'])         
            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
            ->distinct()->get();
        }
    }
?>
    <table style="width:100%;">                
        <tr style="font-family: 'Khmer OS Content';">                    
            <td colspan="17" style="font-family: 'Khmer OS Content';font-size:12px !important;text-align:center;">
                <span style="margin-top:-15px;">
                របាយការណ៍ទឹកប្រាក់សកម្ម និង បញ្ចេញ
                </span>

            </td>                    
        </tr>   
        <tr><td colspan="17"></td></tr>                                                   
        <tr style="background-color: #D1F9FF;">                                  
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">លរ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">កាតការងារ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ឈ្មោះភ្នាក់ងារ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">អតិ.សកម្ម</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ប្រាក់ដើមជំពាក់</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ការប្រាក់ជំពាក់</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">សេវាប្រតិបត្តិការជំពាក់</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">សរុបប្រាក់ជំពាក់</th>                                                                        
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">អតិ.បញ្ចេញសរុប</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ប្រាក់បញ្ចេញសរុប</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ប្រាក់ដើមបានប្រមូល</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ការប្រាក់បានប្រមូល</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">អតិ.យឺតសរុប</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">សមតុល្យយឺត</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">សរុបប្រាក់យឺត</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ភាគរយយឺត</th>                                    
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';">ពិន័យប្រមូលបាន</th>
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
                    $FeeAmt = 0;
                    $ending_balance = 0;
                    $i=1;
                    $principalArrea = 0;
            ?>  
            @foreach($officer_list as $offi)
            <?php 
                
                $start_date = $_GET["start_date"];
                $end_date = $_GET["end_date"];
                $currency_id = $_GET["currency_id"];
                $loan = DB::select("SELECT
                CONCAT(u.first_name,' ',u.last_name) AS loan_officer,
                    u.staff_code,
                    IFNULL(GetDisburmentClientByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0) AS client_disburment,
                    IFNULL(GetNewClientDisburment(u.id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment,
                    IFNULL(GetDisburmentAmountByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0) AS disburment_amount,
                    IFNULL(GetNewClientDisburmentAmount(u.id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment_amount,
                    IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0) AS client_active,
                    IFNULL(GetClientInActiveByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0) AS client_inactive,
                    IFNULL(GetClientNotRenew(u.id,'$start_date','$end_date','$currency_id'),0) AS client_notrenew,
                    IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0) AS Outstanding,
                    IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0) AS client_arrea,
                    IFNULL(GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id'),0) AS amount_clientarrea,
                    IFNULL(GetPrincipal_due_byloan_officer(u.id,'$end_date'),0) AS principalArrea,
                    IFNULL((GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea,
                    IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                    IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                    IFNULL(GetIntAmtCo(u.id,'$currency_id'),0) AS interestAmt,
                    IFNULL(GetFeeAmt(u.id,'$currency_id'),0) AS FeeAmt,
                    IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                    IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0) AS FeePaid
                
                FROM users u
                where u.id ='".$offi->id."'
                and u.branch_id='".$offi->branch_id."'
                ");
            
            
            ?>
                @foreach($loan as $key)
                <?php
                    $client_disburment = $client_disburment + $key->client_disburment;
                    $FeeAmt = $FeeAmt + $key->FeeAmt;
                    $new_client_disburment = $new_client_disburment + $key->new_client_disburment;
                    $disburment_amount=$disburment_amount + $key->disburment_amount;
                    $new_client_disburment_amount= $new_client_disburment_amount + $key->new_client_disburment_amount;
                    $client_active =$client_active + $key->client_active;
                    $client_inactive =$client_inactive + $key->client_inactive;
                    $Outstanding =$Outstanding + $key->Outstanding;                                            
                    $amount_clientarrea =$amount_clientarrea + $key->amount_clientarrea;
                    $client_arrea =$client_arrea + $key->client_arrea;
                    $percentage_clientarrea =$percentage_clientarrea + $key->percentage_clientarrea;
                    $principalPaided =$principalPaided + $key->principalPaided;
                    $FeePaid =$FeePaid + $key->FeePaid;
                    $InteratPaid =$InteratPaid + $key->InteratPaid;
                    $interestAmt =$interestAmt + $key->interestAmt;
                    $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                    $client_notrenew = $client_notrenew + $key->client_notrenew;
                    $principalArrea  = $principalArrea + $key->principalArrea;
                ?>
                <tr style="text-align:center;white-space: nowrap;">

                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;">{{ $i++ }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;">{{ $key->staff_code }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:left;white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;">{{ $key->loan_officer }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:center;white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;">{{ number_format($key->client_active,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->Outstanding,0) }}</td>                                
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->interestAmt,0) }}</td>  
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->FeeAmt,0) }}</td> 
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->Outstanding + $key->interestAmt + $key->FeeAmt,0) }}</td> 
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:center;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->client_arrea,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->amount_clientarrea,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->principalArrea,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->new_client_disburment,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->client_disburment-$key->new_client_disburment,0) }}</td>                                
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->client_disburment,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->new_client_disburment_amount,0) }}</td>

                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:center;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->disburment_amount-$key->new_client_disburment_amount,0) }}</td>

                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($key->disburment_amount,2) }}</td>

                </tr>
                @endforeach
            @endforeach
          
        <tr style="text-align:center;white-space: nowrap;">
            <td colspan="3" style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:right;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;"><b>សរុប</b></td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;">{{ number_format($client_active,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($Outstanding,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($interestAmt,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($FeeAmt,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($Outstanding + $interestAmt + $FeeAmt,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($client_arrea,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($amount_clientarrea,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($principalArrea,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($new_client_disburment,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($client_disburment-$new_client_disburment,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($client_disburment,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($new_client_disburment_amount,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:1px solid;margin:0;padding:5px;">{{ number_format($disburment_amount-$new_client_disburment_amount,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;text-align:right;border:2px solid;border:1px solid;margin:0;padding:5px;">{{ number_format($disburment_amount,2) }} </td>                                 
        </tr> 
        <tr style="text-align:center;white-space: nowrap;font-size:14px;font-family: 'Khmer OS Content'!important;">
            <td style="width:20%;width:100px !important;font-family: 'Khmer OS Content';" colspan="6"> អនុម័តដោយ</td>
            <td style="width:60%;width:100px !important;font-family: 'Khmer OS Content';" colspan="5"> ​ត្រួតពិនិត្យដោយ</td>
            <td style="width:20%;width:100px !important;font-family: 'Khmer OS Content';" colspan="6">រៀបចំដោយ</td>
        </tr>              
        
    </table>     