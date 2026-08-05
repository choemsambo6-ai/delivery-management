@extends('core::layouts.master')
@section('title')
    {{ trans_choice('inventory::general.units', 1) }}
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
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/group') }}"><i class="fas fa-cogs"></i>
                                {{ trans_choice('inventory::general.units', 1) }}</a></li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('inventory::general.add_item_unit', 1) }}</li>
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

    <section class="contianer-fluid p-2 row">
        @include('inventory::inventory.inventory_slidebar')
        <div class="col-md-10">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center m-3">
                    <h6 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> {{ trans_choice('inventory::general.unit_list', 1) }}</h6>
                </div>

                <!-- Search & Filters -->
                <div class="row gy-4 p-2">
                    <div class="col-md-9 col-sm-9">
                        <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#addUnitModal">
                            <i class="fa fa-plus"></i> {{ trans_choice('inventory::general.add_new', 1) }}
                        </a>
                        <!-- Left side: Dropdown -->
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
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

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><input type="checkbox"> <span>{{ trans_choice('inventory::general.all',1) }}</span></th>
                                <th>{{ trans_choice('inventory::general.code',1) }}</th>
                                <th>{{ trans_choice('inventory::general.english_name',1) }}</th>
                                <th>{{ trans_choice('inventory::general.base_unit',1) }}</th>
                                <th>{{ trans_choice('inventory::general.operators',1) }}</th>
                                <th>{{ trans_choice('inventory::general.operation_price',1) }}</th>
                                <th style="text-align:right">{{ trans_choice('inventory::general.action',1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($units as $unit)
                                <tr>
                                    <td><input type="checkbox" name="selected[]" value="{{ $unit->id }}"></td>
                                    <td>
                                        {{ $unit->unit_code }}
                                    </td>
                                    <td>{{ $unit->unit_name }}</td>
                                    <td>{{ optional(getUnitName($unit->base_unit))->unit_name ?? 'N/A' }}</td>
                                    <td>{{ $unit->operator }}</td>
                                    <td>{{ $unit->operation_value }}</td>
                                    <td style="text-align:right">
                                        <div class="btn-group">
                                            <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="javascript:void(0);" class="dropdown-item edit-btn"
                                                    data-unit='@json($unit)'>
                                                    <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                                </a>


                                                <a href="{{ url('inventory/unitsDelete/' . $unit->id) }}"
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
                <div class="mt-3 p-2">{{ $units->links() }}</div>
            </div>
        </div>
    </section>

    <!-- Add Modal -->
    <div class="modal fade" id="addUnitModal" tabindex="-1" role="dialog" aria-labelledby="addCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fa fa-plus"></i> {{trans_choice('inventory::general.add_unit',1)}}</h5>
                    <button type="button" class="close text-white" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('inventory/unitsCreate') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.unit_code',1) }}</label>
                                    
                                    <input type="hidden" name="customer_id" class="form-control" 
                                        value="{{ $_GET['customer_id'] }}">
                                    <input type="text" name="unit_code" class="form-control" required
                                        value="{{ old('unit_code') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.unit_name',1) }}</label>
                                    <input type="text" name="unit_name" class="form-control" required
                                        value="{{ old('unit_name') }}">
                                </div>
                            </div>
                        </div>  
                          <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.base_unit',1) }}</label>
                                    <v-select :options="units" label="unit_name" :reduce="s => s.id"
                                        v-model="base_unit"></v-select>
                                    <input type="hidden" name="base_unit" v-model="base_unit">
                                    @error('base_unit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.operators',1) }}</label>
                                    <input type="text" name="operator" class="form-control" required
                                        v-model="operator">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.operation_price',1) }}</label>
                                    <input type="text" name="operation_value" v-model="operation_value" class="form-control" required
                                      v-model="operation_value" >
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trans_choice('inventory::general.close',1) }}</button>
                            <button type="submit" class="btn btn-info">{{ trans_choice('inventory::general.save_unit',1) }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUnitModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="editUnitForm" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">{{ trans_choice('inventory::general.edit_unit',1) }}</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.unit_code',1) }}</label>
                                    <input type="text" name="unit_code" id="edit_unit_code" class="form-control"
                                        required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.unit_name',1) }}</label>
                                    <input type="text" name="unit_name" id="edit_unit_name" class="form-control"
                                        required>
                                </div>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.base_unit',1)}}</label>
                                    <v-select :options="units" label="unit_name" :reduce="s => s.id"
                                        v-model="base_unit"></v-select>
                                    <input type="hidden" name="base_unit" v-model="base_unit">
                                    @error('base_unit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{trans_choice('inventory::general.operators',1)}}</label>
                                    <input type="text" name="operator" class="form-control" required
                                        v-model="operator">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.operation_price',1) }}</label>
                                    <input type="text" name="operation_value" v-model="operation_value" class="form-control" required
                                      v-model="operation_value" >
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trans_choice('inventory::general.close',1)}}</button>
                        <button type="submit" class="btn btn-primary">{{ trans_choice('inventory::general.update_unit',1) }}</button>
                    </div>
                </form>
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

@section('scripts')
<script>
        $(document).on("click", ".edit-btn", function() {
            let unit = $(this).data("unit");
            $("#edit_unit_code").val(unit.unit_code);
            $("#edit_unit_name").val(unit.unit_name);

            $("#editUnitForm").attr("action", "/inventory/unitsEdit/" + unit.id);
            $("#editUnitModal").modal("show");
        });
    </script>
    <script>
        new Vue({
            el: '#app',
            data: {
                units: unit_list,
                base_unit:parseInt("{{ old('base_unit') }}"),
                operator:"{{ old('operator') }}",
                operation_value:"{{ old('operation_value') }}",
            },
        });
    </script>
@endsection
