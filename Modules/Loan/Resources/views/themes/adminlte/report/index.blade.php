@extends('core::layouts.master')
@section('title')
{{trans_choice('report::general.report',2)}}{{trans_choice('loan::general.loan',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>
                        {{trans_choice('report::general.report',2)}}{{trans_choice('loan::general.loan',1)}}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div> -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i> របាយការណ៍ផ្នែកប្រតិបត្ដិការ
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
    <section class="content" id="app">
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
                    <tr>
                        <td>
                            <a href="{{url('report/daily_collection_sheet')}}">1-របាយការណ៍ដឹកជញ្ជូនប្រចាំថ្ងៃ</a>
                        </td>
                        <td>
                            
                        </td>
                        <td><a href="{{url('report/daily_collection_sheet')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                   
                    <tr class="">
                        <td>
                            <a href="{{url('report/collect_by_driver')}}">2-របាយការណ៍សង្ខេបបានដឹកតាមភ្នាក់ងារ</a>
                        </td>
                        <td>
                        </td>
                        <td><a href="{{url('report/collect_by_driver')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/delivery_summary')}}">3-របាយការណ៍សង្ខេបប្រតិបត្ដិការតាមអ្នកដឹកតាមថ្ងៃ</a>
                        </td>
                        <td>
                           
                        </td>
                        <td><a href="{{url('report/delivery_summary')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/collect_by_client')}}">4-របាយការណ៍សង្ខេបបានដឹកតាមអតិថិជន</a>
                        </td>
                        <td>
                           
                        </td>
                        <td><a href="{{url('report/collect_by_client')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/deliverycleint_summary')}}">5-របាយការណ៍សង្ខេបប្រតិបត្ដិការតាមអតិថិជនតាមថ្ងៃ</a>
                        </td>
                        <td>
                           
                        </td>
                        <td><a href="{{url('report/deliverycleint_summary')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/return_collect_sheet')}}">6-របាយការណ៍ឥវ៉ានត្រឡប់</a>
                        </td>
                        <td>

                        </td>
                        <td><a href="{{url('report/return_collect_sheet')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/pickup_collect_sheet')}}">7-របាយការណ៍អ្នកយកកញ្ចប់ឥវ៉ាន់</a>
                        </td>
                        <td>
                            
                        </td>
                        <td><a href="{{url('report/pickup_collect_sheet')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                     <tr class="">
                        <td>
                            <a href="{{url('inventory/report_stock_daily')}}">8-របាយការណ៍ស្តុក</a>
                        </td>
                        <td>
                            
                        </td>
                        <td><a href="{{url('inventory/report_stock_daily')}}"><i
                                        class="fa fa-search"></i> </a>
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
