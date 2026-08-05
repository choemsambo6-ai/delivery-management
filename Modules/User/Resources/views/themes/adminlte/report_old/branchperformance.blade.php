@extends('core::layouts.master')
@section('title')
ផលិតភាពការងារតាមមន្ដ្រីឥណទាន
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>ផលិតភាពការងារតាមសាខា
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
                        <li class="breadcrumb-item active">របាយការណ៍ផលិតភាពតាមសាខា</li>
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
                       
                        <div class="col-md-3" style="display:none;">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" v-model="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទ</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" v-model="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                       
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>

                        <div class="col-md-2" style="margin-left:-25px;margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                                        data-toggle="dropdown">
                                            Download
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right btn-sm">
                                            <!-- <a href="{{url('report/loan/expected_repayment?download=1&type=csv&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.csv_format',1)}}</a> -->
                                            <a href="{{url('report/user/branchperformance?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id=2')}}" class="dropdown-item btn-sm"><i class="fa fa-file-excel"></i> Excel</a>
                                            <a href="{{url('report/user/branchperformance?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id=2')}}" class="dropdown-item btn-sm"><i class="fa fa-file-excel"></i> PDF</a>
                                            <!-- <a href="{{url('report/loan/expected_repayment?download=1&type=excel_2007&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                            <!-- <a href="{{url('report/user/coperformance?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.@$currency_id)}}" class="dropdown-item btn-sm"><i class="fa fa-file-pdf"></i> PDF</a> -->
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
        <!-- /.box -->
        <?php
              use KhmerDateTime\KhmerDateTime;
              $dateTime = KhmerDateTime::parse(Now());
        ?>
        @if(!empty($start_date))
            <div class="card" style="padding:10px;">
            
                <div class="card-body table-responsive p-0">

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
                                    របាយការណ៍ផលិតភាពតាមសាខា                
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
                                    
                                        <th style="white-space: nowrap;">សាខា</th>
                                        <th style="white-space: nowrap;">អតិ.សកម្ម</th>
                                        <th style="white-space: nowrap;">សរុបប្រាក់ដើម</th>
                                        <th style="white-space: nowrap;">សរុបការប្រាក់</th>
                                        <th style="white-space: nowrap;">អតិ.បញ្ចេញសរុប</th>
                                        <th style="white-space: nowrap;">ប្រាក់បញ្ចេញសរុប</th>
                                        <th style="white-space: nowrap;">ប្រាក់ដើមបានប្រមូល</th>
                                        <th style="white-space: nowrap;">ការប្រាក់បានប្រមូល</th>
                                        <th style="white-space: nowrap;">ពិន័យប្រមូលបាន</th>
                                        <th style="white-space: nowrap;">អតិ.យឺតសរុប</th>

                                        <th style="white-space: nowrap;">សរុបប្រាក់យឺត</th>
                                        <th style="white-space: nowrap;">ភាគរយយឺត</th>                                    
                                    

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
                                            $i=1;
                                        ?>

                                        <?php 
                                        
                                            $start_date = $_GET["start_date"];
                                            $end_date = $_GET["end_date"];
                                            $currency_id = 2;
                                            if($branch_id!=0){
                                            $loan = DB::select("
                                            SELECT
                                            b.`name_kh`, 
                                            CONCAT(u.`first_name` ,' ',u.`last_name`)co_name, 
                                            sum(IFNULL(GetDisburmentClientByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_disburment,
                                            sum(IFNULL(GetNewClientDisburment(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment,
                                            sum(IFNULL(GetDisburmentAmountByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS disburment_amount,
                                            sum(IFNULL(GetNewClientDisburmentAmount(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment_amount,
                                            sum(IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0)) AS client_active,
                                            sum(IFNULL(GetClientInActiveByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_inactive,
                                            sum(IFNULL(GetClientNotRenew(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_notrenew,
                                            sum(IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0)) AS Outstanding,
                                            sum(IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0)) AS client_arrea,
                                            sum(IFNULL(GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id'),0)) AS amount_clientarrea,
                                            sum(IFNULL((GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0)) AS percentage_clientarrea,
                                            sum(IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS principalPaided,
                                            sum(IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0)) AS InteratPaid,
                                            sum(IFNULL(GetIntAmtCo(u.id,'$currency_id'),0)) AS interestAmt,

                                            SUM(IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0)) AS PenaltyPaid,
            
                                            
                                            sum(IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS FeePaid
                                            
                                            FROM users u
                                            INNER JOIN branches b ON b.`id` = u.`branch_id`
                                            where u.branch_id='$branch_id' 
                                            group by u.branch_id
                                            
                                        ");
                                            }else{

                                                $loan = DB::select("
                                            SELECT
                                            b.`name_kh`, 
                                            sum(IFNULL(GetDisburmentClientByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_disburment,
                                            sum(IFNULL(GetNewClientDisburment(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment,
                                            sum(IFNULL(GetDisburmentAmountByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS disburment_amount,
                                            sum(IFNULL(GetNewClientDisburmentAmount(u.id,'$start_date','$end_date','$currency_id'),0)) AS new_client_disburment_amount,
                                            sum(IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0)) AS client_active,
                                            sum(IFNULL(GetClientInActiveByLoanOfficer(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_inactive,
                                            sum(IFNULL(GetClientNotRenew(u.id,'$start_date','$end_date','$currency_id'),0)) AS client_notrenew,
                                            sum(IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0)) AS Outstanding,
                                            sum(IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0)) AS client_arrea,
                                            sum(IFNULL(GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id'),0)) AS amount_clientarrea,
                                            sum(IFNULL((GetLoanAmountArreaByLoanOfficer(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0)) AS percentage_clientarrea,
                                            sum(IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS principalPaided,
                                            sum(IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0)) AS InteratPaid,
                                            sum(IFNULL(GetIntAmtCo(u.id,'$currency_id'),0)) AS interestAmt,

                                            SUM(IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0)) AS PenaltyPaid,
            
                                            sum(IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0)) AS FeePaid
                                            
                                            FROM users u
                                            INNER JOIN branches b ON b.`id` = u.`branch_id`
                                            WHERE b.`active`=1
                                            GROUP BY u.`branch_id`");
                                            }
                                    
                                    
                                        ?>
                                            @foreach($loan as $key)
                                            <?php
                                                $client_disburment = $client_disburment + $key->client_disburment;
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

                                                <td style="text-align:left;white-space: nowrap;margin:0;padding:5px;">{{$key->name_kh}}</td>
                                                <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;">{{ number_format($key->client_active,0) }}</td>
                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding,0) }}</td>                                
                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->interestAmt,0) }}</td>                
                                                <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->client_disburment,0) }}</td>
                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount,0) }}</td>                                
                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->principalPaided,2) }}</td>
                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->InteratPaid,0) }}</td>
                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->PenaltyPaid,0) }}</td>
                                                <td style="text-align:center;margin:0;padding:5px;text-align:right">{{ number_format($key->client_arrea,0) }}</td>

                                                <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                                <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right">@if($key->amount_clientarrea>0){{ number_format(($key->amount_clientarrea/$key->Outstanding)*100,2) }} % @else 0.00 % @endif</td>
                                            </tr>
                                            @endforeach

                                    </tbody>
                                    <tfoot>
                                    <tr style="text-align:center;white-space: nowrap;">
                                    <td colspan="2" style="text-align:right;margin:0;padding:5px;"><b>សរុប</b></td>
                                        <td style="margin:0;padding:5px;">{{ number_format($client_active,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($interestAmt,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($client_disburment,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($principalPaided,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($InteratPaid,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($PenaltyPaid,0) }}</td>   
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($client_arrea,0) }}</td>
                    
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                        <!-- <td style="margin:0;padding:5px;">{{ number_format($client_notrenew,0) }}</td>
                                        <td style="margin:0;padding:5px;">{{ number_format($Outstanding,0) }}</td> -->
                                        <td style="margin:0;padding:5px;text-align:right"></td>
                                        <!-- <td>{{ number_format($InteratPaid,0) }}</td>
                                        <td>{{ number_format($FeePaid,0) }}</td> -->
                                    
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

@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),
                currency_id: "{{old('currency_id',2)}}",
                branch_id: "{{old('branch_id',@$branch_id)}}",
                start_date: "{{old('start_date',Date('Y-m-01'))}}",
                end_date: "{{old('end_date',Date('Y-m-d'))}}",
                branches:branches, 
                selected_loanofficer:[], 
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