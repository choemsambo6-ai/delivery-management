<<<<<<< HEAD
<?php 
    use KhmerDateTime\KhmerDateTime;
        $dateTime = KhmerDateTime::parse(Now());
    use Modules\Loan\Entities\Loan;     
=======

<?php 
    use KhmerDateTime\KhmerDateTime;
    if(!empty($start_date)){
        $start_date = date("d-m-Y",strtotime($start_date));
        $dateTime_end = date("d-m-Y",strtotime($end_date));
    }else{
        $start_date = date("d-m-Y",strtotime(now()));  
        $end_date = date("d-m-Y",strtotime(now()));     
    }
>>>>>>> ba7b09fe9f0f0c9d92e1bace3d3925de101117bd
?>
<?php 
    if($loan_officer_id_array==null){                               
        $loan_officer_id_arrays = '';
    }else{
        $loan_officer_id_arrays = json_encode($loan_officer_id_array);
    }
    $repayment_frequency_type_id  = @$_GET['repayment_frequency_type_id'];
?>
@if(!empty($start_date))
<<<<<<< HEAD
<?php 
    if(is_array(json_decode($loan_officer_id_arrays))==true)
    {
        $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
        ->where('loans.status','written_off')    
        ->where('loans.branch_id',Auth::user()->branch_id) 
        ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
            $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
        })    
        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
        ->distinct()->get();
    }
    else {
        $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
        ->where('loans.status','written_off')
        ->where('loans.branch_id',Auth::user()->branch_id) 
        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
        ->distinct()->get();
    }   
?>
<table>    
    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
        <td>   
            <table style="width:100%;">
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Khmer OS Content';">
                    <td colspan="8" style="font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;">
                        របាយការណ៍ ប្រមូលប្រាក់ប្រចាំថ្ងៃ (WO)            
                    </td>
                </tr>  
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td colspan="8" style="text-align:left;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">                                    
                        <span style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                    </td>
                </tr>
            </table>
            @foreach($officer_list as $offi)    
            <table style="width:100%"> 
                <tr>
                    <td colspan="8" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</td>
                </tr>                                                    
                <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.id',1)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.mobile',1)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">អាសយដ្ឋាន</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">គណនី</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃខ្ចីប្រាក់</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ដើមខ្ចី</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជំពាក់នៅសល់</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សំគាល់</td>
                </tr>
                <?php
                    $end_date = $_GET['end_date'];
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
                            l.id as loan_id,
                            RIGHT(l.account_number, 8) as account_number,
                            IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                            IFNULL(GetEndingBalanceWrittenOff(l.id),0) AS writtenoff_balance,
                            GetBalAmt(l.id) as principle_balance
                            FROM loans l
                            INNER JOIN clients c ON c.id = l.client_id
                            LEFT JOIN villages v ON v.village_id = c.village_id
                            LEFT JOIN communes com ON com.commune_id =v.commune_code
                            LEFT JOIN districts dis ON dis.district_id =com.district_code
                            LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                            WHERE l.loan_officer_id ='".$offi->id."'
                            AND l.status='written_off'"
                    );
                ?> 
                <?php
                    $principal_approved = 0;
                    $i=1;
                    $Total_writtenoff_balance = 0;
                ?>
                @foreach($data as $key)
                <?php
                    $principal_approved = $principal_approved + $key->approved_amount;
                    $Total_writtenoff_balance = $Total_writtenoff_balance + $key->writtenoff_balance;
                ?>
                <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++ }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$key->client}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->mobile }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->account_number }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->disbursed_on_date }}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($key->approved_amount,2)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($key->writtenoff_balance,2)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                </tr>  
                @endforeach 
                <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td colspan="7" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.total',1)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($principal_approved,2)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($Total_writtenoff_balance,2)}}</td>
                    <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                </tr>        
            </table>
            @endforeach
        </td>
    </tr> 
</table>  
@endif
=======
    <?php 
        if(is_array(json_decode($loan_officer_id_arrays))==true)
        {
            $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
            ->where('loans.status','written_off')    
            ->where('loans.branch_id',$branch_id) 
            ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
            })    
            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
            ->distinct()->get();
        }
        else {
            $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','written_off')
                ->where('loans.branch_id',$branch_id) 
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                ->distinct()->get();
        }
        
    ?>
    <table style="width:100%;">  
        <tr>
            <td colspan="18" style="text-align:left;font-size:14px;font-family: 'Khmer OS Content';">
                របាយការណ៍ ប្រមូលប្រាក់ WO ប្រចាំថ្ងៃ                  
            </td>
        </tr>    
        <tr>
            <td colspan="18" style="font-size:10px;font-family: 'Khmer OS Content';">
                <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $start_date }}  ដល់ {{ $dateTime_end }}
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
        @foreach($officer_list as $offi)                               
        <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
            <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>
            <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខអតិថិជន</th>   
            <th  class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>
            <th  class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.mobile',1)}}</th>
            <th  class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់ដើមខ្ចី</th>
            <th  class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់កាត់ចេញពីបញ្ជី(WO)</th>
            <th  class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ Written Off នៅសល់</th>
            <th  class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ភូមិ</th>
        </tr>
        <?php
            $branch_id = $_GET['branch_id'];
            $end_date = $_GET['end_date'];
            $data = DB::select(
                "SELECT 
                    l.id,
                    CONCAT(c.first_name,' ',c.last_name) AS client,
                    c.mobile,
                    c.client_code,
                    c.id AS client_id,
                    v.name_kh AS villages_name,
                    l.currency_id,
                    l.approved_amount,
                    l.id as loan_id,
                    (SELECT t.amount FROM loan_transactions t WHERE t.name='Write Off' AND t.loan_id =l.id AND t.loan_transaction_type_id='6' LIMIT 1) AS amount,
                    (SELECT SUM(t.amount) FROM loan_transactions t WHERE  t.loan_id =l.id  AND t.loan_transaction_type_id='8' AND t.reversed='0'  GROUP BY t.loan_id LIMIT 1) AS amountPaid,
                    GetEndingBalanceWrittenOff(l.id) as writtenoff_balance
                    FROM loans l
                    INNER JOIN clients c ON c.id = l.client_id
                    INNER JOIN villages v ON v.village_id = c.village_id
                    WHERE l.loan_officer_id ='".$offi->id."' 
                    and l.`status`='written_off' 
                    ORDER BY v.name_kh,c.id asc ");
                ?>
                <?php
                    $principal = 0;
                    $total_WO = 0;
                    $total_WOPaid = 0;
                    $total_WO_balance = 0;
                    $total_WO_collect = 0;
                    $i=1;
                ?>
                @foreach($data as $key)
                <?php 
                    $principal = $principal + $key->approved_amount;
                    $total_WO = $total_WO + $key->amount;
                    $total_WOPaid = $total_WOPaid + $key->amountPaid;

                    $total_WO_balance =  $total_WO_balance + $key->writtenoff_balance;
                
                ?>
            <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++ }} </td>                              
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->client_code }}</td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->client }}</td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->mobile }}</td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($key->approved_amount,0)}}</td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($key->amount,0)}}</td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($key->writtenoff_balance,0)}}</td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->villages_name }}</td>
            
            </tr>
            @endforeach
            <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                <td class="border" colspan="4" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                    {{trans_choice('core::general.total',1)}}
                </td>                                                  
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                    {{number_format($principal,0)}}
                </td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                    {{number_format($total_WO,0)}}
                </td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                    {{number_format($total_WO_balance,0)}}
                </td>
                <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                </td>
            </tr>
        @endforeach                      
    </table>
@endif       
>>>>>>> ba7b09fe9f0f0c9d92e1bace3d3925de101117bd
