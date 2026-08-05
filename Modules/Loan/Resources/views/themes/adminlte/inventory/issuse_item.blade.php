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
                        <li class="breadcrumb-item"><a href="{{ url('inventory/issuse_item') }}"><i class="fas fa-info"></i>
                                ប្រតិបត្ដិការសម្ភារៈ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បង្កើតទីតាំងថ្មី
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    {{-- <deiv class="">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title text-dark">{{ trans_choice('loan::general.issue_item', 1) }}</h3>
                        <div class="card-tools">
                            @can('issue_item_create')
                                <a href="{{ route('admin.issueitem.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ trans_choice('loan::general.issue_item', 1) }}
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('msg'))
                            <div class="alert alert-success">
                                {{ session('msg') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif
                        <div class="table-responsive mailbox-messages">
                            <table class="table item-list" data-export-title="{{ __('Issue Item') }}">
                                <thead>
                                    <tr>
                                        <th>{{ trans_choice('loan::general.item', 1) }}</th>
                                        <th>{{ trans_choice('loan::general.item_category', 1) }}</th>
                                        <th>{{ trans_choice('loan::general.issue_return', 1) }}</th>
                                        <th>{{ trans_choice('loan::general.issue_to', 1) }}</th>
                                        <th>{{ trans_choice('loan::general.issue_by', 1) }}</th>
                                        <th>{{ trans_choice('loan::general.qty', 1) }}</th>
                                        <th>{{ trans_choice('loan::general.status', 1) }}</th>
                                        <th class="text-right noExport">{{ trans_choice('loan::general.action', 1) }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Populated by DataTables -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </deiv>
    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">{{ __('Confirm Return') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="item_issue_id" name="item_issue_id" value="">
                    <p>{{ __('Are you sure to return this item?') }}</p>
                    <ul class="list2">
                        <li>{{ __('Item') }}: <span id="modal_item"></span></li>
                        <li>{{ __('Item Category') }}: <span id="modal_item_cat"></span></li>
                        <li>{{ __('Quantity') }}: <span id="modal_item_quantity"></span></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" class="btn btn-primary btn-ok"
                        data-loading-text="<i class='fas fa-spinner fa-spin'></i> {{ __('Please Wait..') }}">{{ __('Return') }}</button>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="header-title">Dashboard / Count Stock</h5>
            <a class="btn btn-info text-light" data-toggle="modal" data-target="#productModal"><i class="fa fa-plus"></i>
                Count Stock</a>
        </div>
        <form method="GET" class="form-inline mb-3 d-flex justify-content-between align-items-center w-100">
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
            <div class="card-tools">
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
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox"></th>
                    <th>Date <span>↕</span></th>
                    <th>Reference <span>↕</span></th>
                    <th>Warehouse <span>↕</span></th>
                    <th>Category <span>↕</span></th>
                    <th>Brand <span>↕</span></th>
                    <th>Type <span>↕</span></th>
                    <th>Initial File</th>
                    <th>Final File</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="10" class="no-data">No data available in table</td>
                </tr>
            </tbody>
        </table>
        <div class="text-end text-muted">Showing 0 to 0 of 0 entries</div>
    </div>

    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="productDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="productDate">
                    </div>
                    <div class="mb-3">
                        <label for="productReference" class="form-label">Reference</label>
                        <input type="text" class="form-control" id="productReference">
                    </div>
                    <div class="mb-3">
                        <label for="productWarehouse" class="form-label">Warehouse</label>
                        <input type="text" class="form-control" id="productWarehouse">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
@endsection
