@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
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
                        <li class="breadcrumb-item"><a href="{{ url('inventory/add_item_batch') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះផ្សេងៗ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតថ្នាក់សិក្សា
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
            @include('loan::themes.adminlte.inventory.inventory_slidebar')

            <div class="col-md-4">
                <div class="card">
                    <div class="m-3">
                        <h7 class="mb-0" style="font-weight: bold;"><i class="fas fa-cogs"></i>
                            {{ trans('loan::general.item') }}</h7>
                    </div>
                    <div class="card-body" style="margin-top:-30px">
                        <form method="post" action="{{ url('inventory/add_item_batch') }}">
                            @csrf
                            <div class="form-group d-flex">
                                <div>
                                    <label for="branch_id"
                                        class="control-label">{{ trans_choice('core::general.branch', 1) }}</label>
                                    <select style="width: 300px; margin-right: 15px;"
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
                                    <span><b>{{ trans('loan::general.all') }}</b></span>
                                </div>
                            </div>
                            <div class="row">
                                <!-- Item Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ trans('loan::general.item') }} <sup  style="color:red;font-weight:bold">*</sup></label>
                                        <input type="text" name="name" class="form-control" placeholder="Item"
                                            required>
                                    </div>
                                </div>

                                <!-- Unit -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ trans('loan::general.unit') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                        <select name="unit_id" class="form-control" required>
                                            <option value="">{{ trans('loan::general.select') }}</option>
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}">{{ $unit->unit_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Unit Price -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ trans('loan::general.unit_price') }}<small
                                                class="req">*</small></label>
                                        <input type="text" name="unit_price" class="form-control"
                                            placeholder="Unit Price" required>
                                    </div>
                                </div>

                                <!-- Group -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ trans('loan::general.group') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                        <select name="item_category_id" class="form-control" required>
                                            <option value="">{{ trans('loan::general.select') }}</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->group }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Material Fee (Item Code) -->
                            <div class="form-group">
                                <label>{{ trans('loan::general.material_fee') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                <select name="item_code" class="form-control" required>
                                    <option value="">{{ trans('loan::general.select') }}</option>
                                    @foreach ($item_batches as $item)
                                        <option value="{{ $item->item_code }}">{{ $item->item_code }} -
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Table (optional display) -->
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ trans('loan::general.item') }}</th>
                                            <th>{{ trans('loan::general.qty') }}</th>
                                            <th>{{ trans('loan::general.price') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- You can dynamically populate this later -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label>{{ trans('loan::general.description') }}</label>
                                <textarea name="description" class="form-control"></textarea>
                            </div>

                            <button type="button" onclick="history.back()"
                                class="btn btn-danger">{{ trans('loan::general.back') }}</button>
                            <button type="submit"
                                class="btn btn-primary float-right">{{ trans('loan::general.save') }}</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Income Head List Table -->
            <div class="col-md-6">
                <div class="card m-0 p-0">
                    <div class="m-3">
                        <h7 class="mb-0" style="font-weight: bold;"><i class="fas fa-list"></i>
                            {{ trans('loan::general.item_list') }}</h7>

                    </div>
                    <div class="card-body" style="margin-top:-30px">
                        <form method="GET"
                            class="form-inline mb-3 d-flex justify-content-between align-items-center w-100">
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

                            <!-- Right side: Search -->
                            <div class="card-tools">
                                <form class="form-inline" action="{{ url('loan') }}" method="GET">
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

                        </form>
                        <div class="table-responsive" style="margin-top:-10px">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans('loan::general.id') }}</th>
                                        <th>{{ trans('loan::general.group') }}</th>
                                        <th>{{ trans('loan::general.name') }}</th>
                                        <th>{{ trans('loan::general.item_code') }}</th>
                                        <th>{{ trans('loan::general.unit') }}</th>
                                        <th>{{ trans('loan::general.unit_price') }}</th>
                                        <th class="text-right">{{ trans('loan::general.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($item_batches as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->group_name }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->item_code }}</td>
                                            <td>{{ $item->unit_name }}</td>
                                            <td>{{ $item->unit_price }}</td>
                                            <td style="text-align:right">
                                                <div class="btn-group">
                                                    <button class="btn btn-default btn-sm dropdown-toggle"
                                                        data-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a href="#" class="dropdown-item">
                                                            <i class="fa fa-eye"></i> ព័ត៌មានលំអិត
                                                        </a>
                                                        <a href="{{ url('inventory/add_item_batch_edit/' . $item->id) }}"
                                                            class="dropdown-item">
                                                            <i class="far fa-edit"></i>
                                                            {{ trans_choice('core::general.edit', 1) }}
                                                        </a>
                                                        <a href="{{ url('inventory/add_item_batch_delete/' . $item->id) }}"
                                                            onclick="return confirm('Are you sure?')"
                                                            class="dropdown-item">
                                                            <i class="fa fa-trash text-danger"></i> លុប
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted">
                                    Showing {{ $item_batches->firstItem() ?? 0 }} to
                                    {{ $item_batches->lastItem() ?? 0 }} of
                                    {{ $item_batches->total() }} entries
                                </div>
                                <div>
                                    {{ $item_batches->appends(request()->query())->links() }}
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            {{-- <small>Records: 1 to 3 of 3</small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item disabled"><a class="page-link" href="#">‹</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">›</a></li>
                            </ul>
                        </nav> --}}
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
