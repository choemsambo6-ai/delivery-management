@extends('core::layouts.master')
@section('title') {{ trans_choice('accounting::general.chart_of_account',2) }}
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
                <!-- <div class="col-sm-6">
                    <h5>{{ trans_choice('accounting::general.chart_of_account',2) }}</h5>
                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i>{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{ trans_choice('accounting::general.chart_of_account',2) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                    @can('accounting.chart_of_accounts.create')
                        <a href="{{ url('accounting/chart_of_account/create') }}"
                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> {{ trans_choice('core::general.add',1) }} {{ trans_choice('core::general.account',1) }}
                        </a>
                    @endcan
                <a href="{{url('accounting/chart_of_account?type=excel')}}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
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
                    <form class="form-inline ml-0 ml-md-3" action="{{url('accounting/chart_of_account')}}">
                        <div class="input-group input-group-sm">
                            <input type="text" name="s"  class="form-control" value="{{request('s')}}" placeholder="Search">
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
                        <th style="text-align:center">
                            ល.រ
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ភាសាអង់គ្លេស
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ភាសាខ្មែរ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('gl_code')}}">
                                {{ trans_choice('accounting::general.gl_code',2) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('account_type')}}">
                            {{ trans_choice('core::general.type',1)}}
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('active')}}">
                                {{ trans_choice('core::general.active',1) }}
                            </a>
                        </th>
                        <!-- <th>
                            <a href="{{table_order_link('allow_manual')}}">
                                {{ trans_choice('accounting::general.manual_entries_allowed',1) }}
                            </a>
                        </th> -->
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i=1;?>
                    @foreach($data as $key)
                        <tr>
                            <td style="text-align:center">
                                {{ $i++}}
                            </td>
                            <td>
                                <a href="{{url('accounting/chart_of_account/' . $key->id . '/show')}}">
                                    <span>{{$key->name}}</span>
                                </a>
                            </td>
                            <td>
                                <a href="{{url('accounting/chart_of_account/' . $key->id . '/show')}}">
                                    <span>{{$key->name_khr}}</span>
                                </a>
                            </td>
                            <td>
                                <span>{{$key->gl_code}}</span>
                            </td>
                            <td>
                                @if($key->account_type=='asset')
                                    <span>{{trans_choice('accounting::general.asset', 1)}}</span>
                                @endif
                                @if($key->account_type=='expense')
                                    <span>{{trans_choice('accounting::general.expense', 1)}}</span>
                                @endif
                                @if($key->account_type=='equity')
                                    <span>{{trans_choice('accounting::general.equity', 1)}}</span>
                                @endif
                                @if($key->account_type=='liability')
                                    <span>{{trans_choice('accounting::general.liability', 1)}}</span>
                                @endif
                                @if($key->account_type=='income')
                                    <span>{{trans_choice('accounting::general.income', 1)}}</span>
                                @endif
                            </td>
                            <td>
                                @if($key->active==1)
                                    <span class="badge badge-success">{{trans_choice('core::general.yes', 1)}}</span>
                                @else
                                    <span class="badge badge-danger">{{trans_choice('core::general.no', 1)}}</span>
                                @endif
                            </td>
                            <!-- <td>
                                @if($key->allow_manual==1)
                                    <span class="badge badge-success">{{trans_choice('core::general.yes', 1)}}</span>
                                @else
                                    <span class="badge badge-danger">{{trans_choice('core::general.no', 1)}}</span>
                                @endif
                            </td> -->
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    @if(Auth::user()->id == 184)
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{url('accounting/chart_of_account/' . $key->id . '/show')}}"
                                           class="dropdown-item">
                                            <i class="far fa-eye"></i>
                                            <span>{{trans_choice('core::general.detail',2)}}</span>
                                        </a>
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('accounting.chart_of_accounts.edit')
                                                <a href="{{url('accounting/chart_of_account/' . $key->id . '/edit')}}"
                                                class="dropdown-item">
                                                    <i class="far fa-edit"></i>
                                                    <span>{{trans_choice('core::general.edit',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
                                        <div class="dropdown-divider"></div>
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('accounting.chart_of_accounts.destroy')
                                                <a href="{{url('accounting/chart_of_account/' . $key->id . '/destroy')}}"
                                                class="dropdown-item confirm">
                                                    <i class="fas fa-trash"></i>
                                                    <span>{{trans_choice('core::general.delete',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
                                    </div>
                                    @else
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{url('accounting/chart_of_account/' . $key->id . '/show')}}"
                                           class="dropdown-item">
                                            <i class="far fa-eye"></i>
                                            <span>{{trans_choice('core::general.detail',2)}}</span>
                                        </a>
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('accounting.chart_of_accounts.edit')
                                                <a href="{{url('accounting/chart_of_account/' . $key->id . '/edit')}}"
                                                class="dropdown-item">
                                                    <i class="far fa-edit"></i>
                                                    <span>{{trans_choice('core::general.edit',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
                                        <div class="dropdown-divider  d-none"></div>
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('accounting.chart_of_accounts.destroy')
                                                <a href="{{url('accounting/chart_of_account/' . $key->id . '/destroy')}}"
                                                class="dropdown-item confirm">
                                                    <i class="fas fa-trash"></i>
                                                    <span>{{trans_choice('core::general.delete',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
                                    </div>
                                    @endif
                                    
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
