@extends('core::layouts.master')

@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ __('Stock Transaction') }}
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}">
                                <i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url('inventory/stock_transaction') }}">
                                <i class="fas fa-cogs"></i> ប្រតិបត្ដិការសម្ភារះ
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-list"></i> បញ្ជីប្រតិបត្តិការផលិតផល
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
            <form method="GET" class="form-inline mb-3 d-flex justify-content-between align-items-center w-100 mt-3">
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

                <!-- Right side: Search -->
                <div class="card-tools p-2">
                    <form class="form-inline" action="{{ url('loan') }}" method="GET">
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

            </form>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="">
                            <tr>
                                <th>{{ trans_choice('loan::general.category', 1) }}</th>
                                {{-- <th>{{ trans_choice('loan::general.item_code', 1) }}</th> --}}
                                <th>{{ trans_choice('loan::general.name', 1) }}</th>
                                <th>{{ trans_choice('loan::general.transaction_type', 1) }}</th>
                                <th>{{ trans_choice('loan::general.qty', 1) }}</th>
                                <th>{{ trans_choice('loan::general.purchase_price', 1) }}</th>
                                <th>{{ trans_choice('loan::general.date', 1) }}</th>
                                <th>{{ trans_choice('loan::general.description', 1) }}</th>
                                <th class="text-right">{{ trans_choice('loan::general.action', 1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($itemStock as $item)
                                <tr>
                                    <td>{{ $item->group }}</td>
                                    {{-- <td>{{ $item->item_code }}</td> --}}
                                    <td>{{ $item->name }}</td>
                                    <td>{{ ucfirst($item->types ?? '-') }}</td>
                                    <td>{{ number_format($item->quantity ?? 0, 2) }} {{ $item->symbol ?? '' }}</td>
                                    <td>{{ number_format($item->purchase_price ?? 0, 2) }}</td>
                                    <td>{{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>{{ $item->description ?? '-' }}</td>
                                    <td style="text-align:right">
                                        <div class="btn-group">
                                            <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="#" class="dropdown-item">
                                                    <i class="fa fa-eye"></i> ព័ត៌មានលំអិត
                                                </a>
                                                <a href="{{ url('inventory/stock_transaction_edit/' . $item->id) }}"
                                                    class="dropdown-item">
                                                    <i class="far fa-edit"></i>
                                                    {{ trans_choice('core::general.edit', 1) }}
                                                </a>
                                                <a href="{{ url('inventory/stock_transaction_delete/' . $item->id) }}"
                                                    onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                    <i class="fa fa-trash text-danger"></i> លុប
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-info-circle"></i> No stock transactions found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-3 p-2">
                        <small class="text-muted">
                            Showing {{ $itemStock->firstItem() ?? 0 }} to {{ $itemStock->lastItem() ?? 0 }} of
                            {{ $itemStock->total() }} entries
                        </small>
                        <div>
                            {{ $itemStock->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
