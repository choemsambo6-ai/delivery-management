@extends('core::layouts.master')

@section('title')
    {{ trans_choice('loan::general.list_qrcode', 1) }}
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
            <div class="col-sm-12">
                <ol class="breadcrumb float-sm-left">
                    <li class="breadcrumb-item">
                        <a href="{{ url('dashboard') }}">
                            <i class="fas fa-home"></i>
                            {{ trans_choice('dashboard::general.dashboard', 1) }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ url('loan') }}">
                            <i class="fas fa-info"></i>
                            ប្រតិបត្ដិការ
                        </a>
                    </li>
                    <li class="breadcrumb-item active">
                        <i class="fas fa-eye"></i>
                        {{ trans_choice('loan::general.list_qrcode', 1) }}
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
    <!-- Main content -->
    <div class="row">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success w-100">{{ session('success') }}</div>
        @endif
        @include('loan::themes.adminlte.delivery.print_qrcode.menu_print')
        <div class="col-md-10">
            
            <section class="container-fluid my-4">
                <div class="card">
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
                            <div class="card-body p-2 table-responsive">
                                <h3 class="m-0 text-center p-2" style="background-color: #007bff; color: white; font-size:16px">
                                    {{ trans_choice('loan::general.print_list_qrcode', 1) }}
                                </h3>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>{{ trans_choice('loan::general.no', 1) }}</th>
                                            <th>{{ trans_choice('loan::general.date', 1) }}</th>
                                            <th>{{ trans_choice('loan::general.created_by', 1) }}</th>
                                            <th>{{ trans_choice('loan::general.number', 1) }}</th>
                                            <th class="text-center">{{ trans_choice('loan::general.activity', 1) }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php  $i =1 ;?>
                                        
                                        @foreach($data as $item)
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>{{ $item->date }}</td>
                                            <td>{{ $item->roles }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td class="text-center">
                                            <a href="{{ url('/delivery/qrcodeblank/' . $item->id) }}"><i class="fas fa-print" style="font-size: 25px;color:#4b4bc5"></i></a>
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
</div>

@endsection

<style>
    @import url('https://fonts.googleapis.com/css2?family=Battambang&family=Roboto&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@100..900&display=swap');

    

    .section-title {
        font-family: 'Battambang', Roboto, sans-serif !important;
        font-size: 13px;
    }
</style>

@section('scripts')
    
@endsection
