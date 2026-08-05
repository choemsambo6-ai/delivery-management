@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.manage_delivery', 2) }}
@endsection
@section('styles')
    <style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
        
    </style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជីគ្រប់គ្រង់ការដឹកជញ្ជូន</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card" style="padding:10px;">
                <div class="row gy-4">
                    <div class="col-md-9 col-sm-9">
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-eye"></i> <span
                                        style="font-style: italic;font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span
                                            style="font-size:12px;font-style: italic;">បង្ហាញ</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ចំនួន​១០
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ចំនួន ២០
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">ចំនួន ៥០</a>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ពីតូចទៅធំ
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ពីធំទៅតូច
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-tools">
                            <form class="form-inline ml-0 ml-md-3" action="{{ url('delivery') }}">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="s" class="form-control" value="{{ request('s') }}"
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
            </div>
            <div class="card-body p-0 table-responsive"  style=" white-space:nowrap;">
                <table id="data-table" class="table table-striped table-condensed table-hover">
                    <thead>
                        <tr>
                            <th>
                                <span>{{ trans_choice('core::general.id', 1) }}</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>សាខា</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>ម៉ោងចាប់ផ្តើមធ្វើការ</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>ម៉ោងបញ្ចប់ធ្វើការ</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>លេខទីតាំង(Lat Map)</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>លេខទីតាំង(Lng Map)</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>ព្រីន QR Code</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span>1</span>
                            </td>
                            <td>
                                <span style="white-space: nowrap;">{{ $data->name }}</span>
                            </td>
                            <td><span class="badge badge-success">{{ $data->on_duty_time }}</span></td>
                            <td><span class="badge badge-success">{{ $data->off_duty_time }}</span></td>
                            <td><span class="badge badge-warning">{{ $data->lat_qrcode }}</span></td>
                            <td><span class="badge badge-warning">{{ $data->lng_qrcode }}</span></td>
                            <td>
                                <a href="{{ url('manage-hr/printqrcode/' .$data->qrcode_id.'') }}" class="dropdown-item">
                                    <i class="fa fa-qrcode"></i>
                                    <span>Print QR</span>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
<script>
    var app = new Vue({
        el: "#app",
        data: {
            selectAll: false,
            selectedRecords: [],
            users: users,
            
        },
        methods: {

            
        },
    })
</script>

@endsection
