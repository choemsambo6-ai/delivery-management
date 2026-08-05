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

        .modal-xxl {
            max-width: 95%;
            max-height: 95%;
        }
        .modal-xxl-height {
            height: 90vh;
        }

        .modal-xxl-height .modal-content {
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }

        .delivery-image-modal .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .delivery-image-modal .modal-footer {
            flex-shrink: 0;
            position: sticky;
            bottom: 0;
            z-index: 2;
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
                        

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="end_date">{{ trans_choice('delivery::general.booking_date', 2) }}</label>
                                <flat-pickr 
                                    value="{{$end_date}}"
                                    class="form-control input-sm @error('end_date') is-invalid @enderror"
                                    name="end_date" 
                                    id="end_date" 
                                    required
                                   
                                >
                                </flat-pickr>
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
                                            {{ Date('Y-m-d h:i A',strtotime($key->booking_date_time)) }}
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
                                         <br>
                                        <span style="white-space: nowrap;font-size:11px;color:#007bff"> Booking Date : {{ $key->booking_date }}</span>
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
                                                    $allDeliveries = \Modules\Delivery\Entities\Delivery::with('AutoFee') 
                                                                        ->where('booking_id', $key->id)
                                                                        ->get();
                                                                        ///dd($allDeliveries);
                                                         
                                                                                                                @endphp
                                                @if($allDeliveries->count() > 0)
                                                    <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" 
                                                            @click='openImageModal({!! $allDeliveries->toJson() !!}, {{ $key->id }})'>
                                                        <i class="fas fa-images mr-1"></i> មើលរូបភាព ({{ $allDeliveries->count() }})
                                                    </button>
                                                    <div class="modal fade delivery-image-modal" id="deliveryModal{{ $key->id }}" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
                                                        <div class="modal-dialog modal-xxl modal-dialog-centered modal-xxl-height">
                                                            <div class="modal-content border-0 shadow-lg">
                                                                <div class="modal-header bg-primary text-white">
                                                                    <h5 class="modal-title">
                                                                        <i class="fas fa-truck mr-2"></i> បញ្ចូលទិន្នន័យដឹកជញ្ជូន 
                                                                        <span v-if="selectedItem" class="badge badge-light ml-2">@{{ currentIndex + 1 }} / @{{ allDeliveries.length }}</span>
                                                                    </h5>
                                                                    {{-- <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button> --}}
                                                                </div>
                                                                <div class="modal-body bg-light" style="min-height: 550px;">
                                                                    <div v-if="!selectedItem" class="row">
                                                                        <div v-for="(item, index) in allDeliveries" :key="index" class="col-md-3 mb-3">
                                                                            <div class="card h-100 shadow-sm border-0 pointer-cursor" 
                                                                                @click="selectImage(item, index)"
                                                                                :class="{'border-success-active': item.is_done == 1 || item.is_done == true}">
                                                                                
                                                                                <img :src="getImageUrl(item.images)" class="card-img-top" style="height: 150px; object-fit: cover;">
                                                                                
                                                                                <div class="card-body p-2 text-center">
                                                                                    <small class="font-weight-bold">@{{ item.delivery_number }}</small>
                                                                                    
                                                                                    <div v-if="item.is_done == 1 || item.is_done == true || item.status === 'Dispatch'" class="text-success small font-weight-bold">
                                                                                        <i class="fas fa-check-circle"></i> រួចរាល់
                                                                                    </div>
                                                                                    {{-- <div v-else class="text-muted small">
                                                                                        <i class="far fa-clock"></i> កំពុងរង់ចាំ
                                                                                    </div> --}}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    

                                                                    <div v-if="selectedItem" class="row animated fadeIn">
                                                                        <div class="col-lg-9 text-center">
                                                                            <img :src="getImageUrl(selectedItem.images)" class="img-fluid rounded shadow border" style="max-height: 600px; background: #fff;">
                                                                        </div>

                                                                        <div class="col-lg-3">
                                                                            <div class="card border-0 shadow-sm p-4 h-100">
                                                                                <h5 class="text-primary mb-3"><i class="fas fa-edit"></i> បំពេញព័ត៌មាន @{{ selectedItem.delivery_number }}</h5>
                                                                                    <div class="form-group">
                                                                                      <label class="font-weight-bold d-block text-left">លេខ Barcode <span class="text-danger">*</span></label>
                                                                                        <input type="text" 
                                                                                            v-model="form.qrcode_number" 
                                                                                            class="form-control" 
                                                                                            :class="{ 'is-invalid': (!form.qrcode_number && submitted) || isDuplicate }"
                                                                                            @input="checkDuplicateBarcode"
                                                                                            placeholder="បញ្ចូលលេខBarcode">
                                                                                            
                                                                                        <div v-if="!form.qrcode_number && submitted" class="text-danger small">
                                                                                            សូមបញ្ចូលលេខ Barcode!
                                                                                        </div>

                                                                                        <div v-if="isDuplicate" class="text-danger small">
                                                                                            លេខ Barcode នេះមានក្នុងប្រព័ន្ធរួចហើយ មិនអាចបញ្ចូលស្ទួនបានទេ!
                                                                                        </div>
                                                                                        <div v-if="isNotFoundInStock" class="text-danger small">
                                                                                            លេខ Barcode នេះមិនមានក្នុងប្រព័ន្ធឡើយ!
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="form-group">
                                                                                            <label class="font-weight-bold d-block text-left">តំបន់ដឹកជញ្ជូន <span class="text-danger">*</span></label>
                                                                                            <v-select 
                                                                                                label="name" 
                                                                                                :options="zone" 
                                                                                                :reduce="z => z.id" 
                                                                                                v-model="form.zone_id" 
                                                                                                placeholder="ជ្រើសរើសតំបន់"
                                                                                                :class="{ 'is-invalid': !form.zone_id && submitted }"
                                                                                            ></v-select>
                                                                                            <div v-if="!form.zone_id && submitted" class="text-danger small">សូមជ្រើសរើសតំបន់!</div>
                                                                                    </div>
                                                                                <div class="row">
                                                                                    <div class="col-md-5">
                                                                                        <div class="form-group">
                                                                                            <label class="font-weight-bold d-block text-left">រូបិយប័ណ្ណ</label>
                                                                                            <v-select label="name" :options="currencies" :reduce="c => c.id" v-model="form.currency_id" :clearable="false"></v-select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-7">
                                                                                        <div class="form-group">
                                                                                            <label class="font-weight-bold d-block text-left">ទឹកប្រាក់ COD</label>
                                                                                            <input type="number" v-model="form.cod_amount" class="form-control" 
                                                                                            @focus="clearZero"
                                                                                            @blur="handleBlur"
                                                                                            placeholder="0.00">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                        <label class="font-weight-bold d-block text-left">លេខទូរស័ព្ទអ្នកទទួល <span class="text-danger">*</span></label>
                                                                                        <input type="text" 
                                                                                            v-model="form.phone" 
                                                                                            class="form-control" 
                                                                                            :class="{ 'is-invalid': !form.phone && submitted }"
                                                                                            placeholder="បញ្ចូលលេខទូរស័ព្ទ"
                                                                                        >
                                                                                        <div v-if="!form.phone && submitted" class="text-danger small">សូមបញ្ចូលលេខទូរស័ព្ទ!</div>
                                                                                </div>
                                                                               <div class="form-group">
                                                                                    <label class="font-weight-bold d-block text-left">សេវាដឹកជញ្ជូន</label>
                                                                                    <input type="number" 
                                                                                        v-model="form.service_fee" 
                                                                                        class="form-control" 
                                                                                        placeholder="0.00">
                                                                                </div>
                                                                                <div class="mt-auto d-flex justify-content-between">
                                                                                    <button class="btn btn-secondary" @click="selectedItem = null"><i class="fas fa-arrow-left"></i> ត្រឡប់</button>
                                                                                    <button class="btn btn-success px-4" @click="submitSingle" :disabled="loading">
                                                                                        <span v-if="loading">រក្សាទុក</span>
                                                                                        <span v-else>រក្សាទុក </span>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer bg-white" v-if="!selectedItem">
                                                                            <button type="button" class="btn btn-outline-danger shadow-sm" @click="refreshPage">
                                                                                <i class="fas fa-times mr-1"></i>Closed
                                                                            </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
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
            isDuplicate: false,
            isNotFoundInStock:false,
            clients:clients,
            selectedRecords: [],
            users: typeof users !== 'undefined' ? users : [],
            pickup_by_id: [],
            pickup_by_id_draft: [],
            client_id: Number("{{ old('client_id', @$client_id) }}") || null,
            allDeliveries: [],
            selectedItem: null,
            currentIndex: 0,
            loading: false,
            zone: @json($zone),
            currencies: @json($currencies),
            submitted: false, // ប្រើសម្រាប់ឆែក Required ពេលចុច Submit
            form: {
                id: null,
                zone_id: null,
                currency_id: 1, 
                cod_amount: '',
                phone: '',
                qrcode_number:'',
                service_fee: ''
            }
        },
        methods: {
            clearZero() {
                // បើតម្លៃក្នុង input ស្មើ 0 ឱ្យវាទៅជាទទេ (null ឬ empty string)
                if (this.form.cod_amount == 0) {
                    this.form.cod_amount = '';
                }
            },
            handleBlur() {
                // បើអ្នកប្រើប្រាស់ Click ចេញក្រៅវិញដោយមិនបានវាយលេខអ្វីសោះ ឱ្យវាដាក់ 0 វិញ
                if (this.form.cod_amount === '' || this.form.cod_amount === null) {
                    this.form.cod_amount = 0;
                }
            },
           async checkDuplicateBarcode() {
                if (this.form.qrcode_number.length > 0) {
                    try {
                        const response = await axios.get(`/booking/check-qrcode/${this.form.qrcode_number}`);
                        
                        // ១. កំណត់តម្លៃស្ទួន (Logic ចាស់)
                        this.isDuplicate = response.data.isDuplicate;
                        this.isNotFoundInStock = !response.data.isValid;

                    } catch (error) {
                        console.error("Error:", error);
                    }
                } else {
                    this.isDuplicate = false;
                    this.isNotFoundInStock = false;
                }
            },
            refreshPage() {
                $('.modal').modal('hide');
                window.location.reload();
            },
            openImageModal(deliveries, bookingId) {
                this.allDeliveries = deliveries.map(d => ({ ...d, is_done: false }));
                this.selectedItem = null;
                $('#deliveryModal' + bookingId).modal('show');
            },
            getImageUrl(imagesData) {
            try {
                // 1. Handle null/undefined first
                if (!imagesData) return '/images/no-image.png';

                let images = imagesData;

                // 2. Safely parse ONLY if it looks like a JSON array/object string
                if (typeof imagesData === 'string' && (imagesData.startsWith('[') || imagesData.startsWith('{'))) {
                    try {
                        images = JSON.parse(imagesData);
                    } catch (e) {
                        // If parsing fails, treat it as a plain string filename
                        images = imagesData;
                    }
                }

                // 3. Extract the filename (handle Array vs String vs Object)
                let name = images;
                if (Array.isArray(images)) {
                    name = images[0];
                } else if (images !== null && typeof images === 'object') {
                    // In case your DB returns objects like { url: 'image.jpg' }
                    name = images.url || images.name || Object.values(images)[0];
                }

                // 4. Return formatted path or fallback
                // Check that 'name' is actually a string before calling .replace()
                if (name && typeof name === 'string') {
                    return '/storage/uploads/clients/' + name.replace(/^\//, '');
                }
                return '/images/no-image.png';

            } catch (e) {
                console.error("Image helper error:", e);
                return '/images/no-image.png';
            }
        },
        selectImage(item, index) {
            this.currentIndex = index;
            this.selectedItem = item;
            this.form.id = item.id;
            this.form.zone_id = item.zone_id || null;
            this.form.currency_id = item.currency_id || 1;
            this.form.cod_amount = item.cod || '';
            this.form.phone = item.destination_phone || '';
            this.form.qrcode_number = item.qrcode_number || '';
            let clientData = item.auto_fee || item.AutoFee;
            if (clientData) {
                this.form.service_fee = clientData.service_fee || 0;
            } else {
                this.form.service_fee = 0;
                console.warn("រកមិនឃើញ Relation AutoFee ក្នុង Item នេះទេ!");
            }
        },
        submitSingle() {
            this.submitted = true;
            if (this.isDuplicate || !this.form.qrcode_number) {
                    return; 
                }
            if (!this.form.zone_id || !this.form.phone || !this.form.qrcode_number) {
                return; 
            }
            if (this.loading) return;
            this.loading = true;

            axios.post("{{ route('delivery.update_pickup') }}", this.form)
                .then(response => {
                   this.allDeliveries[this.currentIndex].is_done = true;
                    if (this.currentIndex < this.allDeliveries.length - 1) {
                        let nextIndex = this.currentIndex + 1;
                        this.selectImage(this.allDeliveries[nextIndex], nextIndex);
                        this.submitted = false; 
                    } else {
                        alert("រួចរាល់សម្រាប់រូបភាពទាំងអស់!");
                        this.selectedItem = null;
                    }
                })
                .catch(err => { 
                    alert("Error saving data!"); 
                })
                .finally(() => { 
                    this.loading = false; 
                });
        },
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
