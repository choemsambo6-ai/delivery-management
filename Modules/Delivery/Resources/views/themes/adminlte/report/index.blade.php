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
                            <a href="{{url('report/loan/collection_sheet')}}">1-របាយការណ៍ប្រមូលប្រាក់ប្រចាំថ្ងៃ</a>
                        </td>
                        <td>
                            មើលរបាយការសងបំណុលទាំងអស់ដែលដល់ថ្ងៃកំណត់។ របាយការណ៍នេះរៀបចំឡើងសម្រាប់មន្ត្រីឥណទានដើម្បីងាយស្រូលទៅប្រមូលប្រាក់ពីអតិថិជន។
                        </td>
                        <td><a href="{{url('report/loan/collection_sheet')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <!-- <tr>
                        <td>
                            <a href="{{url('report/loan/collection_sheet_wo')}}">2-របាយការណ៍ប្រមូលប្រាក់ប្រចាំថ្ងៃ WO</a>
                        </td>
                        <td>
                            មើលរបាយការសងបំណុលទាំងអស់ដែលដល់ថ្ងៃកំណត់។ របាយការណ៍នេះរៀបចំឡើងសម្រាប់មន្ត្រីឥណទានដើម្បីងាយស្រូលទៅប្រមូលប្រាក់ពីអតិថិជន។
                        </td>
                        <td><a href="{{url('report/loan/collection_sheet_wo')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr> -->
                    <tr class="">
                        <td>
                            <a href="{{url('report/loan/collect_by_co')}}">3-របាយការណ៍សង្ខេបប្រមូលប្រាក់តាមផលិតផល</a>
                        </td>
                        <td>
                            របាយការណ៍រៀបចំឡើងដើម្បីត្រួតពិនិត្យ និងមើលពីអតិថិជនកាលបរិច្ឆេទផុតកំណត់ក្នុងថ្ងៃ ខែ និងឆ្នាំ
                        </td>
                        <td><a href="{{url('report/loan/collect_by_co')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/loan/repayment')}}">4-របាយការណ៍សង្ខេបប្រមូលប្រាក់តាមអតិថិជន</a>
                        </td>
                        <td>
                            របាយការណ៍នេះបង្ហាញពីការទូទាត់សងដែលបានធ្វើឡើងរវាងកាលបរិច្ឆេទចាប់ផ្តើម និងកាលបរិច្ឆេទបញ្ចប់
                        </td>
                        <td><a href="{{url('report/loan/repayment')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <!-- <tr>
                        <td>
                            <a href="{{url('report/loan/repayment_writtenoff')}}">5-របាយការណ៍សង្ខេបប្រមូលប្រាក់កម្ចីតាមអតិថិជន Written Off លម្អិត</a>
                        </td>
                        <td>
                        របាយការណ៍នេះបង្ហាញពីការសងត្រលប់ដែលរំពឹងទុកធៀបនឹងការសងពិតប្រាកដក្នុងរយៈពេលដែលបានបញ្ជាក់
                        </td>
                        <td><a href="{{url('report/loan/repayment_writtenoff')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr> -->
                    <tr>
                        <td>
                            <a href="{{url('report/loan/expected_repayment')}}">6-ទឹកប្រាក់រំពឹងទុកធៀប និងការសងពិតប្រាកដ</a>
                        </td>
                        <td>
                        របាយការណ៍នេះបង្ហាញពីការសងត្រលប់ដែលរំពឹងទុកធៀបនឹងការសងពិតប្រាកដក្នុងរយៈពេលដែលបានបញ្ជាក់
                        </td>
                        <td><a href="{{url('report/loan/expected_repayment')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="{{url('report/loan/arrears')}}">7-អតិថិជនបង់យឺត</a>
                        </td>
                        <td>
                            របាយការណ៍រៀបចំឡើងសម្រាប់មន្ដ្រីឥណទានក្នុងការមើលអតិថិជនយឺតទាំងអស់
                        </td>
                        <td><a href="{{url('report/loan/arrears')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>

                    <tr class="">
                        <td>
                            <a href="{{url('report/loan/disbursement')}}">8-អតិថិជនបានលក់ចេញក្នុងខែ</a>
                        </td>
                        <td>
                            របាយការណ៍រៀបចំឡើងដើម្បីត្រួតពិនិត្យ និងមើលពីបានលក់ចេញក្នុងថ្ងៃ ខែ និងឆ្នាំ
                        </td>
                        <td><a href="{{url('report/loan/disbursement')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/loan/paid_off')}}">9-អតិថិជនបង់ផ្ដាច់</a>
                        </td>
                        <td>
                            របាយការណ៍រៀបចំឡើងដើម្បីត្រួតពិនិត្យ និងមើលពីអតិថិជនបង់ផ្ដាច់ក្នុងថ្ងៃ ខែ និងឆ្នាំ
                        </td>
                        <td><a href="{{url('report/loan/paid_off')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <tr class="">
                        <td>
                            <a href="{{url('report/loan/alert_maturity')}}">10-អតិថិជនកាលបរិច្ឆេទផុតកំណត់</a>
                        </td>
                        <td>
                            របាយការណ៍រៀបចំឡើងដើម្បីត្រួតពិនិត្យ និងមើលពីអតិថិជនកាលបរិច្ឆេទផុតកំណត់ក្នុងថ្ងៃ ខែ និងឆ្នាំ
                        </td>
                        <td><a href="{{url('report/loan/alert_maturity')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr>
                    <!-- <tr class="">
                        <td>
                            <a href="{{url('report/loan/alert_maturity_installment')}}">11-អតិថិជនកាលបរិច្ឆេទផុតកំណត់តាម Installment</a>
                        </td>
                        <td>
                            របាយការណ៍រៀបចំឡើងដើម្បីត្រួតពិនិត្យ និងមើលពីអតិថិជនកាលបរិច្ឆេទផុតកំណត់ក្នុងថ្ងៃ ខែ និងឆ្នាំ
                        </td>
                        <td><a href="{{url('report/loan/alert_maturity_installment')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr> -->
                    <!-- <tr class="">
                        <td>
                            <a href="{{url('report/loan/listOffLoan')}}">12-List of Loan</a>
                        </td>
                        <td>
                            
                        </td>
                        <td><a href="{{url('report/loan/listOffLoan')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr> -->
                    <!-- <tr class="d-none">
                        <td>
                            <a href="{{url('report/loan/portfolio_at_risk')}}">{{trans_choice('loan::general.portfolio_at_risk',2)}}</a>
                        </td>
                        <td>
                            {{trans_choice('loan::general.portfolio_at_risk_report_description',1)}}
                        </td>
                        <td><a href="{{url('report/loan/portfolio_at_risk')}}"><i
                                        class="fa fa-search"></i> </a>
                        </td>
                    </tr> -->
                    <!-- <tr>
                        <td>
                            <a href="{{url('report/loan/collection_sheet_wo')}}">12-របាយការណ៍ប្រមូលប្រាក់ប្រចាំថ្ងៃ(WO)</a>
                        </td>
                        <td id="hidden">
                            មើលរបាយការសងបំណុលទាំងអស់ដែលដល់ថ្ងៃកំណត់។ របាយការណ៍នេះរៀបចំឡើងសម្រាប់មន្ត្រីឥណទានដើម្បីងាយស្រូលទៅប្រមូលប្រាក់ពីអតិថិជន។
                        </td>
                        <td><a href="{{url('report/loan/collection_sheet_wo')}}"><i
                                        class="fa fa-search"></i> Click</a>
                        </td>
                    </tr> -->
                    </tbody>
                </table>

            </div>
            <!-- /.box-body -->

        </div>
    </section>
@endsection
@section('scripts')

@endsection
