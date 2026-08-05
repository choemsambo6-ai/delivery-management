@extends('core::layouts.master')
@section('title') ប្រតិបត្ដិការសង់ត្រឡប់
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-10">
                    <h6>ប្រតិបត្ដិការបិទបញ្ជីរសាច់ប្រាក់
                        
                    </h6>
                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> ប្រតិបត្ដិការសង់ត្រឡប់
                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    @if($end_off_days>0)
        <div class="card">
            <div class="card-header" style="text-align:center;color:red;font-size:22px;">    
                លោកអ្នកបានធ្វើការបិទបញ្ជីររួចរាល់ហើយ អ្នកមិនអាចធ្វើការបិទម្ដង់ទៀតបានទេ។​ សូមអរគុណ!  
                <p><a href="{{url('accounting/end_off_days')}}" type="button" class="btn btn-primary">ត្រឡប់ក្រោយ</button></a>          
            </div>
        </div>
    @else
    <?php 
        $date = @$_GET['date'];
        if(empty($date)){
            $date = Date("Y-m-d");
        }else{
            $date = $_GET['date'];
        }
    ?>
    <section class="content">
        <div class="card">
            <div class="card-header">                
            </div>
            <div class="card-body p-0">
            <form method="get" class="form-inline">     
                <div class="col-sm-12">
                    <br/>
                    <div class="form-group">
                        <label for="date">កាលបរិច្ឆេទបិទបញ្ជីរ</label>
                        <flat-pickr
                                v-model="date"
                                class="form-control  @error('date') is-invalid @enderror"
                                name="date" v-model="date" required style="margin-left:10px;">
                        </flat-pickr>
                        @error('date')
                        <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <button type="submit" class="btn btn-primary" style="margin-left:10px;">ជ្រើសរើសថ្ងៃ</button>
                    </div>
                    <br/>
                </div>
            </form>
            <form method="post" action="{{url('accounting/end_off_days/store')}}" class="form-inline">                
              
                {{csrf_field()}}
                <br/>
                <br/>
                <br/>
                <table id="data-table" class="table table-bordered">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                ល.រ
                            </a>
                        </th>
                        <th>
                            ប្រភេទប្រតិបត្ដិការ
                        </th>
                        <th colspan="2" style="text-align:center">
                            លុយចូល (Debit)
                        </th>
                        <th colspan="2" style="text-align:center">
                            លុយចេញ (Credit)
                        </th>
                        <th>
                            មើលព័ត៌មានលំអិត
                        </th>
                                             
                    </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $debit_disburment = 0;
                            $debit_disburment_usd = 0;
                            $credit_disburment = 0;
                            $credit_disburment_usd = 0;
                        ?>
                        <tr>
                            <td rowspan="5" style="vertical-align: middle;">1</td>
                            <td style="font-weight:bold;background-color: #dee2e6;"><span>ប្រតិបត្ដិការបញ្ចេញឥណទាន</span></td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center"></td>
                        </tr>
                        <?php 
                            $disburment = DB::select("
                            SELECT 
                                DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,                                
                                SUM(j.debit) AS total_disbursement                                    
                                FROM `journal_entries` j
                                INNER JOIN clients c ON c.id = j.client_id
                                INNER JOIN loans l ON l.id = j.reference
                            WHERE 
                            j.transaction_type='loan_disbursement' and j.reversed=0
                            and j.reversed=0 AND l.restructure_status IS NULL
                            and j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                            AND DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$_GET['date']."' 
                            and j.branch_id='".Auth::user()->branch_id."'                           
                            ");
                            $disburment_usd = DB::select("
                            SELECT 
                                DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,                                
                                SUM(j.debit) AS total_disbursement                                    
                                FROM `journal_entries` j
                                INNER JOIN clients c ON c.id = j.client_id
                                INNER JOIN loans l ON l.id = j.reference
                            WHERE 
                            j.transaction_type='loan_disbursement' and j.reversed=0
                            and j.reversed=0 AND l.restructure_status IS NULL
                            and j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                            AND DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$_GET['date']."' 
                            and j.branch_id='".Auth::user()->branch_id."'
                            ");
                            $credit_disburment = $credit_disburment+@$disburment[0]->total_disbursement;
                            $credit_disburment_usd = $credit_disburment_usd+@$disburment_usd[0]->total_disbursement;
                        ?>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">1- ទឹកប្រាក់ផ្ដល់អោយទៅអតិថិជន</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</span></td>
                            <td style="margin:0;padding:0;text-align:center">0</td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format(@$disburment[0]->total_disbursement,0) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format(@$disburment_usd[0]->total_disbursement,0) }}</span></td>
                            <td></td>
                        </tr>
                        <?php 
                            $disburment_RE = DB::select("
                            SELECT 
                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                
                                SUM(j.debit) AS total_disbursement                                    
                                FROM `journal_entries` j
                                INNER JOIN clients c ON c.id = j.client_id
                            WHERE 
                            j.transaction_type='loan_disbursement' and j.reversed=0
                            AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."' AND j.reference IN(SELECT id FROM loans WHERE restructure_status='active')
                            AND j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                            and j.branch_id='".Auth::user()->branch_id."'
                            ");

                            $disburment_RE_USD = DB::select("
                            SELECT 
                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                
                                SUM(j.debit) AS total_disbursement                                    
                                FROM `journal_entries` j
                                INNER JOIN clients c ON c.id = j.client_id
                                
                            WHERE 
                            j.transaction_type='loan_disbursement' and j.reversed=0
                            AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."' AND j.reference IN(SELECT id FROM loans WHERE restructure_status='active')
                            AND j.chart_of_account_id in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                            and j.branch_id='".Auth::user()->branch_id."'
                            ");
                            $credit_disburment = $credit_disburment+@$disburment_RE[0]->total_disbursement;
                            $credit_disburment_usd = $credit_disburment_usd+@$disburment_RE_USD[0]->total_disbursement;
                        ?>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">2- អតិថិជន Restructure </span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td style="margin:0;padding:0;text-align:center">0</td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format(@$disburment_RE[0]->total_disbursement,0)}}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format(@$disburment_RE_USD[0]->total_disbursement,0)}}</span></td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                        </tr>
                        <?php 
                            $FeeTran = DB::select("
                            
                            SELECT         
                                SUM(IFNULL(GetDisburmentFeeCollection(l.client_id,'".@$_GET['date']."'),0)) AS FeeTran                                   
                                FROM `journal_entries` j
                                INNER JOIN loans l ON l.id = j.reference
                                WHERE 
                                j.transaction_type='repayment_at_disbursement' 
                                        and j.reversed=0 and j.chart_of_account_id in(SELECT DISTINCT(income_from_fees_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=2)
                                        
                                        and DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$_GET['date']."'              
                                        and j.branch_id='".Auth::user()->branch_id."'
                                        and l.branch_id='".Auth::user()->branch_id."'
                                        ");
                            
                            $A=count($FeeTran);
                            if($A>0){
                                $debit_disburment = $debit_disburment+@$FeeTran[0]->FeeTran;
                            }

                            $FeeTran_USD = DB::select("
                            
                            SELECT         
                                SUM(IFNULL(GetDisburmentFeeCollection(l.client_id,'".@$_GET['date']."'),0)) AS FeeTran                                   
                                FROM `journal_entries` j
                                INNER JOIN loans l ON l.id = j.reference
                                WHERE 
                                j.transaction_type='repayment_at_disbursement' 
                                        and j.reversed=0 and j.chart_of_account_id in(SELECT DISTINCT(income_from_fees_chart_of_account_id) FROM `loan_products` WHERE branch_id='".Auth::user()->branch_id."' and currency_id=1)
                                        AND l.`status`='active' 
                                        and DATE_FORMAT(l.disbursed_on_date,'%Y-%m-%d')='".@$_GET['date']."'        
                                        and j.branch_id='".Auth::user()->branch_id."'
                                        and l.branch_id='".Auth::user()->branch_id."'
                                        ");
                            $B=count($FeeTran_USD);
                            if($A>0){
                                $debit_disburment_usd = $debit_disburment_usd+@$FeeTran_USD[0]->FeeTran;
                            }
                        ?>

                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">3- សេវារដ្ឋបាលពេលបញ្ចេញឥណទាន</span></td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span>{{ number_format(@$FeeTran[0]->FeeTran,0)}}</span></td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span>{{ number_format(@$FeeTran_USD[0]->FeeTran,0)}}</span></td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span>0</td>
                            <td style="margin:0;padding:0;text-align:center">0</td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                        </tr>
                        <tr>
                            <td style="margin:0;padding:0;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span style="font-weight:bold;">{{ number_format(@$debit_disburment,0)}}</span></td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span style="font-weight:bold;">{{ number_format(@$debit_disburment_usd,0)}}</span></td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span style="font-weight:bold;">{{ number_format(@$credit_disburment,0)}}</td>
                            <td style="margin:0;padding:0;margin:0;padding:0;text-align:center"><span style="font-weight:bold;">{{ number_format(@$credit_disburment_usd,0)}}</td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                        </tr>

                        <?php 
                            $collection_sheeting = DB::select("
                                SELECT
                                    SUM(IntTran) AS IntTran,
                                    SUM(FeeTran) AS FeeTran,
                                    SUM(PrincipalTran) AS PrincipalTran,
                                    SUM(PenaltyTran) AS PenaltyTran
                                FROM(
                                SELECT 
                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                    IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                    IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                    IFNULL(GetRepaymentPrincipal(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                    IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                    INNER JOIN loans l on l.id = j.reference
                                    WHERE 
                                    j.transaction_type='Repayment' and j.reversed=0
                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                    and j.currency_id=2
                                    and j.branch_id='".Auth::user()->branch_id."'
                                    and l.branch_id='".Auth::user()->branch_id."'
                                    GROUP BY c.id
                                )X
                            ");
                            $collection_sheeting_usd = DB::select("
                                SELECT
                                    SUM(IntTran) AS IntTran,
                                    SUM(FeeTran) AS FeeTran,
                                    SUM(PrincipalTran) AS PrincipalTran,
                                    SUM(PenaltyTran) AS PenaltyTran
                                FROM(
                                SELECT 
                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                    IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                    IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                    IFNULL(GetRepaymentPrincipal_usd(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                    IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                    INNER JOIN loans l on l.id = j.reference
                                    WHERE 
                                    j.transaction_type='Repayment' and j.reversed=0
                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                    and j.currency_id=1
                                    and j.branch_id='".Auth::user()->branch_id."'
                                    and l.branch_id='".Auth::user()->branch_id."'
                                    GROUP BY c.id
                                )X
                            ");
                        ?>
                         <?php 
                            $other_income = DB::select("
                                SELECT 
                                    c.name_khr AS client_name,                                   
                                    SUM(j.credit) AS total_income
                                FROM `journal_entries` j
                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                WHERE 
                                j.transaction_type='income' and j.reversed=0
                                AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                and j.currency_id=2
                                and j.branch_id='".Auth::user()->branch_id."'
                                GROUP BY c.id
                            ");
                            $other_income_usd = DB::select("
                                SELECT 
                                    c.name_khr AS client_name,                                   
                                    SUM(j.credit) AS total_income
                                FROM `journal_entries` j
                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                WHERE 
                                j.transaction_type='income' and j.reversed=0
                                AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                and j.currency_id=1
                                and j.branch_id='".Auth::user()->branch_id."'
                                GROUP BY c.id
                            ");
                            $i=5;
                           
                            $other_incomes = COUNT($other_income)+$i;
                        ?>
                        <tr>
                            <td rowspan="{{ $other_incomes+1 }}" style="vertical-align: middle;">2</td>
                            <td style="font-weight:bold;background-color: #dee2e6;">ប្រតិបត្ដិការប្រមូលប្រាក់បានពីអតិថិជន</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center"></td>
                        </tr>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">1- ប្រាក់ដើមដែលប្រមូលបាន</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting[0]->PrincipalTran,0) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting_usd[0]->PrincipalTran,2) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">2- ការប្រាក់ដែលប្រមូលបាន</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting[0]->IntTran,0) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting_usd[0]->IntTran,2) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">3- សេវារដ្ឋបាលដែលប្រមូលបាន</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting[0]->FeeTran,0) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting_usd[0]->FeeTran,2) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">4- ប្រាក់ពិន័យដែលប្រមូលបាន</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($collection_sheeting[0]->PenaltyTran,0) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center">{{ number_format($collection_sheeting_usd[0]->PenaltyTran,2) }}</td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                        </tr>
                       
                        @foreach($other_income as $row)
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">{{$i++}}- {{ $row->client_name }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span>{{ number_format($row->total_income,2) }}</span></td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                            <td style="margin:0;padding:0;text-align:center"><span>0</td>
                            <td></td>
                            <td></td>
                        </tr>   
                        @endforeach
                        <?php 
                            $total_collection = DB::select("
                            SELECT
                            (SUM(IntTran)+
                                    SUM(FeeTran)+
                                    SUM(PrincipalTran)+
                                    SUM(PenaltyTran)+
                                    IFNULL((SELECT 
                                    SUM(j.credit) AS total_income
                                    FROM `journal_entries` j
                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                    WHERE 
                                    j.transaction_type='income' and j.reversed=0
                                    AND j.credit!=0
                                    and j.branch_id='".Auth::user()->branch_id."'
                                    and l.branch_id='".Auth::user()->branch_id."'
                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                ),0)
                            ) AS TOTAL
                                    FROM(
                                    SELECT 
                                        DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,
                                        IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                        IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                        IFNULL(GetRepaymentPrincipal(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                        IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                        FROM `journal_entries` j
                                        INNER JOIN clients c ON c.id = j.client_id
                                        INNER JOIN loans l on l.id = j.reference
                                        WHERE 
                                        j.transaction_type='Repayment' and j.reversed=0
                                        and j.currency_id=2
                                        and l.branch_id='".Auth::user()->branch_id."'
                                        and j.branch_id='".Auth::user()->branch_id."'
                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                GROUP BY c.id
                            )X");

                            $total_collection_usd = DB::select("
                            SELECT
                            (SUM(IntTran)+
                                    SUM(FeeTran)+
                                    SUM(PrincipalTran)+
                                    SUM(PenaltyTran)+
                                    IFNULL((SELECT 
                                    SUM(j.credit) AS total_income
                                    FROM `journal_entries` j
                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                    WHERE 
                                    j.transaction_type='income' and j.reversed=0
                                    AND j.credit!=0
                                    and j.branch_id='".Auth::user()->branch_id."'
                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                ),0)
                            ) AS TOTAL
                                    FROM(
                                    SELECT 
                                        DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
                                        IFNULL(GetRepaymentIntBalance(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                        IFNULL(GetRepaymentFeeCollection(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                        IFNULL(GetRepaymentPrincipal_usd(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran,
                                        IFNULL(GetRepaymentPenalty(l.id,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PenaltyTran
                                        FROM `journal_entries` j
                                        INNER JOIN clients c ON c.id = j.client_id 
                                        INNER JOIN loans l on l.id = j.reference
                                        WHERE 
                                        j.transaction_type='Repayment' and j.reversed=0
                                        and j.currency_id=1
                                        and j.branch_id='".Auth::user()->branch_id."'
                                        AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                                        
                                GROUP BY c.id
                            )X");
                        ?>
                        <tr>
                            <td style="margin:0;padding:0;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span style="font-weight:bold;">{{ number_format(@$total_collection[0]->TOTAL,0)}}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span style="font-weight:bold;">{{ number_format(@$total_collection_usd[0]->TOTAL,2)}}</span></td>
                            <td style="margin:0;padding:0;text-align:center"><span style="font-weight:bold;">0</td>
                            <td style="margin:0;padding:0;text-align:center">0</td>
                            <td style="margin:0;padding:0;text-align:center"></td>
                        </tr>
                        <?php
                            $exspance = DB::select("
                                    SELECT 
                                    0 AS cash_in,
                                    0 AS cash_out,
                                    DATE_FORMAT(j.created_at,'%Y-%m-%d') AS transaction_date,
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
                                    0 AS total_cashin
                                    FROM `journal_entries` j
                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                    WHERE 
                                    j.transaction_type='expense' and j.reversed=0
                                    AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."' AND j.debit!=0
                                    and c.branch_id = '".Auth::user()->branch_id."'
                                    GROUP BY c.id
                                ");
                            $e = 1;
                            $exspances = COUNT($exspance)+2;   
                            $total_exspance = 0; 
                        ?>
                        <tr>
                            <td rowspan="{{ $exspances }}" style="vertical-align: middle;">3</td>
                            <td style="font-weight:bold;background-color: #dee2e6;">ប្រតិបត្ដិការចំណាយ</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center"></td>
                        </tr>
                        
                        @foreach($exspance as $row)
                        <?php
                            $total_exspance = $total_exspance+@$row->total_expense;
                        ?>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">{{ $e++ }}- {{ $row->client_name }}</span></td>
                            <td style="margin:0;padding:0;"><span style="margin-left:10px;">0</td>
                            <td style="margin:0;padding:0;"><span style="margin-left:10px;">0</td>
                            <td style="margin:0;padding:0;"><span style="margin-left:10px;">{{ number_format(@$row->total_expense,0) }}</td>
                            <td style="margin:0;padding:0;"><span style="margin-left:10px;">0</td>
                            <td></td>
                        </tr>
                        @endforeach
                        <tr>
                            <td style="margin:0;padding:0;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold"><span>0</span></td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">0</td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">{{ number_format(@$total_exspance,0)}}</td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">0</td>
                            <td></td>
                        </tr>
                        <?php
                            $widthdrawal = DB::select("
                                SELECT                                        
                                    'ដក់ប្រាក់ចេញពី ' AS Descs,
                                    c.name_khr AS client_name,
                                    SUM(j.credit) AS total_cashout                                       
                                    FROM `journal_entries` j
                                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                                WHERE 
                                j.transaction_type='manual_entry' and j.reversed=0
                                AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."' AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".@$_GET['branch_id']."' and currency_id=2)
                                and c.branch_id = '".Auth::user()->branch_id."'
                                GROUP BY j.Transaction_number
                            "); 
                            $widthdrawal_USD = DB::select("
                            SELECT                                        
                                'ដក់ប្រាក់ចេញពី ' AS Descs,
                                c.name_khr AS client_name,
                                SUM(j.credit) AS total_cashout                                       
                                FROM `journal_entries` j
                                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                            WHERE 
                            j.transaction_type='manual_entry' and j.reversed=0
                            AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."' AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".@$_GET['branch_id']."' and currency_id=1)
                            and c.branch_id = '".Auth::user()->branch_id."'
                            GROUP BY j.Transaction_number
                        "); 
                        ?>

                        <tr style="margin:0;padding:0;">
                            <td style="margin:0;padding:0;vertical-align: middle;" rowspan="3"><span style="margin-left:25px;">4</span></td>
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">1- ប្រតិបត្ដិការដក់ប្រាក់ពីគណនី Cash on Head</span></td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">0</td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">0</td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">{{ number_format(@$widthdrawal[0]->total_cashout,0) }}</td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold">{{ number_format(@$$widthdrawal_USD[0]->total_cashout,0) }}</td>
                            <td style="margin:0;padding:0;text-align:center;font-weight:bold"></td>
                        </tr>
                       
                        <?php
                            $diposit = DB::select("
                            SELECT                            
                            SUM(j.debit) AS total_cashin
                            FROM `journal_entries` j
                            INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                            WHERE 
                            j.transaction_type='manual_entry' and j.reversed=0
                            AND j.debit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                            AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".@$_GET['branch_id']."' and currency_id=2)
                            and c.branch_id = '".Auth::user()->branch_id."'
                            GROUP BY j.Transaction_number
                            ");
                            $diposit_USD = DB::select("
                            SELECT                            
                            SUM(j.debit) AS total_cashin
                            FROM `journal_entries` j
                            INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                            WHERE 
                            j.transaction_type='manual_entry' and j.reversed=0
                            AND j.debit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".@$_GET['date']."'
                            AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` WHERE branch_id='".@$_GET['branch_id']."' and currency_id=1)
                            and c.branch_id = '".Auth::user()->branch_id."'
                            GROUP BY j.Transaction_number
                            ");
                        ?>
                        <tr style="margin:0;padding:0;">                           
                            <td style="margin:0;padding:0;font-style: italic;"><span style="margin-left:10px;">2- ប្រតិបត្ដិការដាក់ប្រាក់ចូលគណនី Cash on Head</span></td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">{{ number_format(@$diposit[0]->total_cashin,0) }}</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">{{ number_format(@$diposit_USD[0]->total_cashin,0) }}</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">0</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">0</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold"></td>
                        </tr>
                        <tr>
                            <td style="margin:0;padding:0;font-weight:bold;font-style: italic;text-align:right;"><span style="margin-right:10px;">សរុប</span></td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">{{ number_format(@$diposit[0]->total_cashin,0) }}</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">{{ number_format(@$diposit_USD[0]->total_cashin,0) }}</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">{{ number_format(@$widthdrawal[0]->total_cashout,0) }}</td>
                            <td style="margin:0;padding:0;text-align:right;font-weight:bold">{{ number_format(@$$widthdrawal_USD[0]->total_cashout,0) }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                 
                    <footer>
                    <?php
                            $asset_and_bank = DB::select("
                                    SELECT 
                                    a.name as gl_name,
                                    (IFNULL(SUM(j.debit),0) - IFNULL(SUM(j.credit),0)) AS asset_amount
                                    FROM journal_entries j 
                                    INNER JOIN chart_of_accounts a ON a.id = j.chart_of_account_id
                                    WHERE reversed=0 AND a.account_type='asset' AND a.bank_and_cash_fitter=1
                                    and j.branch_id='".Auth::user()->branch_id."' and a.branch_id = '".Auth::user()->branch_id."'
                                    and a.ccy_type =2
                                    GROUP BY a.gl_code
                                    UNION ALL
                                    SELECT 
                                    a.name as gl_name,
                                    (IFNULL(SUM(j.debit),0) - IFNULL(SUM(j.credit),0)) AS asset_amount                                    
                                    FROM journal_entries j 
                                    INNER JOIN chart_of_accounts a ON a.id = j.chart_of_account_id
                                    WHERE reversed=0 AND a.account_type='asset' AND a.bank_and_cash_fitter=1
                                    and a.ccy_type=1
                                    and j.branch_id='".Auth::user()->branch_id."' and a.branch_id = '".Auth::user()->branch_id."'
                                    GROUP BY a.gl_code
                                ");
                            $e = 1;
                            $asset_and_banks = count($asset_and_bank)+1;
                            $total_asset_and_bank = 0; 
                        ?>
                        
                        <tr>
                            <td rowspan="{{ $asset_and_banks }}" style="margin:0;padding:0;vertical-align: middle;"><span style="margin-left:25px;">5</span></td>
                            <td style="font-weight:bold;background-color: #dee2e6;margin:0;padding:0;">ប្រតិបត្ដិការសាច់ប្រាក់ក្នុងដៃ និងធនាគារ</td>
                            <td style="background-color: #dee2e6;margin:0;padding:0;text-align:right"></td>
                            <td style="background-color: #dee2e6;margin:0;padding:0;text-align:right"></td>
                            <td style="background-color: #dee2e6;margin:0;padding:0;text-align:right"></td>
                            <td style="background-color: #dee2e6;margin:0;padding:0;text-align:right"></td>
                            <td style="background-color: #dee2e6;margin:0;padding:0;text-align:right"></td>
                        </tr>

                        @foreach($asset_and_bank as $row)
                        <?php
                            $total_asset_and_bank = $total_asset_and_bank+@$row->asset_amount;
                        ?>
                        <tr>
                            <td style="margin:0;padding:0;font-style: italic;" colspan="1"><span style="margin-left:10px;">{{ $e++ }}- {{ $row->gl_name }}</span></td>
                            <td style="margin:0;padding:0;text-align:right" colspan="4"><span style="margin-left:10px;">{{ number_format(@$row->asset_amount,2) }}</td>                            
                            <td></td>
                        </tr>
                        @endforeach  
                        
                        <tr>
                            <td rowspan="{{ $exspances }}" style="vertical-align: middle;">7</td>
                            <td style="font-weight:bold;background-color: #dee2e6;">សមតុល្យទឹកប្រាក់ក្នុងដៃជាក់ស្ដែង (Balance Cash on Head)</td>
                            <td colspan="2" style="background-color: #dee2e6;text-align:center">ប្រាក់រៀល</td>
                            <td colspan="2" style="background-color: #dee2e6;text-align:center">ប្រាក់ដុល្លារ</td>
                            <td style="background-color: #dee2e6;text-align:center"></td>
                        </tr>
                        <tr>   
                                                 
                            <td style="text-align:right;font-weight:bold;font-style: italic;"></td>                            
                            <td colspan="2">
                                <input type="number" name="balance_cash_on_head"
                                    id="balance_cash_on_head"
                                    placeholder="បញ្ចលទឹកប្រាក់ក្នុងដៃជាក់ស្ដែង"
                                    class="form-control numeric @error('balance_cash_on_head') is-invalid @enderror" step='any'>
                            </td>
                            <td colspan="2">
                                <input type="number" name="balance_cash_on_head_usd"
                                    id="balance_cash_on_head_usd"
                                    placeholder="បញ្ចលទឹកប្រាក់ក្នុងដៃជាក់ស្ដែង"
                                    class="form-control numeric @error('balance_cash_on_head_usd') is-invalid @enderror" step='any'>
                            </td>
                            <td colspan="2">
                                <button type="submit" class="btn btn-success">Confirm Balance</button>
                            </td>
            
                        </tr>        
                    </footer>
                </table>
            </form>
            </div>
            
        </div>
    </section>
    @endif

@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                records:'',
                selectAll: false,
                date: "{{old('date',@$date)}}",
                selectedRecords: []
            },
            methods: {
                selectAllRecords() {
                    this.selectedRecords = [];
                    if (this.selectAll) {
                        this.records.data.forEach(item => {
                            this.selectedRecords.push(item.id);
                        });
                    }
                },
                confirm_balance() {
                    alert("test");
                },
            },
        })
    </script>
@endsection
