@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.income',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
               
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                      
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/accounting')}}"><i class="fas fa-list"></i> {{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}} </a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> របាយការណ៍ចំណូល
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
            <div class="card-header">
                <!-- <h3 class="card-title">
                    របាយការណ៍ចំណូល
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3> -->
               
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
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if(2==$key->id) selected @endif>{{$key->name}}</option>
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
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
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
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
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
                        @if(!empty($end_date))
                        <div class="col-md-2" style="margin-left:0px;margin-top:-25px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                    <a href="{{url('report/accounting/income_statement?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>

                                    <a href="{{url('report/accounting/income_statement?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-success btn-sm d-none"> <i class="fa fa-file-excel"></i> Excel</a>    
                                </div>
                                </div>
                            </span>
                        </div>
                        @endif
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
            font-size:12px !important;
            ">
                <div class="card-body table-responsive p-0">
                    <div size="A4" style="padding:10px;" id="page expanse-details">                  
                        <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;margin-top:20px;margin-left:65px;"/>
                        @endif    -->
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">                       
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                    <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        របាយការណ៍ ចំណេញ ខាត        
                                    </p>  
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
                                   
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                            <tr>
                                
                                <td>
                                    @if($_GET['start_date']!=$_GET['end_date'])
                                        <p style="text-align:left;font-size:12px;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @elseif($_GET['start_date']==$_GET['end_date'])
                                        <p style="text-align:left;font-size:12px;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:left;font-size:12px;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif
                                    <p style="text-align:left;font-size:12px;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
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
                                            <th style="font-weight:bold;font-size:12px;text-align:center">ល.រ</td>
                                            <th style="font-weight:bold;font-size:12px;text-align:center">កាលបរិច្ឆេទ</td> 
                                            <th style="font-weight:bold;font-size:12px;text-align:center">បរិយាយ</td> 
                                            <th style="font-weight:bold;font-size:12px;">ទឹកប្រាក់ USD</td>  
                                            <th style="font-weight:bold;font-size:12px;">ទឹកប្រាក់ KHR</td>                                     
                                        </tr>
                                        <tr>
                                            <td colspan="5" style="font-weight:bold;font-size:12px;text-align:left">ចំណូល</td>
                                        </tr>
                                        <?php 
                                            $i=1;
                                            $total_income_usd = 0 ;
                                            $total_income_khr = 0 ;
                                            $total_usd = 0 ;
                                            $total_khr = 0 ;
                                        ?>
                                        @foreach($data_income as $row)
                                        <?php 
                                            if( $row->currency_id ==1){
                                                $total_income_usd =$total_income_usd + $row->amount;
                                            }else{
                                                $total_income_khr = $total_income_khr + $row->amount;
                                            }
                                        ?>
                                        <tr>
                                            <td style="text-align:center">{{ $i++ }}</td>
                                            <td style="text-align:center">{{ $row->date }}</td>
                                            <td style="text-align:left">{{ $row->type_name }}</td>
                                             @if( $row->currency_id ==1)
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            <td>{{ number_format(0,2) }}</td>
                                            @else
                                            <td>{{ number_format(0,2) }}</td>
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            @endif
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-weight:bold">សរុប</td>
                                            <td style="font-weight:bold">{{ number_format($total_income_usd,2) }}</td>       
                                            <td style="font-weight:bold">{{ number_format($total_income_khr,2) }}</td>       
                                        </tr>
                                         <tr>
                                            <td colspan="5" style="font-weight:bold;font-size:12px;text-align:left">ចំណាយ</td>
                                        </tr>
                                        <?php 
                                            $i=1;
                                            $total_expence_usd = 0 ;
                                            $total_expence_khr = 0 ;
                                        ?>
                                        @foreach($data_expense as $row)
                                        <?php 
                                            if( $row->currency_id ==1){
                                                $total_expence_usd =$total_expence_usd + $row->amount;
                                            }else{
                                                $total_expence_khr = $total_expence_khr + $row->amount;
                                            }
                                        ?>
                                        <tr>
                                            <td style="text-align:center">{{ $i++ }}</td>
                                            <td style="text-align:center">{{ $row->date }}</td>
                                            <td style="text-align:left">{{ $row->type_name }}</td>
                                             @if( $row->currency_id ==1)
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            <td>{{ number_format(0,2) }}</td>
                                            @else
                                            <td>{{ number_format(0,2) }}</td>
                                            <td>{{ number_format($row->amount,2) }}</td>
                                            @endif
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-weight:bold">សរុប</td>
                                            <td style="font-weight:bold">{{ number_format($total_expence_usd,2) }}</td>       
                                            <td style="font-weight:bold">{{ number_format($total_expence_khr,2) }}</td>       
                                        </tr>
                                        <?php 
                                          $total_usd = $total_income_usd -  $total_expence_usd;
                                          $total_khr = $total_income_khr - $total_expence_khr;
                                        
                                        ?>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-weight:bold">ចំណេញខាត</td>
                                            <td style="font-weight:bold">@if($total_usd >=0) {{ number_format($total_usd,2) }} @else {{ number_format($total_usd,2) }} @endif</td>       
                                            <td style="font-weight:bold">@if($total_khr >=0) {{ number_format($total_khr,2) }} @else {{ number_format($total_khr,2) }} @endif</td>       
                                        </tr>
                                    </table>
                                </td>
                            </tr>               
                            <tr>
                                <td>
                                    <table style="text-align:center;" class="table table-borderless">
                                        <tr>
                                            <td style="width:25%" align="center">
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">បានឃើញនឺងឯកភាព</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">..................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">ត្រួតពិនិត្យដោយ</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">...................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div class="text-right" style="font-size:12px;margin-top:-15px;">
                                                    ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                                </div>
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">គណនេយ្យករ</h6>
                                                        
                                                        <div style="padding-top: 60px;;font-size:12px;">......................</div>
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
