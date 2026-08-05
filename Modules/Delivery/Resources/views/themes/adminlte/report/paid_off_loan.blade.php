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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍អតិថិជនបង់ផ្ដាច់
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
                        <div class="col-md-2" style="display:none">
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
                                    for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម៖</label>
                                <flat-pickr value="{{$start_date}}"
                                    class="form-control  @error('start_date') is-invalid @enderror" name="start_date"
                                    id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                    for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់៖</label>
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
                       
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit"
                                    class="btn bg-olive btn-flat btn-sm" data-toggle="modal"
                                data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($start_date))
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-info btn-sm btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <a href="{{url('report/loan/paid_off?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.json_encode($loan_officer_id_array).'&currency_id='.$currency_id.'')}}"
                                            class="dropdown-item">
                                            <i class="fa fa-file-excel"></i> Excel</a>
                                        <a href="{{url('report/loan/paid_off?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.json_encode($loan_officer_id_array).'&currency_id='.$currency_id.'')}}"
                                            class="dropdown-item">
                                            <i class="fa fa-file-pdf"></i> PDF </a>
                                    </div>
                                </div>
                            </div>
                            <!-- <span class="input-group-btn">
                            <a href="{{Request::url()}}"
                                class="btn bg-purple  btn-flat pull-right">{{trans_choice('general.reset',1)}}!</a>
                            </span> -->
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
                            <th style="white-space: nowrap;">ផ្សេងៗ</th>
                            
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $total_principal = 0;
                        $total_interest = 0;
                        $total_fees = 0;
                        $total_penalties = 0;
                        $total_amount = 0;
                        $i=1;
                        ?>
                        @foreach($data as $key)
                            <?php
                            $gl_penalties = get_repayment_penalty($key->loan_id, $key->client_id, $key->submitted_on,$_GET['branch_id']);
                            $total_principal = $total_principal + $key->principal_repaid_derived;
                            $total_interest = $total_interest + $key->interest_repaid_derived;
                            $total_fees = $total_fees + $key->fees_repaid_derived;
                            $total_penalties = $total_penalties +$gl_penalties;
                            
                            ?>
                            
                            <tr style="white-space: nowrap;">
                                <td>{{ $i++}}</td>
                                <td>{{ $key->loan_officer }}</td>
                                <td>
                                    {{$key->client}}
                                </td>
                                <td>{{ $key->mobile }}</td>
                                <td>{{ $key->disbursed_on_date }}</td>
                                <td>{{ $key->paidoff_date }}</td>
                                <td>{{ number_format($key->principal_repaid_derived,2) }}</td>
                                <td>{{ number_format($key->interest_repaid_derived,2) }}</td>
                                <td>{{ number_format($key->fees_repaid_derived,2) }}</td>
                                <td>{{ number_format($gl_penalties,2) }}</td>
                                <td>
                                {{ number_format(round_up($key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$gl_penalties,2),2) }}  
                                </td>
                                <td></td>
                                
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
                            <td></td>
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