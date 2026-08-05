@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.collection_sheet',1)}}
@endsection
<style>
    .border{
        border-right:1px solid;border-left:1px solid;padding:5px;white-space: nowrap;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>{{trans_choice('loan::general.collection_sheet',1)}}
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>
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
                                    href="{{url('report/loan')}}">{{trans_choice('report::general.report',2)}}{{trans_choice('loan::general.loan',1)}}</a>
                        </li>
                        <li class="breadcrumb-item active">{{trans_choice('loan::general.collection_sheet',1)}}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <h3 class="card-title">
                    {{trans_choice('loan::general.collection_sheet',1)}}
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3>
               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @if(Auth::user()->is_allow_full==1)
                                    <option value="All">All</option>
                                    @endif
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                    <option value="All"
                                            selected>All</option>
                                    <!-- @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if($currency_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach -->
                                </select>
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="loan_officer_id">{{trans_choice('loan::general.officer',1)}}</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="selected_loanofficer"
                                    multiple>
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="refloan_officer_id"                                             
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_officer_id"
                                    v-model="selected_loanofficer">
                                    @error('loan_officer_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                            


                           
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="frequency_types_id">ប្រភេទកម្ចី</label>
                                <select class="form-control select2" name="frequency_types_id" id="frequency_types_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @if(Auth::user()->is_allow_full==1)
                                    <option value="All">All</option>
                                    @endif
                                    @foreach($loan_frequency_types as $key)
                                        <option value="{{$key->id}}"
                                                @if($frequency_types_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                       for="loan_product_id">{{trans_choice('loan::general.product',1)}}</label>
                                <select class="form-control select2" name="loan_product_id" id="loan_product_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($loan_products as $key)
                                        <option value="{{$key->id}}"
                                                @if($loan_product_id==$key->id) selected @endif>{{$key->name}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div> -->
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                            <button type="submit" class="btn bg-olive btn-flat">{{trans_choice('core::general.filter',1)}}
                            </button>
                            </span>
                        </div>
                        <div class="col-md-2">
                            <span class="input-group-btn">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                            Download and Print
                                        </a>
                                        <?php 
                                        
                                            if($loan_officer_id_array==null){                               
                                                $loan_officer_id_arrays = '';
                                            }else{
                                                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
                                            }
                                            
                                        ?>
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <!-- <a href="{{url('report/loan/collection_sheet?download=1&type=csv&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id.'&loan_product_id='.$loan_product_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.csv_format',1)}}</a> -->
                                            <a href="{{url('report/loan/collection_sheet?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&frequency_types_id='.$frequency_types_id.'&loan_officer_id='.$loan_officer_id_arrays.'&loan_product_id='.$loan_product_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                                            <!-- <a href="{{url('report/loan/collection_sheet?download=1&type=excel_2007&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&loan_officer_id='.$loan_officer_id.'&loan_product_id='.$loan_product_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                            <a href="{{url('report/loan/collection_sheet?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&frequency_types_id='.$frequency_types_id.'&loan_officer_id='.$loan_officer_id_arrays.'&loan_product_id='.$loan_product_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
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
        <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
    ?>
        <!-- /.box -->
        @if(!empty($start_date))
            <div class="card" style="          
                       
                        padding:10px;
                        page-break-before: always;
                        ">
            <?php 
            

            // if(is_array(json_decode($loan_officer_id_array))==true){
            //     $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
            //     ->where('loans.status','active')
            //     ->whereIn('loans.loan_officer_id',$loan_officer_id_array)
            //     ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
            //     ->distinct()->get();
            // }

           
            $repayment_frequency_type_id  = @$_GET['repayment_frequency_type_id'];
            if(is_array(json_decode($loan_officer_id_arrays))==true)
            {
               
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where('loans.branch_id',Auth::user()->branch_id) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            else {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->where('loans.branch_id',Auth::user()->branch_id) 
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            
        ?>
                <div class="card-body table-responsive p-0">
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
                                    <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍ ប្រមូលប្រាក់ប្រចាំថ្ងៃ                   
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
                                    <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-180px;"/>                                        
                                    @endif  -->
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-56px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                                    </p>                                                        
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        រូបិយប័ណ្ណ៖  <span>All Currency</span>       
                                    </p> 
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                                      
                            <tr>
                            <td>  


                            @foreach($repayment_frequency_types->when($repayment_frequency_type_id, function ($query) use ($repayment_frequency_type_id) 
                            {                                
                                if($repayment_frequency_type_id!='All')
                                {
                                    $query->where('name', $repayment_frequency_type_id);
                                }
                            })->get() as $reFrequency)
                           

                                @foreach($officer_list as $offi)   
                                    <br/>
                                    <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</p>                   
                                    <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold;font-style: italic;"> {{ ucwords($reFrequency->name) }} </span></p>                   
                                    <table style="width:100%">
                                        <thead>
                                            <tr style="background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <th class="border" style="text-align:center">ល.រ</th>
                                                <th class="border">{{trans_choice('client::general.client',1)}}</th>                            
                                                <th class="border">{{trans_choice('core::general.mobile',1)}}</th>
                                                <th class="border">អាសយដ្ឋាន</br><span style="font-size:10px">(ភូមិ,ឃុំ,ស្រុក,ខេត្ត)</span></th>
                                                <th class="border">គណនី</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃប្រមូលប្រាក់</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">#Inst</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃខ្ចីប្រាក់</th>
                                                <th class="border" style="text-align:center">យឺត</th>
                                                <th class="border" style="white-space: nowrap">រូបិយប័ណ្ណ</th>
                                                <th class="border" style="white-space: nowrap">ប្រាក់ដើម</th>
                                                <th class="border" style="white-space: nowrap">ការប្រាក់</th>
                                                <th class="border" style="white-space: nowrap">ប្រាក់ពិន័យ</th>
                                                <th class="border" style="white-space: nowrap">សេវាប្រតិបត្ដិការ</th>
                                                <th class="border" style="white-space: nowrap">សរុបទឹកប្រាក់ត្រូវបង់</th>
                                                <th class="border" style="white-space: nowrap">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                <th class="border" style="white-space: nowrap">ប្រាក់ពិន័យបានបង់</th>
                                                <th class="border" style="white-space: nowrap">ផ្សេងៗ</th>
                                                
                                            </tr>
                                        </thead>   
                                        <tr style="background-color: rgb(222, 226, 230);font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td class="border" colspan="17">អតិថជនបង់ប្រាក់ធម្មតា</td>
                                        </tr>
                                            <?php $datas = DB::select("
                                                    SELECT
                                                        CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                        c.mobile AS phone_number,
                                                        v.name_kh AS village_name,
                                                        com.name_kh  as communes_name, 
                                                        dis.name_kh  as dis_name, 
                                                        pro.name_kh  as provinces_name, 
                                                        lr.installment,
                                                        c.id AS acc,
                                                        RIGHT(l.account_number, 8) as account_number,
                                                        lr.due_date,
                                                        lr.paid_by_date,
                                                        (lr.principal - lr.principal_repaid_derived) as principal,
                                                        (lr.interest - lr.interest_repaid_derived) AS interest,
                                                        (lr.penalties - lr.penalties_repaid_derived) AS penalties,
                                                        (lr.fees - lr.fees_repaid_derived) as fees,
                                                        l.currency_id,
                                                        lr.total_due, 
                                                        lr.total_due as due,   
                                                        GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance,                              
                                                        (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                    FROM loans l 
                                                    INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                    INNER JOIN clients c ON c.id = l.client_id
                                                    INNER JOIN branches b ON b.id = l.branch_id
                                                    INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                    LEFT JOIN villages v ON v.village_id = c.village_id
                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                    WHERE l.`status`='active' AND l.loan_officer_id='$offi->id' and lr.due_date between '".$_GET['start_date']."' and '".$_GET['end_date']."'
                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0)<=1     
                                    
                                                    ORDER BY lr.due_date asc
                                                ");
                                                
                                            ?>
                                            <?php
                                                $total_due = 0;
                                                $principal = 0;
                                                $interest = 0;
                                                $penalties = 0;
                                                $fees = 0;
                                                $total_expected_amount = 0;
                                                $i = 1;
                                                $ending_balance = 0;
                                                ?>
                                                @foreach($datas as $key)
                                                    <?php
                                                
                                                        $total_due = $total_due + $key->total_due;
                                                        $total_expected_amount = $total_expected_amount + $key->expected_amount;
                                                        $principal = $principal + $key->principal;
                                                        $interest = $interest + $key->interest;
                                                        $penalties = $penalties + $key->penalties;
                                                        $fees = $fees + $key->fees;
                                                        $ending_balance = $ending_balance + $key->ending_balance;
                                                    ?>
                                                    <tr style="border-right:1px solid;border-left:1px solid;padding:5px;white-space: nowrap;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td class="border" style="text-align:center">{{ $i++ }}</td>                               
                                                        <td class="border">
                                                            {{$key->client_name}}
                                                        </td>
                                                        <td class="border">{{ $key->phone_number }}</td>
                                                        <td class="border" style="font-size:10px">{{ $key->village_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>
                                                        <td class="border">{{ $key->account_number }}</td>
                                                        <td class="border" style="text-align:center">{{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                                                        <td class="border" style="text-align:center">{{ $key->installment }}</td>
                                                        <td class="border" style="text-align:center">0</td>
                                                        <td class="border">@if($key->currency_id==1) USD @else KHR @endif</td>
                                                 
                                                        <td class="border">
                                                        {{ number_format( $key->principal,2) }}
                                                        </td>
                                                        <td class="border">
                                                        {{ number_format( $key->interest,2) }}

                                                                
                                                        </td>
                                                        <td class="border">
                                                            
                                                        {{ number_format( $key->penalties,2) }}
                                                                
                                                        </td>
                                                        <td class="border">
                                                        {{ number_format( $key->fees,2) }}
                                                            
                                                        </td>
                                                        <td class="border">
                                                                @if($key->currency_id==2)
                                                                    @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                        {{number_format($key->principal+$key->interest+$key->penalties+$key->fees,0)}}
                                                                    @else
                                                                        {{number_format($key->principal+$key->interest+$key->penalties+$key->fees,0)}}
                                                                    @endif
                                                                @else
                                                                        {{ number_format($key->principal+$key->interest+$key->penalties+$key->fees,2) }}
                                                                @endif
                                                        
                                                        </td>
                                                        <td class="border" style="">
                                                            @if($_GET['currency_id']=='2')
                                                                {{number_format($key->ending_balance,0)}}
                                                            @else
                                                                {{number_format($key->ending_balance,2)}}
                                                            @endif
                                                    
                                                        </td>
                                                        <td class="border" style="white-space: nowrap;">
                                                           
                                                        </td>
                                                        <td class="border" style="white-space: nowrap;">
                                                           
                                                           </td>
                                                    </tr>

                                                @endforeach
                                            
                                                <tr>
                                                        <td class="border" colspan="9" style="text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                        <td class="border">
                                                        {{number_format($principal,2)}}

                                                            
                                                        </td>
                                                        <td class="border">
                                                            {{number_format($interest,2)}}

                                                        </td>
                                                        <td class="border">
                                                            {{number_format($penalties,2)}}
                                                            
                                                        </td>
                                                        <td class="border">
                                                            {{number_format($fees,2)}}
                                                        
                                                        </td>
                                                        <td class="border">
                                                                @if($_GET['currency_id']=='2')
                                                            
                                                                    @if(substr($principal+$interest+$penalties+$fees,-2)<=49 && substr($principal+$interest+$penalties+$fees,-2)>=01)
                                                                    {{number_format($principal+$interest+$penalties+$fees,0)}}
                                                                    @else
                                                                    {{number_format($principal+$interest+$penalties+$fees,0)}}
                                                                    @endif
                                                                @else
                                                                    {{number_format($principal+$interest+$penalties+$fees,2)}}
                                                                @endif    
                                                        </td>
                                                        <td class="border">
                                                                @if($_GET['currency_id']=='2')
                                                                    {{number_format($ending_balance,0)}}
                                                                @else
                                                                    {{number_format($ending_balance,2)}}
                                                                @endif
                                        
                                                        </td>
                                                        <td class="border"></td>
                                                        <td class="border"></td>
                                                    </tr>
                                            
                                                    <tr style="background-color: rgb(222, 226, 230);font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td class="border" colspan="17">អតិថជនបង់ប្រាក់យឺត</td>
                                                    </tr>
                                                        <tr style="background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            <th class="border" style="text-align:center">ល.រ</th>
                                                            <th class="border" style="white-space: nowrap">{{trans_choice('client::general.client',1)}}</th>                            
                                                            <th class="border">{{trans_choice('core::general.mobile',1)}}</th>
                                                            <th class="border">អាសយដ្ឋាន</br><span style="font-size:10px">(ភូមិ,ឃុំ,ស្រុក,ខេត្ត)</span></th>
                                                            <th class="border">គណនី</th>
                                                            <th class="border" style="text-align:center">យឺត</th>
                                                            <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃប្រមូលប្រាក់</th>
                                                            <th class="border" style="white-space: nowrap">រូបិយប័ណ្ណ</th>
                                                            <th class="border" style="white-space: nowrap;text-align:center">#Inst</th>
                                                            <th class="border" style="white-space: nowrap">ប្រាក់ដើម</th>
                                                            <th class="border" style="white-space: nowrap">ការប្រាក់</th>
                                                            <th class="border" style="white-space: nowrap">ប្រាក់ពិន័យ</th>
                                                            <th class="border" style="white-space: nowrap">សេវាប្រតិបត្ដិការ</th>
                                                            <th class="border" style="white-space: nowrap">សរុបទឹកប្រាក់ត្រូវបង់</th>
                                                            <th class="border" style="white-space: nowrap">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                            <th class="border" style="white-space: nowrap">ប្រាក់ពិន័យបានបង់</th>
                                                            <th class="border" style="white-space: nowrap">ផ្សេងៗ</th>
                                                        </tr>
                                                        <?php
                                                        $branch_id = $_GET['branch_id'];
                                                        $end_date = $_GET['end_date'];

                                                        $data = DB::select(
                                                            "SELECT 
                                                            l.id,
                                                            CONCAT(c.first_name,' ',c.last_name) AS client,
                                                            c.mobile,
                                                            c.id AS client_id,
                                                            v.name_kh AS villages_name,
                                                            com.name_kh  as communes_name, 
                                                            dis.name_kh  as dis_name, 
                                                            pro.name_kh  as provinces_name, 
                                                            l.currency_id,
                                                            RIGHT(l.account_number, 8) as account_number,
                                                            GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                            IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                            IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                            IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                            IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                            IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                            IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                            GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                            FROM loans l
                                                            INNER JOIN clients c ON c.id = l.client_id
                                                            INNER JOIN villages v ON v.village_id = c.village_id
                                        
                                                            LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                            LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                            LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                            WHERE l.loan_officer_id ='".$offi->id."'
                                                            and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1
                                                            and l.repayment_frequency_type = '".$reFrequency->name."'
                                                            ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                        );
                                                    ?>
                                                    <?php
                                                        
                                                        $total_principal_overdue = 0;
                                                        
                                                        $total_interest_overdue = 0;
                                                        
                                                        $total_fees_overdue = 0;
                                                        
                                                        $total_penalties_overdue = 0;
                                                        $total_arrears_amount = 0;
                                                        $i=1;
                                                        $ending_balance = 0;
                                                        ?>
                                                        @foreach($data as $key)
                                                        <?php 
                                                            $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                            $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                            $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                            $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                            $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                            $ending_balance = $ending_balance + $key->ending_balance;
                                                        ?>
                                                            <tr class="border">
                                                                <td class="border">{{ $i++ }} </td>
                                                                <td class="border">
                                                                    {{$key->client}}
                                                                </td>
                                                                <td class="border">{{ $key->mobile }}</td>     
                                                                <td class="border" style="font-size:10px">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                <td class="border" style="white-space: nowrap">{{ $key->account_number }}</td>
                                                                <td class="border" style="white-space: nowrap">{{ $key->ageofloan }}</td>
                                                                <td class="border" style="white-space: nowrap">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                <td class="border">@if($key->currency_id==1) USD @else KHR @endif</td>
                                                                <td class="border" style="margin:0;padding:5px;white-space: nowrap;text-align:center">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>
                                                                <td class="border" style="white-space: nowrap">
                                                                    {{number_format($key->principal_overdue,2)}}

                                                                </td>
                                                                <td class="border" style="white-space: nowrap">
                                                                    {{number_format($key->interest_overdue,2)}}
                                                                    
                                                                </td>                                                       
                                                                <td class="border" style="white-space: nowrap">                                                           
                                                                    {{number_format($key->penalties_overdue,2)}}
                                                                </td>
                                                                <td class="border" style="white-space: nowrap">{{ number_format($key->fees_overdue,2) }}</td>
                                                                <td class="border" style="white-space: nowrap">
                                                                
                                                                        @if($key->currency_id==2)
                                                                            @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                            @else
                                                                                {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                            @endif
                                                                        @else
                                                                            {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                        @endif
                                                                                                                    
                                                                </td>
                                                                <td class="border">
                                                                        @if($_GET['currency_id']=='2')
                                                                            {{number_format($key->ending_balance,0)}}
                                                                        @else
                                                                            {{number_format($key->ending_balance,2)}}
                                                                        @endif
                                                                
                                                                </td>
                                                                <td class="border"></td>
                                                                <td class="border"></td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                        <tr>
                                                            <td class="border" colspan="9" style="text-align:right"><b>
                                                                {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                            <td class="border">
                                                                {{number_format($total_principal_overdue,2)}}
                                                            </td>
                                                            <td class="border">
                                                                {{number_format($total_interest_overdue,2)}}

                                                            </td>                                             
                                                            <td class="border">
                                                                {{number_format($total_penalties_overdue,2)}}

                                                            </td>
                                                            <td class="border">
                                                                {{number_format($total_fees_overdue,2)}}
                                                            </td>                                                   
                                                            <td class="border">
                                                                    
                                                                    @if($_GET['currency_id']=='2')
                                                                        @if($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue>0 && substr($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,-2)<=49 && substr($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,-2)>=01)
                                                                            {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                        @else
                                                                            {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                        @endif
                                                                    @else
                                                                        {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,2)}}
                                                                    @endif
                                            
                                                            </td>
                                                            <td class="border">
                                                                    @if($_GET['currency_id']=='2')
                                                                        {{number_format($ending_balance,0)}}
                                                                    @else
                                                                        {{number_format($ending_balance,2)}}
                                                                    @endif
                                            
                                                            </td>
                                                            <td class="border"></td>
                                                            <td class="border"></td>
                                                        </tr>
                                                        </tfoot>
                                                </tbody>                                      
                                    </table>
                                @endforeach
                            @endforeach
                            </td>
                        </tr>               
                   
                    </table>   
                </div>
            </div>
            <br/>
        @endif
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                client_type: "{{old('client_type','client')}}",
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],       
            },           
            methods: {    
            },
        })
    </script>
@endsection
