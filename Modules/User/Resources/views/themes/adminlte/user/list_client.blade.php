@extends('core::layouts.master')
@section('title')
    {{ trans_choice('user::general.user', 2) }}
@endsection
<style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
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
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>គ្រប់គ្រង់អ្នកប្រើប្រាស់</h5>
                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                href="{{ url('dashboard') }}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ trans_choice('user::general.user_list', 1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
<div class="container-fluid">
    <!-- Main content -->
    <div class="row">
       @include('user::themes.adminlte.user.menu_user')

        <div class="col-md-10">
            <!-- Main content -->
            <section class="content">
                <div class="card">
                    <div class="card-header">
                        @can('user.users.create')
                            <a href="{{ url('setting/user/create') }}" class="btn btn-info btn-sm">
                                <i class="fas fa-plus"></i> {{ trans_choice('user::general.create_a_new_username', 1) }}
                            </a>
                        @endcan
                        {{-- <a href="{{ route('user.exportusers_excel') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i>{{ trans_choice('core::general.download',1) }} (Excel)
                        </a> --}}
                        <?php
                        $i = 1;
                        ?>
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-wrench"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span>Show</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}">
                                        10
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}">
                                        20
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}">50</a>
                                    <a class="dropdown-item">Order</a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}">
                                        ASC
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}">
                                        DESC
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <form class="form-inline ml-0 ml-md-3" action="{{ url('setting/user/list_user_client') }}">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="s" class="form-control" value="{{ request('s') }}"
                                        placeholder="Search">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table id="data-table" class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <a href="{{ table_order_link('id') }}">
                                            <span>{{ trans_choice('core::general.id', 1) }}</span>
                                        </a>
                                    </th>
                                    <!-- <th><span> {{ trans_choice('user::general.document', 1) }}</span></th> -->
                                    <!-- <th style="text-align:center"><span>{{ trans_choice('user::general.employee_code', 1) }}</span>
                                    </th> -->
                                    <th style="text-align:left">
                                        <a href="{{ table_order_link('first_name') }}">
                                        <span>{{ trans_choice('user::general.user_name', 1) }}</span>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ table_order_link('email') }}">
                                            <span>{{ trans_choice('user::general.phone', 1) }}</span>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ table_order_link('email') }}">
                                            <span>{{ trans_choice('user::general.emails', 1) }}</span>
                                        </a>
                                    </th>
                                    <!-- <th><span
                                        >{{ trans_choice('user::general.role', 2) }}</span></th> -->
                                
                                    <th>
                                        <a href="{{ table_order_link('first_name') }}">
                                            <span>{{ trans_choice('user::general.status', 1) }}</span>
                                        </a>
                                    </th>
                                    <th>{{ trans_choice('core::general.action', 1) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $key)
                                    <tr>
                                        <td class="nk-tb-col  tb-col-mb" style="vertical-align: middle;">
                                            <a href="{{ url('setting/user/' . $key->id . '/show') }}">
                                                <span>{{ $i++ }}</span>
                                            </a>
                                        </td>
            
                                        <!-- <td style="text-align:center;vertical-align: middle;"> <span>{{ $key->staff_code }}</span></td> -->
                                        <td style="text-align:left;vertical-align: middle;">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <a href="{{ url('setting/user/' . $key->id . '/show') }}">
                                                        @if (!empty($key->photo))
                                                            <img class="img-circle img-size-32 mr-2"
                                                                src="{{ asset('storage/uploads/' . $key->photo) }}"
                                                                alt="User Image"
                                                                style="margin-top:20px">
                                                        @else
                                                            <img class="img-circle img-size-32 mr-2"
                                                                src="{{ asset('themes/adminlte/img/user.png') }}"
                                                                style="margin-top:20px">
                                                        @endif
                                                    </a>
                                                </div>
                                                <div class="col-md-10">
                                                        <li style="list-style-type: none;">
                                                            <a href="{{ url('setting/user/' . $key->id . '/show') }}">
                                                                <span class="tb-lead">{{ strtoupper($key->first_name) }}
                                                                    {{ strtoupper($key->last_name) }}</span> 
                                                            </a>
                                                        </li>
                                                        <li style="list-style-type: none;">{{ $key->staff_code }}</li>
                                                        <li style="list-style-type: none;">
                                                            <span class="badge badge-success"> {{ $key->roles->first()->name ?? 'No Role' }}</span>
                                                        </li>
                                                </div>             
                                            </div>              
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <span>{{ $key->phone }}</span>
                                        </td>
                                    <td style="vertical-align: middle;">
                                            <span>{{ $key->email }}</span>
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <span>
                                                @if ($key->status == "active")
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-warning">InActive</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td style="vertical-align: middle;"> 
                                            <div class="btn-group">
                                                <button href="#" class="btn btn-default dropdown-toggle"
                                                    data-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="{{ url('setting/user/' . $key->id . '/show') }}" class="dropdown-item">
                                                        <i class="far fa-eye"></i>
                                                        <span>{{ trans_choice('core::general.detail', 1) }}</span>
                                                    </a>
                                                

                                                    @can('user.users.edit')
                                                        <a href="{{ url('setting/user/' . $key->id . '/edit') }}" class="dropdown-item">
                                                            <i class="far fa-edit"></i>
                                                            <span>{{ trans_choice('core::general.edit', 1) }}</span>
                                                        </a>
                                                    @endcan
                                                    <div class="dropdown-divider"></div>
                                                        @can('user.users.destroy')
                                                            @if ($key->status == "active")
                                                                <a href="{{ url('setting/user/' . $key->id . '/destroy') }}"
                                                                    class="dropdown-item confirm">
                                                                    <i class="fas fa-trash"></i>
                                                                    <span>{{ trans_choice('user::general.inactive', 2) }}</span>
                                                                </a>
                                                            @else
                                                                <a href="{{ url('setting/user/' . $key->id . '/destroy') }}"
                                                                    class="dropdown-item confirm">
                                                                    <i class="fa fa-check"></i>
                                                                    <span>{{ trans_choice('user::general.active', 2) }}</span>
                                                                </a>
                                                            @endif
                                                            
                                                        @endcan
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-4">
                                <div>{{ trans_choice('core::general.page', 1) }} {{ $data->currentPage() }}
                                    {{ trans_choice('core::general.of', 1) }} {{ $data->lastPage() }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex justify-content-center">
                                    {{ $data->links() }}
                                </div>
                            </div>
                            <div class="col-md-4">

                            </div>
                        </div>

                    </div>

                </div>

            </section>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                records: {!! json_encode($data) !!},
                selectAll: false,
                selectedRecords: []
            },
            methods: {
                selectAllRecords() {
                    this.selectedRecords = [];
                    if (this.selectAll) {
                        this.records.data.forEach(item => {
                            this.selectedRecords.push(item.id);
                        });
                    }
                },
            },
        })
    </script>
@endsection
