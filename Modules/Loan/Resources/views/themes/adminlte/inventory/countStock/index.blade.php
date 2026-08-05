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
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/group') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះផ្សេងៗ</a></li>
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
                <h3 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i> Category List</h3>
                <div class="text-right">
                    <a href="#" class="btn btn-info" data-toggle="modal" data-target="#addContStockModal">
                        <i class="fa fa-plus"></i> Count Stock
                    </a>
                </div>
            </div>

            <!-- Search & Filters -->
            <div class="m-3">
                <form method="GET" class="form-inline mb-3 d-flex justify-content-between align-items-center w-100">
                    <!-- Per Page Dropdown -->
                    <div class="btn-group">
                        <div class="dropdown">
                            <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-eye"></i>
                                <span style="font-style: italic; font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-xs">
                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                    class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                    style="font-size:12px;">ចំនួន ១០</a>
                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                    class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                    style="font-size:12px;">ចំនួន ២០</a>
                                <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                    class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                    style="font-size:12px;">ចំនួន ៥០</a>
                            </div>
                        </div>
                    </div>

                    <!-- Search -->
                    <div class="card-tools">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="ស្វែងរក">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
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
                            <th>Date</th>
                            <th>Referance</th>
                            <th>Branch</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Type</th>
                            <th>Initial File</th>
                            <th>Final File</th>
                            <th style="text-align:right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockCounts as $stockCount)
                            <tr>
                                <td><input type="checkbox" name="selected[]" value="{{ $stockCount->id }}"></td>
                                <td>{{ $stockCount->created_at }}</td>
                                <td>{{ $stockCount->reference_no }}</td>
                                <td>{{ $stockCount->company_name }}</td>
                                <td>{{ $stockCount->category }}</td>
                                <td>{{ $stockCount->brand }}</td>
                                <td>{{ $stockCount->type }}</td>
                                <td>
                                    @if ($stockCount->initial_file)
                                        @if (Str::endsWith($stockCount->initial_file, ['.jpg', '.jpeg', '.png']))
                                            <img src="{{ asset('storage/' . $stockCount->initial_file) }}"
                                                alt="Initial File" width="60" height="60" style="object-fit:cover;">
                                        @else
                                            <a href="{{ asset('storage/' . $stockCount->initial_file) }}"
                                                target="_blank">Download</a>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if ($stockCount->final_file)
                                        @if (Str::endsWith($stockCount->final_file, ['.jpg', '.jpeg', '.png']))
                                            <img src="{{ asset('storage/' . $stockCount->final_file) }}" alt="Final File"
                                                width="60" height="60" style="object-fit:cover;">
                                        @else
                                            <a href="{{ asset('storage/' . $stockCount->final_file) }}"
                                                target="_blank">Download</a>
                                        @endif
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
                                            <a href="javascript:void(0);" class="dropdown-item edit-btn"
                                                data-category='@json($stockCount)'>
                                                <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                            </a>
                                            <a href="{{ url('inventory/countStockDelete/' . $stockCount->id) }}"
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
            <div class="mt-3">{{ $stockCounts->links() }}</div>
        </div>
    </section>

    <!-- Add Modal -->
    <div class="modal fade" id="addContStockModal" tabindex="-1" role="dialog" aria-labelledby="addStockModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fa fa-plus"></i> Add Stock Count</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('inventory/countStockCreate') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Branch -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Branch</label>
                                    <select name="branch_id" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->company_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category_id" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Brand -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Brand</label>
                                    <select name="brand_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->brand }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Type</label>
                                    <input type="text" name="type" class="form-control" placeholder="Enter Type"
                                        required>
                                </div>
                            </div>

                            <!-- Initial File -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Initial File</label>
                                    <input type="file" name="initial_file" class="form-control" required>
                                </div>
                            </div>

                            <!-- Final File -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Final File</label>
                                    <input type="file" name="final_file" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-info">Save Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Stock Modal -->
    <div class="modal fade" id="editStockModal" tabindex="-1" role="dialog" aria-labelledby="editStockModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="far fa-edit"></i> Edit Stock Count</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="editStockForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        <input type="hidden" name="id" id="editStockId">

                        <div class="row">
                            <!-- Branch -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Branch</label>
                                    <select name="branch_id" id="editBranch" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->company_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category_id" id="editCategory" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Brand -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Brand</label>
                                    <select name="brand_id" id="editBrand" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->brand }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Type</label>
                                    <input type="text" name="type" id="editType" class="form-control" required>
                                </div>
                            </div>

                            <!-- Initial File -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Initial File</label>
                                    <input type="file" name="initial_file" class="form-control">
                                    <small id="editInitialFile"></small>
                                </div>
                            </div>

                            <!-- Final File -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Final File</label>
                                    <input type="file" name="final_file" class="form-control">
                                    <small id="editFinalFile"></small>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-warning">Update Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.edit-btn').click(function() {
                let stock = $(this).data('category');

                $('#editStockId').val(stock.id);
                $('#editBranch').val(stock.branch_id);
                $('#editCategory').val(stock.category_id);
                $('#editBrand').val(stock.brand_id);
                $('#editType').val(stock.type);

                $('#editInitialFile').text(stock.initial_file ? 'Current File: ' + stock.initial_file : '');
                $('#editFinalFile').text(stock.final_file ? 'Current File: ' + stock.final_file : '');

                // Set the form action
                $('#editStockForm').attr('action', '/inventory/countStockEdit/' + stock.id);

                $('#editStockModal').modal('show');
            });
        });
    </script>
@endsection
