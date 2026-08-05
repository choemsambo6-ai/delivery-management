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
                    <h6>ព័ត៌មានឥណទាន</h6>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">ព័ត៌មានឥណទាន</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <div class="row gy-4">
                    <div class="col-md-8 col-sm-8">
                        @can('loan.loans.create')
                            @if(Auth::user()->holiday==1)
                                <a type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#addCreate">
                                    <i class="fas fa-plus"></i> បន្ថែមថ្មី
                                </a>
                            @endif 
                        @endcan
                        <div class="modal fade" id="addCreate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Set Holiday</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form method="post" action="{{ url('setting/holiday_store') }}">
                                    {{csrf_field()}}
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" name="name"
                                                        class="form-control"  required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <flat-pickr value=""
                                                                class="form-control  @error('date') is-invalid @enderror"
                                                                name="date" id="date"  required>
                                                    </flat-pickr>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <a href="{{url('setting/holiday/excel?year_id='.$year)}}" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> Export Calendar {{$year}}
                        </a>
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
                    </div>
                    <div class="col-md-4 col-sm-3">
                        <form method="get" action="{{url('setting/holiday')}}">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="input-group input-group-sm">
                                        <select class="form-control select2" name="year_id" id="year_id" required>
                                            <option value="" disabled
                                                    selected>{{trans_choice('core::general.select',1)}}</option>
                                            @foreach($yearselect as $key)
                                                <option value="{{$key->YearNumber}}">{{$key->YearNumber}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <flat-pickr value=""
                                                    class="form-control  @error('date') is-invalid @enderror"
                                                    name="date" id="date"  required>
                                        </flat-pickr>
                                    </div>
                                </div> 

                                <div class="col-md-3">
                                    <button class="btn btn-primary btn-sm" type="submit">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body p-0 table-responsive">
                <table id="data-table" class="table ">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                <span>{{ trans_choice('core::general.id',1) }}</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ឈ្មោះ</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ថ្ងៃ</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>កាលបរិច្ឆេទ</span>
                        </th>
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                        @php 
                            use KhmerDateTime\KhmerDateTime; 
                        @endphp
                        <?php $i=1; ?>
                    @foreach($data as $key)
                        <?php 
                            $dateTime =\KhmerDateTime\KhmerDateTime::parse($key->Workdate);
                        ?>
                        <tr>
                            <td>{{$i++}}</td>
                            <td>{{  $key->name }}</td>
                            <td>{{  $dateTime->fullDay() }}</td>
                            <td>{{  $key->Workdate }}</td>
                            <td>
                                <div class="btn-group btn-sm">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    @if(Auth::user()->holiday==1)
                                    <div class="dropdown-menu dropdown-menu-right">
                                            <a href="{{url('setting/holiday/' . $key->Workdate . '/edit')}}" class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                <span>Set Day Work</span>
                                            </a>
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
