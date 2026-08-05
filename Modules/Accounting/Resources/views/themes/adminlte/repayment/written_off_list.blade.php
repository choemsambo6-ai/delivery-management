@extends('core::layouts.master')
@section('title') ប្រតិបត្ដិការសង់ត្រឡប់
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
                    <h6>ប្រតិបត្ដិការសង់ត្រឡប់អតិថិជនខ្មៅ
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
                        <li class="breadcrumb-item active">ប្រតិបត្ដិការសង់ត្រឡប់អតិថិជនខ្មៅ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">
        <div class="card">
            <div class="card-header">
                @can('accounting.journal_entries.create')
                    <a href="{{ url('accounting/repayment_loan/written_off') }}"
                       class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> Post Repayment
                    </a>
                @endcan
                <a href="{{ url('accounting/repayment_loan/written_off_create') }}"
                    class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                    <i class="fas fa-plus"></i> ចុះអតិថិជន Written Off
                </a>
              
                <!-- <div class="btn-group">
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
                </div> -->
                <div class="card-tools">
                    <form class="form-inline ml-0 ml-md-3" action="{{url('accounting/journal_entry')}}">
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
                <table id="data-table" class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                ល.រ
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('branch_id')}}">
                                {{ trans_choice('core::general.branch',1) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('date')}}">
                                {{ trans_choice('core::general.date',1) }}
                            </a>
                        </th>
                        <th>
                            <a href="{{table_order_link('transaction_number')}}">
                                លេខប្រតិបត្ដិការ
                            </a>
                        </th>
                        <th>
                            អ្នកធ្វើប្រតិបត្ដិការ
                        </th>
                        <th>
                           ប្រមូលប្រាក់ដោយ
                        </th>
                        <th>
                           ឈ្មោះអតិថិជន
                        </th>
                        <th>
                            ចំនួនទឹកប្រាក់បានបង់
                        </th>                                             
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0;
                        $i=1;
                        ?>
                    @foreach($data as $key)
                        <tr>
                            <td class="">
                                <span>{{$i++}}</span>
                            </td>
                            <td class="">
                                <a href="{{url('branch/' . $key->branch_id . '/show')}}">
                                    <span>{{ $key->branch_name }}</span>
                                </a>
                            </td>
                            <td class="">
                                <span>{{ date('d-m-Y', strtotime($key->collect_date)) }}</span>
                            </td>
                            <td class="">
                                <span>{{$key->transaction_number}}</span>
                            </td>
                            <td>
                                <span>{{$key->created_by}}</span>
                            </td>
                            <td class="">
                                <span>{{$key->collected_by}}</span>
                            </td>
                            <td class="">
                                <span>{{ $key->client_name }}</span>
                            </td> 
                            <td class="">
                                <?php $total=$total+$key->amount;?>
                                <span>{{ number_format($key->amount,2) }}</span>
                            </td>                                                    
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
                                            <span>{{trans_choice('core::general.detail',2)}}</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfooter>
                        <tr>
                            <td colspan="7">សរុប</td>
                            <td>{{ number_format($total,2) }}</td>
                            <td></td>
                        </tr>
                    </tfooter>
                </table>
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
