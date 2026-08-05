@extends('core::layouts.master')
@section('title')
   List booking
@endsection
    <style>
        .sidebar-menu .nav-link {
            color: #333;
            padding: 6px 12px;
            display: block;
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
@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
         <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/group') }}"><i class="fas fa-cogs"></i>
                                 approve booking</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i>  approve booking
                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="container-fluid">
        <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                        <div class="card">
                            <div class="m-3">
                                <div class="head d-flex align-items-center justify-content-between">
                                    <h6 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> List Booking</h6>
                                </div>
                                <br/>
                                <form method="get" action="{{Request::url()}}" class="">
                                    <div class="row gy-4">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label"
                                                    for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                                <flat-pickr value="{{$start_date}}"
                                                            class="form-control  @error('start_date') is-invalid @enderror"
                                                            name="start_date" id="start_date" >
                                                </flat-pickr>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label"
                                                    for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
                                                <flat-pickr value="{{$end_date}}"
                                                            class="form-control  @error('end_date') is-invalid @enderror"
                                                            name="end_date" id="end_date">
                                                </flat-pickr>
                                            </div>
                                        </div>
                                        <div class="col-md-4" style="display:none">
                                            <label for="">សាខា</label>
                                            <select name="" id="" class="form-control">
                                                <option value="">Select</option>
                                                @foreach ($branches as $branch)
                                                    <option value="">{{ $branch->company_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 text-left" style="margin-top: 35px">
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
                        </div>
                        <div class="card">
                            <!-- Search & Filters -->
                            <div class="row gy-4 p-2">
                                <div class="col-md-9 col-sm-9">
                                    <a href="{{ url('delivery/addSale') }}"
                                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                        <i class="fas fa-plus"></i> បន្ថែមថ្មី
                                    </a>
                                    <!-- Left side: Dropdown -->
                                    <div class="btn-group">
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-eye"></i>
                                                <span style="font-style: italic; font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-xs">
                                                <a class="dropdown-item"><span
                                                        style="font-size:12px; font-style: italic;">បង្ហាញ</span></a>
                                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                                    class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                                    style="font-size:12px;">ចំនួន​១០</a>
                                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                                    class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                                    style="font-size:12px;">ចំនួន ២០</a>
                                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                                    class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                                    style="font-size:12px;">ចំនួន ៥០</a>

                                                <div class="dropdown-divider"></div>

                                                <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                                    class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                                    style="font-size:12px;">ពីតូចទៅធំ</a>
                                                <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                                    class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                                    style="font-size:12px;">ពីធំទៅតូច</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card-tools p-2" style="float:right">
                                        <form class="form-inline ml-0 ml-md-3" action="{{ url('delivery/list_booking') }}" method="GET">
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="search" class="form-control"
                                                    value="{{ request('search') }}" placeholder="ស្វែងរក">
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
                            <!-- Table -->
                            <div class="">
                                <table class="table table-hover table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox"></th>
                                            <th>កាលបរិច្ឆេទ</th>
                                            <th>លេខកូដ</th>
                                            <th>ឯកសារយោង</th>
                                            <th>ឈ្មោះអតិថិជន</th>
                                            <th>ទីតាំង</th>
                                            <th>លេខអ្នកទទួល</th>
                                            <th>ទឹកប្រាក់ $</th>
                                            <th>ទឹកប្រាក់ ៛</th>
                                            <th>សេវា $</th>
                                            <th>សេវា ៛</th>
                                            <th>ដឹកដោយ</th>
                                            <th>ស្ថានភាពដឹក</th>
                                            <th style="text-align:right">សកម្មភាព</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sales as $sale)
                                            <tr>
                                                <td><input type="checkbox" value="{{ $sale->id }}"></td>
                                                <td>
                                                  {{ 
                                                    $sale->sale_time !== null
                                                        ? \Carbon\Carbon::parse($sale->sale_time)->format('d-M-Y h:i A')
                                                        : 'N/A'
                                                }}

                                                </td>
                                                <td>{{ $sale->delivery_number }}</td>
                                                <td>{{ $sale->reference_no }}</td>
                                                <td>{{ $sale->client_name }}</td>
                                                <td>{{ $sale->zone_name }}</td>
                                                <td>{{ $sale->destination_phone }}</td>
                                                <td>$ {{number_format($sale->cod_usd,2) }}</td>
                                                <td>{{number_format($sale->cod_khr,0)}} ៛</td>
                                                <td>$ {{number_format($sale->service_fee,2)}}</td>
                                                <td>{{number_format($sale->service_feekhr,0)}} ៛</td>
                                                <td>
                                                    @if(!empty($sale->delivery_by))
                                                        {{$sale->delivery_by}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($sale->status == 'Dispatch')
                                                        <span
                                                            class="badge badge-secondary">{{ trans_choice('loan::general.dispatch', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'Booking')
                                                        <span
                                                            class="badge badge-secondary">{{ trans_choice('loan::general.booking', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'PickUp')
                                                        <span class="badge badge-info">{{ trans_choice('loan::general.pickUp', 1) }}</span>
                                                    @endif

                                                    @if ($sale->status == 'active')
                                                        <span class="badge badge-info">{{ trans_choice('loan::general.active', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'Delivery')
                                                        <span
                                                            class="badge badge-info">{{ trans_choice('loan::general.delivery', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'inactive')
                                                        <span
                                                            class="badge badge-danger">បានទូទាត់រួចរាល់</span>
                                                    @endif
                                                    @if ($sale->status == 'closed')
                                                        <span
                                                            class="badge badge-danger">{{ trans_choice('loan::general.closed', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'CloseReturn')
                                                        <span
                                                            class="badge badge-danger">ឥវ៉ានបានផ្ទេរទៅហាងរួច</span>
                                                    @endif
                                                    @if ($sale->status == 'Completed')
                                                        <span
                                                            class="badge badge-success">{{ trans_choice('loan::general.completed', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'Cancel')
                                                        <span
                                                            class="badge badge-warning">{{ trans_choice('loan::general.cancel', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'ReturnToStock')
                                                        <span
                                                            class="badge badge-warning">{{ trans_choice('loan::general.return', 1) }}</span>
                                                    @endif
                                                    @if ($sale->status == 'ReturnToShop')
                                                        <span
                                                            class="badge badge-danger">ឥវ៉ាន់បានត្រឡប់ទៅហាង</span>
                                                    @endif
                                                </td>
                                                
                                                <td class="text-right">
                                                    <div class="btn-group">
                                                        <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            {{-- <a href="#" class="dropdown-item"><i class="fa fa-eye"></i>
                                                            ព័ត៌មានលំអិត</a> --}}

                                                            @if(!in_array($sale->status, ['Completed','closed', 'inactive', 'ReturnToShop']))
                                                            <a href="{{ url('delivery/edit_booking/' . $sale->id) }}"
                                                                class="dropdown-item">
                                                                <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                                            </a>
                                                            {{-- <a href="{{ url('delivery/saleDelete/' . $sale->id) }}"
                                                                onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                                <i class="fa fa-trash text-danger"></i> លុប
                                                            </a> --}}
                                                            @endif
                                                            @if(in_array($sale->status, ['booking', 'Booking']))
                                                                <a href="{{ url('delivery/saleReject/' . $sale->id) }}"
                                                                    onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                                    <i class="fa fa-ban" ></i> Reject
                                                                </a>
                                                                <button type="button" class="dropdown-item" data-toggle="modal" data-target="#modalApprove"
                                                                    @click="modifyget({
                                                                        id: {{ $sale->delivery_id }},
                                                                        cod_amount: {{ $sale->cod_usd ?? 0 }},
                                                                        cod_amountkhr: {{ $sale->cod_khr ?? 0 }},
                                                                        service_fee: {{ $sale->service_fee ?? 0 }},
                                                                        service_feekhr: {{ $sale->service_feekhr ?? 0 }},
                                                                        service_feecar: {{ $sale->service_feecar ?? 0 }},
                                                                        service_feecar_khr: {{ $sale->service_feecar_khr ?? 0 }},
                                                                        delivery_officer_id: {{ $sale->delivery_officer_id ?? 'null' }},
                                                                        pickup_by_id: {{ $sale->pickup_by_id ?? 'null' }}
                                                                    })">
                                                                    <i class="fas fa-check-circle text-success"></i> Approval
                                                                </button>
                                                                
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                    <div class="d-flex justify-content-end">
                                    {{$sales->links() }}
                                </div>
                            </div>
                            {{-- modal approved --}}
                            <div class="modal fade" id="modalApprove" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                <div class="modal-dialog" role="document">
                                    <form method="post" action="{{ url('delivery/saleApprove/') }}">
                                        {{ csrf_field() }}
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalApproveLabel"><i class="fas fa-info"></i> Approve Booking </h5>
                                                <input type="hidden" name="delivery_id" v-model="delivery_id">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6" >
                                                            <label>ទឹកប្រាក់ទទួល KHR <span class="text-danger">*</span></label>
                                                            <input type="text" name="cod_amountkhr" v-model="cod_amountkhr"
                                                                class="form-control" >
                                                            @error('cod_amountkhr')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6" >
                                                            <label>ទឹកប្រាក់ទទួល USD <span class="text-danger">*</span></label>
                                                            <input type="text" name="cod_amount" v-model="cod_amount"
                                                                class="form-control" >
                                                            @error('cod_amount')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6">
                                                                <label>សេវាដឹក USD <span class="text-danger">*</span></label>
                                                                <input type="text" name="service_fee" v-model="service_fee"
                                                                    class="form-control">
                                                                @error('service_fee')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                        </div> 
                                                        <div class="col-md-6">
                                                                <label>សេវាដឹក KHR <span class="text-danger">*</span></label>
                                                                <input type="text" name="service_feekhr" v-model="service_feekhr"
                                                                    class="form-control">
                                                                @error('service_feekhr')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>សេវាខេត្ត KHR <span class="text-danger">*</span></label>
                                                            <input type="text" name="service_feecar_khr" v-model="service_feecar_khr"
                                                                class="form-control">
                                                            @error('service_feecar_khr')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>សេវាខេត្ត USD <span class="text-danger">*</span></label>
                                                            <input type="text" name="service_feecar" v-model="service_feecar"
                                                                class="form-control">
                                                            @error('service_feecar')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>  
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="control-label"
                                                                    for="delivery_officer_id">{{trans_choice('loan::general.driver',1)}}៖</label>
                                                                    <v-select label="name" :options="users"
                                                                        :reduce="user => user.id"                                       
                                                                        v-model="delivery_officer_id"
                                                                    >
                                                                    <template #search="{attributes, events}">
                                                                        <input
                                                                                autocomplete="off"
                                                                                class="vs__search @error('delivery_officer_id') is-invalid @enderror"
                                                                                v-bind="attributes"   
                                                                                ref="delivery_officer_id"                                             
                                                                                v-on="events"
                                                                        />
                                                                    </template>
                                                                </v-select>
                                                                <input type="hidden" name="delivery_officer_id"
                                                                    v-model="delivery_officer_id">
                                                                    @error('delivery_officer_id')
                                                                    <span class="invalid-feedback" role="alert">
                                                                            <strong>{{ $message }}</strong>
                                                                        </span>
                                                                    @enderror
                                                            </div>
                                                        </div>
                                                            <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="control-label"
                                                                    for="pickup_id">អ្នក Pickup</label>
                                                                    <v-select label="name" :options="users"
                                                                        :reduce="user => user.id"                                       
                                                                        v-model="pickup_id"
                                                                    >
                                                                    <template #search="{attributes, events}">
                                                                        <input
                                                                                autocomplete="off"
                                                                                class="vs__search @error('pickup_id') is-invalid @enderror"
                                                                                v-bind="attributes"   
                                                                                ref="pickup_id"                                             
                                                                                v-on="events"
                                                                        />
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
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="notes" class="control-label">ចំណាំ (Notes)</label>
                                                                <textarea name="notes" id="notes" class="form-control" rows="2"
                                                                    placeholder="សូមបញ្ចូលចំណាំ..."></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-danger btn-square"
                                                    data-dismiss="modal"><i class="fas fa-remove"></i>Cancel</button>
                                                <button type="submit" class="btn btn-success btn-square"><i class="fas fa-cogs"></i>  Confirm</button>
                                            </div>
                                    </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                </div>
            </section>
    </div>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                selectAll: false,
                start_date: "{{ old('start_date', @$_GET['start_date']) }}",
                end_date: "{{ old('end_date', @$_GET['end_date']) }}",
                users: {!! json_encode($users) !!}, 
                delivery_officer_id: null,
                pickup_id: null,
                delivery_id: null,
                cod_amount: 0,      // Matches v-model="cod_amount"
                cod_amountkhr: 0,   // Matches v-model="cod_amountkhr"
                service_fee: 0,
                service_feekhr: 0,
                service_feecar: 0,
                service_feecar_khr: 0,
            },
            methods: {
                modifyget(data) {
                    this.delivery_id = data.id;
                    this.cod_amount = data.cod_amount;       // Fixed mapping
                    this.cod_amountkhr = data.cod_amountkhr; // Fixed mapping
                    this.service_fee = data.service_fee;
                    this.service_feekhr = data.service_feekhr;
                    this.service_feecar = data.service_feecar;
                    this.service_feecar_khr = data.service_feecar_khr;
                    this.delivery_officer_id = data.delivery_officer_id || null;
                    this.pickup_id = data.pickup_id || null;
                },
            },
        });
    </script>
@endsection
