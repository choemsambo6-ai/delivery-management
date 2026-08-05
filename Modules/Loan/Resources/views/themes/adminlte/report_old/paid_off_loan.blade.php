@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.disbursement',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>របាយការណ៍អតិថិជនបង់ផ្ដាច់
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
                                    href="{{url('report/loan')}}">{{trans_choice('loan::general.loan',1)}} {{trans_choice('report::general.report',2)}}</a>
                        </li>
                        <li class="breadcrumb-item active">របាយការណ៍អតិថិជនបង់ផ្ដាច់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <h6 class="card-title">
                    {{trans_choice('loan::general.disbursement',2)}}
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h6>

               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                    for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <v-select label="name" :options="branches" :reduce="brnach => brnach.id"
                                    v-on:input="getLoanofficer" name="branch_id" v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('branch_id') is-invalid @enderror" v-bind="attributes"
                                            ref="refbranch_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id" v-model="branch_id">
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_id"
                                    class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror" name="currency_id"
                                    id="currency_id" required>
                                    <option value="All" selected>All</option>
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
                                    for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                    class="form-control  @error('start_date') is-invalid @enderror" name="start_date"
                                    id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                    for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                    class="form-control  @error('end_date') is-invalid @enderror" name="end_date"
                                    id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                    for="loan_officer_id">{{trans_choice('loan::general.officer',1)}}</label>
                                <v-select label="name" :options="users" :reduce="user => user.id"
                                    v-model="selected_loanofficer" multiple>
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                            v-bind="attributes" ref="refloan_officer_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_officer_id" v-model="selected_loanofficer">
                                @error('loan_officer_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <!-- 
                            <div class="col-md-4">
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
                                <button type="submit"
                                    class="btn bg-olive btn-flat">{{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                        Download and Print
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <!-- <a href="{{url('report/loan/disbursement?download=1&type=csv&&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id.'&loan_product_id='.$loan_product_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.csv_format',1)}}</a> -->
                                        <a href="{{url('report/loan/paid_off?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.json_encode($loan_officer_id_array).'&currency_id='.$currency_id.'&loan_product_id='.$loan_product_id.'')}}"
                                            class="dropdown-item">{{trans_choice('core::general.download',1)}}
                                            {{trans_choice('core::general.excel_format',1)}}</a>
                                        <!-- <a href="{{url('report/loan/disbursement?download=1&type=excel_2007&&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id.'&loan_product_id='.$loan_product_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                        <a href="{{url('report/loan/paid_off?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.json_encode($loan_officer_id_array).'&currency_id='.$currency_id.'&loan_product_id='.$loan_product_id.'')}}"
                                            class="dropdown-item">{{trans_choice('core::general.download',1)}}
                                            {{trans_choice('core::general.pdf_format',1)}}</a>
                                    </div>
                                </div>
                            </div>
                            <!-- <span class="input-group-btn">
                            <a href="{{Request::url()}}"
                                class="btn bg-purple  btn-flat pull-right">{{trans_choice('general.reset',1)}}!</a>
                            </span> -->
                        </div>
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
                            <th>ល.រ</th>
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.officer',1)}}</th>
                            <!-- <th>{{trans_choice('core::general.branch',1)}}</th> -->
                            <th style="white-space: nowrap;">{{trans_choice('client::general.client',1)}}</th>
                            <th style="white-space: nowrap;">{{trans_choice('core::general.mobile',1)}}</th>
                            <!-- <th style="white-space: nowrap;">{{trans_choice('loan::general.loan',1)}}#</th> -->
                            <!-- <th style="white-space: nowrap;">{{trans_choice('loan::general.product',1)}}</th> -->
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.disbursed',1)}}</th>
                            <th style="white-space: nowrap;">បរិច្ឆេទបង់ផ្ដាច់</th>
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.principal',1)}}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th>
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.fee',2)}}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th>
                            <th style="white-space: nowrap;">ប្រាក់បង់សរុប</th>      
                            <th style="white-space: nowrap;">ប្រាក់លើកលែងសរុប</th>                      
                            <th style="white-space: nowrap;">ផ្សេងៗ</th>
                            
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
                        $principal_outstanding_Waive = 0;
                        $i=1;
                        ?>
                        @foreach($data as $key)
                            <?php
                            $total_principal = $total_principal + $key->repayment_schedules->sum('principal_repaid_derived');
                            $total_interest = $total_interest + $key->repayment_schedules->sum('interest_repaid_derived');
                            $total_fees = $total_fees + $key->repayment_schedules->sum('fees_repaid_derived');
                            $total_penalties = $total_penalties + $key->repayment_schedules->sum('penalties_repaid_derived');

                            $principal_outstanding = $key->repayment_schedules->sum('principal_repaid_derived') + $key->repayment_schedules->sum('interest_repaid_derived') + $key->repayment_schedules->sum('fees_repaid_derived');
                            $principal_outstanding_Waive = $principal_outstanding_Waive + $key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived');
                            
                            
                            ?>
                            
                            <tr style="white-space: nowrap;">
                                <td>{{ $i++}}</td>
                                <td>{{ $key->loan_officer }}</td>
                                <!-- <td>{{ $key->branch }}</td> -->
                                <td>
                                    {{$key->client}}
                                </td>
                                <td>{{ $key->mobile }}</td>
                                <!-- <td>{{ $key->id }}</td> -->
                                <!-- <td>{{ $key->loan_product }}</td> -->
                                <td>{{ $key->disbursed_on_date }}</td>
                                <td>{{ $key->paidoff_date }}</td>
                                <td>{{ number_format($key->repayment_schedules->sum('principal_repaid_derived'),2) }}</td>
                                <td>{{ number_format($key->repayment_schedules->sum('interest_repaid_derived'),2) }}</td>
                                <td>{{ number_format($key->repayment_schedules->sum('fees_repaid_derived'),2) }}</td>
                                <td>{{ number_format($key->repayment_schedules->sum('penalties_repaid_derived'),2) }}</td>
                                <td>
                                   
                                    @if($key->currency_id=='2')
                                        @if(substr($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),-2)<=49 && substr($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),-2)>=01)                                        
                                            {{ number_format(round(
                                                (
                                                    $key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties')
                                                )
                                                +100,-2),2) }}
                                        @else
                                            {{ number_format(round($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),-2),2) }}
                                        @endif
                                    @else
                                            {{ number_format($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),2) }}
                                    @endif    
                                </td>
                                <td>
                                   
                                    @if($key->currency_id=='2')
                                        @if(substr($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),-2)<=49 && substr($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),-2)>=01)                                        
                                            {{ number_format(round(
                                                (
                                                    $key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived')
                                                )
                                                +100,-2),2) }}
                                        @else
                                            {{ number_format(round($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),-2),2) }}
                                        @endif
                                    @else
                                            {{ number_format($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),2) }}
                                    @endif    
                                </td>    
                               
                                <td>
                                    <!-- @if($key->status=='active')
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
                                    @endif -->
                                </td>
                                
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="6"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td>{{number_format($total_principal,2)}}</td>
                            <td>{{number_format($total_interest,2)}}</td>
                            <td>{{number_format($total_fees,2)}}</td>
                            <td>{{number_format($total_penalties,2)}}</td>
                            <td>{{number_format($total_principal+$total_interest+$total_fees+$total_penalties,2)}}</td>
                            <td>{{ $principal_outstanding_Waive}}</td>
                            <td></td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif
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
            selected_loanofficer: [],
            branches: branches,
            branch_id: parseInt("{{old('branch_id',@$branch_id)}}"),
        },
        methods: {
            getLoanofficer() {
                axios.get('get_loanofficer/' + this.branch_id)
                    .then((response) => {
                        this.loan_officer_id = '';
                        this.users = response.data;
                    });
            },
        },
    })
</script>
@endsection