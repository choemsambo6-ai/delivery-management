@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.cash_deno',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>របាយការណ៍សាច់ប្រាក់ ({{trans_choice('accounting::general.cash_deno',1)}})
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
                                    href="{{url('report/accounting')}}">{{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}} </a>
                        </li>
                        <li class="breadcrumb-item active">របាយការណ៍សាច់ប្រាក់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header">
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
                                <label for="loan_officer_id"
                                       class="control-label">{{trans_choice('loan::general.officer',1)}}</label>
                                <select class="form-control @error('loan_officer_id') is-invalid @enderror"
                                        name="loan_officer_id"
                                        id="loan_officer_id" required>
                                    <option value="All"
                                            selected>All</option>
                                    @foreach($users as $key)
                                        <option value="{{$key->id}}"
                                                @if($loan_officer_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('loan_officer_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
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
                    <?php 
                                        
                        if($loan_officer_id_array==null){                               
                            $loan_officer_id_arrays = '';
                        }else{
                            $loan_officer_id_arrays = json_encode($loan_officer_id_array);
                        }
                        
                    ?>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($end_date))
                        <div class="col-md-2" style="margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">

                                    <a href="{{url('report/accounting/deno_cash?download=1&type=pdf&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                    <a href="{{url('report/accounting/deno_cash?download=1&type=excel&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id.'')}}" class="btn btn-success btn-sm"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.excel_format',1)}}</a>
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
            if(!empty(@$_GET['end_date'])){
                $dateTime = KhmerDateTime::parse($_GET['end_date']);
            }else{
                $dateTime = KhmerDateTime::parse(now());
            }
           
            use Modules\Loan\Entities\Loan;
                $i=1;
        
           
        ?>
        @if(!empty($end_date))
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
                                        របាយការណ៍សាច់ប្រាក់          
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
                                    @if(!empty($_GET['end_date']))
                                       
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span>  {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif
                                    <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ប្រតិបត្ដិការរបស់មន្ត្រីឥណទាន៖</span>
                                     <?php 
                                     $user = DB::table('users')->where('id',$loan_officer_id)->first();
                                        
                                     ?>
                                     @if(!empty($user))
                                         {{$user->first_name}} {{$user->last_name}}
                                     @else
                                       All

                                     @endif
                                  
                                    </p>
                                </td>
                                
                            </tr>
                            <tr>
                                <td>
                                    
                                </td>
                            </tr>            
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-sm-6 col-lg-6 col-md-6">
                                            <table class="table table-bordered">
                                                <tr style="background-color: #eef0f2;">
                                                    <th colspan="4"  style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">តារាងផ្ទៀងផ្ទាត់(ប្រាក់រៀល)</td>
                                                    
                                                </tr>
                                                <tr style="background-color: #eef0f2;">
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ប្រភេទលុយ</td>
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">គុណ</td> 
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ចំនួន</td> 
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">សរុប</td>                                     
                                                </tr>
                                                <?php
                                               
                                                 $data_total_kh = get_total_deno($branch_id,$loan_officer_id,$end_date,2);
                                                ?>
                                                @foreach($denokh as $item)
                                                    <?php 
                                                        $i=1;
                                                        $total_amount = 0 ;
                                                        $datakh = get_denocaskh($item->id,$branch_id,$loan_officer_id,$end_date);
                                               
                                                    ?>
                                                    <tr>
                                                        
                                                        <td style="text-align:center">{{number_format($item->name,0)}}</td>
                                                        <td style="text-align:center">x</td>
                                                        <td style="text-align:center">
                                                            @if(!empty($datakh)) {{$datakh->qty_amount}} @else 0 @endif
                                                        </td>
                                                        <td style="text-align:center">@if(!empty($datakh)) {{number_format($datakh->deno_amount,0) }} @else 0 @endif</td>
                                                        
                                                    
                                                    </tr>
                                                @endforeach

                                                <tr>
                                                    <td colspan="2" style="text-align:right;font-weight:bold">សរុប</td>
                                                    <td style="font-weight:bold;text-align:center">{{$data_total_kh->totalqty}}</td>                                            
                                                    <td style="text-align:center">{{number_format($data_total_kh->total,0)}}</td>
                                                   
                                                </tr>
                                            </table>
                                        </div>

                                        <div class="col-sm-6 col-lg-6 col-md-6">
                                            <table class="table table-bordered">
                                                <tr style="background-color: #eef0f2;">
                                                    <th colspan="4"  style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">តារាងផ្ទៀងផ្ទាត់(ប្រាក់ដុល្លារ)</td>
                                                    
                                                </tr>
                                                <tr style="background-color: #eef0f2;">
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ប្រភេទលុយ</td>
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">គុណ</td> 
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ចំនួន</td> 
                                                    <th style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">សរុប</td>                                     
                                                </tr>
                                                <?php
                                                 $data_total_usd = get_total_deno($branch_id,$loan_officer_id,$end_date,1);
                                                ?>
                                                
                                                @foreach($denousd as $item)
                                                    <?php 
                                                        $i=1;
                                                        $datakh = get_denocasusd($item->id,$branch_id,$loan_officer_id,$end_date);
                                                    ?>
                                                    <tr>

                                                        <td style="text-align:center">{{number_format($item->name,0)}}</td>
                                                        <td style="text-align:center">x</td>
                                                        <td style="text-align:center">
                                                            @if(!empty($datakh)) {{$datakh->qty_amount}} @else 0 @endif
                                                        </td>
                                                        <td style="text-align:center">@if(!empty($datakh)) {{number_format($datakh->deno_amount,0) }} @else 0 @endif</td>
                                                        
                                                    
                                                    </tr>
                                                @endforeach
                                               

                                                <tr>
                                                    <td colspan="2" style="text-align:right;font-weight:bold">សរុប</td>
                                                    <td style="text-align:center;font-weight:bold">@if(!empty($data_total_usd)) {{$data_total_usd->totalqty}} @else 0 @endif</td>                                            
                                                    <td style="text-align:center;font-weight:bold">@if(!empty($data_total_usd)) {{number_format($data_total_usd->total,0)}} @else 0 @endif</td>
                                                   
                                                </tr>
                                            </table>
                                        </div>
                                        
                                    </div>
                                   
                                    
                                </td>
                            </tr>               
                            </br>
                            </br>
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
