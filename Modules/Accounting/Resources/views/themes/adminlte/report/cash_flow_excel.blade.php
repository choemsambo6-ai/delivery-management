
    <?php 
        use KhmerDateTime\KhmerDateTime;
            if(!empty($_GET['end_date'])){
                $dateTime = KhmerDateTime::parse($_GET['end_date']);
            }else{
                $dateTime = KhmerDateTime::parse(NOW());
            }
        use Modules\Loan\Entities\Loan;
            $i=1;
    ?>
        
            <table style="width:100%;">                                              
                <tr>
                    <td>
              
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:left;" colspan="4">                       
                                    <span style="font-family: 'Khmer OS Content';font-size:18px !important;">
                                        របាយការណ៍ បញ្ជីចំណូល-ចំណាយ (បេឡាសាច់ប្រាក់)
                                    </span>
                                </td>                               
                            </tr>
                            <tr>                    
                                <td style="text-align:left;" colspan="4">
                                    <span style="font-family: 'Khmer OS Content';font-size:16px !important;margin-top:-15px;">
                                        Branch {{ get_branchName($_GET['branch_id'])->name }}
                                    </span>
                                </td>                    
                            </tr>  
                            <tr>
                                <td colspan="4">
                                    <span style="text-align:left;font-size:10px;font-family: 'Khmer OS Content';margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</span>
                                </td>
                            </tr>
                        </table>
                        <table style="width:100%;">
                            <thead>
                               
                                <tr style="border:1px solid;background-color: #eef0f2;font-family: 'Khmer OS Content';font-size:10px;margin:0;padding:5px;">
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" rowspan="2">លេខកូដអតិថិជន</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" rowspan="2">ល.រ</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" colspan="2">លេខប័ណ្ណ</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" rowspan="2">ថ្ងៃ ខែ</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" rowspan="2">បរិយាយ</td> 
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" rowspan="2">រូបិយប័ណ្ណ</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-center:1px solid;width:300px;">ចំណូល</td>  
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-center:1px solid;width:300px;">ចំណាយ</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;" rowspan="2">សមតុល្យក្នុងដៃបេឡា</td>                                           
                                    </tr>
                                    <tr style="border:1px solid;background-color: #eef0f2;font-family: 'Khmer OS Content';font-size:10px;margin:0;padding:5px;">
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;">In</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;">Out</td>
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;">ទឹកប្រាក់</td>    
                                        <td style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;">ទឹកប្រាក់</td>      
                                        
                                    </tr>
                            </thead>
                            <tbody>
                            <?php 
                                            $usd = DB::table('exchange_rate_history')->orderBy('rate_date', 'desc')->first();
                                            $data = DB::select(
                                                "
                                            SELECT * FROM(SELECT 
                                                j.client_id,
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                'ទទួលប្រាក់ពី ' as Descs,
                                                CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                SUM(j.credit) AS total,
                                                IFNULL(GetRepaymentIntBalance(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                                IFNULL(GetRepaymentFeeCollection(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                                IFNULL(GetRepaymentPrincipal(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                                IFNULL(GetRepaymentPenalty(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran,
                                                0 as total_disbursement,
                                                0 AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN clients c ON c.id = j.client_id
                                               
                                                WHERE 
                                                j.transaction_type='Repayment' 
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."'
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                              
                                                and j.branch_id='".$_GET['branch_id']."'
                                                AND j.reversed=0
                                                GROUP BY j.reference

                                                union all

                                                SELECT 
                                                j.client_id,
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                'បើកប្រាក់ជូន ' as Descs,
                                                CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                0 AS total,
                                                0 AS IntTran,
                                                0 AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                SUM(j.debit) AS total_disbursement,
                                                0 AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN clients c ON c.id = j.client_id
                                                INNER JOIN loans l ON l.id = j.reference
                                                WHERE 
                                                j.transaction_type='loan_disbursement'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."'
                                                and j.reversed=0 AND l.restructure_status IS NULL
                                                and j.chart_of_account_id  in(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."')
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                                and l.currency_id = '".@$_GET['currency_id']."'
                                                and l.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.client_id,
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                'សេវារដ្ឋបាលពេលបើកប្រាក់ពី ' as Descs,
                                                CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                0 AS total,
                                                0 AS IntTran,
                                                IFNULL(GetDisburmentFeeCollection(c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                0 AS total_disbursement,
                                                0 AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN clients c ON c.id = j.client_id
                                                WHERE 
                                                j.transaction_type='repayment_at_disbursement'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."'
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                                and j.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.client_id,
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                '' AS Descs,
                                                c.name_khr AS client_name,
                                                0 AS total,
                                                0 AS IntTran,
                                                0 AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                0 AS total_disbursement,
                                                SUM(j.debit) AS total_expense,
                                                0 AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                WHERE 
                                                j.transaction_type='expense'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."' AND j.debit!=0
                                                AND j.reversed=0
                                                and j.currency_id = '".@$_GET['currency_id']."'
                                                and j.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.client_id,
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                                c.id AS customer_code,
                                                j.reference AS AccountNumber,
                                                '' AS Descs,
                                                c.name_khr AS client_name,
                                                0 AS total,
                                                0 AS IntTran,
                                                0 AS FeeTran,
                                                0 AS PrincipalTran,
                                                0 AS PenaltyTran,
                                                0 AS total_disbursement,
                                                0 AS total_expense,
                                                SUM(j.credit) AS total_income,
                                                0 AS total_cashout,
                                                0 AS total_cashin,
                                                j.currency_id
                                                FROM `journal_entries` j
                                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                WHERE 
                                                j.transaction_type='income'
                                                AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."' AND j.credit!=0
                                                AND j.reversed=0
                                                and j.currency_id = '".@$_GET['currency_id']."'
                                                and j.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
                                                j.client_id,
                                                    j.id,
                                                    0 AS cash_in,
                                                    0 AS cash_out,
                                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                        
                                                    c.id AS customer_code,
                                                    j.reference AS AccountNumber,
                                                    'ដក់ប្រាក់ចេញពី ' AS Descs,
                                                    c.name_khr AS client_name,
                                                    0 AS total,
                                                    0 AS IntTran,
                                                    0 AS FeeTran,
                                                    0 AS PrincipalTran,
                                                    0 AS PenaltyTran,
                                                    0 AS total_disbursement,
                                                    SUM(j.credit) AS total_expense,
                                                    0 AS total_income,
                                                    SUM(j.credit) AS total_cashout,
                                                    0 AS total_cashin,
                                                    j.currency_id
                                                    FROM `journal_entries` j
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE 
                                                    j.transaction_type='manual_entry'
                                                    AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."' 
                                                    AND j.chart_of_account_id in(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."')
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    GROUP BY j.Transaction_number

                                                    union all

                                                    SELECT 
                                                    j.client_id,
                                                    j.id,
                                                    0 AS cash_in,
                                                    0 AS cash_out,
                                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                       
                                                    c.id AS customer_code,
                                                    j.reference AS AccountNumber,
                                                    'ដាក់ប្រាក់ចូល ' AS Descs,
                                                    c.name_khr AS client_name,
                                                    0 AS total,
                                                    0 AS IntTran,
                                                    0 AS FeeTran,
                                                    0 AS PrincipalTran,
                                                    0 AS PenaltyTran,
                                                    0 AS total_disbursement,
                                                    0 AS total_expense,
                                                    SUM(j.debit) AS total_income,
                                                    0 AS total_cashout,
                                                    SUM(j.debit) AS total_cashin,
                                                    j.currency_id
                                                    FROM `journal_entries` j
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE 
                                                    j.transaction_type='manual_entry'
                                                    AND j.debit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."'                                                    
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    AND c.id=(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."') 
                                                  
                                                    GROUP BY j.Transaction_number
                                                )x 
                                                order by x.id asc
                                                "
                                            );
                                            $i=1;
                                            if(@$_GET['currency_id']==1){
                                                $cash_forward = DB::select("
                                                SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) as total_cash FROM journal_entries j 
                                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                    WHERE c.account_type='asset' AND c.id=(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=1 AND branch_id='".$_GET['branch_id']."') AND j.reversed=0
                                                    AND j.currency_id = 1
                                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')<'".$_GET['end_date']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                ");

                                            }else{
                                                $cash_forward = DB::select("
                                                    SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) as total_cash FROM journal_entries j 
                                                        INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                                        WHERE c.account_type='asset' AND c.id=(SELECT home_ccy_chart_account_id FROM `currencies` WHERE id='".@$_GET['currency_id']."') AND j.reversed=0
                                                        AND j.currency_id = 2
                                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')<'".$_GET['end_date']."'
                                                        and j.branch_id='".$_GET['branch_id']."'
                                                    ");
                                            }
                                            $total_cash_forward = $cash_forward[0]->total_cash;
                                            $other_income = 0;
                                            $fee = 0;
                                            $penalty = 0;
                                            $int = 0;
                                            $pri = 0;
                                            $total_disbursement = 0;
                                            $other_expense =0;
                                            $j =1;
                                            $k =1;
                                        ?>
                                         @foreach($data as $row)
                                            <tr >
                                                <td>{{ $row->client_id }} </td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{$i++}}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">@if(($row->total_income+$row->FeeTran+$row->PrincipalTran+$row->PenaltyTran+$row->IntTran)>0)
                                                    {{ $k++ }}
                                                    @endif
                                                </td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">
                                                    @if(($row->total_disbursement+$row->total_expense)>0)
                                                    {{ $j++ }}
                                                    @endif
                                                </td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ date('d-m-Y', strtotime($row->transaction_date)) }}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ $row->Descs }} {{ $row->client_name }}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">@if($row->currency_id==1) USD @else KHR @endif</td>                      
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($row->total_income,0) }}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($row->total_income,0) }}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($row->total_expense,0) }}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($row->total_disbursement+$row->total_expense,0) }}</td>
                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;"><?php 
                                                    if($row->currency_id==2){                                                    
                                                        $total_cash_forward=$total_cash_forward+($row->total_income+$row->FeeTran+$row->PrincipalTran+$row->PenaltyTran+$row->IntTran)-($row->total_disbursement+$row->total_expense);
                                                        $total_cash_forward=$total_cash_forward;
                                                        echo number_format($total_cash_forward,2);
                                                    }else{
                                                        //$total_cash_forward=$total_cash_forward+($row->total_income+$row->FeeTran+$row->PrincipalTran+$row->PenaltyTran+$row->IntTran)-($row->total_disbursement+$row->total_expense);
                                                        $total_cash_forward=$total_cash_forward;
                                                        echo number_format($total_cash_forward,2);
                                                    }
                                                    
                                                    

                                                    $other_income =$other_income + $row->total_income;
                                                    $fee = $fee + $row->FeeTran;
                                                    $penalty =$penalty+$row->PenaltyTran;
                                                    $int = $int + $row->IntTran;
                                                    $pri = $pri + $row->PrincipalTran;
                                                    $total_disbursement =$total_disbursement+ $row->total_disbursement;
                                                    $other_expense = $other_expense +$row->total_expense;
                                                ?></td>
                                            </tr>
                                            @endforeach
                            </tbody>
                            <tfoot>
                                <tr >
                                    <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;" colspan="7">សរុប</td>                            
                                    <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($other_income,2) }}</td>
                                    <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($other_expense,2) }}</td> 
                                    <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:200px !important;">{{ number_format($total_disbursement+$other_expense,2) }}</td> 
                                </tr>
                            </tfoot>
                        </table>
                    
                    </td>
                </tr>               
            </table>           