@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.manage_delivery', 2) }}
@endsection
@section('styles')
    <style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
        
    </style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជីគ្រប់គ្រង់ការដឹកជញ្ជូន765436543</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
         <div class="card">
            <div class="card-body">
                <?php 
                    
                    
                 ?>
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        {{-- <div class="col-md-2">
                           <div class="form-group" style="display: none">
                                <label class="control-label" for="branch_id">
                                    {{ trans_choice('core::general.branch', 1) }}
                                </label>
                                <v-select
                                    label="name"
                                    :options="branches"
                                    :reduce="branch => branch.id"
                                    v-model="branch_id"
                                    name="branch_id">
                                    <template #search="{ attributes, events }">
                                        <input
                                            autocomplete="off"
                                            class="vs__search @error('branch_id') is-invalid @enderror"
                                            v-bind="attributes"
                                            ref="refbranch_id"
                                            v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id" :value="branch_id">
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> --}}
                       <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="users_id">{{trans_choice('loan::general.driver',1)}}</label>
                                <v-select label="name" :options="users" :reduce="user => user.id"
                                    v-model="users_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('users_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="users_id" v-model="users_id">
                                @error('users_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label" for="client_id">{{ trans_choice('loan::general.client', 1) }}</label>
                                <v-select label="names" :options="clients" :reduce="client => client.id"
                                    v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('client_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id" v-model="client_id">
                                @error('client_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="pickup_id">អ្នក pickup</label>
                                <v-select label="name" :options="users" :reduce="user => user.id"
                                    v-model="pickup_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('pickup_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="pickup_id" v-model="pickup_id">
                                @error('pickup_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label" for="status">{{ trans_choice('loan::general.status', 1) }}</label>
                                 <v-select 
                                    label="names" 
                                    :options="statuses" 
                                    :reduce="status => status.id"
                                    v-model="status"
                                    :clearable="true"      
                                    >
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" 
                                            class="vs__search @error('status') is-invalid @enderror"
                                            v-bind="attributes"  
                                            v-on="events" />
                                    </template>
                                    </v-select>
                                    <input type="hidden" name="status" v-model="status">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                       
                        <div class="col-md-2" style="margin-top:0px">
                            <span class="input-group-btn" >
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.box-body -->
        </div>
        <div class="card">
            <div class="card" style="padding:10px;">
                <div class="row gy-4">
                    <div class="col-md-9 col-sm-9">
                        @can('loan.loans.create')
                            <a href="{{ url('delivery/entry_data_item') }}"
                                class="btn btn-primary btn-sm @if (Auth()->user()->eod_enable == 1) isDisabled @endif">
                                <i class="fas fa-plus"></i> បន្ថែមថ្មី
                            </a>
                        @endcan
                        <!-- <a href="{{ route('loan.exportListOffLoan') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> ទាញឯកសារ (Excel)
                        </a> -->
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-eye"></i> <span
                                        style="font-style: italic;font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span
                                            style="font-size:12px;font-style: italic;">បង្ហាញ</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ចំនួន​១០
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ចំនួន ២០
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">ចំនួន ៥០</a>
                                        
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 100]) }}"
                                        class="dropdown-item {{ request('per_page') == 100 ? 'active' : '' }}"
                                        style="font-size:12px;">ចំនួន ១០០</a>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ពីតូចទៅធំ
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ពីធំទៅតូច
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-tools">
                            <form class="form-inline ml-0 ml-md-3" action="{{ url('delivery') }}">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="s" class="form-control" value="{{ request('s') }}"
                                        placeholder="ស្វែងរក">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
             <div class="card-body p-0 table-responsive"  style=" white-space:nowrap;">
                {{-- <div ref="scrollContainer"class="card-body p-0 table-responsive scroll-drag" style="overflow:auto; white-space:nowrap; max-height:500px;"> --}}

                    <table id="data-table" class="table table-striped table-condensed table-hover">
                        <thead>
                            <tr>
                                <th  >{{ trans_choice('core::general.action', 1) }}</th>
                                <th  >
                                    <span>{{ trans_choice('core::general.id', 1) }}</span>
                                </th>
                                 <th  style="white-space: nowrap;">
                                    <span>កូដ</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>លេខកូដ</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.date', 1) }}</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>កាលបរិច្ឆេទបញ្ចប់</span>
                                </th>
                                <th  style="white-space: nowrap;width:100px;">
                                    <span>អតិថិជន</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.zone', 1) }}</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>លេខអ្នកទទួល</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>ទឹកប្រាក់ (POD)</span>
                                </th>
                                <th   style="white-space: nowrap;">
                                    <span>ប្រាក់ទទូលជាក់ស្ដែង</span>
                                </th>
                                <th  style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.service_fee', 1) }}</span>
                                </th>
                                 <th style="white-space: nowrap;">
                                    <span>សេវាខេត្ត</span>
                                </th>
                                  <th  style="white-space: nowrap;">
                                    <span>អ្នក(pickup)</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.delivery_by', 1) }}</span>
                                </th>
                                <!-- <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.status', 1) }}</span>
                                </th> -->
                                <th  style="white-space: nowrap;">
                                    <span>ចំណាំ</span>
                                </th>
                            </tr>
                            
                        </thead>
                        <tbody style="height:200px">
                            <?php
                            $i = 1;
                            ?>
                            @foreach ($data as $key)
                                <tr>
                                      <td>
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-default dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a  href="{{ url('delivery/' . $key->id . '/show') }}" class="dropdown-item">
                                                    <i class="far fa-eye"></i>
                                                    <span>{{ trans_choice('core::general.detail', 2) }}</span>
                                                </a>
                                                <!-- <a data-hint="Print Invoice"  data-toggle="modal" data-target="" class="dropdown-item" href="'.route('delivery.qrcode',$DeliveryModel->id).'?sid= 2""><i class="fa fa-print "></i>បោះពុម្ព</a> -->

                                                <a href="{{ url('delivery/' . $key->id . '/print_delivery') }}" class="dropdown-item">
                                                    <i class="fas fa-print"></i>
                                                    <span>បោះពុម្ព</span>
                                                </a>
                                                @if(!in_array($key->status, ['Completed','closed', 'inactive', 'ReturnToShop']))
                                                
                                                <a href="{{ url('delivery/' . $key->id . '/edit_delivery') }}" class="dropdown-item">
                                                    <i class="fas fa-edit"></i>
                                                    <span>កែប្រែ</span>
                                                </a>
                                                 <a href="{{ url('delivery/'. $key->id . '/destroy') }}"
                                                    class="dropdown-item confirm">
                                                    <i class="fas fa-trash"></i>
                                                    <span>{{ trans_choice('core::general.delete', 1) }}</span>
                                                </a>
                                                @endif
                                                @if(!in_array($key->status, ['Booking','PickUp','active','Dispatch','Deleted','Completed','Delivery','Cancel', 'inactive', 'ReturnToShop','CloseReturn']))
                                                <button data-toggle="modal" data-target="#modalModifyfee" class="dropdown-item"
                                                  @click="modify_fee({
                                                        id: {{ $key->id }},
                                                        servicemodify: {{ $key->service_fee ?? 0 }}
                                                    })">
                                                    <i class="fas fa-times"></i>
                                                    កែប្រែសេវា
                                                </button>
                                                @endif
                                                @if(!in_array($key->status, ['closed', 'inactive', 'CloseReturn']))
                                                <button data-toggle="modal" data-target="#modalCancel" class="dropdown-item"
                                                    @click="cancelget({{ $key->id }})">
                                                    <i class="fas fa-times"></i>
                                                    បោះបង់
                                                </button>
                                                <button data-toggle="modal" data-target="#modalReturn" class="dropdown-item"
                                                    @click="returnget({{ $key->id }})">
                                                    <i class="fas fa-times"></i>
                                                    Return
                                                </button>
                                                @if (($key->status == 'submitted' || $key->status == 'pending') && Auth::user()->can('loan.loans.edit'))
                                                    <a href="{{ url('loan/' . $key->id . '/edit') }}" class="dropdown-item">
                                                        <i class="far fa-edit"></i>
                                                        <span>{{ trans_choice('core::general.edit', 1) }}</span>
                                                    </a>
                                                @endif
                                                <div class="divider"></div>
                                                
                                            </div>
                                            @endif

                                        </div>
                                    </td>
                                    <td>
                                        <span>{{ $i++ }}</span>
                                    </td>
                                    
                                     <td>
                                        <span style="white-space: nowrap;">
                                            @if(!empty($key->qrcode_number))
                                                {{$key->qrcode_number }}
                                            @else
                                                N/A
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->delivery_number }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ Date("d/m/y",strtotime($key->submitted_on_date)) }}</span>
                                    </td>
                                    <td style="text-align:center">
                                        @if(in_array($key->status, ['Completed','closed', 'inactive', 'ReturnToShop','CloseReturn']))
                                        <span style="white-space: nowrap;">{{ Date("d/m/y",strtotime($key->update_status_date ))}}</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->client }}</span>
                                        <br/>
                                        @if ($key->status == 'Dispatch')
                                            <span
                                                class="badge badge-secondary">{{ trans_choice('loan::general.dispatch', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Booking')
                                            <span
                                                class="badge badge-secondary">{{ trans_choice('loan::general.booking', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'PickUp')
                                            <span class="badge badge-info">{{ trans_choice('loan::general.pickUp', 1) }}</span>
                                        @endif

                                        @if ($key->status == 'active')
                                            <span class="badge badge-info">{{ trans_choice('loan::general.active', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Delivery')
                                            <span
                                                class="badge badge-info">{{ trans_choice('loan::general.delivery', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'inactive')
                                            <span
                                                class="badge badge-danger">បានទូទាត់រួចរាល់</span>
                                        @endif
                                        @if ($key->status == 'closed')
                                            <span
                                                class="badge badge-danger">{{ trans_choice('loan::general.closed', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'CloseReturn')
                                            <span
                                                class="badge badge-danger">ឥវ៉ានបានផ្ទេរទៅហាងរួច</span>
                                        @endif
                                        @if ($key->status == 'Completed')
                                            <span
                                                class="badge badge-success">{{ trans_choice('loan::general.completed', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Cancel')
                                            <span
                                                class="badge badge-warning">{{ trans_choice('loan::general.cancel', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'ReturnToStock')
                                            <span
                                                class="badge badge-warning">{{ trans_choice('loan::general.return', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'ReturnToShop')
                                            <span
                                                class="badge badge-danger">ឥវ៉ាន់បានត្រឡប់ទៅហាង</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->zone_name }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->destination_phone }}</span>
                                    </td>
                                    <td style="text-align:center;">
                                        <span style="white-space: nowrap;font-weight:bold">  $ {{ number_format($key->cod_usd,$key->decimals) }} </span>
                                         <br/>
                                         <span style="white-space: nowrap;font-weight:bold"> ៛ {{ number_format($key->cod_khr,2) }}</span>
                                    </td>
                                    <td style="text-align:right;font-weight:bold">
                                        <span> $ {{ number_format(@getLastTransactionAmount($key->id)->amount_usd,$key->decimals) ?? '0.00' }}</span>
                                        <br/>
                                        <span> ៛ {{ number_format(@getLastTransactionAmount($key->id)->amount_khr,$key->decimals) ?? '0' }}</span>
                                    </td>
                                    <td style="text-align:center;"> <span style="white-space:nowrap;font-weight:bold">$ {{ number_format($key->service_fee,2) }}</span> </br>
                                    <span style="white-space:nowrap;font-weight:bold">៛ {{ number_format($key->service_feekhr,0) }}</span></td>
                                    
                                    <td style="text-align:center;"> <span style="white-space:nowrap;font-weight:bold">$ {{ number_format($key->service_feecar,2) }}</span></br>
                                    <span style="white-space:nowrap;font-weight:bold">៛ {{ number_format($key->service_feecar_khr,0) }}</span></td>
                                    
                                    <td style="text-align:left;">
                                        <span style="white-space: nowrap;">
                                            @if (!empty($key->pickup_by))
                                                <span style="white-space: nowrap;">{{ $key->pickup_by }}</span>
                                               
                                            @else
                                                <span class="badge badge-info" style="white-space: nowrap;">មិនទាន់ធ្វើការ
                                                    assign អ្នកpickup</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td style="text-align:left;">
                                        <span style="white-space: nowrap;">
                                            @if (!empty($key->delivery_by))
                                                <span style="white-space: nowrap;">{{ $key->delivery_by }}</span>
                                                <br/>
                                            @if(in_array($key->status, ['closed', 'inactive']))
                                                        <span class="badge badge-info">{{ @getPaymentBy($key->id) }}</span>
                                                @endif
                                            @else
                                                <span class="badge badge-info" style="white-space: nowrap;">មិនទាន់ធ្វើការ
                                                    assign អ្នកដឹក</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td><span class="badge badge-danger">{{ $key->name_kh }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                {{-- </div> --}}
                <div class="modal fade" id="modalCancel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                    <div class="modal-dialog" role="document">
                        <form method="post" action="{{ url('delivery/reasoncancel') }}">
                            {{ csrf_field() }}
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalCancelLabel"><i class="fas fa-info"></i> ហេតុផលបោះបង់! </h5>
                                    <input type="hidden" name="delivery_id" v-model="delivery_id">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <v-select label="name_kh" :options="reason_cancel"
                                        :reduce="reason_cancel => reason_cancel.id"
                                        v-model="reason" required>
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('reason') is-invalid @enderror"
                                                    v-bind="attributes"
                                                    v-bind:required="!reason"
                                                    v-on="events"
                                            />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="reason"
                                        v-model="reason">
                                    @error('reason')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger btn-square"
                                        data-dismiss="modal"><i class="fas fa-remove"></i> {{ trans_choice('loan::general.cancel', 1) }}</button>
                                    <button type="submit" class="btn btn-success btn-square"><i class="fas fa-cogs"></i>  Confirm</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- modalModifyfee --}}
                <div class="modal fade" id="modalModifyfee" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                    <div class="modal-dialog" role="document">
                        <form method="post" action="{{ url('delivery/modify_servicefee') }}">
                            {{ csrf_field() }}
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalCancelLabel"><i class="fas fa-info"></i> ហេតុផលបោះបង់! </h5>
                                    <input type="hidden" name="delivery_id" v-model="delivery_id">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                   <div class="col-md-6 mt-2">
                                                <label for="amount_khr">បន្ថែមសេវាដឹក</label>
                                                <input  type="number" id="service_fee"  name="service_fee"  v-model="servicemodify" class="form-control" step="0.01" />
                                            </div>
                                </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger btn-square"
                                        data-dismiss="modal"><i class="fas fa-remove"></i> {{ trans_choice('loan::general.cancel', 1) }}</button>
                                    <button type="submit" class="btn btn-success btn-square"><i class="fas fa-cogs"></i>  Confirm</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
               </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-4">
                        <div>{{ trans_choice('core::general.page', 1) }} {{ $data->currentPage() }}
                            {{ trans_choice('core::general.of', 1) }} {{ $data->lastPage() }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-center">
                            {{ $data->links() }}
                        </div>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>
            </div>
        </div>
        <form method="post" action="{{ url('delivery/store_return') }}">
                <div class="modal fade" id="modalReturn" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog " role="document">
                                {{ csrf_field() }}
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalReturnLabel">ប្រតិបត្ដិការត្រឡប់កញ្ចប់ឥវ៉ាន់!</h5>
                                        <input type="hidden" name="delivery_id" v-model="delivery_id">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                            <label class="d-block mb-2">សូមធ្វើការជ្រើរើស</label>
                                            <div class="form-check form-check-inline">
                                                <input  class="form-check-input"  type="radio"   id="return_to_stock"  value="1" v-model="option"  name="option">
                                                <label class="form-check-label" for="return_to_stock">
                                                    Return to Stock
                                                </label>
                                            </div> 
                                            <div class="form-check form-check-inline" >
                                                <input  class="form-check-input"  type="radio"   id="return_to_stock"  value="2" v-model="option"  name="option">
                                                <label class="form-check-label" for="return_to_stock">
                                                    Return to Shop
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline" >
                                                <input  class="form-check-input"  type="radio"   id="return_for_delivery"  value="3" v-model="option"  name="option">
                                                <label class="form-check-label" for="return_for_delivery">
                                                Return for Delivery
                                                </label>
                                            </div>

                                                <!-- Show Fee Input if option == 2 -->
                                                <div v-if="option == '2'" class="mt-3">
                                                    <label for="service_fee">បន្ថែមសេវាដឹក</label>
                                                    <input 
                                                        type="number" 
                                                        id="service_fee" 
                                                        name="service_fee" 
                                                        v-model="service_fee" 
                                                        class="form-control @error('service_fee') is-invalid @enderror" 
                                                        required>
                                                    @error('service_fee')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger btn-square"
                                            data-dismiss="modal">{{ trans_choice('loan::general.cancel', 1) }}</button>
                                        <button type="submit" class="btn btn-success btn-square">confirm</button>
                                    </div>
                                </div>
                        </div>
                    </div>
        </form>
    </section>
@endsection
@section('scripts')
<script>
    // var users    = @json($users ?? []);
    // var clients  = @json($clients ?? []);
    // var reason_cancel = @json($reason_cancel ?? []);

   
    var statuses = @json($statuses);
    var status = @json(request('status') ?? '');
</script>

    <script>
        var app = new Vue({
            el: "#app",
            data: {
                selectAll: false,
                selectedRecords: [],
                users: users,
                reason: '',
                clients: clients,
                reason_cancel: reason_cancel,
                start_date: "{{old('start_date',@$_GET['start_date'])}}",
                end_date: "{{old('end_date',@$_GET['end_date'])}}",
                users_id: Number("{{ old('users_id', @$driver_id)}}"),
                client_id: Number("{{ old('client_id', @$client_id) }}") || null,
                pickup_id: Number("{{ old('pickup_id', @$pickup_id) }}") || null,
                branch_id: {{ old('branch_id') ? (int) old('branch_id') : 'null' }},
                branches: @json($branches->map(function ($branch) {
                    return ['id' => $branch->id, 'name' => $branch->name];
                })),
                option: '{{ old('option') }}' || '',   
                delivery_id:null,
                service_fee:0,
                servicemodify:0,
                statuses: statuses,  
                status: status || '',
               
                
            },

            // mounted() {
            //         const el = this.$refs.scrollContainer;
            //         let isDown = false;
            //         let startX, startY, scrollLeft, scrollTop;

            //         el.addEventListener('mousedown', (e) => {
            //         isDown = true;
            //         el.classList.add('active');
            //         startX = e.pageX - el.offsetLeft;
            //         startY = e.pageY - el.offsetTop;
            //         scrollLeft = el.scrollLeft;
            //         scrollTop = el.scrollTop;
            //         });

            //         el.addEventListener('mouseleave', () => {
            //         isDown = false;
            //         el.classList.remove('active');
            //         });

            //         el.addEventListener('mouseup', () => {
            //         isDown = false;
            //         el.classList.remove('active');
            //         });

            //         el.addEventListener('mousemove', (e) => {
            //         if (!isDown) return;
            //         e.preventDefault();
            //         const x = e.pageX - el.offsetLeft;
            //         const y = e.pageY - el.offsetTop;
            //         const walkX = (x - startX); // drag amount X
            //         const walkY = (y - startY); // drag amount Y
            //         el.scrollLeft = scrollLeft - walkX;
            //         el.scrollTop = scrollTop - walkY;
            //         });
            //     },
            methods: {

                   modify_fee(data) {
                    this.delivery_id = data.id;            
                    this.servicemodify = data.servicemodify;
                },
                 returnget(id) {
                    this.delivery_id = id;
                },
                selectAllRecords() {
                    this.selectedRecords = [];
                    if (this.selectAll) {
                        this.records.data.forEach(item => {
                            this.selectedRecords.push(item.id);
                        });
                    }
                },
                cancelget(id) {
                    if (id != "") {
                        this.delivery_id = id;
                    }
                },
                disableEndDate(selectedDates, dateStr) {
                    if (dateStr) {
                    document.querySelector("#end_date").setAttribute("disabled", true);
                    }
                },
                disableStartDate(selectedDates, dateStr) {
                    if (dateStr) {
                    document.querySelector("#start_date").setAttribute("disabled", true);
                    }
                }
            },
        })
    </script>

@endsection
