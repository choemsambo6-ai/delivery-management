
<table>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="9">របាយការណ៍សង្ខេបប្រមូលប្រាក់តាមភ្នាក់ងារឥណទាន</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            លរ
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            កាតការងារ
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ឈ្មោះភ្នាក់ងារ
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ប្រាក់ដើមបានប្រមូល
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ការប្រាក់បានប្រមូល
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            សេវាប្រតិបត្តិការបានប្រមូល
        </td>
        
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            សេវារដ្ឋបាលទទួលបាន
        </td>   

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ពិន័យប្រមូលបាន
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
        ប្រាក់លុបចេញពីបញ្ជី WO
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            សរុបប្រាក់ប្រមូល
        </td> 

    </tr>
    <?php
        $total_principal = 0;
        $principal_paidKHR = 0;
        $principal_paidUSD = 0;
        $interest_paidKHR = 0;
        $interest_paidUSD = 0;
        $fee_paidKHR = 0;
        $fee_paidUSD = 0;
        $total_wo = 0;
        $fee_dis_paidKHR = 0;
        $fee_dis_paidUSD = 0;
        $penalty_paidKHR = 0;
        $penalty_paidUSD = 0;

        $total_interest = 0;
        $total_fees = 0;
        $total_fees_dis = 0;
        $total_penalties = 0;
        $total_amount = 0;
        $i=1;
        $currency_id=$_GET["currency_id"];
    ?>
                    
    @foreach($data as $k=>$key)
        <?php
              $principal_paidKHR = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,2);
              $principal_paidUSD = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,1);
              $Writtten_off = get_repayment_WO_by_co($key->coid,$start_date,$end_date,$branch_id);
                            
              $interest_paidKHR = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,2);
              $interest_paidUSD = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,1);
          
              $fee_paidKHR      = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,2);
              $fee_paidUSD     = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,1);
  
              $fee_dis_paidKHR = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,2);
              $fee_dis_paidUSD = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,1);

              $penalty_paidKHR = get_repayment_penalty_co($key->coid,$start_date,$end_date,$branch_id,2);
              $penalty_paidUSD = get_repayment_penalty_co($key->coid,$start_date,$end_date,$branch_id,1);
        

              if($currency_id==1){

                  $total_principal = $total_principal+ $principal_paidUSD;
                  $total_interest  = $total_interest + $interest_paidUSD;
                  $total_fees      = $total_fees + $fee_paidUSD;
                  $total_fees_dis  = $total_fees_dis + $fee_dis_paidUSD;
                  $total_penalties = $total_penalties + $penalty_paidUSD;

              }elseif($currency_id==2){
                  $total_principal = $total_principal+ $principal_paidKHR;
                  $total_interest  = $total_interest + $interest_paidKHR;
                  $total_fees      = $total_fees + $fee_paidKHR;
                  $total_fees_dis  = $total_fees_dis + $fee_dis_paidKHR;
                  $total_penalties = $total_penalties + $penalty_paidKHR;

              }else{

                  $total_principal = $total_principal+(($principal_paidKHR/$Rate->nbc_rate) + $principal_paidUSD);
                  $total_interest  = $total_interest + (($interest_paidKHR/$Rate->nbc_rate) + $interest_paidUSD);
                  $total_fees      = $total_fees + (($fee_paidKHR/$Rate->nbc_rate) + $fee_paidUSD);
                  $total_fees_dis  = $total_fees_dis + (($fee_dis_paidKHR/$Rate->nbc_rate) + $fee_dis_paidUSD);
                  $total_penalties = $total_penalties + (($penalty_paidKHR/$Rate->nbc_rate) + $penalty_paidUSD);
              }
              $total_wo = $total_wo + $Writtten_off;
        ?>
        <tr>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{ $i++ }}</td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->staff_code}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->loan_officer}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                    @if($currency_id==1)
                        {{ number_format($principal_paidUSD,2) }}
                    @elseif($currency_id==2)
                        {{ number_format($principal_paidKHR,2) }}
                    @else
                        @if($principal_paidUSD=='0')
                            {{ number_format(($principal_paidKHR/$Rate->nbc_rate),2) }}
                        @else
                            {{ number_format(($principal_paidKHR/$Rate->nbc_rate) + number_format($principal_paidUSD,2) ,2) }}
                        @endif
                    @endif
                </span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                @if($currency_id==1)
                    {{ number_format($interest_paidUSD,2) }}
                @elseif($currency_id==2)
                    {{ number_format($interest_paidKHR,2) }}
                @else
                    @if($principal_paidUSD=='0')
                        {{ number_format(($interest_paidKHR/$Rate->nbc_rate),2) }}
                    @else
                        {{ number_format(($interest_paidKHR/$Rate->nbc_rate) + number_format($interest_paidUSD,2) ,2) }}
                    @endif
                @endif
                </span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                    @if($currency_id==1)
                        {{ number_format($fee_paidUSD,2) }}
                    @elseif($currency_id==2)
                        {{ number_format($fee_paidKHR,2) }}
                    @else
                        @if($fee_paidUSD=='0')
                        {{ number_format(($fee_paidKHR/$Rate->nbc_rate),2) }}
                        @else
                        {{ number_format(($fee_paidKHR/$Rate->nbc_rate) + number_format($fee_paidUSD,2) ,2) }}
                        @endif
                    @endif
                </span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                    @if($currency_id==1)

                    {{ number_format($fee_dis_paidUSD,2) }}

                    @elseif($currency_id==2)

                    {{ number_format($fee_dis_paidKHR,2) }}

                    @else
                    @if($fee_dis_paidUSD=='0')
                        {{ number_format(($fee_dis_paidKHR /$Rate->nbc_rate),2) }}
                    @else
                        {{ number_format(($fee_dis_paidKHR/$Rate->nbc_rate) + number_format($fee_dis_paidUSD,2) ,2) }}
                    @endif


                    @endif
                </span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                    @if($currency_id==1)
                        {{ number_format($penalty_paidUSD,2) }}
                    @elseif($currency_id==2)
                        {{ number_format($penalty_paidKHR,2) }}
                    @else
                        @if($penalty_paidUSD=='0')
                            {{ number_format(($penalty_paidKHR /$Rate->nbc_rate),2) }}
                        @else
                            {{ number_format(($penalty_paidKHR/$Rate->nbc_rate) + number_format($penalty_paidUSD,2) ,2) }}
                        @endif
                    @endif
                </span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                    
                    {{ number_format($Writtten_off,2) }}
                       
                </span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>
                    @if($currency_id==1)
                        {{ number_format($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD,2) }}
                    @elseif($currency_id==2)
                            {{ number_format($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR,2) }}
                        @else
                        @if($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD=='0')
                            {{ number_format((($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR) /$Rate->nbc_rate),2) }}
                        @else
                            {{ number_format((($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR)/$Rate->nbc_rate) + number_format($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD,2) ,2) }}
                        @endif
                    @endif
                </span>
            </td>
           
        </tr>
    @endforeach
</table>
        
