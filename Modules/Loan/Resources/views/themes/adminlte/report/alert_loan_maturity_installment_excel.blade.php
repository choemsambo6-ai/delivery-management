<?php 
                                        
    if($loan_officer_id_array==null){                               
        $loan_officer_id_arrays = '';
    }else{
        $loan_officer_id_arrays = json_encode($loan_officer_id_array);
    }
    
?>
    <?php       
        if(is_array(json_decode($loan_officer_id_arrays))==true)
        {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')   
                ->where('loans.branch_id',$branch_id) 
                ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                    $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                })    
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                ->distinct()->get();
        }
        else {
            $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')
                ->where('loans.branch_id',$branch_id) 
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                ->distinct()->get();
                
        }
       
    ?>
<table style="width:100%;padding:11px;">    
    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
        <td>   
            <table style="width:100%;">
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Khmer OS Content';">
                    <td colspan="11" style="font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;">
                    របាយការណ៍កាលបរិច្ឆេទផុតកំណត់តាម Installment                
                    </td>
                </tr>   
            </table> 
            @foreach($officer_list as $offi)      
                <table style="width:100%">
                    <thead>    
                        <tr>
                            <td  colspan="10" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                <span style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                                      
                            </td>
                        </tr>                                                     
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>                                       
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.mobile',1)}}</th>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.disbursed',1)}}</td>
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.disbursed',1)}}</th>
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទផុតកំណត់</th>
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">Installment</th>
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.principal',1)}}</th>
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.interest',1)}}</th>
                            <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th> -->
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.fee',2)}}</th>
                            <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th> -->
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;text-align:center">ប្រាក់ជំពាក់សរុប</th>                            
                            <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.purpose',1) }}</th> -->
                            <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.status',1) }}</th> -->
                            <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;text-align:center">ផ្សេងៗ</th>        
                        </tr>
                        
                    </thead>
                    <tbody>                                    
                    <?php
                        $total_principal = 0;
                        $total_principal_outstanding = 0;
                        $total_principal_overdue = 0;
                        $total_interest = 0;
                        $total_interest_outstanding = 0;
                        $total_interest_overdue = 0;
                        $total_fees = 0;
                        $total_fees_outstanding = 0;
                        $total_fees_overdue = 0;
                        $total_penalties = 0;
                        $total_penalties_outstanding = 0;
                        $total_penalties_overdue = 0;
                        $total_arrears_amount = 0;
                        $principal_outstanding_Waive = 0;
                        $i=1;
                        $datas = DB::select("
                             SELECT
                                CONCAT(c.first_name,' ',c.last_name) AS client,
                                CONCAT(s.first_name,' ',s.last_name) AS loan_officer,
                                c.mobile AS mobile,
                                lr.installment,
                                c.id AS acc,
                                RIGHT(l.account_number, 8) AS account_number,
                                l.disbursed_on_date,
                                l.id AS loan_id,
                                `GetMatDate`(`l`.`id`)AS expected_maturity_date,
                                GetBalAmt(l.id) AS principal,
                                GetIntAmt(l.id) AS interest,
                                GetChangBalAmt(l.id) AS fee,
                                GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS ending_balance
                            FROM loans l 
                            INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                            INNER JOIN clients c ON c.id = l.client_id
                            INNER JOIN branches b ON b.id = l.branch_id
                            INNER JOIN users s ON s.id = l.loan_officer_id
                            WHERE l.`status`='active' AND l.loan_officer_id='$offi->id'  AND lr.installment BETWEEN '".$start_arrear."' AND '".$end_arrear."' AND lr.due_date ='".$start_date."'
                            GROUP BY l.id
                        ");
                        ?>
                        @foreach($datas as $key)
                            <?php
                                $total_principal = $total_principal + ($key->principal);
                                $total_interest = $total_interest + ($key->interest);
                                $total_fees = $total_fees + ($key->fee);
                            ?>
                        <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++}}</td>                                       
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                {{$key->client}}
                            </td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->mobile }}</td>

                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->disbursed_on_date }}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->expected_maturity_date }}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->installment }}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($key->principal,2) }}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($key->interest,2) }}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($key->fee,2) }}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ get_TotalRequiredToClose($key->loan_id) }}</td>
                        
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                        </tr>
                    @endforeach
                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <td colspan="6" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format(round($total_principal,0),0)}}</td>
                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format(round($total_interest,0),0)}}</td>
                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format(round($total_fees,0),0)}}</td>
                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($total_principal+$total_interest+$total_fees,2)}}</td>

                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                    </tr>
                </table>
            @endforeach
        </td>
    </tr>      
</table>  
