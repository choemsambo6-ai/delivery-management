@extends('core::layouts.master')
@section('title')
    {{ @$client->first_name }} {{ @$client->last_name }}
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
                        <li class="breadcrumb-item"><a
                                href="{{ url('dashboard') }}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                href="{{ url('client') }}"><i class="fas fa-list"></i> បញ្ជីឈ្មោះអតិថិជន</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ @$client->first_name }} {{ @$client->last_name }}</li>
                        
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="row">
            <div class="col-md-3">
                <div class="card card-bordered card-preview">
                    <div class="card-body box-profile">

                       <div class="text-center">
                            @if (!empty($client->photo))
                                <a href="{{ Storage::url('uploads/clients/' . $client->photo) }}" class="fancybox">
                                    <img class="profile-user-img img-fluid img-circle"
                                        src="{{ Storage::url('uploads/clients/' . $client->photo) }}"
                                        {{-- alt="{{ $client->name ?? 'User' }} profile picture" --}}
                                        style="width:100px; height:100px">
                                </a>
                            @else
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('themes/adminlte/img/user.png') }}" alt="Default user profile picture"
                                    style="width:100px; height:100px">
                            @endif
                        </div> 


                        <h3 class="profile-username text-center">
                            <!-- @if (!empty($client->title))
                                {{ $client->title->name }}
                                @endif -->
                            {{ @$client->first_name }} {{ @$client->last_name }}
                        </h3>
                        @if (!empty($client->profession->name))
                            <p class="text-muted text-center">{{ $client->profession->name }}</p>
                        @endif
                        <p class="text-muted text-center">#{{ $client->id }}</p>
                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>
                                    {{ trans_choice('core::general.branch', 1) }}
                                </b>
                                <a class="float-right">
                                    @if (!empty($client->branch))
                                        {{ $client->branch->name }}
                                    @endif
                                </a>
                            </li>
                            <li class="list-group-item">
                                <b>
                                    {{ trans_choice('core::general.status', 1) }}
                                </b>
                                <a class="float-right">
                                    <a class="float-right" data-toggle="modal" data-target="#change_status_modal"
                                        href="#">
                                        @if ($client->status == 'pending')
                                            {{ trans_choice('core::general.pending', 1) }}
                                        @endif
                                        @if ($client->status == 'active')
                                            {{ trans_choice('core::general.active', 1) }}
                                        @endif
                                        @if ($client->status == 'inactive')
                                            {{ trans_choice('core::general.inactive', 1) }}
                                        @endif
                                        @if ($client->status == 'deceased')
                                            {{ trans_choice('core::general.deceased', 1) }}
                                        @endif
                                        @if ($client->status == 'other')
                                            {{ trans_choice('core::general.other', 1) }}
                                        @endif
                                        @if ($client->status == 'closed')
                                            {{ trans_choice('core::general.closed', 1) }}
                                        @endif
                                    </a>
                                </a>
                            </li>
                            <li class="list-group-item d-none">
                                <b>
                                    {{ trans_choice('core::general.external_id', 1) }}
                                </b>
                                <a class="float-right">
                                    {{ $client->external_id }}
                                </a>
                            </li>
                            <li class="list-group-item d-none">
                                <b>
                                    {{ trans_choice('core::general.type', 1) }}
                                </b>
                                <a class="float-right">
                                    @if (!empty($client->client_type))
                                        {{ $client->client_type->name }}
                                    @endif
                                </a>
                            </li>
                            <li class="list-group-item d-none">
                                <b>
                                    {{ trans_choice('core::general.staff', 1) }}
                                </b>
                                <a class="float-right">
                                    @if (!empty($client->loan_officer))
                                        {{ $client->loan_officer->first_name }} {{ $client->loan_officer->last_name }}
                                    @endif
                                </a>
                            </li>
                            <li class="list-group-item">
                                <b>
                                    {{ trans_choice('core::general.mobile', 1) }}
                                </b>
                                <a class="float-right">
                                    {{ $client->mobile }}
                                </a>
                            </li>
                            <li class="list-group-item">
                                <b>
                                    {{ trans_choice('core::general.email', 1) }}
                                </b>
                                <a class="float-right">
                                    {{ $client->email }}
                                </a>
                            </li>
                            <li class="list-group-item d-none">
                                <b>
                                    {{ trans_choice('core::general.dob', 1) }}
                                </b>
                                <a class="float-right">
                                    {{ $client->dob }}
                                </a>
                            </li>
                            <li class="list-group-item d-none">
                                <b>
                                    {{ trans_choice('core::general.gender', 1) }}
                                </b>
                                <a class="float-right">
                                    @if ($client->gender == 'male')
                                        {{ trans_choice('core::general.male', 1) }}
                                    @endif
                                    @if ($client->gender == 'female')
                                        {{ trans_choice('core::general.female', 1) }}
                                    @endif
                                    @if ($client->gender == 'unspecified')
                                        {{ trans_choice('core::general.unspecified', 1) }}
                                    @endif
                                    @if ($client->gender == 'other')
                                        {{ trans_choice('core::general.other', 1) }}
                                    @endif
                                </a>
                            </li>
                            <li class="list-group-item d-none">
                                <b>
                                    {{ trans_choice('client::general.marital_status', 1) }}
                                </b>
                                <a class="float-right">
                                    @if ($client->marital_status == 'single')
                                        {{ trans_choice('client::general.single', 1) }}
                                    @endif
                                    @if ($client->marital_status == 'married')
                                        {{ trans_choice('client::general.married', 1) }}
                                    @endif
                                    @if ($client->marital_status == 'divorced')
                                        {{ trans_choice('client::general.divorced', 1) }}
                                    @endif
                                    @if ($client->marital_status == 'widowed')
                                        {{ trans_choice('client::general.widowed', 1) }}
                                    @endif
                                    @if ($client->marital_status == 'other')
                                        {{ trans_choice('client::general.other', 1) }}
                                    @endif
                                    @if ($client->marital_status == 'unspecified')
                                        {{ trans_choice('core::general.unspecified', 1) }}
                                    @endif
                                </a>
                            </li>
                            <!-- <li class="list-group-item">
                                        <b>
                                            {{ trans_choice('core::general.zip', 1) }}
                                        </b>
                                        <a class="float-right">
                                            {{ $client->zip }}
                                        </a>
                                    </li> -->
                            <li class="list-group-item">
                                <b>
                                    {{ trans_choice('core::general.joined_date', 1) }}
                                </b>
                                <a class="float-right">
                                    {{ $client->created_date }}
                                </a>
                            </li>
                            @foreach ($custom_fields as $custom_field)
                                <?php
                                $field = custom_field_build_form_field($custom_field, $client->id);
                                ?>
                                <li class="list-group-item">
                                    <b>
                                        {{ $field['label'] }}
                                    </b>
                                    <a class="float-right">
                                        @if ($custom_field->type == 'checkbox')
                                            @foreach (explode(',', $field['current']) as $key)
                                                {{ $key }}<br>
                                            @endforeach
                                        @else
                                            {{ $field['current'] }}
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                            <li class="list-group-item">
                                <b>
                                    {{ trans_choice('core::general.activation_date', 1) }}
                                </b>
                                <a class="float-right">
                                    {{ $client->activation_date }}
                                </a>
                            </li>
                        </ul>
                        <div class="d-flex justify-content-center ">
                            @can('client.clients.activate')
                                <a href="#" data-toggle="modal"
                                    class="btn btn-primary btn-xs d-none  m-1 @if (Auth()->user()->eod_enable == 1) isDisabled @endif"
                                    data-target="#change_status_modal">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Change Status</span>
                                </a>
                            @endcan
                            @can('client.clients.edit')
                                <a href="{{ url('client/' . $client->id . '/edit') }}"
                                    class="btn btn-primary btn-xs  m-1 @if (Auth()->user()->eod_enable == 1) isDisabled @endif">
                                    <i class="fas fa-edit"></i>
                                    <span>{{ trans_choice('core::general.edit', 1) }}</span>
                                </a>

                                <a href="#" data-toggle="modal" data-target="#transfer_client_modal"
                                    class="btn btn-primary btn-xs m-1 d-none @if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                        class="fas fa-forward"></i>
                                    <span>{{ trans_choice('client::general.transfer', 1) }}</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">

                        <strong><i class="fas fa-map-marker-alt mr-1"></i> {{ trans_choice('core::general.address', 1) }}
                        </strong>

                        <p class="text-muted">
                            {{ $client->address }}<br>
                            @if (!empty($client->country))
                                {{ $client->country->name }}
                            @endif

                        </p>

                        <hr>

                        <strong><i class="far fa-file-alt mr-1"></i> {{ trans_choice('core::general.note', 2) }}</strong>

                        <p class="text-muted"> {{ $client->notes }}</p>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
            <!-- /.col -->
            <div class="col-md-9">
                <div class="card card-primary card-outline card-outline-tabs">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" href="#accounts" data-toggle="tab"
                                    aria-expanded="false">{{ trans_choice('client::general.account', 2) }}
                                </a>
                            </li>
                            @can('client.clients.identification.index')
                                <li class="nav-item d-none">
                                    <a class="nav-link" href="#client_identification" data-toggle="tab"
                                        aria-expanded="false">ព័ត៌មានដឹក</a>
                                </li>
                            @endcan
                            @can('client.clients.next_of_kin.index')
                                <li class="nav-item">
                                    <a class="nav-link " href="#client_next_of_kin" data-toggle="tab"
                                        aria-expanded="true">ព័ត៌មានសង្ខេប</a>
                                </li>
                            @endcan



                            @can('client.clients.index')
                                <li class="nav-item">
                                    <a class="nav-link" href="#login_details" data-toggle="tab"
                                        aria-expanded="false">{{ trans_choice('user::general.login', 1) }}
                                </li>
                            @endcan
                            @can('client.clients.files.index')
                                <li class="nav-item d-none">
                                    <a class="nav-link" href="#files" data-toggle="tab"
                                        aria-expanded="false">{{ trans_choice('client::general.file', 2) }}</a>
                                </li>
                            @endcan

                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="accounts">
                                @can('loan.loans.index')
                                    <h4>{{ trans_choice('loan::general.loan', 2) }}</h4>
                                    <table class="table  table-striped table-hover table-condensed" 
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>{{ trans_choice('core::general.id', 1) }}</th>
                                                <th style="white-space: nowrap;">  {{ trans_choice('core::general.date', 1) }}</th>
                                                <th style="white-space: nowrap;">View Detail</th>
                                                <th style="white-space: nowrap;">  {{ trans_choice('core::general.action', 1) }}</th>
                                            </tr>
                                            <?php 
                                                $i=1; 
                                            ?>
                                            @if(!empty($dataPayment))
                                            @foreach($dataPayment as $key)
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$key->submitted_on_date ?? ''}}</td>
                                                <td><li style="list-style-type: none;"><span><a href="{{ url('report_customer_pickup/'.$key->id) }}" style="color:#5298d1;font-style: italic;">Click Detail</a></span></span></li></td>
                                                <td>
                                                    <a href="{{ url('delivery/sendtotalagramCustomer/' . $key->id) }}"><i
                                                            class="fab fa-telegram"></i> </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @endif
                                        </thead>
                                    </table>
                                @endcan
                            </div>
                            @can('client.clients.identification.index')
                                <div class="tab-pane" id="client_identification">
                                    <div>
                                       
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ល.រ</th>
                                                    <th>លេខកូដ</th>
                                                    <th>{{ trans_choice('core::general.description', 1) }}</th>
                                                    <th>ទឹកប្រាក់</th>
                                                    <th>ប្រាក់ទទួលបាន</th>
                                                    <th>សកម្មភាព</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- <?php $i=1?>
                                                @foreach (getTransactionHistory($client->id) as $key)
                                                    <tr>
                                                        <td>{{$i++}}</td>
                                                        <td>
                                                            <span>{{$key->delivery_number}}</span>
                                                            <br>
                                                            <span>@if ($key->status == 'Dispatch')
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
                                                                class="badge badge-danger">ឥវ៉ានបានផ្ទេរទៅហាងងរួច</span>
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
                                                        </span>
                                                        </td>
                                                        <td><span>{{$key->zone_name_kh}}</span> (<span>{{$key->destination_phone}}</span>)<br>
                                                            <span>{{$key->update_status_date}}</span></td>
                                                        <td>
                                                            <span>@if ($key->currency_id == 1)
                                                                    $
                                                                @else
                                                                    ៛
                                                                @endif
                                                                {{ number_format($key->cod,$key->decimals) }}</span>
                                                            
                                                        </td>
                                                        <td>
                                                           
                                                            <span> {{getTotalInPOD($key->update_status_date,$key->id,"USD")}}</span><br><span> {{getTotalInPOD($key->update_status_date,$key->id,"KHR")}}</span>
                                                           
                                                        </td>
                                                        <td>
                                                           
                                                        <span> <a href="{{ url('delivery/' . $key->id . '/edit_delivery') }}" class="dropdown-item">
                                                            <i class="fas fa-edit"></i>
                                                        </a></span>
                                                    </td>
                                                    
                                                    </tr>
                                                @endforeach -->
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            @endcan
                            <!-- /.tab-pane -->
                            @can('client.clients.next_of_kin.index')
                                <!-- Date Filter Form -->
                        
                            <!-- Table -->
                            <div class="tab-pane" id="client_next_of_kin">

                                {{-- <form method="GET" action="{{ route('client.show', $client->id) }}" class="mb-3">
                                <input type="hidden" name="client_id" value="{{ $client->id }}">

                                <div class="row align-items-end filter-form-row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="start_date" class="form-label">ចាប់ពី:</label>
                                            <input type="text" id="start_date" name="start_date" class="form-control" value="{{ $start_date }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="end_date" class="form-label">ដល់:</label>
                                            <input type="text" id="end_date" name="end_date" class="form-control" value="{{ $end_date }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group" style="margin-top: 28px;">
                                            <button type="submit" class="btn btn-warning w-100 filter-btn">ស្វែងរក</button>
                                        </div>
                                    </div>

                                </div>

                            </form> --}}
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>កញ្ចប់សរុប</th>
                                            <th>កញ្ចប់ជោគជ័យ</th>
                                            <th>កញ្ចប់កំពុងដឹក</th>
                                            <th>កញ្ចប់បញ្ហា</th>
                                            <th>ត្រឡប់</th>
                                            <th>ក្នុងស្តុក</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ getHistoryTotalPackege($client->id, $start_date, $end_date) }}</td>
                                            <td>{{ getHistoryTotalCompletePackege($client->id, $start_date, $end_date) }}</td>
                                            <td>{{ getHistoryTotalDeliveryPackege($client->id, $start_date, $end_date) }}</td>
                                            <td>{{ getHistoryTotalCancelPackege($client->id, $start_date, $end_date) }}</td>
                                            <td>{{ getHistoryTotalReturnPackege($client->id, $start_date, $end_date) }}</td>
                                            <td>{{ getHistoryTotalInStcokPackege($client->id, $start_date, $end_date) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                            @endcan
                             <div class="tab-pane" id="login_details">
                                @can('client.clients.user.create')
                                    @if(count($users) < 1)
                                    <a href="{{ url('client/' . $client->id . '/user/create') }}"
                                        class="btn btn-info float-right mb-2 @if (Auth()->user()->eod_enable == 1) isDisabled @endif">{{ trans_choice('core::general.add', 1) }}{{ trans_choice('core::general.user', 1) }}</a>
                                    @endif
                                @endcan
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ trans_choice('core::general.name', 1) }}</th>
                                            <th>{{ trans_choice('core::general.email', 1) }}</th>
                                            <th>{{ trans_choice('core::general.phone', 1) }}</th>
                                            <th>{{trans_choice('user::general.password',1)}}</th>
                                            <th>{{ trans_choice('core::general.action', 1) }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $key)
                                           <tr>
                                         
                                                <td>{{ $key->first_name }}</td>
                                                <td>{{ $key->email }}</td>
                                                <td>{{ $key->phone }}</td>
                                                <td>{{ $key->phone }}</td>
                                                <td>
                                                    @can('client.clients.user.create')
                                                        <a href="{{ url('setting/user/' . $key->id . '/edit') }}"
                                                            class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                class="fas fa-edit"></i> </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @can('client.clients.files.index')
                                <div class="tab-pane" id="files">
                                    <div>
                                        @can('client.clients.files.index')
                                            <a href="{{ url('client/' . $client->id . '/file/create') }}"
                                                class="btn btn-info float-right mb-2 @if (Auth()->user()->eod_enable == 1) isDisabled @endif">{{ trans_choice('core::general.add', 1) }}{{ trans_choice('client::general.file', 1) }}</a>
                                        @endcan
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ trans_choice('core::general.name', 1) }}</th>
                                                    <th>{{ trans_choice('core::general.description', 1) }}</th>
                                                    <th>{{ trans_choice('core::general.action', 1) }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($client->files as $key)
                                                    <tr>
                                                        <td>{{ $key->name }}</td>
                                                        <td>{{ $key->description }}</td>
                                                        <td>
                                                            <a href="{{ asset('storage/uploads/clients/' . $key->link) }}"
                                                                target="_blank"
                                                                class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                    class="fa fa-download"></i> </a>
                                                            @can('client.clients.files.edit')
                                                                <a href="{{ url('client/file/' . $key->id . '/edit') }}"
                                                                    class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                        class="fas fa-edit"></i> </a>
                                                            @endcan
                                                            @can('client.clients.files.destroy')
                                                                <a href="{{ url('client/file/' . $key->id . '/destroy') }}"
                                                                    class="confirm @if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                        class="fas fa-trash"></i> </a>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endcan
                            @can('client.clients.files.index')
                                <div class="tab-pane" id="loan_collateral">
                                    @can('client.clients.files.index')
                                        <a href="{{ url('client/collateral/' . $client->id . '/create') }}"
                                            class="btn btn-info float-right m-2 @if (Auth()->user()->eod_enable == 1) isDisabled @endif">បន្ថែមទ្រព្យធានា</a>
                                    @endcan
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>ល.រ</th>
                                                <th style="white-space: nowrap;">ឈ្មោះឯកសារទ្រព្យបញ្ចាំ</th>
                                                <!-- <th>កាលបរិច្ឆេទចុះ</th>
                                                            <th>កាលបរិច្ឆេទផុតកំណុត</th> -->
                                                <th style="white-space: nowrap;">ម្ចាស់កម្មសិទ្ធ</th>
                                                <!-- <th>លេខទ្រព្យ</th> -->
                                                <th style="white-space: nowrap;">តម្លៃទ្រព្យបញ្ចាំ</th>
                                                <th style="white-space: nowrap;">បរិយាយ</th>
                                                <th style="white-space: nowrap;">សកម្មភាព</th>
                                                <!-- <th>បោះពុម្ព</th> -->

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($client_collateral as $k => $key)
                                                <tr>
                                                    <td>{{ $k + 1 }}</td>
                                                    <td>
                                                        @if (!empty($key->collateral_type))
                                                            {{ $key->collateral_type->name }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($key->collateral_owe == 'null')
                                                            {{ @$client->first_name }} {{ @$client->last_name }}
                                                        @else
                                                            {{ $key->collateral_owe }}
                                                        @endif
                                                    </td>

                                                    <td>{{ $key->property_hot_sale }}</td>
                                                    <td>{{ $key->description }}</td>
                                                    <td>

                                                        <a href="{{ url('client/collateral/' . $key->id . '/edit') }}"><i
                                                                class="fas fa-edit"></i> </a>

                                                        <a href="{{ url('client/collateral/' . $key->id . '/destroy') }}"
                                                            class="confirm"><em class="fas fa-trash"></em> </a>

                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                            @endcan
                            @can('loan.loans.guarantors.index')
                                <div class="tab-pane" id="loan_guarantors">
                                    @can('loan.loans.guarantors.create')
                                        <a href="{{ url('loan/' . $client->id . '/guarantor/create?from_client=1') }}"
                                            class="btn btn-info float-right m-2 @if (Auth()->user()->eod_enable == 1) isDisabled @endif">បន្ថែមអ្នកធានា</a>
                                    @endcan
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>{{ trans_choice('core::general.name', 1) }}</th>
                                                <th>ប្រភេទទំនាក់ទំនង</th>
                                                <th>{{ trans_choice('core::general.amount', 1) }}</th>
                                                <th>{{ trans_choice('core::general.action', 1) }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($client_gurantor as $key)
                                                <tr>
                                                    <td>
                                                        @if ($key->is_client == 1)
                                                            @if (!empty($key->client))
                                                                <a href="{{ url('client/' . $key->id . '/show') }}"
                                                                    class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif">
                                                                    {{ $key->client->first_name }}
                                                                    {{ $key->client->last_name }}
                                                                    ({{ $key->client->middle_name }})
                                                                </a>
                                                            @endif
                                                        @else
                                                            {{ $key->first_name }} {{ $key->last_name }}
                                                            ({{ $key->middle_name }} )
                                                        @endif
                                                    </td>
                                                    <td>{{ @$key->client_relationship->name }}</td>
                                                    <td>{{ number_format($key->guaranteed_amount, 2) }}</td>
                                                    <td>
                                                        @if ($key->is_client == 1)
                                                            <a href="{{ url('client/guarantor/' . $key->client_id . '/show') }}"
                                                                class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                    class="fas fa-eye"></i> </a>
                                                        @else
                                                            <a href="{{ url('client/guarantor/' . $key->id . '/show') }}"
                                                                class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                    class="fas fa-eye"></i> </a>
                                                        @endif
                                                        @can('loan.loans.guarantors.edit')
                                                            <a href="{{ url('client/guarantor/' . $key->id . '/edit') }}"
                                                                class="@if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                    class="fas fa-edit"></i> </a>
                                                        @endcan
                                                        @can('loan.loans.guarantors.destroy')
                                                            <a href="{{ url('client/guarantor/' . $key->id . '/destroy') }}"
                                                                class="confirm @if (Auth()->user()->eod_enable == 1) isDisabled @endif"><i
                                                                    class="fas fa-trash"></i> </a>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endcan

                        </div>
                    </div>

                </div>
            </div>
            <!-- /.col -->
        </div>
        <div class="modal fade in" id="change_status_modal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ trans_choice('client::general.change', 1) }}
                            {{ trans_choice('core::general.status', 1) }}</h4>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>×</span></button>
                    </div>
                    <form method="post" action="{{ url('client/' . $client->id . '/change_status') }}"
                        class="form-horizontal">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="status"
                                    class="control-label">{{ trans_choice('core::general.status', 1) }}</label>
                                <select class="form-control" name="status" id="status">
                                    <option value=""></option>
                                    <option value="pending" @if ($client->status == 'pending') selected @endif>
                                        {{ trans_choice('client::general.pending', 1) }}</option>
                                    <option value="active" @if ($client->status == 'active') selected @endif>
                                        {{ trans_choice('client::general.active', 1) }}</option>
                                    <option value="inactive" @if ($client->status == 'inactive') selected @endif>
                                        {{ trans_choice('client::general.inactive', 1) }}</option>
                                    <option value="closed" @if ($client->status == 'closed') selected @endif>
                                        {{ trans_choice('client::general.closed', 1) }}</option>
                                    <option value="deceased" @if ($client->status == 'deceased') selected @endif>
                                        {{ trans_choice('client::general.deceased', 1) }}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status_date"
                                    class="control-label">{{ trans_choice('core::general.date', 1) }}</label>
                                <input type="text" name="date" class="form-control date-picker"
                                    value="{{ date('Y-m-d') }}" required="" id="status_date">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default float-left" data-dismiss="modal">
                                {{ trans_choice('core::general.close', 1) }}
                            </button>
                            <button type="submit"
                                class="btn btn-primary float-right">{{ trans_choice('core::general.save', 1) }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')

    <script>

        flatpickr("#start_date", {
            dateFormat: "Y-m-d"
        });

        flatpickr("#end_date", {
            dateFormat: "Y-m-d"
        });
        $(document).ready(function() {
            $('#savings-data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{!! url('savings/get_savings?client_id=' . $client->id) !!}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    },
                    {
                        data: 'balance',
                        name: 'balance'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'savings_product',
                        name: 'savings_products.name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                "order": [
                    [0, "desc"]
                ],
                "language": {
                    "lengthMenu": "{{ trans('general.lengthMenu') }}",
                    "zeroRecords": "{{ trans('general.zeroRecords') }}",
                    "info": "{{ trans('general.info') }}",
                    "infoEmpty": "{{ trans('general.infoEmpty') }}",
                    "search": "{{ trans('general.search') }}",
                    "infoFiltered": "{{ trans('general.infoFiltered') }}",
                    "paginate": {
                        "first": "{{ trans('general.first') }}",
                        "last": "{{ trans('general.last') }}",
                        "next": "{{ trans('general.next') }}",
                        "previous": "{{ trans('general.previous') }}"
                    }
                },
                responsive: false,
                "autoWidth": false,
                "drawCallback": function(settings) {
                    $('.confirm').on('click', function(e) {
                        e.preventDefault();
                        var href = $(this).attr('href');
                        swal({
                            title: 'Are you sure?',
                            text: '',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ok',
                            cancelButtonText: 'Cancel'
                        }).then(function() {
                            window.location = href;
                        })
                    });
                }
            });
            $('#loan-data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{!! url('loan/get_loans?client_id=' . $client->id) !!}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'principal',
                        name: 'principal'
                    },
                    // {data: 'balance', name: 'balance', orderable: false},
                    {
                        data: 'disbursed_on_date',
                        name: 'disbursed_on_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'loan_product',
                        name: 'loan_products.name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                "order": [
                    [0, "desc"]
                ],
                "language": {
                    "lengthMenu": "{{ trans('general.lengthMenu') }}",
                    "zeroRecords": "{{ trans('general.zeroRecords') }}",
                    "info": "{{ trans('general.info') }}",
                    "infoEmpty": "{{ trans('general.infoEmpty') }}",
                    "search": "{{ trans('general.search') }}",
                    "infoFiltered": "{{ trans('general.infoFiltered') }}",
                    "paginate": {
                        "first": "{{ trans('general.first') }}",
                        "last": "{{ trans('general.last') }}",
                        "next": "{{ trans('general.next') }}",
                        "previous": "{{ trans('general.previous') }}"
                    }
                },
                responsive: false,
                "drawCallback": function(settings) {
                    $('.confirm').on('click', function(e) {
                        e.preventDefault();
                        var href = $(this).attr('href');
                        swal({
                            title: 'Are you sure?',
                            text: '',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ok',
                            cancelButtonText: 'Cancel'
                        }).then(function() {
                            window.location = href;
                        })
                    });
                }
            });
        })
    </script>

@endsection
