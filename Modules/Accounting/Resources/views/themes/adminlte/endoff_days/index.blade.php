@extends('core::layouts.master')
@section('title') ប្រតិបត្ដិការសង់ត្រឡប់
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>ប្រតិបត្ដិការបិទបញ្ជីរសាច់ប្រាក់
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-home"></i> ប្រតិបត្ដិការសង់ត្រឡប់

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
                    <a href="{{ url('accounting/end_off_days/create') }}"
                       class="btn btn-info btn-sm">
                        <i class="fas fa-plus"></i> End off days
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
                            ប្រតិបត្ដិការបញ្ចេញឥណទាន
                        </th>
                        <th>
                            ប្រតិបត្ដិការប្រមូលពីអតិថិជន
                        </th>
                        <th>
                            ប្រតិបត្ដិការចំណាយ
                        </th>
                        <th>
                            ចំណូលពីសេវារដ្ឋបាលពេលផ្ដល់កម្ចី
                        </th>
                        <th>
                            សមតុល្យទឹកប្រាក់ពីម្សិលមិញ
                        </th>
                        <th>
                            សមតុល្យទឹកប្រាក់ក្នុងថ្ងៃ
                        </th>
                        <th>សមតុល្យទឹកប្រាក់ក្នុងដៃជាក់ស្ដែង</th>
                        <th>សកម្មភាព</th>
                    </tr>
                    </thead>
                    <tbody> 
                        <?php $i=1;?>
                        @foreach($end_off_days as $key)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $key->name }}</td>
                            <td>{{ date('d-m-Y', strtotime($key->created_at)) }}</td>
                            <td>{{ $key->total_disbursement }}</td>
                            <td>{{ $key->total_collection_sheet }}</td>
                            <td>{{ $key->total_expense }}</td>
                            <td>{{ $key->total_service_fees }}</td>
                            <td>{{ $key->balance_cash_forward }}</td>
                            <td>{{ $key->balance_cash }}</td>
                            <td>{{ $key->balance_cash_on_head }}</td>
                            <td><a href="{{url('accounting/end_off_days/print_total_disbursement')}}" class="btn btn-primary btn-sm">Print</a></td>
                        </tr>  
                        @endforeach                
                    </tbody>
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
                records:'',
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
