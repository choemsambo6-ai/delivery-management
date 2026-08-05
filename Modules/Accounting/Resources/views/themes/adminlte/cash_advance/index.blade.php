@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">
                                    <i class="fas fa-home"></i>
                                    {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('accounting/cash_advance/index')}}"><i class="fas fa-eye"></i> ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-list"></i> បញ្ជីរ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
    <section class="content">
    <div class="card">
        <div class="card" style="padding:10px;">
            <div class="row gy-4">
                <div class="col-md-9 col-sm-9">
                    @can('loan.loans.create')
                    <a href="{{ url('accounting/cash_advance/create') }}"
                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> បន្ថែមថ្មី
                    </a>
                    @endcan
                    <a href="{{ route('loan.exportListOffLoan') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-download"></i> {{ trans_choice('core::general.download',1) }} (Excel)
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
            <div class="card card-bordered card-preview">
                
                <div class="col-md-12">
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
                                <th style="white-space: nowrap;">
                                    ទឹកប្រាក់
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>ប្រភេទប្រតិបត្ដិការ</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    កាលបរិច្ឆេទ
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>បរិយាយ</span>
                                </th>
                                <th>{{ trans_choice('core::general.action',1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1;?>
                            @foreach($adv_list as $row)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{$row->first_name}} {{$row->last_name }}</td>
                                <td>{{ number_format($row->amount,0) }} </td>
                                <td>{{$row->advance_type }}</td>
                                <td>{{ $row->date }} </td>
                                <td>{{$row->notes }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">

                                            <!-- <a href="{{url('loan/' . $row->id . '/show')}}" class="dropdown-item">
                                                <i class="far fa-eye"></i>
                                                <span>{{trans_choice('core::general.detail',2)}}</span>
                                            </a> -->

                                            <a href="{{url('accounting/cash_advance/' . $row->id . '/edit')}}" class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                <span>{{trans_choice('core::general.edit',1)}}</span>
                                            </a>

                                            <div class="divider"></div>
                                            <a href="{{url('accounting/cash_advance/' . $row->id . '/destroy')}}" class="dropdown-item confirm">
                                                <i class="fas fa-trash"></i>
                                                <span>{{trans_choice('core::general.delete',1)}}</span>
                                            </a>
                                            <div class="divider"></div>
                                            <a href="{{url('loan/' . $row->id . '/destroy')}}" class="dropdown-item confirm">
                                                <i class="fas fa-print"></i>
                                                <span>Print</span>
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
                        <div>{{ trans_choice('core::general.page',1) }} {{$adv_list->currentPage()}}
                            {{ trans_choice('core::general.of',1) }} {{$adv_list->lastPage()}}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-center">
                            {{$adv_list->links()}}
                        </div>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>

            </div>
            </div><!-- .card-preview -->
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                currency_id: 2,
                debit: "{{old('debit')}}",
                credit: "{{old('credit')}}",
                amount: "{{old('amount')}}",
                reference: "{{old('reference')}}",
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: "{{old('payment_type_id',1)}}",
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt')}}",
                advance_type: "{{old('advance_type','advance')}}",
                bank_name: "{{old('bank_name')}}",
                notes: "{{old('notes')}}",
                employee_id: parseInt("{{old('employee_id')}}"),
                create_by: {!! json_encode($create_by) !!},
                currencies: {!! json_encode($currencies) !!},
                chart_of_accounts: chart_of_accounts,
                advanceAmt: 0 ,
                disbursementAmt: 0,
                repaymentAmt: 0,
                feeAmt:0,
            },
            methods: {
                change_currency(){
                    this.debit = '';
                    this.credit = '';
                    if (this.currency_id != "") {
                        axios.get('get_ChartOfAccount/'+this.currency_id)
                     .then((response)=>{
                       this.chart_of_accounts = response.data.ChartOfAccount;
                     })
                    }
                },  
                getClearAdv(){
                    axios.get('get_ClearAdv/'+this.employee_id+'/'+this.date)
                     .then((response)=>{
                       this.advanceAmt = response.data.CashAdv;
                       this.disbursementAmt = response.data.Disb;
                       this.repaymentAmt = response.data.Repay;
                       this.feeAmt = response.data.FeeAmt;
                     })
                }
            }
        })
    </script>
@endsection
