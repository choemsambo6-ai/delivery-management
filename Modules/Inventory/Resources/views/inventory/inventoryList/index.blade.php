@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                                {{ trans_choice('inventory::general.product_list',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('inventory::general.manage_products',1) }}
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

    <div class="container-fluid p-2 row">
        @include('inventory::inventory.inventory_slidebar')
        <div class="col-md-10">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center m-3">
                    <h6 class="mb-0" style="font-weight: bold;"><i class="fas fa-list"></i> {{ trans_choice('inventory::general.product_list',1) }}</h6>
                </div>
                <div class="row gy-4 p-2">
                    <div class="col-md-9 col-sm-9">
                        <a href="{{ url('inventory/inventoryListCreate?customer_id='.$_GET['customer_id']) }}"
                            class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                            <i class="fas fa-plus"></i>{{ trans_choice('inventory::general.add_new',1) }}
                        </a>
                    
                        <!-- Left side: Dropdown -->
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-eye"></i>
                                    <span style="font-style: italic; font-size:14px;">{{ trans_choice('inventory::general.show_entrie',1) }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span
                                            style="font-size:12px; font-style: italic;">{{ trans_choice('inventory::general.show',1) }}</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show',1) }} ១០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show',1) }} ២០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show',1) }} ៥០</a>

                                    <div class="dropdown-divider"></div>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending',1) }}</a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending',1) }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-tools p-2">
                            <form class="form-inline ml-0 ml-md-3" action="{{ url('loan') }}" method="GET">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        value="{{ request('search') }}" placeholder="{{ trans_choice('inventory::general.search',1) }}">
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
                <div class="table-responsive" style="margin-top:-10px">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th style="white-space: nowrap;"><input type="checkbox"> <span>{{ trans_choice('inventory::general.all',1) }}</span></th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.image',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.code',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.category',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.name',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.brand',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.quantity',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.units',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.price',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.cost',1) }}</th>
                                <th style="white-space: nowrap;">{{ trans_choice('inventory::general.stock_worth',1) }} (Price/Cost)</th>
                                <th style="text-align:right">{{ trans_choice('inventory::general.action',1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inventoryLists as $inventoryList)
                                <tr>
                                    <td><input type="checkbox" name="selected[]" value="{{ $inventoryList->id }}"></td>
                                    <td style="white-space: nowrap;">
                                       @if ($inventoryList->image)
                                            <img src="{{ asset('storage/' . $inventoryList->image) }}"
                                                alt="Product Image" width="50" height="50">
                                        @else
                                            <span class="text-muted">No image</span>
                                        @endif
                                    </td>

                                    <td style="white-space: nowrap;">{{ $inventoryList->code }}</td>
                                    <td style="white-space: nowrap;">{{ $inventoryList->item_category }}</td>
                                   
                                    <td style="white-space: nowrap;">{{ $inventoryList->name }}</td>
                                    <td style="white-space: nowrap;">{{ $inventoryList->brand }}</td>
                                    <td style="white-space: nowrap;">{{getProductsEnding($inventoryList->id) }}</td>
                                    <td style="white-space: nowrap;">{{ $inventoryList->unit_name }}</td>
                                    <td style="white-space: nowrap;">{{ $inventoryList->price }}</td>
                                    <td style="white-space: nowrap;">{{ $inventoryList->cost }}</td>
                                    <td style="white-space: nowrap;">{{ $inventoryList->price }} / {{ $inventoryList->cost }}</td>
                                    <td style="text-align:right">
                                        <div class="btn-group">
                                            <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="#" class="dropdown-item">
                                                    <i class="fa fa-eye"></i> {{ trans_choice('inventory::general.details',1) }}
                                                </a>
                                                <a href="{{ url('inventory/inventoryListEdit/' . $inventoryList->id.'?customer_id='.$_GET['customer_id']) }}"
                                                    class="dropdown-item">
                                                    <i class="far fa-edit"></i>
                                                    {{ trans_choice('core::general.edit', 1) }}
                                                </a>
                                                <a href="{{ url('inventory/inventoryListDelete/' . $inventoryList->id) }}"
                                                    onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                    <i class="fa fa-trash text-danger"></i> {{ trans_choice('inventory::general.delete',1) }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center">No adjustments found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $inventoryLists->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('styles')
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