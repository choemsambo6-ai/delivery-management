<?php 
    if($loan_officer_id_array==null){                               
        $loan_officer_id_arrays = '';
    }else{
        $loan_officer_id_arrays = json_encode($loan_officer_id_array);
    }
?>
<?php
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
        if($branch_id==0){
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
            $officer_list = DB::table('users')
            ->join('loans','loans.loan_officer_id','users.id')
            ->where('loans.status','active')
            ->where('loans.branch_id',$branch_id) 
            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
            ->distinct()->get();
        }
    }
?>
<table>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ការិយាល័យកណ្ដាល</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លទ្ធផលចាប់ពី</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ @$_GET['start_date']}}</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ @$_GET['end_date']}}</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃទាញរបាយការណ៍</td>
        <?php 
            $currentdate = date("Y-m-d");
        ?>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$currentdate}}</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">SCO</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួនប័ណ្ណបង់ប្រាក់</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ដើមប្រមូលបាន</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ការប្រាក់ប្រមូល</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវាប្រមូល</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សេវារៀបចំ</td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ពិន័យ</td>
    </tr>
        <?php                       
            $principalPaided = 0;
            $FeePaid = 0;
            $InteratPaid = 0;
            $PenaltyPaid = 0;
            $feedisburse = 0;
            $Receiptcount = 0;
            $gl_penalties = 0;
        ?>
            @foreach($officer_list as $offi)
                <?php 
                    $start_date = $_GET["start_date"];
                    $end_date = $_GET["end_date"];
                    $currency_id = $_GET["currency_id"];
                    $loan = DB::select("SELECT
                    CONCAT(u.first_name,' ',u.last_name) AS loan_officer,
                    IFNULL(GetReceipt(u.id,'$start_date','$end_date','$currency_id'),0) AS Receiptcount,
                    IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                    IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                    IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                    (SELECT SUM(disbursement_charges) FROM loans WHERE disbursed_on_date BETWEEN '$start_date' AND '$end_date' AND currency_id='$currency_id'  AND loan_officer_id = u.id) AS feedisburse,
                    IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0) AS FeePaid,u.id
                    
                    FROM users u
                    where u.id ='".$offi->id."'
                    and u.branch_id='".$offi->branch_id."'
                ");
                $gl_penalties = 0;
                ?>
                    @foreach($loan as $key)
                    <?php
                        $principalPaided =$principalPaided + $key->principalPaided;
                        $FeePaid =$FeePaid + $key->FeePaid;
                        $feedisburse =$feedisburse + $key->feedisburse;
                        $InteratPaid =$InteratPaid + $key->InteratPaid;
                        $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                        $Receiptcount =$Receiptcount + $key->Receiptcount;
                        $gl_penalties = $gl_penalties + get_repayment_penaltyByCO($key->id,$start_date,$end_date,@$_GET['branch_id']);
                    ?>
                <tr>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ $key->loan_officer }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ $key->Receiptcount }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->principalPaided,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->InteratPaid,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->FeePaid,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format($key->feedisburse,0) }}</span>
                    </td>
                    <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                        <span>{{ number_format(get_repayment_penaltyByCO($key->id,$start_date,$end_date,@$_GET['branch_id']),0) }}</span>
                    </td>
                </tr>
            @endforeach
        @endforeach
</table>
        