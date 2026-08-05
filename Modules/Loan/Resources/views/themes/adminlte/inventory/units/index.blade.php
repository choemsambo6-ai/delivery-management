@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.unit', 1) }}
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
                                បញ្ជីសម្ភារះផ្សេងៗ</a></li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតឯកតាថ្មីៗ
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
        @include('loan::themes.adminlte.inventory.inventory_slidebar')
        <div class="col-md-10">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center m-3">
                    <h6 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> បញ្ជីរឯកតា</h6>
                </div>

                <!-- Search & Filters -->
                <div class="row gy-4 p-2">
                    <div class="col-md-9 col-sm-9">
                        <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#addUnitModal">
                            <i class="fa fa-plus"></i> បន្ថែមថ្មី
                        </a>
                        <!-- Left side: Dropdown -->
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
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
                        <div class="card-tools p-2">
                            <form class="form-inline ml-0 ml-md-3" action="{{ url('loan') }}" method="GET">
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
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><input type="checkbox"> <span>All</span></th>
                                <th>កូដ</th>
                                <th>ឈ្មោះអង់គ្លេស</th>
                                <th>ឯកតាមូលដ្ឋាន</th>
                                <th>ប្រតិបត្តិករ</th>
                                <th>តម្លៃប្រតិបត្តិការ</th>
                                <th style="text-align:right">សកម្មភាព</th>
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
                                                    <i class="fa fa-trash text-danger"></i> Delete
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
                    <h5 class="modal-title"><i class="fa fa-plus"></i> Add Unit</h5>
                    <button type="button" class="close text-white" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('inventory/unitsCreate') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Unit Code</label>
                                    
                                    <input type="hidden" name="customer_id" class="form-control" 
                                        value="{{ $_GET['customer_id'] }}">
                                    <input type="text" name="unit_code" class="form-control" required
                                        value="{{ old('unit_code') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Unit Name</label>
                                    <input type="text" name="unit_name" class="form-control" required
                                        value="{{ old('unit_name') }}">
                                </div>
                            </div>
                        </div>  
                          <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>ឯកតាមូលដ្ឋាន</label>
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
                                    <label>ប្រតិបត្តិករ</label>
                                    <input type="text" name="operator" class="form-control" required
                                        v-model="operator">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>តម្លៃប្រតិបត្តិការ</label>
                                    <input type="text" name="operation_value" v-model="operation_value" class="form-control" required
                                      v-model="operation_value" >
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-info">Save Unit</button>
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
                        <h5 class="modal-title">Edit Unit</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Unit Code</label>
                                    <input type="text" name="unit_code" id="edit_unit_code" class="form-control"
                                        required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Unit Name</label>
                                    <input type="text" name="unit_name" id="edit_unit_name" class="form-control"
                                        required>
                                </div>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>ឯកតាមូលដ្ឋាន</label>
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
                                    <label>ប្រតិបត្តិករ</label>
                                    <input type="text" name="operator" class="form-control" required
                                        v-model="operator">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>តម្លៃប្រតិបត្តិការ</label>
                                    <input type="text" name="operation_value" v-model="operation_value" class="form-control" required
                                      v-model="operation_value" >
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Unit</button>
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
