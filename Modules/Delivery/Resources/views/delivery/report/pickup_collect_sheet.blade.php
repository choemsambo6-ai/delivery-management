@extends('core::layouts.master')
@section('title')
     {{trans_choice('loan::general.pickup_collect_sheet', 1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
               
                <div class="col-sm-10">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                       
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{trans_choice('loan::general.pickup_collect_sheet', 1)}}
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
                        <div class="col-md-2 d-none">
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
                                       for="start_date">កាលបរិច្ឆេទ</label>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="driver_id">{{trans_choice('loan::general.officer',1)}}</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="driver_id"
                                    multiple>
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('driver_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="refdriver_id"                                             
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="driver_id"
                                    v-model="driver_id">
                                    @error('driver_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-top:35px">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="row">
                         @if(!empty($start_date))
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle"
                                    data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                   
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <a href="{{url('report/pickup_collect_sheet?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&driver_id='.$driver_id)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                        <a href="{{url('report/pickup_collect_sheet?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&driver_id='.$driver_id)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i>  {{trans_choice('core::general.pdf_format',1)}}</a>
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
        {{-- @if(!empty($start_date)) --}}
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-condensed table-hover">
                        <thead>
                        <tr style="background-color: #D1F9FF">
                            <th style="text-align:center">{{trans_choice('core::general.id',1)}}</th>
                            <th style="text-align:center">អ្នកដឹក(Pickup)</th>
                            <th style="text-align:center">កាលបរិច្ឆេទ</th>
                            {{-- <th style="text-align:center">អតិថិជន(shop)</th> --}}
                            <th style="text-align:center">ចំនួនកញ្ចប់ប្រមូលបាន</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i = 1;
                                $total = 0;
                                ?>
                       @foreach($data as $key)
                            <?php 
                            $total += $key->total_package;
                            ?>
                            <tr>
                                <td style="text-align:center">{{$i++}}</td>
                                <td style="text-align:center">{{$key->delivery_name}}</td>
                                <td style="text-align:center">{{$key->submitted_on_date}}</td>
                                {{-- <td style="text-align:right">{{$key->client_name}}</td> --}}
                                <td style="text-align:right">{{$key->total_package}} កញ្ចប់</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td style="text-align:right;">{{$total}} កញ្ចប់</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        {{-- @endif --}}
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
                driver_id: parseInt("{{old('driver_id',$driver_id)}}"),              
                selected_loanofficer:[],  
                branches: branches,
                currency_id:parseInt("{{old('currency_id',2)}}"),  
                branch_id: parseInt("{{old('branch_id',$branch_id)}}"),   
            },  
            methods: {
               
            },
        })
    </script>
@endsection
