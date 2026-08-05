@extends('core::layouts.master')
@section('title')
   Cashier Transaction
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>បញ្ជីចំណូល-ចំណាយ បេឡាសាច់ប្រាក់
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}">{{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/accounting')}}">{{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}}</a>
                        </li>
                        <li class="breadcrumb-item active">បញ្ជីចំណូល-ចំណាយ បេឡាសាច់ប្រាក់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <!-- <h3 class="card-title">
                    បញ្ជីចំណូល-ចំណាយ បេឡាសាច់ប្រាក់
                    @if(!empty($start_date))
                        as on: {{$end_date}}</b>
                    @endif
                </h3> -->

               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control" name="branch_id" id="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                    <!-- <option value="0"
                                            selected>All</option> -->
                                    @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if($currency_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទ</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                    </button>
                            </span>
                        </div>
                        @if(!empty($end_date))
                        <div class="col-md-2" style="margin-left:-25px;margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="{{url('report/accounting/cash_flow_print?end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>
                                        <a href="{{url('report/accounting/cash_flow_print?download=1&type=excel&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Excel</a>
                                    </div>
                                </div>
                            </span>
                        </div>
                        @endif
                    </div>
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <?php 
            use KhmerDateTime\KhmerDateTime;
            if(!empty(@$_GET['end_date'])){
                $dateTime = KhmerDateTime::parse($_GET['end_date']);
            }else{
                $dateTime = KhmerDateTime::parse(now());
            }
        ?>
        <!-- /.box -->
        @if(!empty($end_date))
            <div class="card" style="
                width: 100%;          
                page-break-after: avoid;
                page-break-before: avoid;
                margin: auto;            
                font-size:18px !important;
            ">
                <div class="card-body table-responsive p-0">
                <div size="A4" style="padding:10px;" id="page expanse-details">                  
                       
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">      
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                    <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:14px;">
                                    របាយការណ៍ បញ្ជីចំណូល-ចំណាយ (បេឡាសាច់ប្រាក់)                   
                                    </p>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>
                                
                                    <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                        
                                </td>
                            </tr>                
                            <tr>
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:80px;border-radius: 10px;margin-top:-180px;"/>                                        
                                    @endif 
                                    <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-56px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:14px;">
                                        សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name_kh }}</span>                
                                    </p>                                                        
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:14px;">
                                        រូបិយប័ណ្ណ៖  <span>{{ get_currency($_GET['currency_id'])->name}}</span>       
                                    </p> 
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>         
                                     
                            <tr>
                                <td>
                                <table style="width:100%">
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" rowspan="2">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" colspan="2">លេខប័ណ្ណ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" rowspan="2">ថ្ងៃ ខែ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;vertical-align: middle;" rowspan="2">បរិយាយ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;" rowspan="2">រូបិយប័ណ្ណ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;" colspan="6">ចំណូល</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;" colspan="3">ចំណាយ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;" rowspan="2">សមតុល្យក្នុងដៃបេឡា</td>                                           
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">In</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">Out</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">ផ្សេងៗ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-bottom:1px solid;">សេវា</td>                            
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-bottom:1px solid;">ពិន័យ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-bottom:1px solid;">ការប្រាក់</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">បង់ដើម</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-bottom:1px solid;">សរុប</td>    
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">កម្ចី</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">ផ្សេងៗ</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;border-bottom:1px solid;">សរុប</td>      
                                        
                                    </td>
                                    <tbody>
                                        <?php 
                                            $usd = DB::table('exchange_rate_history')->orderBy('rate_date', 'desc')->first();
                                            $data = DB::select(
                                                "
                                            SELECT * FROM(SELECT 
                                                j.id,
                                                0 AS cash_in,
                                                0 AS cash_out,
                                                DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,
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
                                                and j.reversed=0 
                                                and j.chart_of_account_id  in(SELECT DISTINCT(loan_portfolio_chart_of_account_id) FROM `loan_products` WHERE branch_id='".@$_GET['branch_id']."')
                                                AND j.currency_id = '".@$_GET['currency_id']."' AND j.reversed=0
                                                and l.currency_id = '".@$_GET['currency_id']."'
                                                and l.branch_id='".$_GET['branch_id']."'
                                                GROUP BY c.id

                                                union all

                                                SELECT 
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
                                                    j.id,
                                                    0 AS cash_in,
                                                    0 AS cash_out,
                                                    DATE_FORMAT(j.date,'%Y-%m-%d') AS transaction_date,                                        
                                                    c.id AS customer_code,
                                                    j.reference AS AccountNumber,
                                                    'ចំណាយទិញ Asset ' AS Descs,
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
                                                    j.transaction_type='fixed_manual_entry'
                                                    AND j.credit!=0 AND DATE_FORMAT(j.date,'%Y-%m-%d')='".$_GET['end_date']."' 
                                                    AND j.chart_of_account_id in(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=2 AND branch_id='".$_GET['branch_id']."')
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    GROUP BY j.Transaction_number

                                                    union all
                                                    SELECT 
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
                                                    AND c.id=(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=2 AND branch_id='".$_GET['branch_id']."')
                                                    AND j.reversed=0
                                                    and j.currency_id = '".@$_GET['currency_id']."'
                                                    and j.branch_id='".$_GET['branch_id']."'
                                                    GROUP BY j.Transaction_number

                                                    union all
                                                    
                                                    SELECT 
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
                                                    AND c.id=(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=2 AND branch_id='".$_GET['branch_id']."') 
                                                  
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
                                                        WHERE c.account_type='asset' AND c.id=(SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=2 AND branch_id='".$_GET['branch_id']."') AND j.reversed=0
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
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">@if(($row->total_income+$row->FeeTran+$row->PrincipalTran+$row->PenaltyTran+$row->IntTran)>0)
                                                    {{ $k++ }}
                                                    @endif
                                                </td>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                    @if(($row->total_disbursement+$row->total_expense)>0)
                                                    {{ $j++ }}
                                                    @endif
                                                </td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{ date('d-m-Y', strtotime($row->transaction_date)) }}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{ $row->Descs }} {{ $row->client_name }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">@if($row->currency_id==1) USD @else KHR @endif</td>                      
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->total_income,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->FeeTran,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->PenaltyTran,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->IntTran,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->PrincipalTran,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->total_income+$row->FeeTran+$row->PrincipalTran+$row->PenaltyTran+$row->IntTran,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->total_disbursement,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->total_expense,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{ number_format($row->total_disbursement+$row->total_expense,0) }}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;"><?php 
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
                                    <tfooter>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="6">សរុប</td>                            
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($other_income,2) }}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($fee,2) }}</td>
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($penalty,2) }}</td>                                                     
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($int,2) }}</td> 
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($pri,2) }}</td> 
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($other_income+$fee+$penalty+$int+$pri,2)}}</td> 
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($total_disbursement,2) }}</td> 
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($other_expense,2) }}</td> 
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($total_disbursement+$other_expense,2) }}</td> 
                                        <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right">{{ number_format($total_cash_forward,2) }}</td> 
                                    </tr>
                                    </tfooter>      

                                </table>
                                </td>
                            </tr>               
                            <tr>
                                <td>
                                    <table style="text-align:center;" class="table table-borderless">
                                        <tr>
                                            <td style="width:25%" align="center">
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:14px;">បានឃើញនឹងឯកភាព</h6>
                                                        <div style="padding-top: 60px;font-size:14px;">..................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:14px;">ត្រួតពិនិត្យដោយ</h6>
                                                        <div style="padding-top: 60px;font-size:14px;">...................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                            
                                                <div class="text-right" style="font-size:14px;">
                                                    ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                                </div>
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:14px;">គណនេយ្យករ</h6>
                                                        
                                                        <div style="padding-top: 60px;;font-size:14px;">......................</div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>           
                    </div>
                    
                </div>
            </div>
        @endif
    </section>
@endsection
@section('scripts')

    <script>       
        var app = new Vue({
            el: "#app",
            data: {},
            methods: {},
        })
    </script>
@endsection
