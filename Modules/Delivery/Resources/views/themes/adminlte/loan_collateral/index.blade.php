@extends('core::layouts.master')
@section('title')
@lang('loan_charge.collateral_type')
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>@lang('general.list_collateral')
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('general.list_collateral')</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                @can('loan.loans.create')
                    <a href="{{ url('loan/collateral/createCollateral') }}" class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> បន្ថែមថ្មី
                    </a>
                @endcan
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
                                   placeholder="@lang('general.search')">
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
                        <th>@lang('general.id')</th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.collateral_type')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.customer_name')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.collateral')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.collateral_date')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.collateral_end_date')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                 @lang('general.collateral_number')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.price')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                GIS Code
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                @lang('general.status')
                            </a>
                        </th>
                        <th>@lang('general.action')</th>
                        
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
                                            <a href="{{url('loan/collateral/' . $key->id . '/withdrawal')}}"
                                               class="dropdown-item">
                                               <i class="fa fa-eye" aria-hidden="true"></i>
                                                <span>View Detail</span>
                                            </a>
                                        @endcan
                                        @can('loan.loans.collateral_types.edit')
                                            <a href="{{url('loan/collateral/' . $key->id . '/withdrawal')}}"
                                               class="dropdown-item">
                                               <i class="fa fa-windows" aria-hidden="true"></i>
                                                <span>Widthdrawal</span>
                                            </a>
                                        @endcan
                                       
                                        @can('loan.loans.collateral_types.edit')
                                            <a href="{{url('loan/collateral/' . $key->id . '/edit')}}"
                                               class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                <span>Edit</span>
                                            </a>
                                        @endcan
                                        
                                        @can('loan.loans.collateral_types.destroy')
                                            <a href="{{url('loan/collateral/' . $key->id . '/destroy')}}"
                                               class="dropdown-item confirm">
                                                <i class="fas fa-trash"></i>
                                                <span>Delete</span>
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
