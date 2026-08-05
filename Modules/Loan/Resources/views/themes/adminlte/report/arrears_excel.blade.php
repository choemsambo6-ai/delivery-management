
<?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse($end_date);
        use Modules\Loan\Entities\Loan;
           
    ?>
        <?php 
            if($loan_officer_id_array==null){                               
                $loan_officer_id_arrays = '';
            }else{
                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
            }
            $repayment_frequency_type_id  = @$_GET['repayment_frequency_type_id'];
        ?>
        <?php 
            if(is_array(json_decode($loan_officer_id_arrays))==true)
            {
               
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')    
                    ->where('loans.branch_id',$_GET['branch_id']) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            else {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->where('loans.branch_id',$_GET['branch_id']) 
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            
        ?>

  
                                        <table style="width:100%;">  
                                           
                                            <tr>
                                                <td colspan="18" style="text-align:left;font-size:14px;font-family: 'Khmer OS Content';">
                                                    របាយការណ៍ ប្រមូលប្រាក់ប្រចាំថ្ងៃ                  
                                                </td>
                                            </tr>           
                                            <tr>
                                                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';">
                                                    <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}  
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';"> សាខា៖  <span style="font-style: italic;">{{ get_branchname($_GET['branch_id'])->name_khr }}</span>   </td>
                                            </tr>
                                            <tr>
                                                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';"> 
                                                    រូបិយប័ណ្ណ៖  <span>ខ្មែរ</span>                    
                                                </td>
                                            </tr>  

                                                @if($frequency_types_id!='All')
                                                    @foreach($repayment_frequency_types->when($repayment_frequency_type_id, function ($query) use ($repayment_frequency_type_id) 
                                                        {                                
                                                            if($repayment_frequency_type_id!='All')
                                                            {
                                                                $query->where('name', $repayment_frequency_type_id);
                                                            }
                                                        })->get() as $reFrequency)
                                            

                                                        @foreach($officer_list as $offi)   
                                                            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"> 
                                                                    <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;font-weight:bold;font-style: italic;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span>   {{ $offi->co_name }}</span>                   
                                                                </td>  
                                                            </tr>   
                                                            <tr>
                                                                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;font-weight:bold;font-style: italic;">  <span style="font-weight:bold;font-style: italic;">  {{ ucwords($reFrequency->name) }} </span></span>                   
                                                                </td>
                                                            </tr>                                                         
                                                            <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>                            
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.mobile',1)}}</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អាសយដ្ឋាន</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">គណនី</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃប្រមូល</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">#Inst</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃខ្ចីប្រាក់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃផុតកំណត់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">#យឺត</th>                                           
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ដើមខ្ចី</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់បង់ទុក</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់យឺតយ៉ាវ</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ពិន័យ</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ពិន័យបានបង់</th>                                           
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ត្រូវបង់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;ss">សំគាល់</th>
                                                                
                                                            </tr>
                                                        
                                                            
                                                                    
                                                                        
                                                            <?php
                                                                $currentDate = date('Y-m-d');
                                                                $branch_id = $branch_id;
                                                                $end_date = $end_date;
                                                                if($start_arrear==0 && $end_arrear==0 ){
                                                                $data = DB::select(
                                                                    "SELECT 
                                                                    l.id,
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                    c.mobile,
                                                                    c.id AS client_id,
                                                                    v.name_kh AS villages_name,
                                                                    com.name_kh  as communes_name, 
                                                                    dis.name_kh  as dis_name, 
                                                                    pro.name_kh  as provinces_name, 
                                                                    l.currency_id,
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            } else{
                                                                $data = DB::select(
                                                                    "SELECT 
                                                                    l.id,
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                    c.mobile,
                                                                    c.id AS client_id,
                                                                    v.name_kh AS villages_name,
                                                                    com.name_kh  as communes_name, 
                                                                    dis.name_kh  as dis_name, 
                                                                    pro.name_kh  as provinces_name, 
                                                                    l.currency_id,
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)>='".$start_arrear."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)<='".$end_arrear."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                                                                            <?php
                                                                                
                                                                                $total_principal_overdue = 0;
                                                                                $principal_approved = 0;
                                                                                $total_interest_overdue = 0;
                                                                                $prepaymentAmts_overdue= 0;
                                                                                $total_fees_overdue = 0;
                                                                                
                                                                                $total_penalties_overdue = 0;
                                                                                $total_arrears_amount = 0;
                                                                                $i=1;
                                                                                $ending_balance = 0;
                                                                                ?>
                                                                                @foreach($data as $key)
                                                                                <?php 
                                                                                    $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                                    $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                                    $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                                    $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                                    $principal_approved = $principal_approved + $key->approved_amount;
                                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                                    $prepaymentAmts_overdue = $prepaymentAmts_overdue + $key->prepaymentAmts_overdue;
                                                                                ?>
                                                                                    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++ }} </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                            {{$key->client}}
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->mobile }}</td>     
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->account_number }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>

                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->disbursed_on_date }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->MatDate }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->ageofloan }}</td>
                                                                                        
                                                                                    
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                            {{number_format($key->approved_amount,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($key->prepaymentAmts_overdue,0) }}</td>                                                      
                                                                                        
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                                @if($_GET['currency_id']=='2')
                                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                                @else
                                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                                @endif
                                                                                        
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                                @if($key->currency_id==2)

                                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @else
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @endif
                                                                                                    
                                                                                                @else
                                                                                                    {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                @endif
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">                                                           
                                                                                            {{number_format($key->penalties_overdue,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">0</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        
                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                                                            
                                                                                        </td>
                                                                                        
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                
                                                                                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                    <td class="border" colspan="10" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><b>
                                                                                        {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($principal_approved,0)}}
                                                                                    </td>
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($prepaymentAmts_overdue)}}</td> 
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    {{number_format($ending_balance,0)}}
                                                                    
                                                                                    </td>                          
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($total_arrears_amount,0)}}
                                                                                    </td>  
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                                    </td>
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                                    </td>
                                                                                                                                        
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                    
                                                                                    </td>  
                                                                                    
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                                </tr>
                                                                    
                                                                                                            
                                                            
                                                        @endforeach
                                                    @endforeach
                                                @else
                                                        @foreach($officer_list as $offi)   
                                                            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"> 
                                                                    <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;font-weight:bold;font-style: italic;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span>   {{ $offi->co_name }}</span>                   
                                                                </td>  
                                                            </tr>   
                                                                                                                   
                                                            <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>                            
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.mobile',1)}}</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អាសយដ្ឋាន</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">គណនី</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃប្រមូល</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">#Inst</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃខ្ចីប្រាក់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃផុតកំណត់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">#យឺត</th>                                           
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ដើមខ្ចី</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់បង់ទុក</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់យឺតយ៉ាវ</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ពិន័យ</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ពិន័យបានបង់</th>                                           
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់បង់ម្តង</th>
                                                                <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;ss">សំគាល់</th>
                                                                
                                                            </tr>
                                                            
                                                            <?php
                                                                $currentDate = date('Y-m-d');
                                                                $branch_id = @$branch_id;
                                                                $end_date = @$end_date;
                                                                if($start_arrear==0 && $end_arrear==0 ){
                                                                $data = DB::select(
                                                                    "SELECT 
                                                                    l.id,
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                    c.mobile,
                                                                    c.id AS client_id,
                                                                    v.name_kh AS villages_name,
                                                                    com.name_kh  as communes_name, 
                                                                    dis.name_kh  as dis_name, 
                                                                    pro.name_kh  as provinces_name, 
                                                                    l.currency_id,
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                   
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            } else{
                                                                $data = DB::select(
                                                                    "SELECT 
                                                                    l.id,
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                    c.mobile,
                                                                    c.id AS client_id,
                                                                    v.name_kh AS villages_name,
                                                                    com.name_kh  as communes_name, 
                                                                    dis.name_kh  as dis_name, 
                                                                    pro.name_kh  as provinces_name, 
                                                                    l.currency_id,
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)>='".$start_arrear."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)<='".$end_arrear."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                                                                            <?php
                                                                                
                                                                                $total_principal_overdue = 0;
                                                                                $principal_approved = 0;
                                                                                $total_interest_overdue = 0;
                                                                                $prepaymentAmts_overdue= 0;
                                                                                $total_fees_overdue = 0;
                                                                                
                                                                                $total_penalties_overdue = 0;
                                                                                $total_arrears_amount = 0;
                                                                                $i=1;
                                                                                $ending_balance = 0;
                                                                                ?>
                                                                                @foreach($data as $key)
                                                                                <?php 
                                                                                    $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                                    $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                                    $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                                    $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                                    $principal_approved = $principal_approved + $key->approved_amount;
                                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                                    $prepaymentAmts_overdue = $prepaymentAmts_overdue + $key->prepaymentAmts_overdue;
                                                                                ?>
                                                                                    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++ }} </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                            {{$key->client}}
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->mobile }}</td>     
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->account_number }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>

                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->disbursed_on_date }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->MatDate }}</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->ageofloan }}</td>
                                                                                        
                                                                                    
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                            {{number_format($key->approved_amount,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($key->prepaymentAmts_overdue,0) }}</td>                                                      
                                                                                        
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                                @if($_GET['currency_id']=='2')
                                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                                @else
                                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                                @endif
                                                                                        
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                                @if($key->currency_id==2)
                                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @else
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @endif
                                                                                                @else
                                                                                                    {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                @endif
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">                                                           
                                                                                            {{number_format($key->penalties_overdue,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">0</td>
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        
                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                                                            
                                                                                        </td>
                                                                                        
                                                                                        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                
                                                                                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                    <td class="border" colspan="10" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><b>
                                                                                        {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($principal_approved,0)}}
                                                                                    </td>
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($prepaymentAmts_overdue)}}</td> 
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    {{number_format($ending_balance,0)}}
                                                                    
                                                                                    </td>                          
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($total_arrears_amount,0)}}
                                                                                    </td>  
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                                    </td>
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                                    </td>
                                                                                                                                        
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                    
                                                                                    </td>  
                                                                                    
                                                                                    <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                                </tr>
                                                                    
                                                                                                            
                                                            
                                                        @endforeach
                                                @endif
                                    </table>
                        