@extends('core::layouts.master')
@section('title')
{{ trans_choice('loan::general.loan',2) }}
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
                    <li class="breadcrumb-item"><a href="{{url('dashboard')}}"><i class="fas fa-home"></i>
                            {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                    </li>
                    <li class="breadcrumb-item active"><i class="fas fa-cogs"></i>  {{ trans_choice('core::general.add',1) }} {{ trans_choice('delivery::general.zone_type',1) }}
                    </li>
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
                    @can('loan.loans.create')
                    <a href="{{ url('setting/zone_type/create') }}"
                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> {{ trans_choice('delivery::general.add_new',1) }}
                    </a>
                    @endcan
                    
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
                <div class="col-md-3">
                    <div class="card-tools">
                        <form class="form-inline ml-0 ml-md-3" action="{{url('delivery/zone_type/')}}">
                            <div class="input-group input-group-sm">
                                <input type="text" name="s" class="form-control" value="{{request('s')}}"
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
        <div class="card-body p-0 table-responsive">
            <table id="data-table" class="table table-striped table-condensed table-hover">
                <thead>
                    <tr>
                        <th>
                            <span>{{ trans_choice('core::general.id',1) }}</span>
                        </th>
                       
                      
                        {{-- <th style="white-space: nowrap;">
                            <span>{{trans_choice('core::general.branch',1)}}</span>
                        </th> --}}
                        <th style="white-space: nowrap;">
                            <span>{{ trans_choice('delivery::general.zone_type',1) }}</span>
                        </th>
                         <th style="white-space: nowrap;">
                            <span>{{ trans_choice('delivery::general.driver_name',1) }}</span>
                        </th>
                        <th style="white-space: nowrap;width:50%">
                            <span>{{ trans_choice('delivery::general.sub_zone_type',1) }}</span>
                        </th>
                       
                        {{-- <th style="white-space: nowrap;">
                            <span>{{ trans_choice('delivery::general.date',1) }}</span>
                        </th> --}}
                        <th style="white-space: nowrap;">
                            <span>{{ trans_choice('core::general.action',1) }}</span>
                        </th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i=1;
                        ?>
                    @foreach($data as $key)
                    <tr>
                        <td style="vertical-align: middle;">
                            <span>{{$i++}}</span>
                        </td>
                        {{-- <td>
                            <span style="white-space: nowrap;">{{$key->branch}}</span>
                        </td> --}}
                        <td style="vertical-align: middle;">
                            <span style="white-space: nowrap;">{{$key->zone_type_en}}</span>
                        </td>
                         <td style="vertical-align: middle;">
                            <span style="white-space: nowrap;">{{$key->driver_name}}</span>
                        </td>
                        <td>
                            <span>
                               @foreach(getSubZoneType($key->id) as $row)
                                <button type="button"
                                        class="btn btn-primary btn-xs"
                                        data-toggle="modal"
                                        data-target="#modalCancel-{{ $row->id }}">
                                    {{ $row->zone_name_en }} <i class="fas fa-times"></i>
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="modalCancel-{{ $row->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <form method="get" action="{{ url('setting/zone/'.$row->id.'/destroy') }}">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><i class="fas fa-info"></i> លុបតំបន់រង!</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    តើលោកអ្នកចង់ធ្វើការលុបឈ្មោះតំបន់ (<span style="font-weight:bold">{{ $row->zone_name_en }}</span> ) នេះមែនទេ?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                                                        <i class="fas fa-remove"></i> បោះបង់
                                                    </button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-cogs"></i> បញ្ជាក់
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @endforeach

                            </span>
                        </td>
                       
                        {{-- <td>
                        <span style="white-space: nowrap;">{{ $key->created_at->format('d-m-Y') }}</span>

                        </td> --}}
                       
                        <td style="vertical-align: middle;">
                            <div class="btn-group">
                                <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>

                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{url('setting/zone/create?zone_type_id='. $key->id)}}" class="dropdown-item">
                                        <i class="fa fa-plus"></i>
                                        <span>បន្ថែមតំបន់រង</span>
                                    </a>
                                    <a href="{{url('setting/zone_type/' . $key->id . '/edit')}}" class="dropdown-item">
                                        <i class="far fa-edit"></i>
                                        <span>{{trans_choice('core::general.edit',1)}}</span>
                                    </a>
                                    <a href="{{url('setting/zone_type/' . $key->id . '/destroy')}}" class="dropdown-item confirm">
                                        <i class="fas fa-trash"></i>
                                        <span>{{trans_choice('core::general.delete',1)}}</span>
                                    </a>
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
                    <div>{{ trans_choice('core::general.page',1) }} {{$data->currentPage()}}
                        {{ trans_choice('core::general.of',1) }} {{$data->lastPage()}}</div>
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
        selectAll: false,
        selectedRecords: [],
        zone_id: 0,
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
        removeZone(id){
            this.zone_id = id;
        }
    },
})
</script>

@endsection