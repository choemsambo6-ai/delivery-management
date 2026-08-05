@extends('core::layouts.master')
@section('title')
{{trans_choice('accounting::general.journal_entry',1)}}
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
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }} </a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> @lang('general.transaction')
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
    <section class="content">
        <div class="card">
            <div class="card-header">
                @can('accounting.journal_entries.create')
                    <a href="{{ url('accounting/journal_entry/create') }}"
                       class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> @lang('general.add_transaction') 
                    </a>
                @endcan
                @can('accounting.journal_entries.create')
                    <a href="{{ url('accounting/journal_entry/create_transfer') }}"
                       class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> ប្រតិបត្ដិការផ្ទេរប្រាក់ 
                    </a>
                @endcan
                @can('accounting.journal_entries.create')
                    <button
                        data-toggle="modal" data-target="#exampleModal"
                       class="btn btn-success btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-download"></i> ទាញយកប្រតិបត្ដិការ 
                    </button>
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
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>200])}}"
                               class="dropdown-item {{request('per_page')==200?'active':''}}">200</a>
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
    
                <div class="card-tools" style="margin-top:10px">
                    <form class="form-inline ml-0 ml-md-6" action="{{url('accounting/journal_entry')}}">
                        <div class="input-group input-group-sm">
                            <label class="control-label"
                                       for="start_date"></label>
                                <flat-pickr v-model="start_date"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required placeholder="@lang('general.start_date')">
                                </flat-pickr>

                            <label class="control-label"
                                       for="end_date" style="margin-left:10px"></label>
                                <flat-pickr v-model="end_date"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required placeholder="@lang('general.end_date')">
                                </flat-pickr>
                            
                            <input type="text" name="s" class="form-control" value="{{request('s')}}" style="margin-left:10px"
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
                <table id="data-table" class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                            @lang('general.id') 
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('branch_id')}}">
                             @lang('general.branch')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('date')}}">
                            @lang('general.date') 
                            </a>
                        </th>
                        <!-- <th>
                            <a href="{{table_order_link('transaction_number')}}">
                                {{ trans_choice('core::general.transaction',1) }}#
                            </a>
                        </th> -->
                        <th>
                            <a href="{{table_order_link('transaction_type')}}">
                            @lang('loan_charge.type') 
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('created_by_id')}}">
                            @lang('general.created_by')
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('chart_of_account_id')}}">
                            @lang('general.account')
                            </a>
                        </th>
                        <th>
                            @lang('general.currency')
                        </th>
                        <th>
                            <a href="{{table_order_link('debit')}}">
                            @lang('general.debit') 
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('credit')}}">
                            @lang('general.credit')  
                            </a>
                        </th>
                        <!-- <th>@lang('general.status')</th> -->
                        <th> @lang('general.action')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $key)
                        <tr>
                            <td class="">
                                <a href="{{url('accounting/journal_entry/' . $key->transaction_number . '/show')}}">
                                    <span>{{$key->id}}</span>
                                </a>
                            </td>
                            <td class="">
                                <a href="{{url('branch/' . $key->branch_id . '/show')}}">
                                    <span>{{$key->branch}}</span>
                                </a>
                            </td>
                            <td class="">
                                <span>{{ date('d-m-Y', strtotime($key->date))}}</span>
                            </td>
                            <!-- <td class="">
                                <span>{{$key->transaction_number}}</span>
                            </td> -->
                            <td>
                                @if($key->account_type == 'asset')
                                    <span>@lang('general.asset')</span>
                                @endif
                                @if($key->account_type == 'expense')
                                    <span>@lang('general.expense')</span>
                                @endif
                                @if($key->account_type == 'equity')
                                    <span>@lang('general.acequitytion')</span>
                                @endif
                                @if($key->account_type == 'liability')
                                    <span>@lang('general.liability')</span>
                                @endif
                                @if($key->account_type == 'income')
                                    <span>@lang('general.income')</span>
                                @endif
                            </td>
                            <td class="">
                                    <a href="{{url('user/' . $key->created_by_id . '/show')}}">
                                        <span>{{$key->created_by}}</span>
                                    </a>
                            </td>
                            <td class="">
                                <span>{{$key->glcode}} - {{$key->account_name}}</span>
                            </td>
                            <td class="">
                                @if($key->currency_id==1)
                                    USD
                                @else
                                    KHR
                                @endif
                            </td> 
                            <td class="">
                                <span>{{number_format($key->debit,2)}}</span>
                            </td>
                            <td class="">
                                <span>{{number_format($key->credit,2)}}</span>
                            </td>
                            <!-- <td>
                                @if($key->approval_staus=='pending')
                                    <span class="badge badge-warning">Waiting Approval</span>
                                @elseif($key->approval_staus=='rejected')
                                    <span class="badge badge-danger">Rejected</span>
                                @elseif($key->approval_staus=='approved')
                                    <span class="badge badge-info">Approved</span>
                                @else
                                    
                                @endif
                            </td> -->
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{url('accounting/journal_entry/' . $key->transaction_number . '/show')}}"
                                           class="dropdown-item">
                                            <i class="far fa-eye"></i>
                                            <span>@lang('general.detail')</span>
                                        </a>
                                        <!-- @if($key->status!="approved")
                                        <a href="{{url('accounting/journal_entry/'.$key->id.'/approval_store')}}" class="dropdown-item">
                                            <i class="fas fa-check"></i>
                                            <span>អនុម័ត</span>
                                        </a>                                                                      
                                        <a href="{{url('accounting/journal_entry/'.$key->id.'/reject_store')}}" class="dropdown-item">
                                            <i class="fas fa-times"></i>
                                            <span>បដិសេដ</span>
                                        </a>
                                        @else                                           
                                        @endif                                  -->
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="nk-block-between-md g-3">
                    <div class="g">
                        {{$data->links()}}
                    </div>
                    <div class="g">
                        <div class="pagination-goto d-flex justify-content-center justify-content-md-start gx-3">
                            <div>@lang('general.page') {{$data->currentPage()}} @lang('general.of') {{$data->lastPage()}}</div>
                        </div>
                    </div><!-- .pagination-goto -->
                </div><!-- .nk-block-between -->
            </div><!-- .card-inner -->
        </div>
    </section>
    <div class="modal fade" id="exampleModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">ទាញយកប្រតិបត្ដិការ (GL Transaction)</h4>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>
                <form method="get"
                        action="{{ url('accounting/journal_entry') }}">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="date"
                                    class="control-label">Start Date</label>
                            <flat-pickr
                                    class="form-control  @error('date') is-invalid @enderror"
                                    name="start_date" value="{{date("Y-m-d")}}"
                                    id="date" required>
                            </flat-pickr>
                        </div>
                        <input type="hidden" name="download" value="excel">
                        <div class="form-group">
                            <label for="interest_waived_amount"
                                    class="control-label">End Date</label>
                            <flat-pickr
                                    class="form-control  @error('date') is-invalid @enderror"
                                    name="end_date" value="{{date("Y-m-d")}}"
                                    id="date" required>
                            </flat-pickr>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-default pull-left"
                                data-dismiss="modal">
                            {{ trans_choice('core::general.close',1) }}
                        </button>
                        <button type="submit"
                                class="btn btn-primary">ទាញយកប្រតិបត្ដិការ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
