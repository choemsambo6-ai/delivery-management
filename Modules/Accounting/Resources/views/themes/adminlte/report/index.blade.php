@extends('core::layouts.master')
@section('title')
{{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i>{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}}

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
            <div class="card-body p-0">
                <table id="" class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th>{{trans_choice('core::general.report_name',1)}}</th>
                        <th>{{trans_choice('core::general.description',1)}}</th>
                        <th>{{trans_choice('core::general.action',1)}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <!-- @can('accounting.reports.balance_sheet')
                        <tr>
                            <td>
                                <a href="{{url('report/accounting/balance_sheet')}}">{{trans_choice('accounting::general.balance_sheet',1)}}</a>
                            </td>
                            <td>
                                {{trans_choice('accounting::general.balance_sheet_report_description',1)}}
                            </td>
                            <td><a href="{{url('report/accounting/balance_sheet')}}"><i
                                            class="fas fa-search"></i> </a>
                            </td>
                        </tr>
                    @endcan
                    @can('accounting.reports.trial_balance')
                        <tr>
                            <td>
                                <a href="{{url('report/accounting/trial_balance')}}">{{trans_choice('accounting::general.trial_balance',1)}}</a>
                            </td>
                            <td>
                                {{trans_choice('accounting::general.trial_balance_report_description',1)}}
                            </td>
                            <td><a href="{{url('report/accounting/trial_balance')}}"><i
                                            class="fas fa-search"></i> </a>
                            </td>
                        </tr>
                    
                    @endcan -->

                    @can('accounting.reports.income_statement')
                    <tr>
                        <td>
                            <a href="{{url('report/accounting/income_statement')}}">1-របាយការណ៍ចំណេញខាត់ប្រចាំថ្ងៃ ឬខែ</a>
                        </td>
                        <td>
                            ជារបាយការណ៍សម្រាប់ត្រួតពិនិត្យប្រតិបត្ដិការចំណេញខាត់ប្រចាំខែក្នុងស្ថាប័ន
                        </td>
                        <td><a href="{{url('report/accounting/income_statement')}}"><i
                                        class="fas fa-search"></i> </a>
                        </td>
                    </tr>
                    @endcan
                   
                
                    <tr class="">
                        <td>
                            <a href="{{url('report/accounting/expanse')}}">2-របាយការណ៍ចំណាយប្រចាំថ្ងៃ ឬខែ</a>
                        </td>
                        <td>
                           ជារបាយការណ៍សម្រាប់ត្រួតពិនិត្យរាល់ការចំណាយផ្សេងក្នុងស្ថាប័ន
                        </td>
                        <td><a href="{{url('report/accounting/expanse')}}"><i
                                        class="fas fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/accounting/income')}}">3-របាយការណ៍ចំណូលប្រចាំថ្ងៃ ឬខែ</a>
                        </td>
                        <td>
                             ជារបាយការណ៍សម្រាប់ត្រួតពិនិត្យរាល់ការចំណូលផ្សេងក្នុងស្ថាប័ន
                        </td>
                        <td><a href="{{url('report/accounting/income')}}"><i
                                        class="fas fa-search"></i> </a>
                        </td>
                    </tr>
                    </tbody>
                </table>

            </div>
            <!-- /.box-body -->

        </div>
    </section>
@endsection
@section('scripts')

@endsection
