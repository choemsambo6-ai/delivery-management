@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.expected',1)}} {{trans_choice('loan::general.repayment',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>ទឹកប្រាក់រំពឹងទុកធៀប និង​ប្រាក់សងជាក់ស្ដែង (Expected & Actual)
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
                        <li class="breadcrumb-item"><a
                                href="{{url('report')}}">{{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                href="{{url('report/loan')}}">{{trans_choice('loan::general.loan',1)}} {{trans_choice('report::general.report',2)}}</a>
                        </li>
                        <li class="breadcrumb-item active">{{trans_choice('loan::general.expected',1)}} Repayment</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <!-- <h6 class="card-title">
                    {{trans_choice('loan::general.expected',1)}} Repayment
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h6> -->

                <!-- <div class="card-tools hidden-print">
                    <div class="dropdown">
                        <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                           data-toggle="dropdown">
                            {{trans_choice('core::general.action',2)}}
                        </a>                        
                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">                        
                            <a href="{{url('report/loan/expected_repayment?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.@$currency_id.'')}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                            <a href="{{url('report/loan/expected_repayment?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.@$currency_id.'')}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
                        </div>
                    </div>
                </div> -->
            </div>
            <div class="card-body">
            <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                   
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        <div class="col-md-2" style="margin-left:-25px;margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                                        data-toggle="dropdown">
                                            <i class="fa fa-download"></i> Download
                                        </a>
                                      
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <a href="{{url('report/loan/expected_repayment?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.@$currency_id.'')}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/loan/expected_repayment?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.@$currency_id.'')}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                        </div>
                                    </div>
                                </div>
                            </span>
                        </div>
                       
                    </div>
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        ?>
        @if(!empty($start_date))
            <div class="card" style="padding:10px;">
                <div class="card-body table-responsive p-0">
                    <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;margin-top:20px;margin-left:65px;"/>
                        
                    @endif  -->
                    <table style="width:100%;margin-top:20px;">
                    
                        <tr>
                            <td style="text-align:center;">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name}}
                                </span>
                            </td>                               
                        </tr>
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                    {{$company_name_eng}}
                                </span>
                                <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍ទឹកប្រាក់រំពឹងទុកធៀប និងការសងពិតប្រាកដ                  
                                </p>  
                            </td>                    
                        </tr>  
                        <tr>
                            <td>
                            
                                <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:10px;"></span> 
                                                    
                            </td>
                        </tr>                
                        <tr>
                            <td>      
                                <p  style="margin-top:-20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span >@if(get_branchname($_GET['branch_id'])=="All") All Branch @else {{ get_branchname($_GET['branch_id'])->name_kh }} @endif</span>     
                                            
                                </p>
                                                 
                                
                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                            </td>
                        </tr>          
                        <tr>
                            <td>
                                <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold"></span> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                
                            </td>
                        </tr>            
                        <tr>
                            <td>                            
                            <table class="table table-bordered table-condensed table-striped table-hover">
                                <thead>
                            
                                
                                <tr>
                                    <th colspan="2"></th>                                 
                                    <th colspan="5">{{trans_choice('loan::general.expected',1)}}</th>
                                    <th colspan="5">{{trans_choice('loan::general.actual',1)}}</th>
                                    <th></th>
                                </tr>
                                <tr style="background-color: #D1F9FF">
                                    <th>{{trans_choice('core::general.branch',1)}}</th>
                                    <th>រូបិយប័ណ្ណ</th>
                                    <th>{{trans_choice('loan::general.principal',1)}}</th>
                                    <th>{{ trans_choice('loan::general.interest',1) }}</th>
                                    <th>{{trans_choice('loan::general.fee',2)}}</th>
                                    <th>{{ trans_choice('loan::general.penalty',2) }}</th>
                                    <th>{{ trans_choice('loan::general.total',1) }}</th>
                                    <th>{{trans_choice('loan::general.principal',1)}}</th>
                                    <th>{{ trans_choice('loan::general.interest',1) }}</th>
                                    <th>{{trans_choice('loan::general.fee',2)}}</th>
                                    <th>{{ trans_choice('loan::general.penalty',2) }}</th>
                                    <th>{{ trans_choice('loan::general.total',1) }}</th>
                                    <th>{{ trans_choice('loan::general.balance',1) }}</th>
                                </tr>
                                </thead>
                            <tbody>
                            <?php
                            $total_actual_principal = 0;
                            $total_actual_interest = 0;
                            $total_actual_fees = 0;
                            $total_actual_penalties = 0;
                            $total_actual_amount = 0;
                            $total_expected_principal = 0;
                            $total_expected_interest = 0;
                            $total_expected_fees = 0;
                            $total_expected_penalties = 0;
                            $total_expected_amount = 0;
                            ?>
                            @foreach($data as $key)
                                <?php
                                $total_actual_principal = $total_actual_principal + $key->principal_repaid_derived;
                                $total_actual_interest = $total_actual_interest + $key->interest_repaid_derived;
                                $total_actual_fees = $total_actual_fees + $key->fees_repaid_derived;
                                $total_actual_penalties = $total_actual_penalties + $key->penalties_repaid_derived;

                                $total_expected_principal = $total_expected_principal + $key->principal;
                                $total_expected_interest = $total_expected_interest + $key->interest;
                                $total_expected_fees = $total_expected_fees + $key->fees;
                                $total_expected_penalties = $total_expected_penalties + $key->penalties;
                                ?>
                                <tr>
                                    <td>{{ $key->branch }}</td>
                                    <td>{{  $key->currency }}</td>
                                    <td>{{ number_format( $key->principal,2) }}</td>
                                    <td>{{ number_format( $key->interest,2) }}</td>
                                    <td>{{ number_format( $key->fees,2) }}</td>
                                    <td>{{ number_format( $key->penalties,2) }}</td>
                                    <td>{{ number_format( $key->principal+$key->interest+$key->fees+$key->penalties,2) }}</td>
                                    <td>{{ number_format( $key->principal_repaid_derived,2) }}</td>
                                    <td>{{ number_format( $key->interest_repaid_derived,2) }}</td>
                                    <td>{{ number_format( $key->fees_repaid_derived,2) }}</td>
                                    <td>{{ number_format( $key->penalties_repaid_derived,2) }}</td>
                                    <td>{{ number_format( $key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived,2) }}</td>
                                    <td>{{ number_format( ($key->principal+$key->interest+$key->fees+$key->penalties)-($key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived),2) }}</td>

                                </tr>
                            @endforeach
                            </tbody>
                        
                        </table>
                            </td>
                        </tr>               
                        
                    </table>   
                </div>
            </div>
        @endif
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {},
            methods: {},
        })
    </script>
@endsection