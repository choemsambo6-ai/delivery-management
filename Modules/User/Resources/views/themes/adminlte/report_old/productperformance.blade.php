@extends('core::layouts.master')
@section('title')
ផលិតភាពការងារតាមផលិតផល
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>ផលិតភាពការងារតាមផលិតផល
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
                                    href="{{url('report/user')}}">របាយការណ៍ផលិតភាពការងារ</a>
                        </li>
                        <li class="breadcrumb-item active">ផលិតភាពការងារតាមផលិតផល</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <!-- <h6 class="card-title">
                    {{trans_choice('loan::general.expected',1)}} {{trans_choice('loan::general.repayment',2)}}
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h6> -->
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                       <v-select label="name" :options="branches"
                                          :reduce="brnach => brnach.id"
                                          v-on:input="getLoanofficer"
                                          name="branch_id"
                                          v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                ref="refbranch_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id"
                                    v-model="branch_id">
                                    @error('branch_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2" style="display:none">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        v-model="currency_id"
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
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="loan_product_id">{{trans_choice('loan::general.product',1)}}</label>
                                <select class="form-control select2" name="loan_product_id" id="loan_product_id">
                                    <option value=""
                                            selected>All</option>
                                    @foreach($loan_products as $key)
                                        <option value="{{$key->id}}"
                                                @if($loan_product_id==$key->id) selected @endif>{{$key->name}} </option>
                                    @endforeach
                                </select>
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

                        <div class="col-md-2" style="margin-left:-25px;margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                                        data-toggle="dropdown">
                                            <i class="fa fa-download"></i> Download
                                        </a>
                                    
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <!-- <a href="{{url('report/loan/expected_repayment?download=1&type=csv&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.csv_format',1)}}</a> -->
                                            <a href="{{url('report/user/productperformance?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item" target="_blank"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                            <!-- <a href="{{url('report/loan/expected_repayment?download=1&type=excel_2007&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                            <a href="{{url('report/user/productperformance?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item" target="_blank"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                        </div>
                                    </div>
                                </div>
                            </span>
                        </div>

                    </div>

                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        <?php
              use KhmerDateTime\KhmerDateTime;
              $dateTime = KhmerDateTime::parse(Now());
        ?>
        @if(!empty($start_date))
            <div class="card" style="padding:10px;">
            <?php
            if(@$_GET['loan_product_id']!=''){

                $officer_list =  DB::table('loan_products')
                ->join("loans", "loans.loan_product_id", "loan_products.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->where('loans.branch_id', @$branch_id)   
                ->where('loans.loan_product_id',$_GET['loan_product_id'])            
                ->selectRaw("distinct(concat(loan_products.name)) product_name,
                loans.loan_product_id as loan_product_id,loans.branch_id
                ")
            ->get();
            }else{
                if($branch_id!=0){
                    $officer_list = DB::table('loan_products')
                    ->join("loans", "loans.loan_product_id", "loan_products.id")
                    ->join("branches", "loans.branch_id", "branches.id")
                    ->where('loans.branch_id', @$branch_id)               
                    ->selectRaw("distinct(concat(loan_products.name)) product_name,
                    loans.loan_product_id as loan_product_id,loans.branch_id
                    ")->get();
                }else{
                    $officer_list = DB::table('loan_products')
                    ->join("loans", "loans.loan_product_id", "loan_products.id")
                    ->join("branches", "loans.branch_id", "branches.id")
                    ->selectRaw("distinct(concat(loan_products.name)) product_name,
                    loans.loan_product_id as loan_product_id,loans.branch_id
                    ")->get();
                }
          
            
               
            }
        ?>
                <div class="card-body table-responsive p-0">

                        <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;margin-top:20px;margin-left:65px;"/>
                            
                        @endif -->
                    <table style="width:100%;margin-top:20px;">                    
                        <tr style="margin-top:-10px;">
                            <td style="text-align:center;">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name}}
                                </span>
                            </td>                               
                        </tr>
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                    {{$company_name_eng}}
                                </span>
                                <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍ផលិតភាពការងារតាមផលិតផល           
                                </p> 
                            </td>                    
                        </tr>  
                        <tr>
                            <td>
                            
                                <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:10px;"></span> 
                                                    
                            </td>
                        </tr>                
                        <tr>
                            <td>      
                                <p  style="margin-top:-20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">{{get_branchName(@$branch_id)->name_kh}}</span>                
                                </p> 
                                            
                                 
                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                            </td>
                        </tr>          
                        <tr>
                            <td>
                             <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃ {{ @$_GET['start_date']}} ដល់ថ្ងៃទី {{ @$_GET['end_date']}}</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                
                            </td>
                        </tr>            
                        <tr>
                            <td>                            
                            <table class="table table-bordered table-condensed table-striped table-hover">
                                <thead>                                                     
                                <tr style="background-color: #D1F9FF">                                  
                                <th style="white-space: nowrap;">លរ</th>
                                    <th style="white-space: nowrap;">ផលិតផល</th>                                   
                                    <th style="white-space: nowrap;">អតិ.សកម្ម</th>
                                    <th style="text-align:center">ប្រាក់ដើមជំពាក់</th>
                                    <th style="text-align:center">ការប្រាក់ជំពាក់</th>
                                    <th style="text-align:center">សេវាប្រតិបត្តិការជំពាក់</th>
                                    <th style="text-align:center">សរុបប្រាក់ជំពាក់</th>      
                                    <th style="text-align:center">អតិថិជនយឺត</th>
                                    <th style="text-align:center">ទឹកប្រាក់យឺត</th>  
                                    <th style="text-align:center">ប្រាក់សកម្មយឺត</th>  
                                    <th style="text-align:center">អតិថិជនបញ្ចេញថ្មី</th>  
                                    <th style="text-align:center">អតិថិជនបញ្ចេញចាស់</th>                    
                                    <th style="text-align:center">អតិថិជនបញ្ចេញសរុប</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញថ្មី</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញចាស់</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញសរុប</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                         $client_disburment = 0;
                                         $new_client_disburment = 0;
                                         $disburment_amount= 0;
                                         $new_client_disburment_amount = 0;
                                         $client_active = 0;
                                         $client_inactive = 0;
                                         $Outstanding = 0;
                                         $interestAmt = 0;
                                         $client_arrea = 0;
                                         $amount_clientarrea = 0;
                                         $client_arrea = 0;
                                         $percentage_clientarrea = 0;
                                         $principalPaided = 0;
                                         $FeePaid = 0;
                                         $InteratPaid = 0;
                                         $PenaltyPaid = 0;
                                         $client_notrenew = 0;
                                         $FeeAmt = 0;
                                         $ending_balance = 0;
                                         $i=1;
                                    ?>
                                    @foreach($officer_list as $offi)
                                    
                                    <?php 
                                       
                                        $start_date = $_GET["start_date"];
                                        $end_date = $_GET["end_date"];
                                        $currency_id = $_GET["currency_id"];
                                        $loan = DB::select("SELECT
                                        concat(loan_products.name) product_name,
                                      
                                        IFNULL(GetClientDisburmentByProduct('".$offi->loan_product_id."','$start_date','$end_date'),0) AS client_disburment,
                                        IFNULL(GetNewClientDisburmentByProduct('".$offi->loan_product_id."','$start_date','$end_date','$currency_id'),0) AS new_client_disburment,
                                        IFNULL(GetDisburmentAmountByProduct('".$offi->loan_product_id."','$start_date','$end_date','$currency_id'),0) AS disburment_amount,
                                        IFNULL(GetNewClientDisburmentAmountByProduct('".$offi->loan_product_id."','$start_date','$end_date','$currency_id'),0) AS new_client_disburment_amount,
                                        IFNULL(GetClientActiveByProduct('".$offi->loan_product_id."'),0) AS client_active,
                                        IFNULL(GetClientInActiveByLoanOfficer(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS client_inactive,
                                        IFNULL(GetClientNotRenew(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS client_notrenew,
                                        IFNULL(GetOutstandingbyProduct('".$offi->loan_product_id."','$currency_id'),0) AS Outstanding,
                                        IFNULL(GetClientArrearsByProduct('".$offi->loan_product_id."','$end_date'),0) AS client_arrea,
                                        IFNULL(GetLoanAmountArreaByProduct('".$offi->loan_product_id."','$currency_id'),0) AS amount_clientarrea,
                                        IFNULL((GetLoanAmountArreaByProduct('".$offi->loan_product_id."','$currency_id') / GetOutstandingbyLoanOfficer(loans.loan_officer_id,'$currency_id'))*100,0) AS percentage_clientarrea,
                                        IFNULL(GetPrincipalPaid(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                        IFNULL(GetInteratPaid(loans.loan_officer_id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                        IFNULL(GetIntAmtByProduct('".$offi->loan_product_id."','$currency_id'),0) AS interestAmt,
                                        IFNULL(GetFeeAmtByProduct('".$offi->loan_product_id."','$currency_id'),0) AS FeeAmt,
                                        IFNULL(GetPenaltyPaidGL(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                        IFNULL(GetFeePaid(loans.loan_officer_id,'$start_date','$end_date','$currency_id'),0) AS FeePaid
                                        
                                    FROM loan_products
                                    inner join loans on loans.loan_product_id = loan_products.id                                   
                                    where loans.loan_product_id ='".$offi->loan_product_id."'
                                    and loans.branch_id='".$offi->branch_id."'
                                    group by loan_products.name
                                    ");
                                   
                                    ?>
                                   
                                        @foreach($loan as $key)
                                        <?php
                                            $client_disburment = $client_disburment + $key->client_disburment;
                                            $FeeAmt = $FeeAmt + $key->FeeAmt;
                                            $new_client_disburment = $new_client_disburment + $key->new_client_disburment;
                                            $disburment_amount=$disburment_amount + $key->disburment_amount;
                                            $new_client_disburment_amount= $new_client_disburment_amount + $key->new_client_disburment_amount;
                                            $client_active =$client_active + $key->client_active;
                                            $client_inactive =$client_inactive + $key->client_inactive;
                                            $Outstanding =$Outstanding + $key->Outstanding;                                            
                                            $amount_clientarrea =$amount_clientarrea + $key->amount_clientarrea;
                                            $client_arrea =$client_arrea + $key->client_arrea;
                                            $percentage_clientarrea =$percentage_clientarrea + $key->percentage_clientarrea;
                                            $principalPaided =$principalPaided + $key->principalPaided;
                                            $FeePaid =$FeePaid + $key->FeePaid;
                                            $InteratPaid =$InteratPaid + $key->InteratPaid;
                                            $interestAmt =$interestAmt + $key->interestAmt;
                                            $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                                            $client_notrenew = $client_notrenew + $key->client_notrenew;
                                            
                                        ?>
                                        <tr style="text-align:center;white-space: nowrap;">

                                        <td style="white-space: nowrap;margin:0;padding:5px;">{{ $i++ }}</td>
                                            <td style="text-align:left;white-space: nowrap;margin:0;padding:5px;">{{ $key->product_name }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;">{{ number_format($key->client_active,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->interestAmt,0) }}</td>  
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->FeeAmt,0) }}</td> 
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding + $key->interestAmt + $key->FeeAmt,0) }}</td> 
                                            <td style="text-align:center;margin:0;padding:5px;text-align:center">{{ number_format($key->client_arrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:center">{{ number_format($key->new_client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:center">{{ number_format($key->client_disburment-$key->new_client_disburment,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:center">{{ number_format($key->client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->new_client_disburment_amount,0) }}</td>

                                            <td style="text-align:center;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount-$key->new_client_disburment_amount,0) }}</td>

                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount,0) }}</td>

                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot>
                                <tr style="text-align:center;white-space: nowrap;">
                                <td colspan="2" style="text-align:right;margin:0;padding:5px;"><b>សរុប</b></td>
                                    <td style="margin:0;padding:5px;">{{ number_format($client_active,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($interestAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($FeeAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding + $interestAmt + $FeeAmt,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($client_arrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($new_client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($client_disburment-$new_client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{ number_format($client_disburment,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($new_client_disburment_amount,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount-$new_client_disburment_amount,0) }}</td>
                                    <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount,0) }} </td>                                 
                                </tr>
                                </tfoot>
                            </table>
                            </td>
                        </tr>               
                    </table>   
                </div>
            </div>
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
    <style>
        th {
            white-space: nowrap;
        }
        tr {
            white-space: nowrap;
        }
    </style>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                selected_loanofficer:[], 
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),
                currency_id: "{{old('currency_id',2)}}",
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                start_date: "{{old('start_date',Date('Y-m-01'))}}",
                end_date: "{{old('end_date',Date('Y-m-d'))}}",
                branches:branches, 
                branch_id:parseInt("{{old('branch_id',@$branch_id)}}"),    
            },
            methods: {
                getLoanofficer() {
                    axios.get('get_loanofficer/'+this.branch_id)
                    .then((response)=>{
                        this.loan_officer_id = '';
                        this.users = response.data;
                    }); 
                }, 
            },
        })
    </script>
@endsection