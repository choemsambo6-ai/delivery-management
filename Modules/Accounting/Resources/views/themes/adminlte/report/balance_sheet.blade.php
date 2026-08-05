@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.balance_sheet',1)}}
@endsection
<style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            background: rgb(204,204,204); 
            font-size:14px !important;
        }
</style>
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
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/accounting')}}"><i class="fas fa-cash"></i> {{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}} </a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍តុល្យការ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <!-- <h3 class="card-title">
                    {{trans_choice('accounting::general.balance_sheet',1)}}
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
                                            >{{trans_choice('core::general.select',1)}}</option>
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
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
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
                        </div> -->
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
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($end_date))
                        <div class="col-md-2" style="margin-left:-25px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="{{url('report/accounting/balance_sheet_print?download=1&type=pdf&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>
                                        <a href="{{url('report/accounting/balance_sheet_print?download=1&type=excel&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Excel</a>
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
            <center>
                <div class="card" style="padding:10px;width: 29.7cm;">                
                        <div class="card-body table-responsive p-0" style="width: 29.7cm;">
                            <div size="A4" style="padding:10px;" id="page expanse-details">                  
                                <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" style="width:10%;margin-top:20px;margin-left:-65px"/>
                                @endif    -->
                                <table style="width:100%;">
                                    <tr style="margin-top:-10px;">
                                        <td style="text-align:left;">                       
                                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px !important;">
                                                Balance Sheet
                                            </span>
                                        </td>                               
                                    </tr>
                                    <tr>                    
                                        <td style="text-align:left;">
                                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                                @if($_GET['branch_id']!="All") Branch {{ get_branchName($_GET['branch_id'])->name }} @else All Branch @endif                                                
                                            </span>
                                        </td>                    
                                    </tr>  
                                    <tr>
                                        <td>      
                                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                                Currency All Currencies                
                                            </p> 
                                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                        </td>
                                    </tr>          
                                    <tr>
                                        <td>
                                            <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">AS OF៖</span> {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            
                                        </td>
                                    </tr>            
                                    <tr>
                                        <td>
                                            <table class="table table-bordered table-condensed table-hover table-striped body">
                                                <thead>
                                                    <tr style="background-color: #eef0f2;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;margin:0;padding:5px;">
                                                        <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">DESCRIPTION</span></th>
                                                        <!-- <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">CCY</span></th> -->
                                                        <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">USD BALANCE</span></th>
                                                        <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">KHR BALANCE</span></th>
                                                        <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">BASED BALANCE</span></th>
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
                                                <!-- <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;margin:0;padding:5px;">
                                                    <td colspan="4" class="text-left" style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:20px;">ASSETS</span>
                                                    </td>
                                                </tr> -->

                                                @foreach($report_captions as $row)
                                                    @if($row->PrintLevel==1)
                                                        @if($row->totaltf=="T")
                                                            <?php 
                                                                $assets = [];
                                                                $liabilities = [];
                                                                $equities = [];
                                                                $total_assets = 0;
                                                                $total_liabilities = 0;
                                                                $total_equities = 0;
                                                                $total_income = 0;
                                                                $re_usd=DB::select("select fn_return_earning('".$branch_id."',1,'".$end_date."') as RetainedEarnings");
                                                                $re_khr=DB::select("select fn_return_earning('".$branch_id."',2,'".$end_date."') as RetainedEarnings");
                                                                
                                                                $netIncome_usd=DB::select("select fn_netIncome('".$branch_id."',1,'".$end_date."') as netIncome");
                                                                $netIncome_khr=DB::select("select fn_netIncome('".$branch_id."',2,'".$end_date."') as netIncome");
                                                                $total_netIncome = $netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate;
                                                               
                                                                foreach (get_TotalGroupByAccountNumber($row->reptype,$end_date,$branch_id,$currency_id) as $key) {
                                                                    
                                                                    if ($key->account_type == 'asset') {
                                                                        array_push($assets, $key);
                                                                        $total_assets = $total_assets + ($key->debit_USD - $key->credit_USD)+($key->debit_KHR - $key->credit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'equity') {                                                                       
                                                                        array_push($equities, $key);
                                                                        $total_equities = $total_equities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                       
                                                                    }
                                                                    if ($key->account_type == 'liability') {                                                                      
                                                                        $total_liabilities = $total_liabilities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                       
                                                                        
                                                                    }
                                                                   
                                                                   // dd($total_equities);
                                                                    
                                                                }
                                                             
                                                               
                                                            ?>
                                                            @if($row->reptype==3 && $row->repkey=="0007")
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:10px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">@if(($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate)<0) ({{ number_format(-($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate),0) }}) @else {{ number_format(($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate),0) }} @endif</td>
                                                                
                                                            </tr>
                                                            @elseif($row->reptype==5 && $row->repkey=="0005")
                                                            <?php 
                                                                $LIABILITIESEQUITY=get_TOTALLIABILITIESEQUITY($row->reptype,$end_date,$branch_id,$currency_id);
                                                                
                                                            ?>
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:10px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3"> {{ number_format($LIABILITIESEQUITY[0]->credit_USD - $LIABILITIESEQUITY[0]->debit_USD + (($LIABILITIESEQUITY[0]->credit_KHR - $LIABILITIESEQUITY[0]->debit_KHR)/$nbc_rate) + $total_netIncome,0) }}</td>
                                                            </tr>
                                                            @else
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:10px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">
                                                                    @if($total_assets<0) 
                                                                        ({{ number_format(-$total_assets,0) }}) 
                                                                    @else 
                                                                        @if($total_assets!=0)
                                                                            {{ number_format($total_assets,0) }} 
                                                                        @endif 
                                                                    @endif
                                                                </td>
                                                               
                                                            </tr>
                                                            @endif
                                                        @else
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:10px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <!-- <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                                <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            </tr>
                                                       

                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                        
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_USD - $val->debit_USD )<0) ({{ number_format(-($val->credit_USD - $val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD - $val->debit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR - $val->debit_KHR )<0) ({{ number_format(-($val->credit_KHR - $val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR - $val->debit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"> </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        @endif

                                                    @elseif($row->PrintLevel==2) 
                                                        <tr>                                                            
                                                            <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:15px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                            <!-- <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                            <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                        </tr>
                                                        @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                            @if($val->account_type=="asset")
                                                                <tr>
                                                                    <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} ) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                </tr>
                                                            @else                                                                       
                                                                <tr>
                                                                    <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_USD-$val->debit_USD<0))  ({{ number_format(-($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD-$val->debit_USD),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR-$val->debit_KHR<0))  ({{ number_format(-($val->credit_KHR-$val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD)<0) ( {{ number_format(-($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }} @endif</td>
                                                                </tr>
                                                            @endif

                                                        @endforeach
                                                    
                                                              
                                                    @elseif($row->PrintLevel==3)

                                                        @if($row->totaltf=="T")
                                                            <?php 
                                                                $assets = [];
                                                                $liabilities = [];
                                                                $equities = [];
                                                                $total_assets = 0;
                                                                $total_liabilities = 0;
                                                                $total_equities = 0;
                                                                
                                                                $re_usd=DB::select("select fn_return_earning('".$branch_id."',1,'".$end_date."') as RetainedEarnings");
                                                                $re_khr=DB::select("select fn_return_earning('".$branch_id."',2,'".$end_date."') as RetainedEarnings");
                                                               
                                                               
                                                                foreach (get_accountNumber_group($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key) {
                                                                    if ($key->account_type == 'asset') {
                                                                        array_push($assets, $key);
                                                                        $total_assets = $total_assets + ($key->debit_USD - $key->credit_USD)+($key->debit_KHR - $key->credit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'equity') {                                                                       
                                                                        array_push($equities, $key);
                                                                        $total_equities = $total_equities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'liability') {
                                                                        array_push($liabilities, $key);
                                                                        $total_liabilities = $total_liabilities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'income') {
                                                                        array_push($liabilities, $key);
                                                                        $total_liabilities = $total_liabilities +  ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                }
                
                                                            ?>

                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:25px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>                                                              
                                                                <td style="margin:0;padding:5px;text-align:right;font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">
                                                              
                                                                @if($total_assets<0) ({{ number_format(-$total_assets,0) }}) @else @if($total_assets!=0){{ number_format($total_assets,0) }} @endif @endif 
                                                                @if($total_liabilities<0) ({{ -$total_liabilities }}) @else  @if($total_liabilities!=0){{ number_format($total_liabilities,0)  }} @endif @endif
                                                                @if($total_equities <0) ({{ -($total_equities+$re_usd[0]->RetainedEarnings+$re_khr[0]->RetainedEarnings/$nbc_rate) }}) @else  @if($total_equities!=0){{ number_format($total_equities+$re_usd[0]->RetainedEarnings+$re_khr[0]->RetainedEarnings/$nbc_rate,0) }} @endif @endif
                                                                </td>
                                                            </tr>       

                                                        @else

                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:25px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                                <!-- <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                                <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            </tr>
                                                           
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                    </tr>

                                                                @else
                                                                        
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_USD - $val->debit_USD)<0) ({{ number_format(-($val->credit_USD - $val->debit_USD ),0) }}) @else {{ number_format(( $val->credit_USD - $val->debit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR - $val->debit_KHR)<0) ({{ number_format(-($val->credit_KHR - $val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR - $val->debit_KHR ),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD - $val->debit_USD)<0)  ({{ number_format(-($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD -$val->debit_USD),0) }}) @else {{ number_format(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD - $val->debit_USD),0) }} @endif</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif

                                                    @elseif($row->PrintLevel==4)
                                                        <tr>                                                            
                                                            <td style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:35px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                            <!-- <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                            <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                        </tr>

                                                        @if($row->totaltf!="T")
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                    </tr>
                                                                @else                                                                  
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_USD-$val->debit_USD)<0) ({{ number_format(-($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD-$val->debit_USD),0) }}  @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR-$val->debit_KHR)<0) ({{ number_format(-($val->credit_KHR-$val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR),0) }}  @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD)<0) ({{ number_format(-($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }} @endif</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif


                                                    @else

                                                        @if($row->totaltf!="T")
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td style="margin:0;padding:5px;text-align:center;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1) USD @else KHR @endif</td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit) / $nbc_rate)) }}  @else {{ number_format(($val->credit - $val->debit))}} @endif </td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;"><span style="margin-left:45px;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td style="margin:0;padding:5px;text-align:center;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1) USD @else KHR @endif</td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit) / $nbc_rate)) }}  @else {{ number_format(($val->credit - $val->debit))}} @endif </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif


                                                    @endif

                                                @endforeach
                                                
                                                </tbody>

                                            </table>
                                        </td>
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
            </center>
        @endif
        <div class="modal fade" id="confrim_approve_loan_modal">            
            <div class="modal-dialog">
                <div>                   
                    <div  style="text-align:center">  
                        
                        <div class="preload">
                            <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')

    <script>       
        var app = new Vue({
            el: "#app",
            data: {},
            methods: {},
        });
        window.addEventListener( "pageshow", function ( event ) {
            var historyTraversal = event.persisted || 
                    ( typeof window.performance != "undefined" && 
                        window.performance.navigation.type === 2 );
            if ( historyTraversal ) {
                // Handle page restore.
                window.location.reload();
            }
        });
    </script>
@endsection
