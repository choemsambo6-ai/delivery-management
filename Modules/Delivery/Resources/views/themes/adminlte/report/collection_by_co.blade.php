@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.collection_by_co',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-2">
                    <h6>
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div> -->
                <div class="col-sm-10">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/loan')}}"><i class="fas fa-list"></i> {{trans_choice('loan::general.loan',1)}} {{trans_choice('report::general.report',2)}}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{trans_choice('loan::general.collection_by_co',2)}}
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
        <div class="card ">
        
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
                        <div class="col-md-2" style="display:none">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                        <!-- <option value="All"
                                            selected>All</option> -->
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
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម៖</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" v-model="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់៖</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" v-model="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="loan_officer_id">{{trans_choice('loan::general.officer',1)}}</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="selected_loanofficer"
                                    multiple>
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="refloan_officer_id"                                             
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_officer_id"
                                    v-model="selected_loanofficer">
                                    @error('loan_officer_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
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
                        @if(!empty($start_date))
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle"
                                    data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <?php 
                                        if($loan_officer_id_array==''){
                                            $loan_officer_id_array = '';
                                        }else{
                                            $loan_officer_id_array = json_encode($loan_officer_id_array);
                                        }
                                        
                                    ?>
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <!-- <a href="{{url('report/loan/repayment?download=1&type=csv&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.csv_format',1)}}</a> -->
                                        <a href="{{url('report/loan/collect_by_co?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_array)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                        <!-- <a href="{{url('report/loan/repayment?download=1&type=excel_2007&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                        <a href="{{url('report/loan/collect_by_co?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i>  {{trans_choice('core::general.pdf_format',1)}}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        @if(!empty($start_date))
            <div class="card">
                <div class="card-body table-responsive p-0">


                    <table class="table table-bordered table-condensed table-hover">
                        <thead>
                        
                        <tr style="background-color: #D1F9FF">
                            <th style="text-align:center">{{trans_choice('core::general.id',1)}}</th>
                            <th style="text-align:center">{{trans_choice('loan::general.card',1)}}</th>
                            <th style="text-align:center">{{trans_choice('loan::general.officer',1)}}</th>

                            <!-- <th style="text-align:center">{{trans_choice('client::general.client',1)}}</th> -->
                            <!-- <th>{{trans_choice('loan::general.loan',1)}}#</th> -->                           
                            <th style="text-align:center">{{trans_choice('loan::general.principal_collect',1)}}</th>
                            <th style="text-align:center">{{ trans_choice('loan::general.interest_collect',1) }}</th>
                            <th style="text-align:center">{{trans_choice('loan::general.fee_operatio_collect',2)}}</th>
                            <th style="text-align:center">{{trans_choice('loan::general.fee_collect',2)}}</th>
                            <th style="text-align:center">{{ trans_choice('loan::general.penalty_collect',2) }}</th>
                            <th style="text-align:center">ប្រាក់លុបចេញពីបញ្ជី WO</th>
                            <th style="text-align:center">{{ trans_choice('loan::general.total_collect',1) }}</th>
                            <!-- <th style="text-align:center">{{ trans_choice('core::general.date',1) }}</th>
                            <th style="text-align:center">{{ trans_choice('core::general.type',1) }}បង់ប្រាក់</th> -->
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $total_principal = 0;
                        $principal_paidKHR = 0;
                        $principal_paidUSD = 0;
                        $interest_paidKHR = 0;
                        $interest_paidUSD = 0;
                        $fee_paidKHR = 0;
                        $fee_paidUSD = 0;
                        $fee_dis_paidKHR = 0;
                        $fee_dis_paidUSD = 0;
                        $penalty_paidKHR = 0;
                        $penalty_paidUSD = 0;
                        $total_wo = 0;
                        $total_interest = 0;
                        $total_fees = 0;
                        $total_fees_dis = 0;
                        $total_penalties = 0;
                        $total_amount = 0;
                        $i=1;
                        $currency_id=$_GET["currency_id"];
                        ?>
                    
                        @foreach($data as $key)
                            <?php
              
                            $principal_paidKHR = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,2);
                            $principal_paidUSD = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,1);
                            $Writtten_off = get_repayment_WO_by_co($key->coid,$start_date,$end_date,$branch_id);
                            
                            $interest_paidKHR = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,2);
                            $interest_paidUSD = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,1);
                        
                            $fee_paidKHR      = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,2);
                            $fee_paidUSD     = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,1);
                
                            $fee_dis_paidKHR = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,2);
                            $fee_dis_paidUSD = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,1);

                            $penalty_paidKHR = get_repayment_penaltyByCO($key->coid,$start_date,$end_date,$branch_id);
                            $penalty_paidUSD = get_repayment_penalty_co($key->coid,$start_date,$end_date,$branch_id,1);

                            if($currency_id==1){

                                $total_principal = $total_principal+ $principal_paidUSD;
                                $total_interest  = $total_interest + $interest_paidUSD;
                                $total_fees      = $total_fees + $fee_paidUSD;
                                $total_fees_dis  = $total_fees_dis + $fee_dis_paidUSD;
                                $total_penalties = $total_penalties + $penalty_paidUSD;

                            }elseif($currency_id==2){
                                $total_principal = $total_principal+ $principal_paidKHR;
                                $total_interest  = $total_interest + $interest_paidKHR;
                                $total_fees      = $total_fees + $fee_paidKHR;
                                $total_fees_dis  = $total_fees_dis + $fee_dis_paidKHR;
                                $total_penalties = $total_penalties + $penalty_paidKHR;

                            }else{

                                $total_principal = $total_principal+(($principal_paidKHR/$Rate->nbc_rate) + $principal_paidUSD);
                                $total_interest  = $total_interest + (($interest_paidKHR/$Rate->nbc_rate) + $interest_paidUSD);
                                $total_fees      = $total_fees + (($fee_paidKHR/$Rate->nbc_rate) + $fee_paidUSD);
                                $total_fees_dis  = $total_fees_dis + (($fee_dis_paidKHR/$Rate->nbc_rate) + $fee_dis_paidUSD);
                                $total_penalties = $total_penalties + (($penalty_paidKHR/$Rate->nbc_rate) + $penalty_paidUSD);
                            }
                            $total_wo = $total_wo + $Writtten_off;
                            ?>
                            <tr>
                                <td style="text-align:center">{{ $i++ }}</td>
                                <td style="text-align:left">{{ $key->staff_code }}</td>
                                <td style="text-align:left">{{ $key->loan_officer }}</td>
                                <td style="text-align:right">
                              
                                    @if($currency_id==1)

                                        {{ number_format($principal_paidUSD,2) }}

                                    @elseif($currency_id==2)

                                        {{ number_format($principal_paidKHR,2) }}

                                    @else
                                        @if($principal_paidUSD=='0')
                                            {{ number_format(($principal_paidKHR/$Rate->nbc_rate),2) }}
                                        @else
                                            {{ number_format(($principal_paidKHR/$Rate->nbc_rate) + number_format($principal_paidUSD,2) ,2) }}
                                        @endif
                                        

                                    @endif
                                </td>
                                <td style="text-align:right">
                               
                                @if($currency_id==1)

                                    {{ number_format($interest_paidUSD,2) }}

                                    @elseif($currency_id==2)

                                    {{ number_format($interest_paidKHR,2) }}

                                @else
                                     @if($principal_paidUSD=='0')
                                     {{ number_format(($interest_paidKHR/$Rate->nbc_rate),2) }}
                                     @else
                                     {{ number_format(($interest_paidKHR/$Rate->nbc_rate) + number_format($interest_paidUSD,2) ,2) }}
                                     @endif
                                @endif
                            
                                </td>
                                <td style="text-align:right">
                                @if($currency_id==1)
                                    {{ number_format($fee_paidUSD,2) }}
                                @elseif($currency_id==2)
                                    {{ number_format($fee_paidKHR,2) }}
                                @else
                                    @if($fee_paidUSD=='0')
                                    {{ number_format(($fee_paidKHR/$Rate->nbc_rate),2) }}
                                    @else
                                    {{ number_format(($fee_paidKHR/$Rate->nbc_rate) + number_format($fee_paidUSD,2) ,2) }}
                                    @endif
                                @endif
                                </td>
                                <td style="text-align:right">
                                    @if($currency_id==1)

                                        {{ number_format($fee_dis_paidUSD,2) }}

                                    @elseif($currency_id==2)

                                        {{ number_format($fee_dis_paidKHR,2) }}

                                    @else
                                        @if($fee_dis_paidUSD=='0')
                                            {{ number_format(($fee_dis_paidKHR /$Rate->nbc_rate),2) }}
                                        @else
                                            {{ number_format(($fee_dis_paidKHR/$Rate->nbc_rate) + number_format($fee_dis_paidUSD,2) ,2) }}
                                        @endif
                                        

                                    @endif
                                </td>
                                <td style="text-align:right">
                                {{ number_format($penalty_paidKHR,2) }}
                                
                                </td>
                                <td style="text-align:right">
                                    {{ number_format($Writtten_off,2) }}
                                </td>
                                <td style="text-align:right">

                                    @if($currency_id==1)
                                        {{ number_format(round_up($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD+$Writtten_off,2),2) }}
                                    @elseif($currency_id==2)
                                            {{ number_format(round_up($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR+$Writtten_off,2),2) }}
                                     @else
                                        @if($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD=='0')
                                            {{ number_format(round_up((($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR) /$Rate->nbc_rate),2),2) }}
                                        @else
                                            {{ number_format(round_up((($penalty_paidKHR+$principal_paidKHR+$interest_paidKHR+$fee_paidKHR+$fee_dis_paidKHR)/$Rate->nbc_rate) + number_format($penalty_paidUSD+$principal_paidUSD+$interest_paidUSD+$fee_paidUSD+$fee_dis_paidUSD,2),2) ,2) }}
                                        @endif
                                    @endif

                                </td>
                              
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="3"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td style="text-align:right">{{number_format(round_up($total_principal,2),2)}}</td>
                            <td style="text-align:right">{{number_format(round_up($total_interest,2),2)}}</td>
                            <td style="text-align:right">{{number_format(round_up($total_fees,2),2)}}</td>
                            <td style="text-align:right">{{number_format(round_up($total_fees_dis,2),2)}}</td>
                            <td style="text-align:right">{{number_format(round_up($total_penalties,2),2)}}</td>
                            <td style="text-align:right">{{number_format(round_up($total_wo,2),2)}}</td>
                            <td style="text-align:right">{{number_format(round_up($total_principal+$total_interest+$total_fees+$total_fees_dis+$total_penalties+$total_wo,2),2)}}</td>
                        </tr>
                        </tfoot>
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
                start_date: "{{old('start_date',$start_date)}}",
                end_date: "{{old('end_date',$end_date)}}",
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],  
                branches: branches,
                currency_id:parseInt("{{old('currency_id',2)}}"),  
                branch_id: parseInt("{{old('branch_id',$branch_id)}}"),   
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
