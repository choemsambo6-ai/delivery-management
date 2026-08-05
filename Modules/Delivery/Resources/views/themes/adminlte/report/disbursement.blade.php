@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.disbursement',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div> -->
                <div class="col-sm-6">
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍ បញ្ចេញឥណទាន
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
                                    @error('loan_officer_id')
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
                                        <option value="All"
                                            selected>All</option>
                                    <!-- @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if($currency_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach -->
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
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម៖</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទបញ្ចប់៖</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>

                        <div class="col-md-3">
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

                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="loan_product_id">{{trans_choice('loan::general.product',1)}}</label>
                                <select class="form-control select2" name="loan_product_id" id="loan_product_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($loan_products as $key)
                                        <option value="{{$key->id}}"
                                                @if($loan_product_id==$key->id) selected @endif>{{$key->name}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div> -->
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
                        @if(!empty($start_date))
                        <div class="col-md-2">
                            <span class="input-group-btn">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                                        data-toggle="dropdown">
                                            <i class="fa fa-download"></i> Download
                                        </a>
                                        <?php 
                                            if($loan_officer_id_array==null){                               
                                                $loan_officer_id_arrays = '';
                                            }else{
                                                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
                                            }
                                        ?>
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <a href="{{url('report/loan/disbursement?download=1&type=excel&&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id_arrays.'&currency_id='.$currency_id.'')}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/loan/disbursement?download=1&type=pdf&&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id_arrays.'&currency_id='.$currency_id.'')}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                        </div>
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
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-striped table-condensed table-hover">
                        <thead>
                        <tr>
                            <th colspan="5" >
                                @if(!empty($data->first()) && !empty($branch_id))
                                    {{trans_choice('core::general.branch',1)}}:

                                    {{$data->first()->branch}}
                                @endif
                            </th>
                           
                            <th colspan="4">{{trans_choice('core::general.start_date',1)}}: {{$start_date}}</th>
                            <th colspan="4">{{trans_choice('core::general.end_date',1)}}: {{$end_date}}</th>
                        </tr>                       
                        <tr style="background-color: #D1F9FF">
                            <th style="white-space: nowrap;text-align:center">ល.រ</th>
                            <th style="white-space: nowrap;text-align:center">{{trans_choice('loan::general.officer',1)}}</th>
                            <!-- <th>{{trans_choice('core::general.branch',1)}}</th> -->
                            <th style="white-space: nowrap;text-align:center">{{trans_choice('client::general.client',1)}}</th>
                            <th style="white-space: nowrap;text-align:center">{{trans_choice('core::general.mobile',1)}}</th>
                            <td class="border" style="white-space: nowraptext-align:center">គណនី</td>
                            <!-- <th style="white-space: nowrap;">{{trans_choice('loan::general.loan',1)}}#</th> -->
                            <!-- <th style="white-space: nowrap;">{{trans_choice('loan::general.product',1)}}</th> -->
                            <th style="white-space: nowrap;text-align:center">{{trans_choice('loan::general.disbursed',1)}}</th>
                            <th style="white-space: nowrap;text-align:center">បរិច្ឆេទផុតកំណត់</th>
                            <th style="white-space: nowrap;text-align:center">រូបិយប័ណ្ណ</th>
                            <th style="white-space: nowrap;text-align:center">{{trans_choice('loan::general.principal',1)}}</th>
                            <!-- <th style="white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th> -->
                            <th style="white-space: nowrap;text-align:center">{{trans_choice('loan::general.fee',2)}}</th>
                            <!-- <th style="white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th> -->
                            <th style="white-space: nowrap;text-align:center">ទឹកប្រាក់អតិថិជនទទួលបានសរុប</th>                            
                            <!-- <th style="white-space: nowrap;">{{ trans_choice('loan::general.purpose',1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('loan::general.status',1) }}</th> -->
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $total_principal = 0;
                        $total_principal_outstanding = 0;
                        $total_principal_overdue = 0;
                        $total_interest = 0;
                        $total_interest_outstanding = 0;
                        $total_interest_overdue = 0;
                        $total_fees = 0;
                        $total_fees_outstanding = 0;
                        $total_fees_overdue = 0;
                        $total_penalties = 0;
                        $total_penalties_outstanding = 0;
                        $total_penalties_overdue = 0;
                        $total_arrears_amount = 0;
                        $i=1;
                        $disbursement_charges = 0;
                        ?>
                        @foreach($data as $key)
                            <?php
                            $total_principal = $total_principal + $key->repayment_schedules->sum('principal');
                            $total_interest = $total_interest + $key->repayment_schedules->sum('interest');
                            $total_fees = $total_fees + $key->repayment_schedules->sum('fees');
                            $total_penalties = $total_penalties + $key->repayment_schedules->sum('penalties');
                            $principal_outstanding = $key->repayment_schedules->sum('principal') - $key->repayment_schedules->sum('principal_written_off_derived') - $key->repayment_schedules->sum('principal_repaid_derived');
                            $interest_outstanding = $key->repayment_schedules->sum('interest') - $key->repayment_schedules->sum('interest_waived_derived') - $key->repayment_schedules->sum('interest_repaid_derived') - $key->repayment_schedules->sum('interest_written_off_derived');
                            $fees_outstanding = $key->repayment_schedules->sum('fees') + $key->disbursement_charges - $key->repayment_schedules->sum('fees_waived_derived') - $key->repayment_schedules->sum('fees_repaid_derived') + $key->disbursement_charges - $key->repayment_schedules->sum('fees_written_off_derived');
                            $penalties_outstanding = $key->repayment_schedules->sum('penalties') - $key->repayment_schedules->sum('penalties_waived_derived') - $key->repayment_schedules->sum('penalties_repaid_derived') - $key->repayment_schedules->sum('penalties_written_off_derived');
                            $total_principal_outstanding = $total_principal_outstanding + $principal_outstanding;
                            $total_interest_outstanding = $total_interest_outstanding + $interest_outstanding;
                            $total_fees_outstanding = $total_fees_outstanding + $fees_outstanding;
                            $total_penalties_outstanding = $total_penalties_outstanding + $penalties_outstanding;
                            //arrears
                            $principal_overdue = 0;
                            $interest_overdue = 0;
                            $fees_overdue = 0;
                            $penalties_overdue = 0;
                            $arrears_days = 0;
                            $past_schedules = $key->repayment_schedules->sortByDesc('due_date')->where('due_date', '<', date("Y-m-d"))->count();
                            $trp = 0;
                            $disbursement_charges=$disbursement_charges + $key->disbursement_charges;
                            $arrears_last_schedule = $key->repayment_schedules->sortByDesc('due_date')->where('due_date', '<', date("Y-m-d"))->where('total_due', '>', 0)->first();
                            if (!empty($arrears_last_schedule)) {
                                $overdue_schedules = $key->repayment_schedules->where('due_date', '<=', $arrears_last_schedule->due_date);

                                $principal_overdue = $overdue_schedules->sum('principal') - $overdue_schedules->sum('principal_written_off_derived') - $overdue_schedules->sum('principal_repaid_derived');
                                $interest_overdue = $overdue_schedules->sum('interest') - $overdue_schedules->sum('interest_written_off_derived') - $overdue_schedules->sum('interest_repaid_derived') - $overdue_schedules->sum('interest_waived_derived');
                                $fees_overdue = $overdue_schedules->sum('fees') - $overdue_schedules->sum('fees_written_off_derived') - $overdue_schedules->sum('fees_repaid_derived') - $overdue_schedules->sum('fees_waived_derived');
                                $penalties_overdue = $overdue_schedules->sum('penalties') - $overdue_schedules->sum('penalties_written_off_derived') - $overdue_schedules->sum('penalties_repaid_derived') - $overdue_schedules->sum('penalties_waived_derived');

                                $total_principal_overdue = $total_principal_overdue + $principal_overdue;
                                $total_interest_overdue = $total_interest_overdue + $interest_overdue;
                                $total_fees_overdue = $total_fees_overdue + $fees_overdue;
                                $total_penalties_overdue = $total_penalties_overdue + $penalties_overdue;
                                $arrears_days = $arrears_days + \Illuminate\Support\Carbon::today()->diffInDays(\Illuminate\Support\Carbon::parse($overdue_schedules->sortBy('due_date')->first()->due_date));

                            }
                            $total_overdue = $principal_overdue + $interest_overdue + $fees_overdue + $penalties_overdue;
                            $balance = $principal_outstanding + $interest_outstanding + $penalties_outstanding + $fees_outstanding;
                           
                            ?>
                            
                            <tr style="white-space: nowrap;">
                                <td style="text-align:center">{{ $i++}}</td>
                                <td style="text-align:center">{{ $key->loan_officer }}</td>
                                <!-- <td>{{ $key->branch }}</td> -->
                                <td style="text-align:center">
                                    {{$key->client}}
                                </td style="text-align:center">
                                <td style="text-align:center">{{ $key->mobile }}</td>
                                <td  style="text-align:center">{{ $key->account_number}}</td>
                                <!-- <td>{{ $key->id }}</td> -->
                                <!-- <td>{{ $key->loan_product }}</td> -->
                                <td style="text-align:center">{{ $key->disbursed_on_date }}</td>
                                <td style="text-align:center">{{ $key->expected_maturity_date }}</td>
                                <td style="text-align:center">@if($key->currency_id!='1')
                                        KHR
                                    @else
                                    USD
                                    @endif
                                </td>
                                <td style="text-align:center">{{ number_format($key->repayment_schedules->sum('principal'),2) }}</td>
                                <!-- <td>{{ number_format($key->repayment_schedules->sum('interest'),2) }}</td> -->
                                <td style="text-align:center">{{ number_format($key->disbursement_charges,2) }}</td>
                                <!-- <td>{{ number_format($key->repayment_schedules->sum('penalties'),2) }}</td> -->
                                <td style="text-align:center">
                                   
                                {{ number_format($key->repayment_schedules->sum('principal')-$key->disbursement_charges,2) }}  
                                </td>
                              
                                <!-- <td>{{ $key->loan_purpose }}</td>
                                <td>
                                    @if($key->status=='active')
                                        {{trans_choice('loan::general.active',1)}}
                                    @endif
                                    @if($key->status=='closed')
                                        {{trans_choice('loan::general.closed',1)}}
                                    @endif
                                    @if($key->status=='rescheduled')
                                        {{trans_choice('loan::general.rescheduled',1)}}
                                    @endif
                                    @if($key->status=='written_off')
                                        {{trans_choice('loan::general.written_off',1)}}
                                    @endif
                                </td> -->
                                
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="8"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td style="text-align:center">{{number_format($total_principal,2)}}</td>
                            <!-- <td>{{number_format($total_interest,2)}}</td> -->
                            <td style="text-align:center">{{number_format($disbursement_charges,2)}}</td>
                            <!-- <td>{{number_format($total_penalties,2)}}</td> -->
                            <td style="text-align:center">{{number_format($total_principal-$disbursement_charges,2)}}</td>
                            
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
    <style>
        th {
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
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],  
                branches:branches, 
                branch_id: parseInt("{{old('branch_id',@$branch_id)}}"),  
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