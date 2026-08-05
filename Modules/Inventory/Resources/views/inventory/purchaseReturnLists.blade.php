@extends('core::layouts.master')

@section('title', 'Purchase Returns')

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
                                បញ្ជីសម្ភារះ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fa fa-bookmark" aria-hidden="true"></i>
                            បញ្ជីរបញ្ជាទិញត្រឡប់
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
        <div class="card">
            <div class="m-3">
                <div class="head d-flex align-items-center justify-content-between">
                    <div class="title">
                        <h6 style="font-weight: bold"><i class="fas fa-cogs"></i> បញ្ជីរបញ្ជាទិញត្រឡប់ </h6>
                    </div>
                </div>
            </div>
            <div class="row gy-4 p-2">
                <div class="col-md-9 col-sm-9">
                    <a href="{{ url('inventory/purchaseReturnCreate') }}"
                        class="btn btn-info btn-sm @if (Auth()->user()->eod_enable == 1) isDisabled @endif">
                        <i class="fas fa-plus"></i> បន្ថែមថ្មី
                    </a>
                    <!-- Left side: Dropdown -->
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
                                <input type="text" name="search" class="form-control" value="{{ request('search') }}"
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

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ល.រ</th>
                            <th>កាលបរិច្ឆេទ</th>
                            <th>ឯកសារយោង</th>
                            <th>អ្នកផ្គត់ផ្គង់</th>
                            <th>ចំនួនឥវ៉ានត្រឡប់</th>
                            <th>ទឹកប្រាក់</th>
                            <th class="text-end">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($returns as $index => $item)
                            <tr>
                                <td>{{ $returns->firstItem() + $index }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                                <td>{{ $item->reference_no }}</td>
                                <td>{{ $item->supplier_name }}</td>
                                <td>{{ $item->total_qty }}</td>
                                <td>
                                    {{ $item->grand_total }}
                                </td>
                                
                                <td class="text-end">
                                    <div class="btn-group">
                                        <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="#" class="dropdown-item"><i class="fa fa-eye"></i>
                                                ព័ត៌មានលំអិត</a>
                                            <a href="{{ url('inventory/purchaseReturnEdit/' . $item->id) }}"
                                                class="dropdown-item">
                                                <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                            </a>
                                            <a href="{{ url('inventory/purchaseReturnDelete/' . $item->id) }}"
                                                onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                <i class="fa fa-trash text-danger"></i> លុប
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No purchase returns found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $returns->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
