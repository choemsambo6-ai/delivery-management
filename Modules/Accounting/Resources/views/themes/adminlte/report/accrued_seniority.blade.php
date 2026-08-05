@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.accrued_seniority',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>{{trans_choice('accounting::general.accrued_seniority',1)}}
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
                                    href="{{url('report/accounting')}}">{{trans_choice('accounting::general.accounting',1)}} {{trans_choice('report::general.report',2)}}</a>
                        </li>
                        <li class="breadcrumb-item active">{{trans_choice('accounting::general.expanse',1)}}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    របាយការណ៍ចំណាយ
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3>
                <div class="card-tools hidden-print">
                    <div class="dropdown">
                    <a href="{{url('report/accounting/accrued_seniority_print?start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary">Print</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if($currency_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <!-- <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required> -->
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>

                        <div class="col-md-3">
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
                        <div class="col-md-2">
                        <span class="input-group-btn">
                          <button type="submit" class="btn bg-olive btn-flat">{{trans_choice('core::general.filter',1)}}
                          </button>
                        </span>
                            <span class="input-group-btn">
                          <a href="{{Request::url()}}"
                             class="btn bg-purple  btn-flat pull-right">{{trans_choice('general.reset',1)}}!</a>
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
            if(!empty(@$_GET['start_date'])){
                if(@$_GET['start_date'] == @$_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }elseif(@$_GET['start_date'] != @$_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                
                }else{
                    $dateTime = KhmerDateTime::parse(now());
                }
            }else{
                $dateTime = KhmerDateTime::parse(now());
            }
           
            use Modules\Loan\Entities\Loan;
                $i=1;
            $start_date = @$_GET['start_date'];
           
        ?>
        @if(!empty($start_date))
            <div class="card" style="            
            width: 29.7cm;          
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;            
            font-size:18px !important;
            ">
                <div class="card-body table-responsive p-0">
                    <div size="A4" style="padding:10px;" id="page expanse-details">                  
                        <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:20px;margin-left:65px;"/>
                        @endif    -->
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">                       
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                </td>                    
                            </tr>  
                            <tr>
                                <td>
                                
                                    <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                        
                                </td>
                            </tr>                
                            <tr>
                                <td>      
                                    <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                    </p>                   
                                    <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        List Accrued Seniority for March 2023            
                                    </p>   
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                            <tr>
                                
                                <td>
                                    @if($_GET['start_date']!=$_GET['end_date'])
                                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @elseif($_GET['start_date']==$_GET['end_date'])
                                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif
                                    <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    
                                </td>
                            </tr>            
                            <tr>
                                <td>
                                    <table class="table table-bordered">
                                        <tr style="background-color: #eef0f2;">
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ID</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Name</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Sex</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Position</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Date Of Service</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Basic Salary</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Seniority Per Month</td> 
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Amount Balance Per Month</td>                                     
                                            <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Total Accrued Seniority</td>  
                                        </tr>
                                        <?php 
                                            $i=1;
                                            $total_amount = 0 ;
                                        ?>
                                        @foreach($data as $row)
                                        <?php $total_amount = $total_amount + $row->amount; ?>
                                        <tr>
                                            <td style="text-align:center">{{ $i++ }}</td>
                                            <td style="text-align:center">{{ $row->staff_code }}</td>
                                            <td style="text-align:center">{{ $row->first_name }} {{ $row->last_name }}</td>
                                            <td style="text-align:center">{{ $row->Gender }}</td>
                                            <td style="text-align:center">N/A</td>
                                            <td style="text-align:center">{{ $row->date }}</td>
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            <td>{{ number_format($row->amount,2) }}</td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-weight:bold">សរុប</td>
                                            <td style="font-weight:bold">{{ number_format($total_amount,2) }}</td>                                            
                                            <td></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>               
                            <tr>
                                <td>
                                    <table style="text-align:center;" class="table table-borderless">
                                        <tr>
                                            <td style="width:50%" align="center">
                                                <div class="text-left" style="font-size:16px;margin-top:-15px;">
                                                    Date ........../........../..........
                                                </div>
                                                <div>
                                                    <br/>
                                                    <div class="text-left">
                                                        <h6 style="font-weight:600;font-size:16px;">Approved by</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">..................</div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td style="width:50%" align="center">
                                                <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                                    Date ........../........../..........
                                                </div>
                                                <div>
                                                    <br/>
                                                    <div class="text-right">
                                                        <h6 style="font-weight:600;font-size:16px;margin-top:-10px;">Prepared by</h6>
                                                        <div style="padding-top: 60px;;font-size:16px;">......................</div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>           
                    </div>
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
            methods: {
            },
        });
    </script>
@endsection
