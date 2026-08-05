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
    <div class="container-fluid">
        <div class="row">
            @include('loan::themes.adminlte.inventory.inventory_slidebar')
            <div class="col-md-3">
                <div class="card">
                    <div class="m-3">
                        <h7 class="mb-0" style="font-weight: bold;"><i class="fas fa-cogs"></i>
                            {{ trans('loan::general.add_group') }}</h7>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ url('inventory/group_edit/' . $group->id) }}">
                            @csrf
                            <div class="form-group d-flex">
                                <div>
                                    <label for="branch_id"
                                        class="control-label">{{ trans_choice('core::general.branch', 1) }}</label>
                                    <select style="width: 200px; margin-right: 15px;"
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
                                    <span><b>All</b></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>{{ trans('loan::general.group') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                <input type="text" name="group" class="form-control" value="{{ $group->group }}"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>{{ trans('loan::general.category') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == $group->category_id ? 'selected' : '' }}>
                                            {{ $category->item_category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>{{ trans('loan::general.description') }}<sup  style="color:red;font-weight:bold">*</sup></label>
                                <textarea name="description" class="form-control" required>{{ $group->description }}</textarea>
                            </div>
                            <button type="submit"
                                class="btn btn-primary float-right">{{ trans('loan::general.update') }}</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Income Head List Table -->
            <div class="col-md-7">
                <div class="card m-0 p-0">
                    <div class="m-3">
                        <h7 class="mb-0" style="font-weight: bold;"><i class="fas fa-list"></i>
                            {{ trans('loan::general.group_category_list') }}</h7>
                    </div>
                    <div class="card-body">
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
                        <div class="table-responsive mt-4">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans('loan::general.id') }}</th>
                                        <th>{{ trans('loan::general.category') }}</th>
                                        <th>{{ trans('loan::general.description') }}</th>
                                        <th>{{ trans('loan::general.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($item_group_category as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->item_category }}</td>
                                            <td>{{ $item->group }}</td>
                                            <td>{{ $item->description }}</td>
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
                                                        <a href="{{ url('inventory/group_edit/' . $item->id) }}"
                                                            class="dropdown-item">
                                                            <i class="far fa-edit"></i>
                                                            {{ trans_choice('core::general.edit', 1) }}
                                                        </a>
                                                        <a href="{{ url('inventory/group_delete/' . $item->id) }}"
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
                                    Showing {{ $item_group_category->firstItem() ?? 0 }} to
                                    {{ $item_group_category->lastItem() ?? 0 }} of
                                    {{ $item_group_category->total() }} entries
                                </div>
                                <div>
                                    {{ $item_group_category->appends(request()->query())->links() }}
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
@section('scripts')
    <script>
        public

        function group_edit(Request $request, $id) {
            $group = DB::table('item_group_category') - > where('id', $id) - > first();

            if ($request - > isMethod('post')) {
                $validator = Validator::make($request - > all(), [
                    'group' => 'required|string|max:255',
                    'category_id' => 'required|integer|exists:item_category,id',
                    'description' => 'required|string|max:255',
                ]);

                if ($validator - > fails()) {
                    return redirect() - > back() - > withErrors($validator) - > withInput();
                }

                DB::table('item_group_category') - > where('id', $id) - > update([
                    'group' => $request - > input('group'),
                    'category_id' => $request - > input('category_id'),
                    'description' => $request - > input('description'),
                ]);

                return redirect('inventory/group') - > with('success', 'Group updated successfully!');
            }

            $categories = DB::table('item_category') - > get();
            return theme_view('loan::inventory.group_edit', compact('group', 'categories'));
        }
    </script>
@endsection
