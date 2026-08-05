@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.loan',1) }}{{ trans_choice('loan::general.product',2) }}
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
            
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជីរគ្រប់គ្រងផលិតផលឥណទាន

                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>

                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                @can('loan.loans.products.create')
                    <a href="{{ url('loan/product/create') }}" class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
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
                    <form class="form-inline ml-0 ml-md-3" action="{{url('loan/product')}}">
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
                        <th style="text-align:center">ល.រ</th>
                        <th>
                            <a href="{{table_order_link('name')}}">
                                ឈ្មោះផលិតផលឥណទាន
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('short_name')}}">
                                <span class="sub-text">{{ trans_choice('loan::general.short_name',1) }}</span>
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('fund_id')}}">
                                <span class="sub-text">{{ trans_choice('loan::general.fund',1) }}</span>
                            </a>
                        </th>
                        <!-- <th>
                            <a href="{{table_order_link('active')}}">
                                {{ trans_choice('core::general.active',1) }}
                            </a>
                        </th> -->
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i=1;?>
                    @foreach($data as $key)
                        <tr>
                            <td style="text-align:center">{{ $i++ }}</td>
                            <td>
                                <a href="#">
                                    <span>{{$key->name}}</span>
                                </a>
                            </td>
                            <td>
                                <span>{{$key->short_name}}</span>
                            </td>
                            <td>
                                <span>{{$key->fund}}</span>
                            </td>

                            <!-- <td>
                                @if($key->active==1)
                                    <span class="badge badge-success">{{trans_choice('core::general.yes', 1)}}</span>
                                @else
                                    <span class="badge badge-danger">{{trans_choice('core::general.no', 1)}}</span>
                                @endif
                            </td> -->
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle @if(Auth()->user()->eod_enable==1) isDisabled @endif"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('loan.loans.products.edit')

                                                <a href="{{url('loan/product/' . $key->id . '/edit')}}"
                                                class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                    <i class="fas fa-edit"></i>
                                                    <span>{{trans_choice('core::general.edit',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
                                        @if(Auth::user()->is_allow_full==0)
                                        <div class="divider" style="padding:5px;font-style: italic;color:red">No Permission</div>
                                        @endif
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('loan.loans.products.destroy')
                                                <a href="{{url('loan/product/' . $key->id . '/destroy')}}"
                                                class="dropdown-item confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                    <i class="fas fa-trash"></i>
                                                    <span>{{trans_choice('core::general.delete',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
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
