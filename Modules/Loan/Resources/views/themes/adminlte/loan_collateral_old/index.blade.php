@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.collateral',1) }}  {{ trans_choice('core::general.type',2) }}
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>បញ្ជីរទ្រព្យបញ្ជាំ</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">បញ្ជីរទ្រព្យបញ្ជាំ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <div class="btn-group">
                    <div class="dropdown">
                        <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                           data-toggle="dropdown">
                            <i class="fas fa-wrench"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-xs">
                            <a class="dropdown-item"><span>Show</span></a>
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>10])}}"
                               class="dropdown-item {{request('per_page')==10?'active':''}}">
                                10
                            </a>
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>20])}}"
                               class="dropdown-item {{(request('per_page')==20||!request('per_page'))?'active':''}}">
                                20
                            </a>
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>50])}}"
                               class="dropdown-item {{request('per_page')==50?'active':''}}">50</a>
                            <a class="dropdown-item">Order</a>
                            <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'asc'])}}"
                               class="dropdown-item {{(request('order_by_dir')=='asc'||!request('order_by_dir'))?'active':''}}">
                                ASC
                            </a>
                            <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'desc'])}}"
                               class="dropdown-item {{request('order_by_dir')=='desc'?'active':''}}">
                                DESC
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-tools">
                    <form class="form-inline ml-0 ml-md-3" action="{{url('loan/collateral')}}">
                        <div class="input-group input-group-sm">
                            <input type="text" name="s" class="form-control" value="{{request('s')}}"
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
                        <th>ល.រ</th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ប្រភេទទ្រព្យ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ឈ្មោះអតិថិជន
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ម្នាស់កម្មសិទ្ទ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                កាលបរិច្ឆេទចុះ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                កាលបរិច្ឆេទផុតកំណត់
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                លេខទ្រព្យ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                តម្លៃ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                GIS Code
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ស្ថានភាព
                            </a>
                        </th>
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i=1;?>
                    @foreach($data as $key)
                        <tr>
                            <td>
                                <span>{{$i++}}</span>
                            </td>
                            <td>
                                <span>{{$key->name}}</span>
                            </td>
                            <td>
                                <span>{{ $key->first_name }} {{ $key->last_name}}</span>
                            </td>
                            <td>
                                <span>{{ $key->collateral_owe }} </span>
                            </td>
                            <td>
                                <span>{{ $key->collateral_date_create }} </span>
                            </td>
                            <td>
                                <span>{{ $key->collateral_expiry_date }} </span>
                            </td>
                            <td>
                                <span>{{ $key->collateral_number }} </span>
                            </td>
                            <td>
                                <span>{{ number_format($key->value,0) }} </span>
                            </td>
                            <td>
                                <span>{{ $key->gis_code }} </span>
                            </td>
                            <td>
                                <span>{{ $key->status }} </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        @can('loan.loans.collateral_types.edit')
                                            <a href="{{url('loan/collateral/' . $key->id . '/edit')}}"
                                               class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                <span>{{trans_choice('core::general.edit',1)}}</span>
                                            </a>
                                        @endcan
                                        <div class="dropdown-divider"></div>
                                        @can('loan.loans.collateral_types.edit')
                                            <a href="{{url('loan/collateral/' . $key->id . '/withdrawal')}}"
                                               class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                <span>{{trans_choice('core::general.withdrawal',1)}}</span>
                                            </a>
                                        @endcan
                                        <div class="dropdown-divider"></div>
                                        @can('loan.loans.collateral_types.destroy')
                                            <a href="{{url('loan/collateral/' . $key->id . '/destroy')}}"
                                               class="dropdown-item confirm">
                                                <i class="fas fa-trash"></i>
                                                <span>{{trans_choice('core::general.delete',1)}}</span>
                                            </a>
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
