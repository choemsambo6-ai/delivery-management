@extends('core::layouts.master')
@section('title')
    Contract
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"> <i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជីរបុគ្គលិកចុះកិច្ចសន្យា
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
              
                <a href="{{ route('contract.create') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-plus"></i> បង្កើតថ្មី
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
                <div class="card-tools">
                    <form class="form-inline ml-0 ml-md-3" action="{{ route('contract.index') }}">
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
            <div class="card-body table-responsive p-0">
                <table class="table  table-striped table-hover table-condensed" id="data-table">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                {{ trans_choice('core::general.id',1) }}
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('staff_id')}}">
                                លេខសម្គាល់បុគ្គលិក
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('branch')}}">
                                សាខា
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('first_name_en')}}">
                                ឈ្មោះពេញ
                            </a>
                        </th>
                        <th> <a href="{{table_order_link('department')}}">ផ្នែក</a></th>
                        <th> <a href="{{table_order_link('position')}}">តួនាទី</a></th>
                        <th style="white-space: nowrap;">ថ្ងៃចុះកិច្ចសន្យា</th>
                        <th style="white-space: nowrap;">ថ្ងៃបញ្ចប់កិច្ចសន្យា</th>
                        <th style="white-space: nowrap;">ថ្ងៃបញ្ចប់ការសាកល្បង</th>
                        <th style="white-space: nowrap;"> 
                            <a href="{{table_order_link('contract_type')}}"> 
                                {{ trans_choice('core::general.type',1) }}
                            </a>
                        </th>
                        <th style="white-space: nowrap;"> 
                            <a href="{{table_order_link('contract_type')}}"> 
                                {{ trans_choice('core::general.status',1) }}
                            </a>
                        </th>
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $k => $key)
                        <tr>
                            <td><span>{{$k+1}}</span></td>
                           
                            <td>
                                {{ $key->staff_id }}
                            </td>
                            <td>
                                <span>{{$key->branch}}</span>
                            </td>
                            <td>
                                <span>{{$key->full_name_kh}}</span>
                            </td>
                            <td>
                                <span>{{$key->department}}</span>
                            </td>
                            <td>
                               {{ $key->position }}
                            </td>
                            <td>
                               {{ $key->contract_start_date }}
                            </td>
                            <td>
                                {{ $key->contract_end_date }}
                             </td>
                             <td>
                                {{ $key->probation_end_date }}
                             </td>
                             <td>
                                {{ $key->contract_type }}
                             </td>
                             <td>
                                @if($key->contract_status=='active')
                                <span class="badge badge-success">Active</span>
                                @else
                                <span class="badge badge-danger">Inactive</span>

                                @endif
                             </td>
                            
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        
                                    
                                        <a href="{{ route('contract.edit',$key->id) }}" class="dropdown-item">
                                            <i class="far fa-edit"></i>
                                            <span>{{trans_choice('core::general.edit',1)}}</span>
                                        </a>
                                        
                                        <div class="divider"></div>
                                        @if(check_payroll($key->id) ==0)
                                        <a href="{{ route('contract.destroy',$key->id) }}"
                                            class="dropdown-item confirm">
                                            <i class="fas fa-trash"></i>
                                            <span>{{trans_choice('core::general.delete',1)}}</span>
                                        </a>
                                        @else
                                        <button class="dropdown-item " disabled>
                                            <i class="fas fa-trash"></i>
                                            <span>មិនអាចលុបកុងត្រា មានបើកប្រាក់បៀវត្ស</span>
                                        </button>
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
