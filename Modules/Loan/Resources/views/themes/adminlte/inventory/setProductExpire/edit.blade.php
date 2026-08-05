@extends('core::layouts.master')

@section('title')
    {{ trans_choice('loan::general.addProductExpiry', 1) }}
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
                        <li class="breadcrumb-item"><a href="{{ url('inventory/group') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះផ្សេងៗ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតផលិតផលផុតកំណត់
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
            <div class="col-md-3">
                <div class="card">
                    <div class="m-3">
                        <h7 style="font-weight: bold;"><i
                                class="fas fa-cogs"></i>{{ trans_choice('loan::general.productExpiryList', 1) }}</h7>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ url('inventory/setProductExpireEdit/' . $product->id) }}">
                            @csrf
                            <div class="form-group">
                                <label>{{ trans_choice('loan::general.branch', 1) }}</label>
                                <select name="branch_id" class="form-control" required>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id', $product->branch_id) == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>{{ trans_choice('loan::general.productName', 1) }}</label>
                                <input type="text" name="product_name" class="form-control"
                                    value="{{ old('product_name', $product->product_name) }}" required>
                            </div>

                            <div class="form-group">
                                <label>{{ trans_choice('loan::general.expiryDate', 1) }}</label>
                                <input type="date" name="expiry_date" class="form-control"
                                    value="{{ old('expiry_date', $product->expiry_date) }}" required>
                            </div>

                            <button type="submit" class="btn btn-primary"
                                style="float: right">{{ trans('loan::general.save') }}</button>
                        </form>

                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card">
                    <div class="m-3">
                        <h7 style="font-weight: bold;"><i class="fas fa-list"></i> Product Expiry List</h7>
                    </div>
                    <div class="card-body">
                        <form method="GET"
                            class="form-inline mb-3 d-flex justify-content-between align-items-center w-100">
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

                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                <tr>
                                    <th>{{ trans_choice('loan::general.no', 1) }}</th>
                                    <th>{{ trans_choice('loan::general.branch', 1) }}</th>
                                    <th>{{ trans_choice('loan::general.product', 1) }}</th>
                                    <th>{{ trans_choice('loan::general.expiryDate', 1) }}</th>
                                    <th>{{ trans_choice('loan::general.status', 1) }}</th>
                                    <th>{{ trans_choice('loan::general.action', 1) }}</th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $product->branch_name }}</td>
                                        <td>{{ $product->product_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($product->expiry_date)->format('d-m-Y') }}</td>
                                        <td>
                                            @if ($product->expiry_date < now())
                                                <span class="badge bg-danger">Expired</span>
                                            @elseif(\Carbon\Carbon::parse($product->expiry_date)->diffInDays(now()) <= 7)
                                                <span class="badge bg-warning">Expiring Soon</span>
                                            @else
                                                <span class="badge bg-success">Valid</span>
                                            @endif
                                        </td>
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
                                                    <a href="{{ url('inventory/setProductExpireEdit/' . $product->id) }}"
                                                        class="dropdown-item">
                                                        <i class="far fa-edit"></i>
                                                        {{ trans_choice('core::general.edit', 1) }}
                                                    </a>
                                                    <a href="{{ url('inventory/setProductExpireDelete/' . $product->id) }}"
                                                        onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                        <i class="fa fa-trash text-danger"></i> លុប
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-between">
                            <div>Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                                {{ $products->total() }} entries</div>
                            <div>{{ $products->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
