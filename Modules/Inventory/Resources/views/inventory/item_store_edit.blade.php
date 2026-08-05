@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('inventory::general.warehouse', 1) }}
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/item_store') }}"><i class="fas fa-cogs"></i>
                                 {{ trans_choice('inventory::general.warehouse_list', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i>  {{ trans_choice('inventory::general.edit', 1) }} {{ trans_choice('inventory::general.warehouse', 1) }}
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
        <div class="row">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @include('inventory::inventory.inventory_slidebar')
            <div class="col-md-3">
                <div class="card">
                    <div class="m-3">
                        <h7 class="mb-0" style="font-weight: bold;"><i class="fas fa-cogs"></i>
                           {{ trans_choice('inventory::general.edit', 1) }} {{ trans_choice('inventory::general.warehouse', 1) }}</h7>
                    </div>
                    <div class="card-body" style="margin-top:-30px">
                        <form method="post" action="{{ url('inventory/item_store_edit/' . $store->id) }}">
                            @csrf
                            <div class="form-group d-flex">
                                <div>
                                    <label for="branch_id"
                                        class="control-label">{{ trans_choice('inventory::general.brand', 1) }}</label>
                                    <select style="width: 200px; margin-right: 15px;"
                                        class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" required>

                                        @foreach ($branches as $key)
                                            <option value="{{ $key->id }}">{{ $key->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div style="margin-top: 40px;">
                                    <input type="checkbox">
                                    <span><b>{{trans_choice('inventory::general.all',1)}}</b></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>{{ trans('inventory::general.warehouse_name') }} <sup  style="color:red;font-weight:bold">*</sup></label>
                                <input type="text" name="item_store" class="form-control"
                                    value="{{ old('item_store', $store->name) }}">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>{{ trans('inventory::general.stock_code') }} <sup  style="color:red;font-weight:bold">*</sup></label>
                                <input type="text" name="code" class="form-control"
                                    value="{{ old('code', $store->code) }}">
                                @error('code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>{{ trans('inventory::general.description') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                <textarea name="description" class="form-control">{{ old('description', $store->description) }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit"
                                class="btn btn-primary float-right">{{ trans('inventory::general.update') }}</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Income Head List Table -->
            <div class="col-md-7">
                <div class="card">
                     <div class="d-flex justify-content-between align-items-center m-3">
                        <h6 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> {{ trans('inventory::general.warehouse_list') }}</h6>
                    </div>
                    <div class="row gy-4 p-2">
                        <div class="col-md-8 col-sm-8">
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
                                            style="font-size:12px;">{{ trans_choice('inventory::general.ascending',1) }}</a>
                                        <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                            class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                            style="font-size:12px;">{{ trans_choice('inventory::general.descending',1) }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-tools p-2">
                                <form class="form-inline ml-0 ml-md-3" action="{{ url('loan') }}" method="GET">
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="search" class="form-control"
                                            value="{{ request('search') }}" placeholder="{{trans_choice('inventory::general.search',1)}}">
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
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>{{ trans_choice('inventory::general.id',1) }}</th>
                                    <th>{{ trans_choice('inventory::general.warehouse_name',1) }}</th>
                                    <th>{{ trans_choice('inventory::general.stock_code',1) }}</th>
                                    <th class="text-right">{{ trans_choice('inventory::general.action',1) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($item_store as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->code }}</td>
                                        <td style="text-align:right">
                                            <div class="btn-group">
                                                <button class="btn btn-default btn-sm dropdown-toggle"
                                                    data-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="#" class="dropdown-item">
                                                        <i class="fa fa-eye"></i> {{ trans_choice('inventory::general.details',1) }}
                                                    </a>
                                                    <a href="{{ url('inventory/item_store_edit/' . $item->id.'?customer_id='.$_GET['customer_id']) }}"
                                                        class="dropdown-item">
                                                        <i class="far fa-edit"></i>
                                                        {{ trans_choice('core::general.edit', 1) }}
                                                    </a>
                                                    <a href="{{ url('inventory/item_store_delete/' . $item->id) }}"
                                                        onclick="return confirm('Are you sure?')"
                                                        class="dropdown-item">
                                                        <i class="fa fa-trash text-danger"></i> {{ trans_choice('inventory::general.delete',1) }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3 p-2">
                            <div class="text-muted">
                                {{ trans('inventory::general.showing') }} {{ $item_store->firstItem() ?? 0 }} {{ trans('inventory::general.to') }} {{ $item_store->lastItem() ?? 0 }} {{ trans('inventory::general.of') }}
                                {{ $item_store->total() }} {{trans_choice('inventory::general.entries',1) }}
                            </div>
                            <div>
                                {{ $item_store->appends(request()->query())->links() }}
                            </div>
                        </div>

                    </div>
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
@endsection
