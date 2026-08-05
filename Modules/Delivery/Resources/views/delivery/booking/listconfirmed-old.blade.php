@extends('core::layouts.master')
@section('title')
    {{ trans_choice('delivery::general.booking_list', 2) }}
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

        .pickup-modal-trigger {
            border: none !important;
            background: transparent;
            box-shadow: none !important;
            outline: none !important;
            padding: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pickup-modal-trigger:focus,
        .pickup-modal-trigger:active {
            border: none !important;
            box-shadow: none !important;
            outline: none !important;
        }

        /* Disable vue-select dropdown fade only inside pickup modal */
        .pickup-assign-modal .vs__fade-enter-active,
        .pickup-assign-modal .vs__fade-leave-active {
            transition: none !important;
        }

        .pickup-assign-modal .vs__fade-enter,
        .pickup-assign-modal .vs__fade-leave-to {
            opacity: 1 !important;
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
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ trans_choice('delivery::general.booking_list', 2) }}
                                <a href="#" onclick="window.history.back()" style="color:#007bff"
                                    class="btn-sm d-none d-sm-inline-flex">
                                    <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                                </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content" id="booking-list-app">
         <div class="card">
            <div class="card-body">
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
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label class="control-label" for="start_date">{{ trans_choice('delivery::general.enty_date', 2) }}</label>
                                <flat-pickr 
                                    value="{{$start_date}}"
                                    class="form-control input-sm @error('start_date') is-invalid @enderror"
                                    name="start_date" 
                                    id="start_date" 
                                    required
                                    @on-change="disableEndDate"
                                >
                                </flat-pickr>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="end_date">{{ trans_choice('delivery::general.booking_date', 2) }}</label>
                                <flat-pickr 
                                    value="{{$end_date}}"
                                    class="form-control input-sm @error('end_date') is-invalid @enderror"
                                    name="end_date" 
                                    id="end_date" 
                                    required
                                    @on-change="disableStartDate"
                                >
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3 d-none">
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
                         <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="client_id">{{ trans_choice('delivery::general.customer', 1) }}</label>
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
                    </div>
                    <div class="row">
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label class="control-label" for="status">{{ trans_choice('loan::general.status', 1) }}</label>
                                 <v-select 
                                    label="names" 
                                    :options="statuses" 
                                    :reduce="status => status.id"
                                    v-model="status"
                                    :clearable="true"      
                                    @input="submitForm">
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
                        <div class="col-md-2">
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
                            <form class="form-inline ml-0 ml-md-3" action="{{ Request::url() }}">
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
                     <table id="data-table" class="table table-striped table-condensed table-hover">
                        <thead>
                            <tr>
                                 <th>{{ trans_choice('core::general.action', 1) }}</th>
                                <th>
                                    <span>{{ trans_choice('core::general.id', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.date', 1) }}</span>
                                </th>
                                 <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.customer', 1) }}</span>
                                </th>
                               
                               
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.booking_qty', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.pick_up_qty', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('core::general.status', 1) }}</span>
                                </th>
                                 <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.image', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.receive_by', 1) }}</span>
                                </th>
                                <!-- <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.receive_date', 1) }}</span>
                                </th> -->
                                 <!-- <th style="white-space: nowrap;width:100px">
                                    <span>{{ trans_choice('delivery::general.location', 1) }}</span>
                                </th> -->
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.note', 1) }}</span>
                                </th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key)
                                <tr>
                                      <td>
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-default dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#cancelBookingModal{{ $key->id }}">
                                                    <i class="fas fa-ban text-danger"></i>
                                                    <span>បោះបង់ </span>
                                                </a>
                                            </div>
                                            <div class="modal fade" id="cancelBookingModal{{ $key->id }}" tabindex="-1" role="dialog" aria-labelledby="cancelBookingModalLabel{{ $key->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="cancelBookingModalLabel{{ $key->id }}">បោះបង់ការកក់</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            តើអ្នកប្រាកដថាចង់បោះបង់ការកក់នេះទេ?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">បិទ</button>
                                                            <a href="{{ url('booking/' . $key->id . '/cancel') }}" class="btn btn-danger btn-sm">យល់ព្រមបោះបង់</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span>{{ ($data->firstItem() ?? 1) + $loop->index }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">
                                            {{Date('Y-m-d h:i A',strtotime($key->booking_date_time)) }}
                                        </span>
                                        <br/>
                                         @php
                                            $value = trim((string) $key->address);

                                            $isUrl = filter_var($value, FILTER_VALIDATE_URL);

                                            // If it's a URL (maps.app.goo.gl or google.com/maps), use it as-is
                                            // Otherwise treat it as an address/code and build a maps query

                                            $mapUrl = $isUrl
                                                ? $value
                                                : 'https://www.google.com/maps?q=' . urlencode($value);
                                            @endphp

                                        <a target="_blank" rel="noopener noreferrer" href="{{ $mapUrl }}">
                                            <span style="color:blue"><i class="fas fa-map-marker-alt mr-1"></i> Click Here</span>
                                        </a>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->client }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->qty_package }}</span>
                                    </td>
                                     <td>
                                        <span style="white-space: nowrap;">{{ $key->real_package }}</span>
                                    </td>
                                    
                                    <td>
                                        @if($key->status == 'confirmed')
                                            <span
                                                class="badge badge-success">បានទទួល</span>
                                        @elseif ($key->status == 'pending')
                                            <span
                                                class="badge badge-info">កំពុងកំណើរការ</span>
                                        @elseif ($key->status == 'booked')
                                            <span
                                                class="badge badge-warning">បានកក់</span>
                                        @elseif ($key->status == 'closed')
                                            <span
                                                class="badge badge-danger">closed</span> 
                                        @elseif ($key->status == 'cancelled')
                                            <span
                                                class="badge badge-danger">បានបោះបង់</span>
                                        @endif
                                    </td>
                                      <td class="text-center">
                                       @php
    
                                            $allDeliveries = \Modules\Delivery\Entities\Delivery::where('booking_id', $key->id)->get();

                                        @endphp

                                        @if($allDeliveries->count() > 0)
                                            {{-- ប៊ូតុងសម្រាប់ចុចបើក Modal (បង្ហាញក្នុងតារាងតែ ១ គត់) --}}
                                            <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" data-toggle="modal" data-target="#deliveryModal{{ $key->id }}">
                                                <i class="fas fa-images mr-1"></i> មើលរូបភាព ({{ $allDeliveries->count() }})
                                            </button>

                                            {{-- Modal Structure --}}
                                            <div class="modal fade" id="deliveryModal{{ $key->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                                    <div class="modal-content border-0 shadow-lg">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title"><i class="fas fa-truck mr-2"></i>ព័ត៌មានដឹកជញ្ជូន (Booking: {{ $key->client }})</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                                        </div>
                                                        
                                                        <form action="{{ route('delivery.update_pickup') }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body bg-light" style="max-height: 75vh; overflow-y: auto;">
                                                                <div class="row">
                                                                    @foreach ($allDeliveries as $index => $item)
                                                                        @php
                                                                            $images = json_decode($item->images, true); 
                                                                            $imageName = (is_array($images) && count($images) > 0) ? $images[0] : $item->images;
                                                                            $cleanPath = ltrim($imageName, '/');
                                                                            $imgUrl = !empty($imageName) ? asset('storage/uploads/clients/' . $cleanPath) : asset('images/no-image.png');
                                                                        @endphp
                                                                        <div class="col-lg-6 mb-4">
                                                                            <div class="card h-100 border-0 shadow-sm">
                                                                                <div class="card-header bg-white font-weight-bold d-flex justify-content-between">
                                                                                    <span>Delivery Number  {{ $item->delivery_number }}</span>
                                                                                   
                                                                                    <input type="hidden" name="deliveries[{{ $index }}][id]" value="{{ $item->id }}">
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <div class="row">
                                                                                       <div class="col-sm-7 text-center">
                                                                                            <a href="{{ $imgUrl }}" target="_blank">
                                                                                                <img src="{{ $imgUrl }}" class="img-fluid rounded border shadow-sm" 
                                                                                                    style="height: 350px; width: 100%; object-fit: contain; background-color: #f8f9fa;">
                                                                                            </a>
                                                                                        </div>
                                                                                        <div class="col-sm-5">
                                                                                            <div class="form-group mb-2">
                                                                                                    <v-select 
                                                                                                        label="name" 
                                                                                                        :options="zone"
                                                                                                        :reduce="zone => zone.id"
                                                                                                        v-model="zone_id_modal[{{ $item->id }}]"
                                                                                                        :select-on-tab="true"
                                                                                                        placeholder="ជ្រើសរើសតំបន់"
                                                                                                    >
                                                                                                        <template #search="{attributes, events}">
                                                                                                            <input
                                                                                                                autocomplete="off"
                                                                                                                class="vs__search"
                                                                                                                v-bind="attributes"
                                                                                                                v-on="events"  
                                                                                                            />
                                                                                                        </template>
                                                                                                    </v-select>
                                                                                                    <input type="hidden" :name="'deliveries[' + {{ $index }} + '][zone_id]'" 
                                                                                                        :value="zone_id_modal[{{ $item->id }}]">
                                                                                                    @error('zone_id')
                                                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                                                            <strong>{{ $message }}</strong>
                                                                                                        </span>
                                                                                                    @enderror
                                                                                                 
                                                                                            </div>
                                                                                            <div class="form-group mb-2">
                                                                                                    <v-select 
                                                                                                        label="name" 
                                                                                                        :options="currencies"
                                                                                                        :reduce="currency => currency.id"
                                                                                                        v-model="currency_id_modal[{{ $item->id }}]"
                                                                                                        :clearable="false"
                                                                                                        placeholder="ជ្រើសរើសរូបិយប័ណ្ណ"
                                                                                                    >
                                                                                                        <template #search="{attributes, events}">
                                                                                                            <input
                                                                                                                autocomplete="off"
                                                                                                                class="vs__search"
                                                                                                                v-bind="attributes"
                                                                                                                v-on="events"  
                                                                                                            />
                                                                                                        </template>
                                                                                                    </v-select>
                                                                                                    
                                                                                                    <input type="hidden" :name="'deliveries[' + {{ $index }} + '][currency_id]'" 
                                                                                                        :value="currency_id_modal[{{ $item->id }}]">
                                                                                                    
                                                                                                    @error('currency_id')
                                                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                                                            <strong>{{ $message }}</strong>
                                                                                                        </span>
                                                                                                    @enderror
                                                                                            </div>
                                                                                              <div class="form-group mb-2">
                                                                                                    <input type="text" 
                                                                                                        name="deliveries[{{ $index }}][cod_amount]" 
                                                                                                        v-model="cod_amount_modal[{{ $item->id }}]"
                                                                                                        class="form-control form-control-sm" 
                                                                                                        placeholder="បញ្ចូលទឹកប្រាក់">
                                                                                                </div>

                                                                                                <div class="form-group mb-2">
                                                                                                    <input type="text" 
                                                                                                        name="deliveries[{{ $index }}][destination_phone]" 
                                                                                                        v-model="phone_modal[{{ $item->id }}]"
                                                                                                        class="form-control form-control-sm" 
                                                                                                        placeholder="បញ្ចូលេខអ្នកទទួល">
                                                                                                </div>

                                                                                                <div class="form-group mb-2">
                                                                                                    <input type="text" 
                                                                                                        name="deliveries[{{ $index }}][service_fee]" 
                                                                                                        v-model="service_fee_modal[{{ $item->id }}]"
                                                                                                        class="form-control form-control-sm" 
                                                                                                        placeholder="បញ្ចូលសេវាដឹក">
                                                                                                </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer bg-white">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">បោះបង់</button>
                                                                <button type="submit" class="btn btn-primary px-4 shadow-sm">រក្សាទុក</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">គ្មានទិន្នន័យរូបភាព</span>
                                        @endif
                                    </td>
                                     <td style="width:15%; min-width:220px;">
                                        <div class="form-group mb-0">
                                            <button
                                                type="button"
                                                class="pickup-modal-trigger"
                                                @click.prevent="openPickupModal({{ $key->id }}, {{ $loop->index }})">
                                                <span v-if="pickup_by_id[{{ $loop->index }}]" class="pickup-modal-trigger__text" v-text="pickupDisplayName({{ $loop->index }})"></span>
                                                <span v-else class="pickup-modal-trigger__text">
                                                    {{ !empty($key->acceptbooking_by) ? $key->acceptbooking_by : 'Assign អ្នក pickup' }}
                                                </span>
                                                <i class="fas fa-edit pickup-modal-trigger__icon" aria-hidden="true"></i>
                                            </button>
                                            <input type="hidden" name="id_booking" v-model="pickup_by_id[{{ $loop->index }}]">

                                            <div class="modal fade pickup-assign-modal" id="pickupByModal{{ $key->id }}" tabindex="-1" aria-labelledby="pickupByModalLabel{{ $key->id }}" aria-hidden="true" data-backdrop="static" data-keyboard="false" data-bs-backdrop="static" data-bs-keyboard="false">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title pickup-modal-title" id="pickupByModalLabel{{ $key->id }}">អ្នក Pickup </h5>
                                                        </div>
                                                        <input type="hidden" name="id_booking" value="{{ $key->id }}">
                                                        <div class="modal-body">
                                                            <v-select
                                                                label="name"
                                                                :options="users"
                                                                :reduce="user => user.id"
                                                                placeholder="--សូមធ្វើការAssign អ្នក Pickup--"
                                                                name="pickup_by_id[]"
                                                                v-model="pickup_by_id_draft[{{ $loop->index }}]">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                        autocomplete="off"
                                                                        class="vs__search @error('pickup_by_id') is-invalid @enderror"
                                                                        v-bind="attributes"
                                                                        v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>

                                                            @error('pickup_by_id')
                                                                <span class="invalid-feedback d-block" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-danger btn-sm" @click.prevent="closePickupModal({{ $key->id }})">បោះបង់</button>
                                                            <button type="button" class="btn btn-success btn-sm" @click.prevent="confirmPickupSelection({{ $key->id }}, {{ $loop->index }})">យល់ព្រម</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="badge badge-success">{{$key->end_time ? \Illuminate\Support\Carbon::parse($key->end_time)->format('Y-m-d h:i A') : ''}}</span>
                                    </td>
                                    <td><span style="white-space: nowrap;">{{ $key->noted }}</span></td>
                                  
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
        
    </section>
    <style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
        .thumb-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            cursor: pointer;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-right: 5px;
            transition: transform 0.2s;
        }
        .thumb-img:hover {
            transform: scale(1.1);
            border-color: #aaa;
        }
        
  
       .image-preview-wrapper {
            position: relative;
            display: inline-block;
            z-index: 1000; /* ensure wrapper is above normal elements */
        }
        .thumbnail-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
        }
        /* Hidden by default */
        .preview-popup {
            position: fixed;
            top: 150px; /* adjust so it shows just above thumbnail */
            left: 450px; /* shift to the right so it doesn’t overlap */
            display: none;
            z-index: 9999; /* 🔥 ensure it's above modals, tables, etc */
            padding: 0;
            background: white;
            /* border: 1px solid #ddd; */
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            /* border-radius: 6px; */
        }

        /* Show on hover */
        .image-preview-wrapper:hover .preview-popup {
            display: block;
        }

        .preview-popup img {
            width: 300px;
            height: auto;
            max-height: 300px;
            object-fit: contain;
            /* border-radius: 6px; */
        }
        .sidebar-menu .nav-link {
                    color: #333;
                    padding: 6px 12px;
                    border-radius: 4px;
                    transition: background 0.2s ease;
                }
        .sidebar-menu .nav-link:hover {
            background-color: #f0f0f0;
            text-decoration: none;
        }
        .sidebar-menu .nav-link.active {
            background-color: #007bff;
            color: #fff !important;
            font-weight: bold;
        }
        </style>
@endsection
@section('scripts')

<script>
    var app = new Vue({
        el: "#booking-list-app",
        data: {
            selectAll: false,
            selectedRecords: [],
            users: typeof users !== 'undefined' ? users : [],
            pickup_by_id: [],
            pickup_by_id_draft: [],
            client_id: Number("{{ old('client_id', @$client_id) }}") || null,
            zone_id_modal: {},
            currency_id_modal: {},
            cod_amount_modal: {},
            phone_modal: {},
            service_fee_modal: {},
            zone: @json($zone),
            currencies: @json($currencies),
            clients: @json($clients)
            
        },

        mounted() {
            @if(isset($allDeliveries) && count($allDeliveries) > 0)
                @foreach($allDeliveries as $item)
                    // ប្រើ json_encode ដើម្បីឱ្យ PHP បោះតម្លៃទៅជា NULL (JS type) ពិតប្រាកដ
                    this.$set(this.zone_id_modal, {{ $item->id }}, {{ $item->zone_id ? (int)$item->zone_id : 'null' }});
                    this.$set(this.currency_id_modal, {{ $item->id }}, {{ $item->currency_id ?? 'null' }});
                    this.$set(this.cod_amount_modal, {{ $item->id }}, "{{ $item->cod?? '' }}");
                    this.$set(this.phone_modal, {{ $item->id }}, "{{ $item->destination_phone ?? '' }}");
                    @php 
                        $clientId = $item->client_id ?? ($item->booking->client_id ?? 'null'); 
                        $fee = $item->service_fee ?? 0;
                    @endphp

                    var tempClientId_{{ $item->id }} = {{ $clientId }};
                    var tempFee_{{ $item->id }} = "{{ $fee }}";

                
                    if ((tempFee_{{ $item->id }} == "" || tempFee_{{ $item->id }} == 0) && tempClientId_{{ $item->id }} != null) {
                        this.setServiceFeeByClient({{ $item->id }}, tempClientId_{{ $item->id }});
                    } else {
                        this.$set(this.service_fee_modal, {{ $item->id }}, tempFee_{{ $item->id }});
                    }
                @endforeach
            @endif 
        },
        methods: {

        setServiceFeeByClient(deliveryId, clientId) {
                // ស្វែងរក Client ក្នុង Array clients
                const client = this.clients.find(c => c.id == clientId);
                
                if (client && client.service_fee) {
                    // បាញ់តម្លៃសេវាចូលទៅតាម Delivery ID ជាក់លាក់
                    this.$set(this.service_fee_modal, deliveryId, client.service_fee);
                } else {
                    // បើរកមិនឃើញ ឬមិនទាន់មានតម្លៃ ឱ្យវាស្មើ ០ ឬទុកទទេ
                    this.$set(this.service_fee_modal, deliveryId, 0);
                }
            },
            initializePickupSelectionsFromServer() {
                const rows = (typeof window.data !== 'undefined' && window.data && Array.isArray(window.data.data))
                    ? window.data.data
                    : [];

                rows.forEach((row, index) => {
                    if (row && row.pickup_id) {
                        this.$set(this.pickup_by_id, index, row.pickup_id);
                    }
                });
            },
            openPickupModal(id, index) {
                this.$set(this.pickup_by_id_draft, index, typeof this.pickup_by_id[index] !== 'undefined' ? this.pickup_by_id[index] : null);
                const modalId = `pickupByModal${id}`;
                const el = document.getElementById(modalId);
                if (!el) return;

                if (window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(el, {
                        backdrop: 'static',
                        keyboard: false
                    }).show();
                    return;
                }

                if (window.jQuery && typeof window.jQuery(el).modal === 'function') {
                    window.jQuery(el).modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                }
            },
            confirmPickupSelection(id, index) {
                const selectedId = typeof this.pickup_by_id_draft[index] !== 'undefined'
                    ? this.pickup_by_id_draft[index]
                    : null;

                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ url('booking/store_pickup') }}";
                form.style.display = 'none';

                const fields = [
                    { name: '_token', value: '{{ csrf_token() }}' },
                    { name: 'booking_id', value: id },
                    { name: 'pickup_id', value: (selectedId === null || selectedId === undefined) ? '' : selectedId }
                ];

                fields.forEach((field) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = field.name;
                    input.value = field.value;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
            },
            closePickupModal(id) {
                const modalId = `pickupByModal${id}`;
                const el = document.getElementById(modalId);
                if (!el) return;

                if (window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(el).hide();
                    return;
                }

                if (window.jQuery && typeof window.jQuery(el).modal === 'function') {
                    window.jQuery(el).modal('hide');
                }
            },
            pickupDisplayName(index) {
                const selectedId = this.pickup_by_id[index];
                if (!selectedId) {
                    return '';
                }

                const selectedUser = (this.users || []).find(user => String(user.id) === String(selectedId));
                return selectedUser ? selectedUser.name : '';
            },
                           
        }
    });
</script>
@endsection
