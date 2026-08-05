@extends('core::layouts.master')
@section('title')
    {{ trans_choice('inventory::general.categoryList', 1) }}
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
                                {{ trans_choice('inventory::general.product_category',1) }}</a></li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('inventory::general.create_product_category',1) }}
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
        @include('inventory::inventory.inventory_slidebar')
        <div class="col-md-10">
            <div class="card">

                <div class="d-flex justify-content-between align-items-center m-3">
                    <h6 class="card-title" style="font-weight: bold"><i class="fas fa-cogs"></i>
                        {{ trans('inventory::general.product_category_list') }}</h6>
                </div>
                <div class="row gy-4 p-2">
                    <div class="col-md-9 col-sm-9">
                        <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#addCategoryModal">
                            <i class="fa fa-plus"></i> {{ trans('inventory::general.add_new') }}
                        </a>
                        <!-- Left side: Dropdown -->
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-eye"></i>
                                    <span style="font-style: italic; font-size:14px;">{{ trans_choice('inventory::general.show_entrie',1) }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span
                                            style="font-size:12px; font-style: italic;">{{ trans_choice('inventory::general.show',1) }}</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show',1) }} ១០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show',1) }} ២០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show',1) }} ៥០</a>

                                    <div class="dropdown-divider"></div>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending',1) }}</a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending',1) }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-tools p-2">
                            <form class="form-inline ml-0 ml-md-3" action="{{ url('loan') }}" method="GET">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        value="{{ request('search') }}" placeholder="{{ trans_choice('inventory::general.search',1) }}">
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
                <div class="table-responsive" style="margin-top:-10px">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><input type="checkbox"> <span>All</span></th>
                                <th>{{ trans_choice('inventory::general.image',1) }}</th>
                                <th>{{ trans_choice('inventory::general.category',1) }}</th>
                                <th style="text-align:right">{{ trans_choice('inventory::general.action',1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoryLists as $categoryList)
                                <tr>
                                    <td><input type="checkbox" name="selected[]" value="{{ $categoryList->id }}"></td>
                                    <td>
                                        @if ($categoryList->image && file_exists(public_path($categoryList->image)))
                                            <img src="{{ asset($categoryList->image) }}"
                                                alt="{{ $categoryList->image }}"
                                                style="width:80px; height:80px; object-fit:cover; border-radius:50%;">
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $categoryList->name_kh }}</td>
                                    <td style="text-align:right">
                                        <div class="btn-group">
                                            <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="javascript:void(0);" class="dropdown-item edit-btn"
                                                    data-category='@json($categoryList)'>
                                                    <i class="far fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                                </a>

                                                <a href="{{ url('inventory/categoryListDelete/' . $categoryList->id) }}"
                                                    onclick="return confirm('Are you sure?')" class="dropdown-item">
                                                    <i class="fa fa-trash text-danger"></i> {{ trans_choice('inventory::general.delete', 1) }}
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
                <div class="mt-3">{{ $categoryLists->links() }}</div>
            </div>
        </div>
    </section>

    <!-- Add Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fa fa-plus"></i> {{ trans_choice('inventory::general.add_category',1) }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('inventory/categoryListCreate') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> {{ trans_choice('inventory::general.category_name_english',1) }}</label>
                                    <input type="text" name="category" class="form-control" required
                                        value="{{ old('category') }}">
                                    <input type="hidden" name="customer_id" class="form-control"
                                        value="{{ $_GET['customer_id']}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.category_name_english',1) }}</label>
                                    <input type="text" name="category_kh" class="form-control" required
                                        value="{{ old('category_kh') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.image',1) }}</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.parent_category',1) }} </label>
                                    <select name="categories_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_kh }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-info"><i class="fas fa-plus"></i> Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog"
        aria-labelledby="editCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="far fa-edit"></i>{{ trans_choice('inventory::general.edit_category',1) }} </h5>
                    <button type="button" class="close text-white" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="editCategoryId">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.category_name_english',1) }}</label>
                                    <input type="text" name="category" id="editCategory" class="form-control"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.category_name_khmer',1) }}</label>
                                    <input type="text" name="category_kh" id="editCategoryKh" class="form-control"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.image',1) }}</label>
                                    <input type="file" name="image" class="form-control">
                                    <small id="currentImage"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ trans_choice('inventory::general.parents_category',1) }}</label>
                                    <select name="categories_id" id="editParentCategory" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_kh }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary btn-close"
                                data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-warning">{{ trans_choice('inventory::general.edit_category',1) }}</button>
                        </div>
                    </form>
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

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.edit-btn').click(function() {
                let category = $(this).data('category');

                $('#editCategoryId').val(category.id);
                $('#editCategory').val(category.name);
                $('#editCategoryKh').val(category.name_kh);
                $('#editParentCategory').val(category.parent_id);

                if (category.image) {
                    $('#currentImage').html(
                        `<a href="/${category.image}" target="_blank">View Current Image</a>`
                    );
                } else {
                    $('#currentImage').text('No image uploaded');
                }

                $('#editCategoryForm').attr('action', '/inventory/categoryListEdit/' + category.id);

                $('#editCategoryModal').modal('show');
            });
        });
    </script>
@endsection
