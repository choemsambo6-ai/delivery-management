

                    <?php 
                        if(empty($_GET['date'])){
                            $date = Date("Y-m-d");
                        }else{
                            $date = $_GET['date'];
                        }
                    ?>
                   
                        <?php 
                            use KhmerDateTime\KhmerDateTime;
                                $dateTime = KhmerDateTime::parse(Now());
                            use Modules\Loan\Entities\Loan;
                            
                        ?>
                        <!-- /.box -->
                        @if(!empty($_GET['loan_officer_id']))

                                    
                                    <?php 
                                    

                                
                                    $loan_officer = $_GET['loan_officer_id'];
                                    
                                    $officer_list = DB::table('users')
                                    ->join('loans','loans.loan_officer_id','users.id')
                                    ->where('loans.status','active')    
                                    ->when($loan_officer, function ($query) use ($loan_officer) {
                                        $query->where('loans.loan_officer_id',$loan_officer);
                                    })    
                                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                                    ->distinct()->get();
                                    
                                ?>
                               
                                      
                                            @if($loan_officer!="All")
                                                
                                                    <?php $auto =1;?>
                                                    @foreach($officer_list as $offi)   
                                                    
                                                    <table id="repayment-data" style="width:100%">
                                                       
                                                            <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Khmer OS Content';border:1px solid;padding:5px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                               
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>                           
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កូដអតិថិជន</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">យឺត</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃប្រមូលប្រាក់</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">រូបិយប័ណ្ណ</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                               
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ត្រូវបង់</th>
                                                               
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ជ្រើសរើសការបង់ប្រាក់</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជាក់ស្ដែង</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ពិន័យ</th>
                                                                
                                                            </tr>
                                                       

                                                            <?php 
                                                                if($frequency_types_id!='All'){
                                                                    $datas = DB::select("
                                                                        SELECT
                                                                            CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                                            c.mobile AS phone_number,
                                                                            v.name_kh AS village_name,
                                                                            lr.installment,
                                                                            c.id AS acc,
                                                                            l.id as loan_id,
                                                                            l.account_number,
                                                                            l.repayment_frequency_type,
                                                                            lr.due_date,
                                                                            lr.paid_by_date,
                                                                            sum(lr.principal) as principal,
                                                                            sum(lr.interest) AS interest,
                                                                            sum(lr.penalties) AS penalties,
                                                                            sum(lr.fees) as fees,
                                                                            l.currency_id,
                                                                            lr.total_due, 
                                                                            lr.total_due as due,   
                                                                            GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                            GetBalAmt(l.id) as ending_balance,                              
                                                                            (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                        FROM loans l 
                                                                        INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                        INNER JOIN clients c ON c.id = l.client_id
                                                                        INNER JOIN branches b ON b.id = l.branch_id
                                                                        INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                        LEFT JOIN villages v ON v.village_id = c.village_id
                                                                        WHERE l.`status`='active' AND l.loan_officer_id='$offi->id' and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                                    
                                                                        and l.repayment_frequency_type = '".$frequency_types_id."'
                                                                        and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                        group by c.id,l.id                                           
                                                                        ORDER BY lr.due_date asc
                                                                
                                                                    ");
                                                                    
                                                                }else{
                                                                    $datas = DB::select("
                                                                        SELECT
                                                                            CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                                            c.mobile AS phone_number,
                                                                            v.name_kh AS village_name,
                                                                            lr.installment,
                                                                            c.id AS acc,
                                                                            l.id as loan_id,
                                                                            l.account_number,
                                                                            l.repayment_frequency_type,
                                                                            lr.due_date,
                                                                            lr.paid_by_date,
                                                                            sum(lr.principal) as principal,
                                                                            sum(lr.interest) AS interest,
                                                                            sum(lr.penalties) AS penalties,
                                                                            sum(lr.fees) as fees,
                                                                            l.currency_id,
                                                                            lr.total_due, 
                                                                            lr.total_due as due,   
                                                                            GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                            GetBalAmt(l.id) as ending_balance,                              
                                                                            (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                        FROM loans l 
                                                                        INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                        INNER JOIN clients c ON c.id = l.client_id
                                                                        INNER JOIN branches b ON b.id = l.branch_id
                                                                        INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                        LEFT JOIN villages v ON v.village_id = c.village_id
                                                                        WHERE l.`status`='active' AND l.loan_officer_id='$offi->id' and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                                    
                                                                        and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                        group by c.id,l.id                                           
                                                                        ORDER BY lr.due_date asc
                                                                
                                                                    ");
                                                                }
                                                            ?>
                                                            <?php
                                                                    $total_due = 0;
                                                                    $principal = 0;
                                                                    $interest = 0;
                                                                    $penalties = 0;
                                                                    $fees = 0;
                                                                    $total_expected_amount = 0;
                                                                    $outstanding = 0;
                                                                    $i = 1;
                                                                    $ending_balance = 0;
                                                                ?>
                                                                    @foreach($datas as $key)
                                                                        <?php
                                                                    
                                                                            $total_due = $total_due + $key->total_due;
                                                                            $total_expected_amount = $total_expected_amount + $key->expected_amount;
                                                                            $principal = $principal + $key->principal;
                                                                            $interest = $interest + $key->interest;
                                                                            $penalties = $penalties + $key->penalties;
                                                                            $fees = $fees + $key->fees;
                                                                            $ending_balance = $ending_balance + $key->ending_balance;
                                                                            $outstanding =$key->outstaingAmt;
                                                                        ?>
                                                                        <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                                          
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                {{$key->client_name}}
                                                                            </td>                                                                    
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">0</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($key->currency_id==1) USD @else KHR @endif</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $outstanding }}</td>
                                                                        
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    @if($key->currency_id==2)
                                                                                        @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                            {{ round(($key->principal+$key->interest+$key->penalties+$key->fees),-2) }}
                                                                                        @else
                                                                                            {{ round(($key->principal+$key->interest+$key->penalties+$key->fees),-2) }}
                                                                                        @endif
                                                                                    @else
                                                                                        {{ $key->principal+$key->interest+$key->penalties+$key->fees }}
                                                                                    @endif
                                                                            
                                                                            </td>
                                                                            
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                No
                                                                            </td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    @if($key->currency_id==2)
                                                                                        @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                        {{ round($key->principal+$key->interest+$key->penalties+$key->fees,-2)}}                                                                                        
                                                                                        @else                                                                                        
                                                                                        {{ round($key->principal+$key->interest+$key->penalties+$key->fees,-2)}}
                                                                                        @endif
                                                                                    @else
                                                                                        {{ $key->principal+$key->interest+$key->penalties+$key->fees}}
                                                                                    @endif
                                                                                    
                                                                            </td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                               
                                                                            </td>
                                                                           
                                                                        </tr>

                                                                    @endforeach
                                                                    <?php
                                                                        $branch_id = $_GET['branch_id'];
                                                                        $end_date = $_GET['date'];
                                                                        if($frequency_types_id!='All'){
                                                                            $data = DB::select(
                                                                            "SELECT 
                                                                                l.id,
                                                                                CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                                c.mobile,
                                                                                c.id AS client_id,
                                                                                v.name_kh AS villages_name,
                                                                                l.currency_id,
                                                                                l.repayment_frequency_type,
                                                                                c.id as acc,
                                                                                l.id as loan_id,
                                                                                l.account_number,
                                                                                GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                                                IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                                                IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                                                IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                                                IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                                                IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                                                IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                                                GetBalAmt(l.id) as ending_balance,
                                                                                GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstandingAmt
                                                                                FROM loans l
                                                                                INNER JOIN clients c ON c.id = l.client_id
                                                                                INNER JOIN villages v ON v.village_id = c.village_id
                                                                                WHERE l.loan_officer_id ='".$offi->id."'
                                                                                and l.repayment_frequency_type = '".$frequency_types_id."'
                                                                                and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1                                                                
                                                                            ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                        );
                                                                    }else{
                                                                        $data = DB::select(
                                                                            "SELECT 
                                                                            l.id,
                                                                            CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                            c.mobile,
                                                                            c.id AS client_id,
                                                                            v.name_kh AS villages_name,
                                                                            l.currency_id,
                                                                            l.repayment_frequency_type,
                                                                            c.id as acc,
                                                                            l.id as loan_id,
                                                                            l.account_number,
                                                                            GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                                            IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                                            IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                                            IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                                            IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                                            IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                                            IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                                            GetBalAmt(l.id) as ending_balance,
                                                                            GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstandingAmt
                                                                            FROM loans l
                                                                            INNER JOIN clients c ON c.id = l.client_id
                                                                            INNER JOIN villages v ON v.village_id = c.village_id
                                                                            WHERE l.loan_officer_id ='".$offi->id."'
                                                                            
                                                                            and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1                                                                
                                                                            ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                        );
                                                                    }
                                                                ?>
                                                            <?php
                                                                
                                                                $total_principal_overdue = 0;
                                                                $total_interest_overdue = 0;
                                                                $total_fees_overdue = 0;
                                                                $total_penalties_overdue = 0;
                                                                $total_arrears_amount = 0;
                                                                $outstanding = 0;
                                                                $totalOutstaing = 0;
                                                                $totalAmountDue = 0;

                                                                $i=1;
                                                                $ending_balance = 0;
                                                                ?>
                                                                @foreach($data as $key)
                                                                <?php 
                                                                    $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                    $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                    $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                    $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                    $outstanding = $key->outstandingAmt;
                                                                    
                                                                ?>
                                                                    <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                       
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                            {{$key->client}}
                                                                        </td>
                                                                                                                                                        
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->ageofloan }}</td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($key->currency_id==1) USD @else KHR @endif</td> 
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($outstanding,0) }}</td>

                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                        
                                                                                @if($key->currency_id==2)
                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                        {{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue + 100,-2) }}
                                                                                    @else
                                                                                        {{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2) }}

                                                                                    @endif
                                                                                @else
                                                                                    {{$key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue}}

                                                                                @endif
                                                                                                                            
                                                                        </td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                            <select>
                                                                                <option>Yes</option>
                                                                                <option>No</option>
                                                                            </select>
                                                                        </td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                @if($key->currency_id==2)
                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)                                                           
                                                                                        {{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)}}
                                                                                    @else                                                                                        
                                                                                        {{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)}}
                                                                                    @endif
                                                                                @else
                                                                                    {{ $key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue}}
                                                                                   
                                                                                @endif
                                                                                
                                                                        </td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                       
                                                                        </td>
                                                                       
                                                                    </tr>
                                                                    <?php 
                                                                        $totalOutstaing = $totalOutstaing+$outstanding;
                                                                        if($key->currency_id==2){
                                                                            
                                                                            if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01){
                                                                                $totalAmountDue =$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue + 100);
                                                                           
                                                                            }else{
                                                                                $totalAmountDue=$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue);
                                                                            }
                                                                        }else{

                                                                            $totalAmountDue=$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue);
                                                                        }
                            
                                                                    ?>
                                                                @endforeach
                                                        
                                                            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="5">សរុបទឹកប្រាក់</td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $totalOutstaing }}</td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $totalAmountDue }}</td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                            </tr>
                                                        
                                                    </table>
                                                    @endforeach
                                               
                                            @else
                                               
                                                    <?php $auto =1;?>                                                    
                                                    
                                                    <table style="width:100%" id="repayment-data">
                                                       
                                                            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                              
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>                           
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កូដអតិថិជន</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">យឺត</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃប្រមូលប្រាក់</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">រូបិយប័ណ្ណ</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                               
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ត្រូវបង់</th>
                                                                
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ជ្រើសរើសការបង់ប្រាក់</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ទឹកប្រាក់ជាក់ស្ដែង</th>
                                                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ពិន័យ</th>
                                                               
                                                            </tr>
                                                        

                                                            <?php 
                                                            if($frequency_types_id!='All'){
                                                                $datas = DB::select("
                                                                    SELECT
                                                                        CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                                        c.mobile AS phone_number,
                                                                        v.name_kh AS village_name,
                                                                        lr.installment,
                                                                        c.id AS acc,
                                                                        l.id as loan_id,
                                                                        l.account_number,
                                                                        l.repayment_frequency_type,
                                                                        lr.due_date,
                                                                        lr.paid_by_date,
                                                                        sum(lr.principal - lr.principal_repaid_derived) as principal,
                                                                        sum(lr.interest - lr.interest_repaid_derived) AS interest,
                                                                        sum(lr.penalties - lr.penalties_repaid_derived) AS penalties,
                                                                        sum(lr.fees - lr.fees_repaid_derived) as fees,
                                                                        l.currency_id,
                                                                        lr.total_due, 
                                                                        lr.total_due as due,   
                                                                        GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                        GetBalAmt(l.id) as ending_balance,                              
                                                                        (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                    FROM loans l 
                                                                    INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN branches b ON b.id = l.branch_id
                                                                    INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                    LEFT JOIN villages v ON v.village_id = c.village_id
                                                                    WHERE l.`status`='active' and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                                    and lr.total_due>0
                                                                    and l.repayment_frequency_type = '".$frequency_types_id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                    group by c.id,l.id                                           
                                                                    ORDER BY lr.due_date asc
                                                               
                                                                ");
                                                                
                                                            }else{
                                                                $datas = DB::select("
                                                                    SELECT
                                                                        CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                                        c.mobile AS phone_number,
                                                                        v.name_kh AS village_name,
                                                                        lr.installment,
                                                                        c.id AS acc,
                                                                        l.id as loan_id,
                                                                        l.account_number,
                                                                        l.repayment_frequency_type,
                                                                        lr.due_date,
                                                                        lr.paid_by_date,
                                                                        sum(lr.principal - lr.principal_repaid_derived) as principal,
                                                                        sum(lr.interest - lr.interest_repaid_derived) AS interest,
                                                                        sum(lr.penalties - lr.penalties_repaid_derived) AS penalties,
                                                                        sum(lr.fees - lr.fees_repaid_derived) as fees,
                                                                        l.currency_id,
                                                                        lr.total_due, 
                                                                        lr.total_due as due,   
                                                                        GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                        GetBalAmt(l.id) as ending_balance,                              
                                                                        (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                    FROM loans l 
                                                                    INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN branches b ON b.id = l.branch_id
                                                                    INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                    LEFT JOIN villages v ON v.village_id = c.village_id
                                                                    WHERE l.`status`='active'  and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                                    and lr.total_due>0
                                                                    
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                    group by c.id,l.id                                           
                                                                    ORDER BY lr.due_date asc
                                                               
                                                                ");
                                                            }
                                                            ?>
                                                            <?php
                                                                $total_due = 0;
                                                                $principal = 0;
                                                                $interest = 0;
                                                                $penalties = 0;
                                                                $fees = 0;
                                                                $total_expected_amount = 0;
                                                                $outstanding = 0;
                                                                $i = 1;
                                                                $ending_balance = 0;
                                                                ?>
                                                                    @foreach($datas as $key)
                                                                        <?php
                                                                    
                                                                            $total_due = $total_due + $key->total_due;
                                                                            $total_expected_amount = $total_expected_amount + $key->expected_amount;
                                                                            $principal = $principal + $key->principal;
                                                                            $interest = $interest + $key->interest;
                                                                            $penalties = $penalties + $key->penalties;
                                                                            $fees = $fees + $key->fees;
                                                                            $ending_balance = $ending_balance + $key->ending_balance;
                                                                            $outstanding =$key->outstaingAmt;
                                                                        ?>
                                                                        <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                                          
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                {{$key->client_name}}
                                                                            </td>                                                                    
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">0</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($key->currency_id==1) USD @else KHR @endif</td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($outstanding,0) }}</td>
                                                                        
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    @if($key->currency_id==2)
                                                                                        @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                            {{ round(($key->principal+$key->interest+$key->penalties+$key->fees),-2) }}
                                                                                        @else
                                                                                            {{ round(($key->principal+$key->interest+$key->penalties+$key->fees),-2) }}
                                                                                        @endif
                                                                                    @else
                                                                                        {{ $key->principal+$key->interest+$key->penalties+$key->fees }}
                                                                                    @endif
                                                                            
                                                                            </td>
                                                                            
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                No
                                                                            </td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                    @if($key->currency_id==2)
                                                                                        @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                        {{ round($key->principal+$key->interest+$key->penalties+$key->fees,-2)}}                                                                                        
                                                                                        @else                                                                                        
                                                                                        {{ round($key->principal+$key->interest+$key->penalties+$key->fees,-2)}}
                                                                                        @endif
                                                                                    @else
                                                                                        {{ $key->principal+$key->interest+$key->penalties+$key->fees}}
                                                                                    @endif
                                                                                    
                                                                            </td>
                                                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                               
                                                                            </td>
                                                                        </tr>

                                                                    @endforeach
                                                                    <?php
                                                                    $branch_id = $_GET['branch_id'];
                                                                    $end_date = $_GET['date'];
                                                            if($frequency_types_id!='All'){
                                                                $data = DB::select(
                                                                "SELECT 
                                                                    l.id,
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                    c.mobile,
                                                                    c.id AS client_id,
                                                                    v.name_kh AS villages_name,
                                                                    l.currency_id,
                                                                    l.repayment_frequency_type,
                                                                    c.id as acc,
                                                                    l.id as loan_id,
                                                                    l.account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) as ending_balance,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstandingAmt
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                                    WHERE 
                                                                     l.repayment_frequency_type = '".$frequency_types_id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1                                                                
                                                                ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                            );
                                                            }else{
                                                                $data = DB::select(
                                                                    "SELECT 
                                                                    l.id,
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                    c.mobile,
                                                                    c.id AS client_id,
                                                                    v.name_kh AS villages_name,
                                                                    l.currency_id,
                                                                    l.repayment_frequency_type,
                                                                    c.id as acc,
                                                                    l.id as loan_id,
                                                                    l.account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) as ending_balance,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstandingAmt
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                                    WHERE IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1                                                                
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                                                        <?php
                                                                
                                                                $total_principal_overdue = 0;
                                                                $total_interest_overdue = 0;
                                                                $total_fees_overdue = 0;
                                                                $total_penalties_overdue = 0;
                                                                $total_arrears_amount = 0;
                                                                $outstanding = 0;
                                                                $totalOutstaing = 0;
                                                                $totalAmountDue = 0;

                                                                $i=1;
                                                                $ending_balance = 0;
                                                                ?>
                                                                @foreach($data as $key)
                                                                <?php 
                                                                    $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                    $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                    $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                    $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                    $outstanding = $key->outstandingAmt;
                                                                    
                                                                ?>
                                                                    <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                       
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                            {{$key->client}}
                                                                          
                                                                        </td>
                                                                                                                                                        
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->ageofloan }}</td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($key->currency_id==1) USD @else KHR @endif</td> 
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format($outstanding,0) }}</td>

                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                        
                                                                                @if($key->currency_id==2)
                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                        {{number_format(round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue + 100,-2),0)}}
                                                                                    @else
                                                                                        {{number_format(round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2),0)}}

                                                                                    @endif
                                                                                @else
                                                                                    {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,2)}}

                                                                                @endif
                                                                                                                            
                                                                        </td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                            Yes
                                                                        </td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                                @if($key->currency_id==2)
                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)                                                           
                                                                                        {{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)}}
                                                                                    @else                                                                                        
                                                                                        {{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)}}
                                                                                    @endif
                                                                                @else
                                                                                    {{ $key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue}}
                                                                                   
                                                                                @endif
                                                                                
                                                                        </td>
                                                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                       
                                                                        </td>
                                                                    </tr>
                                                                    <?php 
                                                                        $totalOutstaing = $totalOutstaing+$outstanding;
                                                                        if($key->currency_id==2){
                                                                            
                                                                            if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01){
                                                                                $totalAmountDue =$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue + 100);
                                                                           
                                                                            }else{
                                                                                $totalAmountDue=$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue);
                                                                            }
                                                                        }else{

                                                                            $totalAmountDue=$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue);
                                                                        }
                            
                                                                    ?>
                                                                @endforeach
                                                       
                                                            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="5">សរុបទឹកប្រាក់</td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($totalOutstaing,2)}}</td>
                                                                <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="4">{{number_format($totalAmountDue,2)}}</td>
                                                                <td colspan="3"></td>
                                                            </tr>
                                                       
                                                    </table>
                                                    
                                                
                                            @endif
                                      
                               
                        @endif

            
