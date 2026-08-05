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
                    <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ញីរអតិថិជនបានចុះកុងត្រា</li>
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
                    <a href="{{ url('loan/create') }}"
                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> បន្ថែមថ្មី
                    </a>
                    @endcan
                    <a href="{{ route('loan.exportListOffLoan') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-download"></i> ទាញឯកសារ (Excel)
                    </a>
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
                        <form class="form-inline ml-0 ml-md-3" action="{{url('loan')}}">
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
                            <a href="{{table_order_link('id')}}">
                                <span>{{ trans_choice('core::general.id',1) }}</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('loan_officer')}}">
                                <span>{{ trans_choice('loan::general.loan_officer',1) }}</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;width:100px">
                            <a href="{{table_order_link('client')}}">
                                <span>{{ trans_choice('client::general.client',1) }}</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>កូដអតិថិជន</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ទីតាំង(Maps)</span>
                        </th>

                        <th style="white-space: nowrap;">
                            <span>ភូមិ</span>
                        </th>
                        <!-- <th style="white-space: nowrap;">
                            <span>ប្រភេទកម្ចី</span>
                        </th> -->
                        <!-- <th style="white-space: nowrap;">
                            <span>ក្រុម</span>
                        </th> -->
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('amount')}}">
                                <span>ទឺកប្រាក់</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            ប្រាក់នៅសល់
                        </th>
                        <!-- <th style="white-space: nowrap;">
                            <a href="{{table_order_link('amount')}}">
                                <span>{{ trans_choice('loan::general.balance',1) }}</span>
                            </a>
                        </th> -->
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('disbursed_on_date')}}">
                                <span>ថ្ងៃចុះកិច្ចសន្យា</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('loan_product')}}">
                                <span>{{ trans_choice('loan::general.product',1) }}</span>
                            </a>
                        </th>
                        <th style="white-space: nowrap;">
                            <a href="{{table_order_link('status')}}">
                                <span>{{ trans_choice('loan::general.status',1) }}</span>
                            </a>
                        </th>
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i=1;
                        ?>
                    @foreach($data as $key)
                    <tr>
                        <td>

                            <a href="{{url('loan/'.$key->id.'/show')}}">
                                <span>{{$key->id}}</span>
                            </a>
                        </td>
                        <td>
                            <a href="{{url('user/'.$key->loan_officer_id.'/show')}}">
                                <span style="white-space: nowrap;">{{$key->loan_officer}}</span>
                            </a>
                        </td>
                        <td style="width:100px;text-align:center">
                            @if(!empty($key->photo))
                            @if($key->photo=="no_img.png")
                            <img class="profile-user-img img-fluid img-circle"
                                src="{{asset('themes/adminlte/img/user.png')}}" alt="User profile picture"
                                style="width:50%">
                            @else
                            <a href="{{asset('storage/uploads/clients/'.$key->photo)}}" class="fancybox">
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{asset('storage/uploads/clients/'.$key->photo)}}" alt="User profile picture"
                                    style="width:50%">
                            </a>
                            @endif
                            @else

                            <img class="profile-user-img img-fluid img-circle"
                                src="{{asset('themes/adminlte/img/user.png')}}" alt="User profile picture"
                                style="width:50%">
                            @endif
                            <br />
                            <a style="text-align:center" href="{{url('client/'.$key->client_id.'/show')}}">
                                <span>{{$key->client}}</span> @if($key->client_coborrower) និង <span>
                                    {{ ucwords($key->client_coborrower) }}</span>@endif
                            </a>
                        </td>
                        <td>
                            {{ $key->client_code }}
                        </td>
                        <td style="white-space: nowrap;text-align:center">
                            <a target="_blank" href="http://www.google.com/maps/place/{{$key->gis_code}}">
                                <span style="color:blue"><i class="fas fa-map-marker-alt mr-1"></i> Click Here</span>
                            </a>
                        </td>

                        <td style="white-space: nowrap;">
                            <span>{{$key->villages_name}}</span>
                        </td>

                        <td>
                            <span>{{number_format($key->principal,0)}}</span>
                        </td>
                        <td>
                            <span>{{number_format($key->principal - $key->principal_repaid_derived - $key->principal_written_off_derived,0)}}</span>
                        </td>

                        <td style="white-space: nowrap;">
                            <span style="white-space: nowrap;">{{$key->disbursed_on_date}}</span>
                        </td>
                        <td style="font-size:9px;">
                            <span>{{$key->loan_product}}</span>
                        </td>
                        <td>
                            @if($key->status == 'pending')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.pending_approval', 1)}}</span>
                            @endif
                            @if($key->status == 'submitted')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.pending_approval', 1)}}</span>
                            @endif
                            @if($key->status == 'overpaid')
                            <span class="badge badge-warning">{{trans_choice('loan::general.overpaid', 1)}}</span>
                            @endif
                            @if($key->status == 'approved')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.awaiting_approve_disbursement', 1)}}</span>
                            @endif
                            @if($key->status == 'active')
                            <span class="badge badge-info">{{trans_choice('loan::general.active', 1)}}</span>
                            @endif
                            @if($key->status == 'rejected')
                            <span class="badge badge-danger">{{trans_choice('loan::general.rejected', 1)}}</span>
                            @endif
                            @if($key->status == 'withdrawn')
                            <span class="badge badge-danger">{{trans_choice('loan::general.withdrawn', 1)}}</span>
                            @endif
                            @if($key->status == 'written_off')
                            <span class="badge badge-danger">{{trans_choice('loan::general.written_off', 1)}}</span>
                            @endif
                            @if($key->status == 'closed')
                            <span class="badge badge-success">{{trans_choice('loan::general.closed', 1)}}</span>
                            @endif
                            @if($key->status == 'pending_reschedule')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.pending_reschedule', 1)}}</span>
                            @endif
                            @if($key->status == 'rescheduled')
                            <span class="badge badge-info">{{trans_choice('loan::general.rescheduled', 1)}}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{url('loan/' . $key->id . '/show')}}" class="dropdown-item">
                                        <i class="far fa-eye"></i>
                                        <span>{{trans_choice('core::general.detail',2)}}</span>
                                    </a>

                                    @if(($key->status=='submitted'||$key->status=='pending') &&
                                    Auth::user()->can('loan.loans.edit'))

                                    <a href="{{url('loan/' . $key->id . '/edit')}}" class="dropdown-item">
                                        <i class="far fa-edit"></i>
                                        <span>{{trans_choice('core::general.edit',1)}}</span>
                                    </a>

                                    @endif
                                    <div class="divider"></div>
                                    @if(($key->status=='submitted'||$key->status=='pending') &&
                                    Auth::user()->can('loan.loans.destroy'))

                                    <a href="{{url('loan/' . $key->id . '/destroy')}}" class="dropdown-item confirm">
                                        <i class="fas fa-trash"></i>
                                        <span>{{trans_choice('core::general.delete',1)}}</span>
                                    </a>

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
        records: {
            !!json_encode($data) !!
        },
        selectAll: false,
        selectedRecords: [],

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