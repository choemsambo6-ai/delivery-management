@extends('core::layouts.master')
@section('title')
    {{ trans_choice('asset::general.asset',2) }}
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>{{ trans_choice('asset::general.asset',2) }}</h5>
                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ទ្រព្យសកម្មថេរ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">
        <div class="card" style="padding:10px;">
            <div class="row gy-4">
                <div class="col-md-6 col-sm-6">
                    @can('asset.assets.create')
                        <a href="{{ url('asset/create') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-plus"></i> {{ trans_choice('core::general.add',1) }} {{ trans_choice('asset::general.asset',1) }}
                        </a>

                        <span style="margin-left:10px;">
                            <a href="{{url('asset/print?id=all')}}" class="btn btn-success btn-sm" ><i class="fa fa-print"></i> Print Asset Code</a>
                        
                        </span>
                    @endif
                    <div class="btn-group">
                        <div class="dropdown">
                            <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-eye"></i> <span
                                    style="font-style: italic;font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-xs">
                                <a class="dropdown-item"><span
                                        style="font-size:12px;font-style: italic;">បង្ហាញ</span></a>
                                <a href="{{request()->fullUrlWithQuery(['per_page'=>10])}}"
                                    class="dropdown-item {{request('per_page')==10?'active':''}}"
                                    style="font-size:12px;">
                                    ចំនួន​១០
                                </a>
                                <a href="{{request()->fullUrlWithQuery(['per_page'=>20])}}"
                                    class="dropdown-item {{(request('per_page')==20||!request('per_page'))?'active':''}}"
                                    style="font-size:12px;">
                                    ចំនួន ២០
                                </a>
                                <a href="{{request()->fullUrlWithQuery(['per_page'=>50])}}"
                                    class="dropdown-item {{request('per_page')==50?'active':''}}"
                                    style="font-size:12px;">ចំនួន ៥០</a>

                                <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'asc'])}}"
                                    class="dropdown-item {{(request('order_by_dir')=='asc'||!request('order_by_dir'))?'active':''}}"
                                    style="font-size:12px;">
                                    ពីតូចទៅធំ
                                </a>
                                <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'desc'])}}"
                                    class="dropdown-item {{request('order_by_dir')=='desc'?'active':''}}"
                                    style="font-size:12px;">
                                    ពីធំទៅតូច
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-tools" style="float:right">
                        <form class="form-inline" action="{{url('asset')}}">
                            <div class="input-group input-group-sm" style="margin-right:20px;">
                                <label class="control-label"
                                    for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <v-select label="name" :options="branches"
                                        :reduce="brnach => brnach.id"
                                        name="branch_id"
                                        v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                ref="refbranch_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id"
                                    v-model="branch_id">
                                    @error('loan_officer_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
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
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover table-striped" id="data-table">
                    <thead>
                    <tr>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('name')}}">
                                ឈ្មោះទ្រព្យ
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('name')}}">
                                កូដទ្រព្យ
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('branch')}}">
                                {{ trans_choice('core::general.branch',1) }}
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('asset_type')}}">
                                {{ trans_choice('core::general.type',1) }}
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('purchase_date')}}">
                                {{ trans('core::general.date') }}ទិញ
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('value')}}">
                                តម្លៃ
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('life_span')}}">
                                រយៈពេលរំលស់
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('salvage_value')}}">
                                {{ trans_choice('asset::general.salvage_value',1) }}
                            </a>
                        </th>
                        <th style="white-space: nowrap;">{{ trans_choice('asset::general.current',1) }} {{ trans_choice('asset::general.value',1) }}</th>
                        <th style="white-space: nowrap;">{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                        $total_price = 0; 
                        $total_netValue = 0;
                    ?>
                    @foreach($data as $key)
                    <?php
                        $total_price = $total_price + $key->value;
                        $total_netValue = $total_netValue + @$key->depreciation->first()->ending_value;
                    ?>
                        <tr>
                            <td>
                                <a href="{{url('asset/' . $key->id . '/show')}}">
                                    <span>{{$key->name}}</span>
                                </a>
                            </td>
                            <td>
                                <a href=" {{url('asset/print?id='.$key->id.'')}}">
                                    <span>{{$key->assetcode}}</span>
                                </a>
                                
                            </td>
                            <td>
                                <span>{{$key->branch}}</span>
                                
                            </td>
                            <td>
                                <span>{{$key->asset_type}}</span>
                            </td>
                            <td>
                                <span>{{$key->purchase_date}}</span>
                            </td>
                            <td>
                                <span>{{number_format($key->value,2)}}</span>
                            </td>
                            <td>
                                <span>{{number_format($key->life_span)}}</span>
                            </td>
                            <td>
                                <span>{{number_format($key->salvage_value,2)}}</span>
                            </td>
                            <td>
                                @if(!empty($key->depreciation->first()))
                                    <span>{{number_format($key->depreciation->first()->ending_value,2)}}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{url('asset/' . $key->id . '/show')}}" class="dropdown-item">
                                            <i class="fas fa-eye"></i>
                                            <span>{{trans_choice('core::general.detail',2)}}</span>
                                        </a>
                                        <div class="divider"></div>
                                        <a href="{{url('asset/' . $key->id . '/show_JournalEntry')}}"
                                        class="dropdown-item">
                                            <i class="fas fa-eye"></i> <span>មើលប្រតិបត្ដិការ</span>
                                        </a>
                                        @if(@get_HasAssetDepreciation($key->id)==0)
                                            @can('asset.assets.edit')
                                                <a href="{{url('asset/' . $key->id . '/edit')}}" class="dropdown-item">
                                                    <i class="fas fa-edit"></i>
                                                    <span>{{trans_choice('core::general.edit',1)}}</span>
                                                </a>
                                            @endcan
                                            
                                            
                                        @endif
                                        <div class="divider"></div>
                                        @can('asset.assets.destroy')
                                            <a href="{{url('asset/' . $key->id . '/destroy')}}"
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
                    <tr>
                        <td colspan="5" style="text-align:right">សរុប</td>
                        <td>{{number_format( $total_price,2) }}</td>
                        <td>0</td>
                        <td>0</td>
                        <td>{{number_format($total_netValue,2) }}</td>
                        <td></td>                        
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <div class="nk-block-between-md g-3">
                    <div class="g">
                        {{$data->links()}}
                    </div>
                    <div class="g">
                        <div class="pagination-goto d-flex justify-content-center justify-content-md-start gx-3">
                            <div>{{ trans_choice('core::general.page',1) }} {{$data->currentPage()}} {{ trans_choice('core::general.of',1) }} {{$data->lastPage()}}</div>
                        </div>
                    </div><!-- .pagination-goto -->
                </div><!-- .nk-block-between -->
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
                selectedRecords: [],
                branches:branches, 
                branch_id: parseInt("{{old('branch_id',$branch_id)}}"),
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
