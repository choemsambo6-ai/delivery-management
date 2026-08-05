@extends('core::layouts.master')
@section('title')
    {{ trans_choice('client::general.client',2) }}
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
    <section class="content-header" id="app">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-list"></i> {{ trans_choice('inventory::general.manage_customer_lsit', 1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card" style="padding:10px">
                <div class="row gy-4">
                    <div class="col-md-9 col-sm-9">
                        @can('client.clients.create')
                            <a href="{{ url('client/create') }}" class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                <i class="fas fa-plus"></i> {{ trans_choice('inventory::general.add_new', 1)}}
                            </a>
                        @endcan
                        <a href="{{ route('client.export') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> {{ trans_choice('core::general.download',1) }} (Excel)
                        </a>
                    
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                                data-toggle="dropdown">
                                    <i class="fas fa-eye"></i> <span style="font-style: italic;font-size:14px;">{{ trans_choice('inventory::general.show_entrie', 1)}}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span
                                        style="font-size:12px; font-style: italic;">{{ trans_choice('inventory::general.show', 1) }}</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                        style="font-size:12px;">{{  trans_choice('inventory::general.show', 10) }} ​១០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show', 20) }} ២០</a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.show', 50) }} ៥០</a>

                                    <div class="dropdown-divider"></div>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.ascending', 1) }}</a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">{{ trans_choice('inventory::general.descending', 1) }}</a>
                                    </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="card-tools">
                            <form class="form-inline ml-0 ml-md-3" action="{{url('client')}}">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="s" class="form-control" value="{{request('s')}}"
                                        placeholder="{{ trans_choice('inventory::general.search', 1)}}">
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
            <div class="card-body table-responsive p-0">
                <table class="table  table-striped table-hover table-condensed" id="data-table">
                    <thead>
                    <tr>      
                        <th style="text-align:center">
                            {{ trans_choice('inventory::general.no', 1)}}
                        </th>
                        <th style="text-align:center;white-space: nowrap;">
                            <a href="{{table_order_link('id')}}">
                                {{ trans_choice('inventory::general.code_no', 1)}}
                            </a>
                        </th>
                        <th style="text-align:center;white-space: nowrap;">
                            <a href="{{table_order_link('name')}}">
                                {{ trans_choice('inventory::general.name', 1)}}
                            </a>
                        </th>  
                        <th style="text-align:center;white-space: nowrap; display: none;">
                            <a href="{{table_order_link('gender')}}">
                                ភេទ
                            </a>
                        </th>
                        <th style="text-align:center;white-space: nowrap;">{{ trans_choice('inventory::general.phone', 1)}}</th>
                        
                        <th style="text-align:center;white-space: nowrap; display: none;">
                            <a href="{{table_order_link('external_id')}}">
                                លេខអត្តសញ្ញាណប័ណ្ណ
                            </a>
                        </th>
                        <th style="text-align:center;white-space: nowrap;">
                            <span>{{ trans_choice('inventory::general.product_qty', 1)}}</span>
                        </th>
                        
                        <th style="text-align:center;white-space: nowrap;">
                            <span>{{ trans_choice('inventory::general.stock_in',1)}}</span>
                        </th>
                        <th style="text-align:center;white-space: nowrap;">
                            <span>{{ trans_choice('inventory::general.stock_out', 1) }}</span>
                        </th>
                        <th style="text-align:center;white-space: nowrap;">
                            <a href="{{table_order_link('status')}}">
                                {{ trans_choice('inventory::general.ending_stock', 1) }}
                            </a>
                        </th>
                       
                        
                        <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $key)
                        <tr>
                            <td style="text-align:center;vertical-align: middle;">
                                <span>{{ $key->auto_num }}</span>
                            </td>
                            <td style="text-align:center;vertical-align: middle;">
                                <span>{{ $key->client_code }}</span>
                            </td>
                            <td style="text-align:center;vertical-align: middle;">
                            @if(!empty($key->photo))
                                   @if($key->photo=="no_img.png")
                                    <img  class="profile-user-img img-fluid img-circle"
                                        src="{{asset('themes/adminlte/img/user.png')}}"
                                        alt="User profile picture" style="width:40px; height:40px">
                                   @else
                                    <a href="{{asset('storage/uploads/clients/'.$key->photo)}}"
                                    class="fancybox">
                                        <img
                                                
                                                class="profile-user-img img-fluid img-circle"
                                                src="{{asset('storage/uploads/clients/'.$key->photo)}}"
                                                alt="User profile picture" style="width:70%; height:70%">
                                    </a>
                                    @endif
                                @else
                               
                                    <img class="profile-user-img img-fluid img-circle"
                                        src="{{asset('themes/adminlte/img/user.png')}}"
                                        alt="User profile picture" style="width:20%; height:20%">
                                @endif
                                <br/>
                                <a href="{{url('client/'.$key->id.'/show')}}">
                                    <span>{{$key->name}}</span>
                                </a> 
                            </td>                            
                            <td class="d-none">
                                @if($key->gender == "male")
                                    <span>{{trans_choice('core::general.male',1)}}</span>
                                @endif
                                @if($key->gender == "female")
                                    <span>{{trans_choice('core::general.female',1)}}</span>
                                @endif
                                @if($key->gender == "other")
                                    <span>{{trans_choice('core::general.other',1)}}</span>
                                @endif
                                @if($key->gender == "unspecified")
                                    <span>{{trans_choice('core::general.unspecified',1)}}</span>
                                @endif
                            </td>
                            <td style="text-align:center;vertical-align: middle;">
                                <span>{{$key->mobile}}</span>
                            </td>
                            <td style="text-align:center; display: none;">
                                <span>{{$key->external_id}}</span>
                            </td>    
                            <td style="text-align:center;">
                                <span>{{getProductsCountByShop($key->id)}}</span>
                            </td> 
                             <td style="text-align:center;">
                                <span>{{getProductStockInByShop($key->id,date('Y-m-d'))}}</span>
                            </td> 
                            <td style="text-align:center;">
                                <span>{{getProductStockOutByShop($key->id,date('Y-m-d'))}}</span>
                            </td> 
                            <td style="text-align:center;">
                                <span>{{getProductsEndingByShop($key->id,date('Y-m-d'))}}</span>
                            </td> 
                            <td style="text-align:center;vertical-align: middle;">
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{url('client/' . $key->id . '/show')}}" class="dropdown-item">
                                            <i class="far fa-eye"></i>
                                            <span>{{trans_choice('core::general.detail',2)}}</span>
                                        </a>                  
                                        @can('core.payment_types.edit')
                                            <a href="{{url('inventory/categoryList?customer_id=' . $key->id . '')}}" class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                <i class="fas fa-cogs"></i>
                                                <span>{{ trans_choice('inventory::general.product_prepare', 1)}}</span>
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
