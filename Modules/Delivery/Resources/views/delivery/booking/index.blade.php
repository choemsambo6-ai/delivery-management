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
                                >
                                </flat-pickr>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="end_date">{{ trans_choice('delivery::general.complete_date', 2) }}</label>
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
                                                 @if ($key->status == 'pending')
                                                    <a href="#" class="dropdown-item" data-toggle="modal" data-target="#ConfirmBooking{{ $key->id }}">
                                                        <i class="fas fa-check text-success mr-2"></i>
                                                        <span>Confirm</span>
                                                    </a>
                                                @endif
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


                                             <div class="modal fade" id="ConfirmBooking{{ $key->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <form action="{{ url('booking/' . $key->id . '/confirm') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="modal-header bg-primary text-white">
                                                                <h5 class="modal-title"><i class="fas fa-camera mr-2"></i> បញ្ជាក់ការកក់ & បង្ហាញរូបភាព</h5>
                                                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="font-weight-bold">ចំនួនកញ្ចប់ (Amount)</label>
                                                                        <input type="number" name="amount" class="form-control" 
                                                                            v-model="confirm_amounts['{{ $key->id }}']" 
                                                                            placeholder="បញ្ចូលចំនួនកញ្ចប់..." required>
                                                                    </div>
                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="font-weight-bold">អ្នកមកយក (Pickup By)</label>
                                                                        <input type="text" class="form-control bg-light" value="{{ $key->acceptbooking_by }}" readonly>
                                                                        <input type="hidden" id="pickup_id_{{ $key->id }}" value="{{ $key->pickup_by_id }}">
                                                                    </div>

                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="font-weight-bold">អតិថិជន (Client)</label>
                                                                        <input type="text" class="form-control bg-light" value="{{ $key->client }}" readonly>
                                                                        <input type="hidden" id="client_id_{{ $key->id }}" value="{{ $key->client_id }}">
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-12 mb-2">
                                                                    <label class="font-weight-bold">
                                                                            រូបភាពភស្តុតាង 
                                                                            <span :class="{
                                                                                'text-danger': (previews['{{ $key->id }}'] || []).length != confirm_amounts['{{ $key->id }}'], 
                                                                                'text-success': (previews['{{ $key->id }}'] || []).length == confirm_amounts['{{ $key->id }}']
                                                                            }">
                                                                                (ជ្រើសរើសបាន: 
                                                                                <b v-text="(previews['{{ $key->id }}'] || []).length"></b> / 
                                                                                <b v-text="confirm_amounts['{{ $key->id }}'] || 0"></b>)
                                                                            </span>
                                                                        </label>
                                                                        <div class="d-flex flex-wrap border rounded p-2 bg-light mb-2" style="min-height: 120px;">
                                                                            <div v-for="(img, index) in (previews['{{ $key->id }}'] || [])" :key="index" class="m-1 position-relative">
                                                                                <img :src="img" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                                                                <button type="button" @click="removeImage('{{ $key->id }}', index)" 
                                                                                        class="btn btn-danger btn-sm position-absolute" 
                                                                                        style="top: -5px; right: -5px; border-radius: 50%; padding: 0 5px;">&times;</button>
                                                                            </div>
                                                                            <div v-if="(previews['{{ $key->id }}'] || []).length == 0" class="m-auto text-muted">
                                                                                មិនទាន់មានរូបភាព...
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <div class="custom-file">
                                                                            <input type="file" name="images[]" class="custom-file-input" 
                                                                                id="file_{{ $key->id }}"
                                                                                accept="image/*" multiple 
                                                                                @change="previewMultiFiles($event, '{{ $key->id }}')">
                                                                            <label class="custom-file-label" for="file_{{ $key->id }}">ជ្រើសរើសរូបភាព...</label>
                                                                        </div>

                                                                        <small v-if="(previews['{{ $key->id }}'] || []).length > confirm_amounts['{{ $key->id }}']" class="text-danger font-italic">
                                                                            * ចំនួនរូបភាពលើសពីចំនួនកញ្ចប់! សូមលុបចេញខ្លះ។
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer bg-light">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">បោះបង់</button>
                                                                <button type="button" class="btn btn-primary" 
                                                                    @click="submitConfirm('{{ $key->id }}', {{ $loop->index }})"
                                                                    :disabled="isSubmitting['{{ $key->id }}'] || (previews['{{ $key->id }}'] || []).length != confirm_amounts['{{ $key->id }}']">
                                                                    
                                                                    <span v-if="isSubmitting['{{ $key->id }}']" class="spinner-border spinner-border-sm mr-1"></span>
                                                                    <i v-else class="fas fa-save mr-1"></i> 
                                                                    
                                                                    {{-- Change text based on state --}}
                                                                    <span v-if="isSubmitting['{{ $key->id }}']">កំពុងរក្សាទុក...</span>
                                                                    <span v-else>រក្សាទុកទិន្នន័យ</span>
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                    </td>
                                    <td>
                                        <span>{{ ($data->firstItem() ?? 1) + $loop->index }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">
                                            {{ $key->booking_date_time ? \Illuminate\Support\Carbon::parse($key->booking_date_time)->format('Y-m-d h:i A') : '-' }}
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
                                            $bookingImages = json_decode($key->images ?? '[]', true);
                                            if (!is_array($bookingImages)) {
                                                $bookingImages = !empty($key->images) ? [$key->images] : [];
                                            }
                                            $bookingImages = array_values(array_filter($bookingImages));
                                        @endphp

                                        @if (count($bookingImages))
                                            <button
                                                type="button"
                                                class="btn btn-link p-0 text-primary"
                                                data-toggle="modal"
                                                data-target="#bookingImagesModal{{ $key->id }}"
                                                title="View images">
                                                <i class="far fa-image" style="font-size: 20px;"></i>
                                            </button>

                                            <div class="modal fade" id="bookingImagesModal{{ $key->id }}" tabindex="-1" role="dialog" aria-labelledby="bookingImagesModalLabel{{ $key->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="bookingImagesModalLabel{{ $key->id }}">រូបភាព</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                @foreach ($bookingImages as $image)
                                                                    <div class="col-md-6 mb-3">
                                                                        <a href="{{ asset('storage/uploads/clients/' . ltrim($image, '/')) }}" target="_blank" rel="noopener">
                                                                            <img
                                                                                src="{{ asset('storage/uploads/clients/' . ltrim($image, '/')) }}"
                                                                                alt="Booking image"
                                                                                class="img-fluid rounded border">
                                                                        </a>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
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
                                            <input type="hidden"v-model="pickup_by_id[{{ $loop->index }}]">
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
            clients: clients,
            users: typeof users !== 'undefined' ? users : [],
            pickup_by_id: [],
            isSubmitting: {},
            pickup_by_id_draft: [],
            client_id: Number("{{ old('client_id', @$client_id) }}") || null,
            previews: {},
            selectedFiles: {},
            confirm_amounts: {
                    @foreach($data as $key)
                        '{{ $key->id }}': '{{ $key->qty_package }}',
                    @endforeach
                },

        },

        mounted() {
                this.initializePickupSelectionsFromServer();
                const el = this.$refs.scrollContainer;
                if (!el) {
                    return;
                }
                let isDown = false;
                let startX, startY, scrollLeft, scrollTop;

                el.addEventListener('mousedown', (e) => {
                isDown = true;
                el.classList.add('active');
                startX = e.pageX - el.offsetLeft;
                startY = e.pageY - el.offsetTop;
                scrollLeft = el.scrollLeft;
                scrollTop = el.scrollTop;
                });

                el.addEventListener('mouseleave', () => {
                isDown = false;
                el.classList.remove('active');
                });

                el.addEventListener('mouseup', () => {
                isDown = false;
                el.classList.remove('active');
                });

                el.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - el.offsetLeft;
                const y = e.pageY - el.offsetTop;
                const walkX = (x - startX); // drag amount X
                const walkY = (y - startY); // drag amount Y
                el.scrollLeft = scrollLeft - walkX;
                el.scrollTop = scrollTop - walkY;
                });
        },
        // action pickup modal
        methods: {
           previewMultiFiles(event, id) {
                const files = Array.from(event.target.files); // ប្តូរទៅជា Array
                const maxAllowed = parseInt(this.confirm_amounts[id]) || 0;
                
                if (!this.previews[id]) this.$set(this.previews, id, []);
                if (!this.selectedFiles[id]) this.$set(this.selectedFiles, id, []);

                if (this.previews[id].length + files.length > maxAllowed) {
                    alert("អ្នកអាចជ្រើសរើសរូបភាពបានត្រឹមតែ " + maxAllowed + " សន្លឹកប៉ុណ្ណោះ!");
                    event.target.value = ''; 
                    return;
                }

                files.forEach(file => {
                    this.selectedFiles[id].push(file); // រក្សាទុក File Object ពិតប្រាកដ
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previews[id].push(e.target.result); // សម្រាប់ Preview
                    };
                    reader.readAsDataURL(file);
                });
                
                event.target.value = ''; // Clear input ដើម្បីអាចរើសរូបដដែលឡើងវិញបាន
            },

            removeImage(id, index) {
                this.previews[id].splice(index, 1);
                this.selectedFiles[id].splice(index, 1); // លុប File ចេញពីបញ្ជីផ្ញើដែរ
            },

                // បង្កើត Function ថ្មីសម្រាប់រក្សាទុកទិន្នន័យតាម Axios
                 submitConfirm(id,index) {

                    // Prevent execution if already submitting
                    if (this.isSubmitting[id]) return;
                    // Set loading state for this specific ID
                   this.$set(this.isSubmitting, id, true);
                   let formData = new FormData();
                   let pickupId = this.pickup_by_id[index];
                    // ២. បើក្នុង Vue មិនទាន់មាន (undefined) ឱ្យវាទៅទាញពី Hidden Input ក្នុង HTML វិញ
                    if (pickupId === undefined || pickupId === null || pickupId === '') {
                        let hiddenInput = document.getElementById('pickup_id_' + id);
                        if (hiddenInput) {
                            pickupId = hiddenInput.value;
                        }
                    }
                    let clientId = document.getElementById('client_id_' + id).value;
                    let amount = this.confirm_amounts[id];

                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('amount', amount);
                    formData.append('pickup_id', pickupId);
                    formData.append('client_id', clientId);

                    if (this.selectedFiles[id]) {
                        this.selectedFiles[id].forEach((file) => {
                            formData.append('images[]', file);
                        });
                    }

                    axios.post("/booking/" + id + "/confirm", formData)
                    .then(response => {

                        console.log(response.data); // debug

                        if(response.data.message){
                            alert(response.data.message);
                        }else{
                            alert("Success");
                        }

                        window.location.reload();

                    })
                    .catch(error => {

                        console.log(error);

                        if(error.response && error.response.data.message){
                            alert("បរាជ័យ: " + error.response.data.message);
                        }else{
                            alert("Server Error");
                        }
                        this.$set(this.isSubmitting, id, false);
                    });
                },

                // បង្ហាញឈ្មោះអ្នកដឹកក្នុងតារាង
            pickupDisplayName(index) {
                    const userId = this.pickup_by_id[index];
                    const user = this.users.find(u => u.id === userId);
                    return user ? user.name : 'Assign អ្នក pickup';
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
                let selectedId = this.pickup_by_id_draft[index];

                if (selectedId) {
                    // ២. បង្ខំឱ្យ Vue Update តម្លៃចូលក្នុង Array គោលតាម index
                    // កូដនេះនឹងធ្វើឱ្យ submitConfirm ចាប់បានតម្លៃលែងចេញ undefined
                    this.$set(this.pickup_by_id, index, selectedId);

                    // ៣. បិទ Modal
                    $('#pickupByModal' + id).modal('hide');
                } else {
                    alert("សូមជ្រើសរើសអ្នក Pickup ជាមុនសិន!");
                }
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
