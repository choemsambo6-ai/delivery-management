@extends('core::layouts.master')

@section('title')
    បញ្ជីបញ្ជាទិញ
@endsection
 <style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
</style>
@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
         <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/item_store') }}"><i class="fas fa-cogs"></i>
                                {{ trans_choice('inventory::general.list_stock_in', 1)}}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fa fa-bookmark" aria-hidden="true"></i> {{ trans_choice('inventory::general.order_list', 1)}}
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
                        <h6 style="font-weight: bold"><i class="fas fa-cogs"></i> {{ trans_choice('inventory::general.order_list', 1) }}</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="">{{ trans_choice('inventory::general.date', 1) }}</label>
                        <input type="date" name="" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="">{{ trans_choice('inventory::general.branch', 1) }}</label>
                        <select name="" id="" class="form-control">
                            <option value="">{{ trans_choice('inventory::general.select', 1)}}</option>
                            @foreach ($branches as $branch)
                                <option value="">{{ $branch->company_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 text-left" style="margin-top: 28px">
                        <button class="btn btn-info"><i class="fa fa-filter"></i> Filter</button>
                    </div>
                </div>
            </div>
            <div class="row gy-4 p-2">
                <div class="col-md-9 col-sm-9">
                    <a href="{{ url('inventory/purchase_create') }}"
                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> {{ trans_choice('inventory::general.add_new', 1) }}
                    </a>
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
                                        style="font-size:12px;">{{  trans_choice('inventory::general.show', 10) }} ​១០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show', 20) }} ២០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show', 50) }} ៥០</a>

                                    <div class="dropdown-divider"></div>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.ascending', 1) }}</a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending', 1) }}</a>
                                                </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-tools p-2" style="float:right">
                        <form class="form-inline ml-0 ml-md-3" action="{{ url('loan') }}" method="GET">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control"
                                    value="{{ request('search') }}" placeholder="{{ trans_choice('inventory::general.search', 1) }}">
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
                            <th>{{ trans_choice('inventory::general.no', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.date', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.customer_name', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.reference', 1)}}</th>
                            <!-- <th style="white-space: nowrap;">ថ្លៃឈ្នួលដឹកជញ្ជូន</th> -->
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.purchase_status', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.total_plus', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.paid_amount', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.due_amount', 1) }}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('inventory::general.payment_status', 1) }}</th>
                            <th>{{ trans_choice('inventory::general.action', 1) }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items ?? [] as $index => $purchase)
                            <tr>
                                <td style="text-align:center">{{ $index + 1 }}</td>
                                <td style="white-space: nowrap;">{{ $purchase->purchase_date }}
                                    <br/>
                                    <span style="font-size:8px;">ឃ្លាំង ({{ $purchase->warehouse_name }})</span>
                                </td>
                                <td>{{ $purchase->client_name }}</td>
                                <td>{{ $purchase->reference_no }}</td>
                                <!-- <td>{{ number_format($purchase->shipping_cost, 2) }}</td> -->
                                <td style="white-space: nowrap;"><span class="badge badge-info">{{ $purchase->status }}</span></td>
                                <td>{{ number_format($purchase->grand_total ?? 0, 2) }}</td>
                                <td>{{ number_format($purchase->paid_amount ?? 0, 2) }}</td>
                                <td>{{ number_format($purchase->grand_total-$purchase->paid_amount ?? 0, 2) }}</td>
                                <td style="white-space: nowrap;">
                                    @if($purchase->payment_status_id==1 || $purchase->payment_status_id==4)
                                        <span class="badge badge-danger">{{ $purchase->payemnt_status }}</span>
                                    @else
                                        <span class="badge badge-info">{{ $purchase->payemnt_status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="#" class="dropdown-item"><i class="fa fa-eye"></i>
                                                ព័ត៌មានលំអិត</a>
                                            <a href="{{ url('inventory/purchase_edit/' . $purchase->id) }}"
                                                class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                            </a>
                                            <a href="{{ url('inventory/purchase_delete/' . $purchase->id) }}"
                                                onclick="return confirm('Are you sure?')" class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                <i class="fa fa-trash text-danger"></i> លុប
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">{{ trans_choice('inventory::general.no_purchase_found', 1) }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-2">{{ $items->links() ?? '' }}</div>
            </div>
        </div>
    </div>
@endsection
