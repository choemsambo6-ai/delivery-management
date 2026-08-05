@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.repayment',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>របាយការណ៍សង្ខេបប្រមូលប្រាក់តាមអតិថិជន Written Off
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{trans_choice('loan::general.repayment',2)}}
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
                                <select class="form-control select2" name="branch_id" id="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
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
                                    <!-- <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option> -->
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
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" v-model="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" v-model="end_date" required>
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
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        <div class="col-md-2" style="margin-left:-25px;">
                        <div class="card-tools hidden-print">
                            <div class="dropdown">
                                <a href="#" class="btn btn-info btn-sm btn-trigger btn-icon dropdown-toggle"
                                data-toggle="dropdown">
                                Download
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
                                    <a href="{{url('report/loan/repayment_writtenoff?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_array)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                    <!-- <a href="{{url('report/loan/repayment?download=1&type=excel_2007&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                    <a href="{{url('report/loan/repayment_writtenoff?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_array)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                </div>
                            </div>
                        </div>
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
                    <table class="table table-bordered table-condensed table-hover">
                        <thead>
                        <!-- <tr>
                            <th colspan="2">
                                @if(!empty($data->first()) && !empty($branch_id))
                                    {{trans_choice('core::general.branch',1)}}:

                                    {{$data->first()->branch}}
                                @endif
                            </th>
                            <th colspan="2">
                                @if(!empty($data->first()) && !empty($loan_product_id))
                                    {{trans_choice('loan::general.product',1)}}:

                                    {{$data->first()->loan_product}}
                                @endif
                            </th>
                            <th colspan="2">
                                @if(!empty($data->first()) && !empty($loan_officer_id))
                                    {{trans_choice('loan::general.officer',1)}}:

                                    {{$data->first()->loan_officer}}
                                @endif
                            </th>
                            <th colspan="2">{{trans_choice('core::general.start_date',1)}}: {{$start_date}}</th>
                            <th colspan="3">{{trans_choice('core::general.end_date',1)}}: {{$end_date}}</th>
                        </tr> -->
                        <tr style="background-color: #D1F9FF">
                            <th style="text-align:center">{{trans_choice('core::general.id',1)}}</th>
                            <th style="text-align:center">កាតការងារ</th>
                            <th style="text-align:center">{{trans_choice('loan::general.officer',1)}}</th>
                            <th style="text-align:center">{{trans_choice('client::general.client',1)}}</th>
                            <th style="text-align:center">កូដអតិថិជន</th>
                            <th style="text-align:center">ថ្ងៃលុបចេញពីបញ្ចី</th>                          
                            <th style="text-align:center">ប្រាក់បានបង់</th>
                            <th style="text-align:center">{{ trans_choice('loan::general.penalty',2) }}</th>
                            <th style="text-align:center">{{ trans_choice('loan::general.total',1) }}</th>
                            <th style="text-align:center">{{ trans_choice('core::general.date',1) }}</th>
                            <th style="text-align:center">{{ trans_choice('core::general.type',1) }}បង់ប្រាក់</th>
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
                            $total_principal = $total_principal + $key->amount;
                            $total_penalties = $total_penalties +$gl_penalties;
                            
                            ?>
                            <tr>
                                <td style="text-align:center">{{ $i++ }}</td>
                                <td style="text-align:left">{{ $key->staff_code }}</td>
                                <td style="text-align:left">{{ $key->loan_officer }}</td>
                                <td style="text-align:center">
                                    {{$key->client}}
                                </td>
                                <td style="text-align:center">{{ $key->client_code }}</td>
                                <td style="text-align:center">{{ $key->written_off_on_date }}</td>
                                <td style="text-align:right">{{ number_format( $key->amount,2) }}</td>
                                <td style="text-align:right">{{ number_format( $gl_penalties,2) }}</td>
                                <td style="text-align:right">{{ number_format( $key->amount+$gl_penalties,2) }}</td>
                                <td style="text-align:center">{{ $key->submitted_on }}</td>
                                <td style="text-align:center">{{ $key->payment_type }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="6"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td style="text-align:right">{{number_format($total_principal,2)}}</td>
                            <td style="text-align:right">{{number_format($total_penalties,2)}}</td>
                            <td style="text-align:right">{{number_format($total_principal+$total_penalties,2)}}</td>
                            <td colspan="1"></td>
                        </tr>
                        </tfoot>
                    </table>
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
                users: users,
                start_date: '{{ Date("Y-m-d") }}',
                end_date: '{{ Date("Y-m-d") }}',
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],       
            },  
            methods: {},
        })
    </script>
@endsection
