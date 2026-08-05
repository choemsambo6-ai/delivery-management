@extends('core::layouts.master')
@section('title')
    របាយការណ៍រំលស់ Fixed Asset
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>របាយការណ៍រំលស់ Fixed Asset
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
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> របាយការណ៍រំលស់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    របាយការណ៍
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3>
               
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
                        <div class="col-md-3" style="display:none">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                               
                                <flat-pickr value="2021-01-01"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទ</label>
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
                            <button type="submit" class="btn btn-success btn-sm" data-toggle="modal"
                                data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                            </button>
                        </span>
                    </div>
                    @if(!empty($start_date))
                    <div class="col-md-2">
                        <a href="{{url('asset/printdepreciation?end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}"
                        class="btn btn-info btn-sm"><i class="fa fa-file-pdf"></i>
                            {{trans_choice('core::general.pdf_format',1)}}</a>
                    </div>
                    @endif
                </div>
                
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        @if(!empty($end_date))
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
                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:20px;float:left"/>
                            @endif    -->
                            <a href="{{url('asset/depreciationProcess?end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'')}}" class="btn btn-primary">ធ្វើប្រតិបត្ដិការចំណាយប្រចាំខែ</a>
                        
                            <table style="width:100%;margin-top:40px;">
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
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td>
                                    
                                        <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                            
                                    </td>
                                </tr>                
                                <tr>
                                    <td>      
                                        <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        សាខា៖  <span >@if(get_branchname($_GET['branch_id'])=="All") All Branch @else {{ get_branchname($_GET['branch_id'])->name_kh }} @endif</span>                   
                                        </p>                   
                                        <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            របាយការណ៍រំលស់ Fixed Asset               
                                        </p>   
                                        <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                    </td>
                                </tr>          
                                <tr>
                                    
                                    <td>
                                        <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                        <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        
                                    </td>
                                </tr>            
                                <tr>
                                    <td>
                                        <table class="table table-bordered table-condensed table-hover">
                                            <thead>                                        
                                            <tr style="background-color: #D1F9FF;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                                <th>{{trans_choice('accounting::general.gl_code',1)}}</th>
                                                <th>{{trans_choice('core::general.account',1)}}</th>
                                                <th>{{trans_choice('accounting::general.debit',1)}}</th>
                                                <th>{{trans_choice('accounting::general.credit',1)}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $credit_total = 0;
                                            $debit_total = 0;

                                            ?>
                                            @foreach($data as $key)
                                                <?php
                                                $dr = 0;
                                                $cr = 0;
                                                if ($key->account_type == 'expense') {
                                                    $dr = $key->debit;
                                                } else {
                                                    $cr = $key->credit;
                                                }
                                                if($key->ccy_type==2){

                                                    $credit_total = $credit_total + $cr;
                                                    $debit_total = $debit_total + $dr;

                                                }else{

                                                    $cr_d = $cr;                                
                                                    $credit_total = $credit_total + $cr_d;
                                                    $dr_d = $dr;
                                                    $debit_total = $debit_total + $dr_d;
                                                    
                                                }
                                                // $credit_total = $credit_total + $cr;
                                                
                                                ?>
                                                <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                                    <td>{{ $key->gl_code }}</td>
                                                    <td>
                                                        {{$key->name_khr}}
                                                    </td>
                                                    <td>
                                                        @if(!empty($dr))
                                                            {{ number_format($dr,2) }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($cr))
                                                            {{ number_format($cr,2) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                            <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                                <td colspan="2"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                <td>{{number_format($debit_total,2)}}</td>
                                                <td>{{number_format($credit_total,2)}}</td>
                                            </tr>
                                            </tfoot>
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
                                                            <h6 style="font-weight:600;font-size:16px;">បានឃើញនឹងឯកភាព</h6>
                                                            <div style="padding-top: 60px;font-size:12px;">..................</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="width:50%" align="center">
                                                    <div>
                                                        <div class="text-center">
                                                            <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                            <div style="padding-top: 60px;font-size:16px;">...................</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="width:50%" align="center">
                                                    <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                                        ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                                    </div>
                                                    <div>
                                                        <div class="text-center">
                                                            <h6 style="font-weight:600;font-size:16px;">គណនេយ្យករ</h6>
                                                            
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
            methods: {},
        })
    </script>
@endsection
