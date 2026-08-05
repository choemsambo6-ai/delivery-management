@extends('core::layouts.master')
@section('title')
    {{trans_choice('user::general.user',1)}} {{trans_choice('report::general.report',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>
                        របាយការណ៍ផលិតភាពការងារ
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍ផលិតភាពការងារ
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
                        <th>ឈ្មោះរបាយការណ៍</th>
                        <th>{{trans_choice('core::general.description',1)}}</th>
                        <th>{{trans_choice('core::general.action',1)}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>
                            <a href="{{url('report/user/coperformance')}}">
                            1-របាយការណ៍សង្ខេបផលិតភាពការងារតាមភ្នាក់ងារឥណទាន</a>
                        </td>
                        <td>
                            របាយការណ៍សង្ខេបផលិតភាពការងារតាមភ្នាក់ងារឥណទាន
                        </td>
                        <td><a href="{{url('report/user/coperformance')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/user/coperformance_detail')}}">
                            2-របាយការណ៍សង្ខេបផលិតភាពការងារតាមភ្នាក់ងារឥណទាន លំអិត</a>
                        </td>
                        <td>
                            របាយការណ៍សង្ខេបផលិតភាពការងារតាមភ្នាក់ងារឥណទាន លំអិត
                        </td>
                        <td><a href="{{url('report/user/coperformance_detail')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/user/coperformance_by_month')}}">
                            3-របាយការណ៍សង្ខេបផលិតភាពការងារតាមភ្នាក់ងារឥណទានប្រចាំខែ</a>
                        </td>
                        <td>
                            របាយការណ៍សង្ខេបផលិតភាពការងារតាមភ្នាក់ងារឥណទានប្រចាំខែ
                        </td>
                        <td><a href="{{url('report/user/coperformance_by_month')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/user/productperformance')}}">
                            4-របាយការណ៍សង្ខេបផលិតភាពតាមផលិតផលឥណទាន</a>
                        </td>
                        <td>
                            ផលិតភាពការងារតាមផលិតផលឥណទានដែរបានបញ្ចេញទៅអតិថិជន
                        </td>
                        <td><a href="{{url('report/user/productperformance')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/user/locationperformance')}}">
                            5-របាយការណ៍សង្ខេបផលិតភាពតាមតំបន់ប្រតិបត្តិការណ៍</a>
                        </td>
                        <td>
                            ផលិតភាពការងារតាមតំបន់ប្រតិបត្ដិការណ៍ដែលមន្ត្រីឥណទាន់បានបញ្ចេញទៅអតិថិជន
                        </td>
                        <td><a href="{{url('report/user/locationperformance')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/user/branchperformance')}}">
                                6-របាយការណ៍សង្ខេបផលិតភាពតាមសាខា
                            </a>
                        </td>
                        <td>
                            ផលិតភាពការងារតាមសាខា
                        </td>
                        <td><a href="{{url('report/user/branchperformance')}}"><i
                            class="fa fa-search"></i></a>
                        </td>
                    </tr>
                    </tbody>
                </table>

            </div>


        </div>
    </section>
@endsection
@section('scripts')

@endsection
