@extends('core::layouts.master')
@section('title')
    បញ្ជីរបើកប្រាក់ខែ
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>បញ្ជីរបើកប្រាក់ខែ</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">បញ្ជីរបើកប្រាក់ខែ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table  table-striped table-hover table-condensed" id="data-table">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                {{ trans_choice('core::general.id',1) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('user')}}">
                                ឈ្មោះបុគ្គលិក
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('date')}}">
                                {{ trans_choice('core::general.date',1) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('gross_amount')}}">
                                ប្រាក់ខែ
                            </a>
                        </th>
                        <th>ស្ថានភាពបង់ប្រាក់</th>
                      
                    </tr>
                    </thead>
                    <tbody>
                        {{dd()}}
                    @foreach($payroll as $key)
                        <tr>
                            <td>
                                <a href="{{url('payroll/' . $key->id . '/show')}}">
                                    <span>{{$key->id}}</span>
                                </a>
                            </td>
                            <td>
                                <a href="{{url('user/' . $key->user_id . '/show')}}">
                                     <span>{{$key-> first_name_kh ." ".$key-> last_name_kh }}</span>

                                </a>
                            </td>
                            <td>
                                <span>{{$key->date}}</span>
                            </td>
                            <td>
                                <span>{{number_format($key->gross_amount,2)}}</span>
                            </td>
                            <td>
                                @if($key->payments >= $key->gross_amount)
                                    <span class="badge badge-success">{{trans_choice('payroll::general.paid', 1)}}</span>
                                @elseif($key->payments < $key->gross_amount && $key->payments > 0)
                                    <span class="badge badge-warning">{{trans_choice('payroll::general.partially_paid', 1)}}</span>
                                @else
                                    <span class="badge badge-danger">{{trans_choice('payroll::general.unpaid', 1)}}</span>
                                @endif
                            </td>
                            
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-4">
                        <div>{{ trans_choice('core::general.page',1) }} {{$data->currentPage()}} {{ trans_choice('core::general.of',1) }} {{$data->lastPage()}}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-center">
                            {{$data->links()}}
                        </div>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                records:{!!json_encode($data)!!},
                selectAll: false,
                selectedRecords: []
            },
            methods: {
                
            },
        })
    </script>
@endsection
