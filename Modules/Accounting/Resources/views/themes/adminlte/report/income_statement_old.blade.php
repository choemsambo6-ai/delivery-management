@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.income_statement',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>របាយការណ៍លទ្ធផល ({{trans_choice('accounting::general.income_statement',1)}})
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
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
                        <li class="breadcrumb-item active">របាយការណ៍លទ្ធផល</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header">
                <!-- <h3 class="card-title">
                    {{trans_choice('accounting::general.income_statement',1)}}
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3> -->

               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control" name="branch_id" id="branch_id" required>
                                    <option value="" disabled>
                                            {{trans_choice('core::general.select',1)}}
                                    </option>
                                    @if(Auth::user()->is_allow_full==1)
                                        <option value="All" selected>All</option>
                                    @endif
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                        
                                    @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if(2==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr v-model="start_date"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទបញ្ចប់</label>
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
                                    <a href="{{url('report/accounting/income_statement_print?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>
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
        <!-- /.box -->
        @if(!empty($start_date))
            <div class="card" style="            
            width: 29.7cm;          
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;            
            font-size:12px !important;
            ">
                <div class="card-body table-responsive p-0">
                <div size="A4" style="padding:10px;" id="page expanse-details">                  
                        <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:20px;margin-left:65px;"/>
                        @endif    -->
                        <table style="width:100%;">
                                <td>
                                    <tr style="margin-top:-10px;">
                                        <td style="text-align:left;">                       
                                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;">
                                                Profit && Loss
                                            </span>
                                        </td>                               
                                    </tr>
                                    <tr>                    
                                        <td style="text-align:left;">
                                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                                @if($_GET['branch_id']!="All") សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name }}</span>  @else All Branch @endif                
                                            </span>
                                        </td>                    
                                    </tr>  
                                    <tr>
                                        <td>      
                                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                                Currency Riel                
                                            </p> 
                                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                        </td>
                                    </tr>          
                                    <tr>
                                        <td>
                                            <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">Period៖</span> {{ date("d-M-Y",strtotime($_GET['start_date'])) }} To {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            
                                        </td>
                                    </tr>   
                                </table>
                                    <table class="table table-bordered table-condensed table-hover">
                                        <thead>                                           
                                            <tr style="background-color: #D1F9FF">
                                                <th>{{trans_choice('accounting::general.gl_code',1)}}</th>
                                                <th>Description</th>
                                                <th>Current Month</th>
                                                <th>YTD</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                //group the results
                                                $rate = DB::table("exchange_rate_history")->latest('id')->first();
                                                
                                                $buys_rate = $rate->rate_buy;
                                                $sale_rate = $rate->rate_sale;
                                                $nbc_rate = $rate->nbc_rate;
                                                ?>
                                            <?php
                                        
                                            $debit_total_ex = 0;
                                            $debit_total_YTDex = 0;

                                            $credit_total_in = 0;
                                            $credit_total_YTDin = 0;
                                            ?>
                                            @foreach($income as $key)
                                                <?php
                                                $dr = 0;
                                                $cr = get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->credit;
                                                $credit_total_in = $credit_total_in + get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->credit;
                                                $class = 'text-success';
                                                $credit_total_YTDin = $credit_total_YTDin + get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->credit;

                                                ?>
                                                @if(!empty($cr))
                                                    <tr>
                                                        <td><a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">{{ $key->gl_code }}</a></td>
                                                        <td class="{{$class}}">
                                                            <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">{{$key->name}}</a>
                                                        </td>
                                                        <td style="text-align:right">
                                                            <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                                @if(!empty($dr))
                                                                    {{ number_format($dr,0) }}
                                                                @else
                                                                    {{ number_format($cr,0) }}
                                                                @endif
                                                            </a>
                                                        </td>
                                                        <td style="text-align:right">
                                                            <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                                {{ number_format(get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->credit,0) }}
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            @if($credit_total_in>0)
                                                <tr>
                                                    <td colspan="2" style="text-align:right"><b>Total Income</b></td>
                                                    <td style="text-align:right">{{number_format($credit_total_in,0)}}</td>
                                                    <td style="text-align:right">{{number_format($credit_total_YTDin,0)}}</td>
                                                </tr>
                                            @endif

                                            @foreach($expense as $key)
                                                <?php
                                            
                                                $cr = 0;
                                                $dr = get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->debit;                                         
                                                $class = 'text-danger';
                                                $debit_total_ex = $debit_total_ex+get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->debit;                                         
                                                $debit_total_YTDex  = $debit_total_YTDex + get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->debit;
                                                ?>
                                                @if(!empty($dr))
                                                    <tr>
                                                        <td><a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">{{ $key->gl_code }}</a></td>
                                                        <td class="{{$class}}">
                                                            <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">{{$key->name}}</a>
                                                        </td>
                                                        <td style="text-align:right">
                                                            <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                                @if(!empty($dr))
                                                                    {{ number_format($dr,0) }}
                                                                @else
                                                                    {{ number_format($cr,0) }}
                                                                @endif
                                                            </a>
                                                        </td>
                                                        <td style="text-align:right">
                                                            <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                            {{ number_format(get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->debit,0) }}
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            @if($debit_total_ex>0)
                                            <tr>
                                                <td colspan="2" style="text-align:right"><b>Total Expense</b></td>
                                                <td style="text-align:right">{{number_format($debit_total_ex,0)}}</td>
                                                <td style="text-align:right">{{number_format($debit_total_YTDex,0)}}</td>
                                            </tr>
                                            @endif
                                            <?php 
                                                $netIncome_usd=DB::select("select fn_netIncome('".$branch_id."',1,'".$end_date."') as netIncome");
                                                $netIncome_khr=DB::select("select fn_netIncome('".$branch_id."',2,'".$end_date."') as netIncome");
                                            ?>
                                            <tr>
                                                <td colspan="2"><b>{{trans_choice('accounting::general.net_income',1)}}</b></td>
                                                <td style="text-align:right">@if(($credit_total_in-$debit_total_ex)<0) ({{ number_format(-($credit_total_in-$debit_total_ex),0)}}) @else {{ number_format($credit_total_in-$debit_total_ex,0) }} @endif</td>
                                                <td style="text-align:right">@if(($credit_total_YTDin-$debit_total_YTDex)<0) ({{ number_format(-($credit_total_YTDin-$debit_total_YTDex),0) }}) @else {{ number_format($credit_total_YTDin-$debit_total_YTDex,0) }} @endif</td>
                                                
                                            </tr>
                                        </tfoot>
                                    </table>
                                </td>
                            </tr>               
                            <tr>
                                <td>
                                    <table style="text-align:center;" class="table table-borderless">
                                        <tr>
                                            <td style="width:25%" align="center">
                                                <div>
                                                    <br/>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">បានឃើញ នឹងឯកភាព</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">..................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div>
                                                    <br/>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">ត្រួតពិនិត្យដោយ</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">...................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div class="text-right" style="font-size:12px;margin-top:-15px;">
                                                    ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                                </div>
                                                <div>
                                                    <br/>
                                                    <div class="text-center" style="margin-top:-15px">
                                                        <h6 style="font-weight:600;font-size:12px;">គណនេយ្យករ</h6>
                                                        
                                                        <div style="padding-top: 60px;;font-size:12px;">......................</div>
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
            data: {
                start_date: "{{old('start_date',@$_GET['start_date'])}}",
            },
            methods: {},
        })
    </script>
@endsection
