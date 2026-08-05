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

    <section class="contianer-fluid p-2">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center m-3">
                <h3 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> Adjustment List</h3>
                <div class="text-right">
                    <a href="{{ url('inventory/adjustmentCreate') }}" class="btn btn-info">
                        <i class="fa fa-plus"></i> Add Adjustment
                    </a>
                </div>
            </div>

            <!-- Search & Filters -->
            <div class="m-3">
                <form method="GET" class="form-inline mb-3 d-flex justify-content-between align-items-center w-100">
                    <!-- Dropdown -->
                    <div class="btn-group">
                        <div class="dropdown">
                            <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-eye"></i>
                                <span style="font-style: italic; font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-xs">
                                <a class="dropdown-item"><span style="font-size:12px; font-style: italic;">បង្ហាញ</span></a>
                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                    class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                    style="font-size:12px;">ចំនួន ១០</a>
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

                    <!-- Search -->
                    <div class="card-tools">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="ស្វែងរក">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th><input type="checkbox"> <span>All</span></th>
                            <th>Adjustment Date</th>
                            <th>Reference</th>
                            <th>Delivery Note</th>
                            <th>Branch</th>
                            <th>Product</th>
                            <th>Note</th>
                            <th>File</th>
                            <th style="text-align:right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adjustments as $adjustment)
                            <tr>
                                <td><input type="checkbox" name="selected[]" value="{{ $adjustment->id }}"></td>
                                <td>{{ $adjustment->adjustment_date }}</td>
                                <td></td>
                                <td>{{ $adjustment->invoice_no ?? '-' }}</td>
                                <td>{{ $adjustment->branch_name }}</td>
                                <td></td>
                                <td>{{ $adjustment->note ?? '-' }}</td>
                                <td>
                                    @if ($adjustment->document)
                                        <a href="{{ asset('storage/' . $adjustment->document) }}" target="_blank">View</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td style="text-align:right">
                                    <div class="btn-group">
                                        <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="#" class="dropdown-item">
                                                <i class="fa fa-eye"></i> ព័ត៌មានលំអិត
                                            </a>
                                            <a href="{{ url('inventory/adjustmentEdit/' . $adjustment->id) }}"
                                                class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                {{ trans_choice('core::general.edit', 1) }}
                                            </a>
                                            <a href="{{ url('inventory/adjustmentDelete/' . $adjustment->id) }}"
                                                onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                <i class="fa fa-trash text-danger"></i> លុប
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No adjustments found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $adjustments->links() }}
            </div>
        </div>
    </section>
@endsection
