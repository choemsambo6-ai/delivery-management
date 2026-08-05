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
                        <li class="breadcrumb-item"><a href="{{ url('inventory/categoty') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fa fa-bookmark" aria-hidden="true"></i> បញ្ជីរផ្តេរស្ដុក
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
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            
             <div class="row gy-4 p-2">
                <div class="col-md-9 col-sm-9">
                    <a href="{{ url('inventory/add_stock_transferCreate') }}"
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
            <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="text-align:center">ល.រ</th>
                                <th>កាលបរិច្ឆេទ</th>
                                <th>ឯកសារយោង</th>
                                <th>ផ្ទេរពីឃ្លាំង</th>
                                <th>ទៅឃ្លាំង</th>
                                <th style="text-align:center">ថ្លៃឈ្នួលដឹកជញ្ជូន</th>
                                <th>ផ្សេង</th>
                                <th style="text-align:center">សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $key => $transfer)
                                <tr>
                                    <td style="text-align:center">{{ $items->firstItem() + $key }}</td>
                                    <td>{{ $transfer->transfer_date }}</td>
                                    <td>{{ $transfer->reference_no }}</td>
                                    <td>សាខា៖ {{ getWarehousesName($transfer->from_warehouse_id)->branch_name }} ({{ getWarehousesName($transfer->from_warehouse_id)->name }})</td>
                                    <td>សាខា៖ {{ getWarehousesName($transfer->from_warehouse_id)->branch_name }} ({{ getWarehousesName($transfer->to_warehouse_id)->name }})</td>
                                    <td style="text-align:right">{{ number_format($transfer->shipping_cost,0) }}</td>
                                    <td>{{ $transfer->note }}</td>
                                    <td style="text-align:center">
                                        <div class="btn-group">
                                            <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="#" class="dropdown-item">
                                                    <i class="fa fa-eye"></i> ព័ត៌មានលំអិត
                                                </a>
                                                <a href="{{ url('inventory/addStockTransferEdit/' . $transfer->id) }}"
                                                    class="dropdown-item">
                                                    <i class="far fa-edit"></i>
                                                    {{ trans_choice('core::general.edit', 1) }}
                                                </a>
                                                <a href="{{ url('inventory/addStockTransferDelete/' . $transfer->id) }}"
                                                    onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                    <i class="fa fa-trash text-danger"></i> លុប
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No Transfers Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-2 p-2">
                    {{ $items->links() }}
                </div>
            </div>
    </div>
@endsection
