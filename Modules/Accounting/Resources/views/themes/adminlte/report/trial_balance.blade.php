@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.trial_balance',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
               
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/accounting')}}"><i class="fas fa-cash"></i> {{trans_choice('report::general.report',2)}} {{trans_choice('accounting::general.accounting',1)}}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i>របាយការណ៍តុល្យភាព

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
    <section class="content" id="app">
        <div class="card">
            <div class="card-header">
               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id" required>
                                    <!-- <option value="All"
                                            >All</option> -->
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
                                        <!-- <option value="All"
                                            >All</option> -->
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
                        <div class="col-md-3" style="display:none">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                               
                                <flat-pickr value="2000-01-01"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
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
                        <div class="col-md-2" style="margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="{{url('report/accounting/trial_balance_print?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>
                                        <a href="{{url('report/accounting/trial_balance_print?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Excel</a>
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
        @if(!empty($end_date))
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
                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:20px;float:left"/>
                            @endif    -->
                            <table style="width:100%;">
                                <tr>
                                    <td style="text-align:center;">                       
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;">
                                            {{$company_name}}
                                        </span>
                                    </td>                               
                                </tr>

                                <tr>              
                                    <td style="text-align:center;">
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                            {{$company_name_eng}}
                                        </span>
                                        <br/><span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                            របាយការណ៍តុល្យភាព              
                                        </spanp>   
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td>                                    
                                        <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span>                  
                                    </td>
                                </tr>                
                                <tr>
                                    <td>      
                                        <span  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                            សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name }}</span>                
                                        </span>                   
                                        
                                        <hr style="border: 1px solid #19191b;"/>                     
                                    </td>
                                </tr>          
                                <tr>
                                    
                                    <td>
                                        @if($_GET['start_date']!=$_GET['end_date'])
                                            <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                        @elseif($_GET['start_date']==$_GET['end_date'])
                                            <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                        @else
                                            <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                        @endif
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        
                                    </td>
                                </tr>            
                                <tr>
                                    <td>
                                        <table class="table table-bordered table-condensed table-hover">
                                            <thead>                                        
                                            <tr style="background-color: #D1F9FF;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                                <th>DESCRIPTION</th>
                                                <th style="text-align:center">CCY</th>
                                                <th style="text-align:center">DEBIT</th>
                                                <th style="text-align:center">CREDIT</th>
                                                <!-- <th>F_DEBIT</th>
                                                <th>F_CREDIT</th> -->
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $credit_total = 0;
                                            $debit_total = 0;

                                            ?>
                                            @foreach($data as $key)
                                                <?php
                                                $dr = 0;
                                                $cr = 0;
                                                if ($key->account_type == 'asset' || $key->account_type == 'expense') {
                                                    $dr = $key->debit - $key->credit;
                                                    
                                                } else {
                                                    $cr = $key->credit - $key->debit;
                                                }
                                                if($key->ccy_type==2){
                                                    $credit_total = $credit_total + $cr;
                                                    $debit_total = $debit_total + $dr;
                                                    
                                                    

                                                }else{

                                                    $cr_d = $cr;   
                                                    $dr_d = $dr;        
                                                    $credit_total = $credit_total + $cr_d;
                                                    $debit_total = $debit_total + $dr_d;               
                                                    
                                                   
                                                   
                                                    
                                                }
                                                // $credit_total = $credit_total + $cr;
                                                
                                                ?>
                                                @if($dr!=0 || $cr!=0)
                                                <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                                    <!-- <td><a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">{{ $key->gl_code }}</a></td> -->
                                                    <td>
                                                        <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">{{ $key->gl_code }}-{{$key->name}}</a>
                                                    </td>
                                                    <td style="margin:0;padding:5px;text-align:center;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($key->ccy_type==1) USD @else KHR @endif</td>
                                                    <td style="text-align:right">
                                                        <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                            @if(!empty($dr))
                                                                @if($dr<0)
                                                                    ({{ number_format(-$dr,2) }})
                                                                @else
                                                                {{ number_format($dr,2) }}
                                                                @endif
                                                            @endif
                                                           
                                                        </a>
                                                    </td>
                                                    <td style="text-align:right">
                                                        <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                            @if(!empty($cr))
                                                                @if($cr<0)
                                                                ({{ number_format(-$cr,2) }})
                                                                @else
                                                                {{ number_format($cr,2) }}  
                                                                @endif                                                          
                                                            @endif
                                                           
                                                        </a>
                                                    </td>
                                                    <!-- <td>
                                                        <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                            @if(!empty($dr))
                                                                {{ number_format($dr,2) }}
                                                            @endif
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="{{url('report/accounting/account_statement?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$key->id.'')}}">
                                                            @if(!empty($cr))
                                                                {{ number_format($cr,2) }}
                                                            @endif
                                                        </a>
                                                    </td> -->
                                                </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                            <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                                <td colspan="2" style="text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                <!-- <td style="text-align:right">{{number_format(round($debit_total,-2),2)}}</td>
                                                <td style="text-align:right">{{number_format(round($credit_total,-2),2)}}</td> -->
                                                <td style="text-align:right">{{number_format($debit_total,2)}}</td>
                                                <td style="text-align:right">{{number_format($credit_total,2)}}</td>
                                                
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
                                                            <h6 style="font-weight:600;font-size:12px;">បានឃើញ និងឯកភាព</h6>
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
                                                        <div class="text-center" style="margin-top:-10px;">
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
                <!-- Full screen modal -->
                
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
