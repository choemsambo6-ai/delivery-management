@extends('core::layouts.master')
@section('title')
    {{trans_choice('accounting::general.account_statement',1)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>Account Statement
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
                        <li class="breadcrumb-item active">Account Statement</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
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
                         <div class="form-group col-sm-3">
                            <label for="expense_chart_of_account_id"
                                class="control-label">លេខគណនី

                            </label>
                            <v-select label="gl_code" :options="chartOfAccount"
                                    :reduce="expense => expense.id"
                                    v-model="chart_of_account_id">
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('chart_of_account_id') is-invalid @enderror"
                                            v-bind="attributes"
                                            v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="chart_of_account_id"
                                v-model="chart_of_account_id">
                            @error('chart_of_account_id')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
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
                                       for="end_date">កាលបរិច្ឆេទបញ្ចប់</label>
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
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($end_date))
                        <div class="col-md-2" style="margin-left:-25px;margin-top:-20px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="{{url('report/accounting/account_statement?type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&chart_of_account_id='.$chart_of_account_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>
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
            <center>
                <div class="card" style="width: 29.7cm !important;">                
                    <div class="card-body table-responsive p-0">
                        <div size="A4" style="padding:10px;" id="page expanse-details">                  
                            <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;margin-top:20px;margin-left:65px;"/>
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
                                        <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                            សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                        </p>                   
                                        <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            របាយការណ៍សង្ខេបប្រតិបត្ដិការ           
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
                                                <th style="white-space: nowrap;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                                <th style="white-space: nowrap;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">កាលបរិច្ឆេទ៖</td> 
                                                <th style="white-space: nowrap;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">លេខគណនី</td> 
                                                <th style="white-space: nowrap;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឥណពន្ធ (Debit)</td>  
                                                <th style="white-space: nowrap;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឥណទាន (Credit)</td>  
                                                <th style="white-space: nowrap;font-family: 'Battambang', 'Roboto', sans-serif !important;">បរិយាយលើការប្រើប្រាស់</td>                                     
                                            </tr>
                                            <?php 
                                                $i=1;
                                                $total_amount_debit = 0 ;
                                                $total_amount_credit = 0 ;
                                            ?>
                                            @foreach($data as $row)
                                            <?php 
                                                $total_amount_debit = $total_amount_debit + $row->debit; 
                                                $total_amount_credit = $total_amount_credit + $row->credit; 
                                            ?>
                                            <tr>
                                                <td style="text-align:center;white-space: nowrap;">{{ $i++ }}</td>
                                                <td style="text-align:center;white-space: nowrap;">{{ $row->date }}</td>
                                                <td style="text-align:left">{{ $row->gl_code }}-{{ $row->name }}</td>
                                                <td>{{ number_format($row->debit,0) }}</td>
                                                <td>{{ number_format($row->credit,0) }}</td>
                                                <td>@if(get_expenses_note($row->chart_of_account_id,$row->date,$row->reference)!="")
                                                    {{
                                                        get_expenses_note($row->chart_of_account_id,$row->date,$row->reference)->description
                                                    }}
                                                    @else
                                                    {{ $row->notes }}
                                                    @endif
                                                </td> 
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <td colspan="3" style="text-align:right;font-weight:bold">សរុប</td>
                                                <td style="font-weight:bold">{{ number_format($total_amount_debit,0) }}</td>       
                                                <td style="font-weight:bold">{{ number_format($total_amount_credit,0) }}</td>                                             
                                                <td></td>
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
                                                        <br/>
                                                        <div class="text-center">
                                                            <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                            <br/>
                                                            <br/>
                                                            <br/>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="width:50%" align="center">
                                                    <div>
                                                        <br/>
                                                        <div class="text-center">
                                                            <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                            <br/>
                                                            <br/>
                                                            <br/>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="width:50%" align="center">
                                                    <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                                        ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២២
                                                    </div>
                                                    <div>
                                                        <br/>
                                                        <div class="text-center">
                                                            <h6 style="font-weight:600;font-size:16px;margin-top:-10px;">គណនេយ្យករ</h6>
                                                            <br/>
                                                            <br/>
                                                            <br/>
                                                            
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
            </center>
        @endif
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                chart_of_account_id: parseInt("{{ old('chart_of_account_id',@$chart_of_account_id)}}"),
                chartOfAccount: {!! json_encode($chartOfAccount) !!},
            },
            methods: {
            },
        });
    </script>
@endsection
