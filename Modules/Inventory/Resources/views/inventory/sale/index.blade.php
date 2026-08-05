@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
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
    <style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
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
                                {{ trans_choice('inventory::general.sale_list', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('inventory::general.sale_transaction', 1) }}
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
        <div class="row">
        @include('inventory::inventory.sale.menu_sale')
            <div class="col-md-10">
                <section class="content">
                    <div class="container-fluid">
                            <div class="card">
                                <div class="m-3">
                                    <div class="head d-flex align-items-center justify-content-between">
                                        <h6 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> {{ trans_choice('inventory::general.sale_list', 1) }}</h6>
                                    </div>
                                    <br/>
                                    <div class="row gy-4">
                                        <div class="col-md-4">
                                            <label for="">{{ trans_choice('inventory::general.date', 1) }}</label>
                                            <input type="date" name="" class="form-control">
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
                                        <div class="col-md-4 text-left" style="margin-top: 28px">
                                            <button class="btn btn-info"><i class="fa fa-filter"></i> Filter</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <!-- Search & Filters -->
                                <div class="row gy-4 p-2">
                                    <div class="col-md-9 col-sm-9">
                                        <a href="{{ url('inventory/addSale') }}"
                                            class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                            <i class="fas fa-plus"></i> {{ trans_choice('inventory::general.add', 1) }}
                                        </a>
                                        <!-- Left side: Dropdown -->
                                        <div class="btn-group">
                                            <div class="dropdown">
                                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                                                    data-toggle="dropdown">
                                                    <i class="fas fa-eye"></i>
                                                    <span style="font-style: italic; font-size:14px;">{{ trans_choice('inventory::general.show_entrie', 1) }}</span>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-xs">
                                                    <a class="dropdown-item"><span
                                                            style="font-size:12px; font-style: italic;">{{ trans_choice('inventory::general.show', 1) }}</span></a>
                                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                                        style="font-size:12px;">{{  trans_choice('inventory::general.show', 10) }} ​១០</a>
                                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                                        style="font-size:12px;">{{ trans_choice('inventory::general.show', 20) }} ២០</a>
                                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                                        style="font-size:12px;">{{ trans_choice('inventory::general.show', 50) }} ៥០</a>

                                                    <div class="dropdown-divider"></div>

                                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                                        style="font-size:12px;">{{ trans_choice('inventory::general.ascending', 1) }}</a>
                                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending', 1) }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card-tools p-2" style="float:right">
                                            <form class="form-inline ml-0 ml-md-3" action="{{ url('loan') }}" method="GET">
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="search" class="form-control"
                                                        value="{{ request('search') }}" placeholder="{{ trans_choice('inventory::general.search', 1) }}">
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
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox"></th>
                                                <th>{{ trans_choice('inventory::general.date', 1) }}</th>
                                                <th>{{ trans_choice('inventory::general.reference', 1) }}</th>
                                                <th>{{ trans_choice('inventory::general.customer_name', 1) }}</th>
                                                <th>{{ trans_choice('inventory::general.total_amount', 1) }}</th>
                                                <th>{{ trans_choice('inventory::general.delivery_by', 1) }}</th>
                                                <th>{{ trans_choice('inventory::general.delivery_status', 1) }}</th>
                                                <th style="text-align:right">{{ trans_choice('inventory::general.action', 1) }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($sales as $sale)
                                                <tr>
                                                    <td><input type="checkbox" value="{{ $sale->id }}"></td>
                                                    <td>{{ $sale->sale_date }}</td>
                                                    <td>{{ $sale->reference_no }}</td>
                                                    <td>{{ $sale->client_name }}</td>
                                                    <!-- <td>{{ $sale->sale_status }}</td>
                                                    <td>{{ $sale->payment_status }}</td> -->
                                                    <td>{{ number_format($sale->grand_total, 2) }}</td>
                                                    <!-- <td>{{ number_format($sale->total_discount, 2) }}</td>
                                                    <td>{{ number_format($sale->paid_amount, 2) }}</td> -->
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
                                                                    ព៍ត័មានលំអិត</a> --}}
                                                                <a href="{{ url('inventory/saleEdit/' . $sale->id) }}"
                                                                    class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                                    <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                                                </a>
                                                                <a href="{{ url('inventory/saleDelete/' . $sale->id) }}"
                                                                    onclick="return confirm('Are you sure?')" class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                                    <i class="fa fa-trash text-danger"></i> លុប
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center text-muted">{{ trans_choice('inventory::general.no_sale_found', 1) }}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
