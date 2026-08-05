@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.collection_sheet',1)}}
@endsection
<style>
    .border{
        border-right:1px solid;border-left:1px solid;padding:5px;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-print"></i> បោះពុម្ធប្រាក់បៀវត្សរ៍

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
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                       
                        <div class="col-md-3">
                            
                            <div class="form-group">
                                <label for="recur_frequency"
                                class="control-label">កាលបរិច្ឆេទ</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div  style="margin-top:30px;">
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" style="padding:8px">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                                <button class="btn btn-sm btn-info pull-flat"
                                     data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" style="padding:8px">
                                     <a href="{{url('payroll/printpayroll?download=1&type=pdf&start_date='.$start_date)}}" class="text-light"><i class="fa fa-file-pdf text-light"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                            
                                </button>
                                <button class="btn btn-sm btn-success pull-flat"
                                     data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" style="padding:8px">
                                    <a href="{{url('payroll/printpayroll?download=1&type=excel&start_date='.$start_date)}}" class="text-light"> <i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                     
                                </button>
                                @if(!empty($start_date))
                                <button class="btn btn-sm btn-info pull-flat"
                                     data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" style="padding:8px">
                                    <a href="{{url('payroll/generatesalaryhandle?start_date='.$start_date)}}" class="text-light"> <i class="fa fa-cogs"></i> Generate Salary</a>
                                     
                                </button>
                                @endif
                            </div>
                        </div>
                        
                    </div>
                </form>

            </div>
            <!-- /.box-body -->
        </div>

        <?php 
        use KhmerDateTime\KhmerDateTime;
            if(!empty($start_date)){
                $start_dates = date("d-m-Y",strtotime($start_date));
            }else{
                $start_dates = date("d-m-Y",strtotime(now()));;     
            }
            
        ?>
        @if(!empty($start_date))
            <div class="card" style="font-size:12px !important">
           
                <div class="card-body">
                    <table style="width:100%">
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
                                <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍ បើកប្រាក់បៀកវត្សប្រចាំខែ                  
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
                               
                                
                                <p style="margin-top:-30px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                </p>
                                <p style="margin-top:-20px;text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $start_dates }}</p>                                                    
                                <p style="margin-top:-20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                    រូបិយប័ណ្ណ៖  <span>ខ្មែរ</span>       
                                </p> 
                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                            </td>
                        </tr>                
                                  
                        <tr>
                            <td>                                    
                                <table style="width:100%">
                                    
                                    <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="text-align:center;margin:0;padding:5px;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{trans_choice('core::general.id',1)}}</td>
                                        <td colspan="2" style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ</td>                                                  
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ភេទ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ថ្ងៃខែឆ្នាំកំណើត</td>                         
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">តួនាទី</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ថ្ងៃចូលបំរើការងារ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បៀវត្សរ៍គោល</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួនថ្ងៃបានធ្វើការ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បន្ថែមម៉ោង</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បុព្វលាភ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់លាភការ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បៀវត្សរ៍ត្រូវបង់</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រភេទការ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្ថានភាពគ្រួសារ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះប្តី/ប្រពន្ធ</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">មុខរបរ</td>
                                        <td colspan="3" style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួនកូនក្នុងបន្ទុក</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំណាំ(ស្ថានភាពក្នុងបន្ទុក)</td>
                                    </tr>
                                    <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Nº</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Name Khmer </td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Name English</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Sex</td> 
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">DOB</td>                        
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Position</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Start Date</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Basic Salary</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Worked day</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">OT</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Bonus</td>
                                        <td colspan="2" style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Salary to be paid</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Type of Work</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Marital Status</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Husband/Wife</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Occupation</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Daughter</td>                                   
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Son</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Total</td>
                                        <td style="text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Remark</td>
                                    </tr>
                                    <tbody>
                                        <?php 
                                            $i=1;
                                        ?>
                                        @foreach($payroll as $key)
                                        <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$i++}}</td>
                                            <td style="margin:0;padding:5px;text-align:left;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->fullNamekh}}</td>  
                                            <td style="margin:0;padding:5px;text-align:left;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->fullNamen}}</td> 
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->gender}}</td>   
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->dob}}</td>
                                            <td style="margin:0;padding:5px;text-align:left;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->position_name}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->contract_start_date}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($key->salary,2)}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($key->gross_amount,2)}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ពេញម៉ោង</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->marital_status}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->wife_husband_name}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->daughter_value}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->son_value}}</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                            <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                        </tr>
                                        @endforeach
                                    </tbody>  
                                                                    
                                </table>

                            </td>
                        </tr>               
                   
                    </table>   
                </div>
            @endif
        <div class="modal fade" id="confrim_approve_loan_modal">            
            <div class="modal-dialog">
                <div>                   
                    <div  style="text-align:center">  
                        
                        <div class="preload">
                            <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: { 
            },           
            methods: {    
            },
        });
        window.addEventListener( "pageshow", function ( event ) {
        var historyTraversal = event.persisted || 
                ( typeof window.performance != "undefined" && 
                    window.performance.navigation.type === 2 );
            if ( historyTraversal ) {
                // Handle page restore.
                window.location.reload();
            }
        });

    </script>
@endsection
