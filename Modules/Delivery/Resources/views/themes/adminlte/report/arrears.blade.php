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
                <!-- <div class="col-sm-6">
                    <h6>
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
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
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/loan')}}"><i class="fas fa-list"></i> {{trans_choice('report::general.report',2)}}{{trans_choice('loan::general.loan',1)}}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{trans_choice('loan::general.collection_sheet',1)}}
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
                <?php 
                    $loan_officer_id_arrays="";
                    if($loan_officer_id_array==null){                               
                        $loan_officer_id_arrays = '';
                    }else{
                        $loan_officer_id_arrays = json_encode(@$loan_officer_id_array);
                    }
                    
                 ?>
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                       <v-select label="name" :options="branches"
                                          :reduce="brnach => brnach.id"
                                          v-on:input="getLoanofficer"
                                          name="branch_id"
                                          v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                ref="refbranch_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id"
                                    v-model="branch_id">
                                    @error('branch_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-2" style="display:none">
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
                        <div class="col-md-2" style="display:none">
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
                                       for="end_date">កាលបរិច្ឆេទ៖</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control input-sm @error('end_date') is-invalid @enderror"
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
                                    <!-- <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option> -->
                                            <option value="All">All</option>
                                    @foreach($loan_frequency_types as $key)
                                        <option value="{{$key->id}}"
                                                @if($frequency_types_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label class="control-label" 
                                        for="start_arrear">ថ្ងៃចាប់ផ្តើម</label>
                                <input type="number" name="start_arrear" v-model="start_arrear"
                                    id="start_arrear"
                                    class="form-control @error('start_arrear') is-invalid @enderror">
                                @error('start_arrear')
                                <span class="invalid-feedback" role="alert">
                                        <char>{{ $message }}</char>
                                    </span>
                                @enderror
                            </div>
                        </div> 
                        <div class="col-md-1">
                            <div class="form-group">
                                <label class="control-label" 
                                        for="end_arrear">ថ្ងៃបញ្ចប់</label>
                                <input type="number" name="end_arrear" v-model="end_arrear"
                                    id="end_arrear"
                                    class="form-control @error('end_arrear') is-invalid @enderror">
                                @error('end_arrear')
                                <span class="invalid-feedback" role="alert">
                                        <char>{{ $message }}</char>
                                    </span>
                                @enderror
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
                        <div class="col-md-2">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                                        data-toggle="dropdown">
                                            <i class="fa fa-download"></i> Download
                                        </a>
                                        
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">                                            
                                            <a href="{{url('report/loan/arrears?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&start_arrear='.$start_arrear.'&end_arrear='.$end_arrear.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&frequency_types_id='.$frequency_types_id.'&loan_officer_id='.$loan_officer_id_arrays)}}"  class="dropdown-item"> <i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/loan/arrears?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&start_arrear='.$start_arrear.'&end_arrear='.$end_arrear.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&frequency_types_id='.$frequency_types_id.'&loan_officer_id='.$loan_officer_id_arrays)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                        </div>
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
        <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse($end_date);
        use Modules\Loan\Entities\Loan;
           
    ?>
        <!-- /.box -->
        @if(!empty($end_date))
            <div class="card" style="font-size:12px !important">
            <?php 
            
            $repayment_frequency_type_id  = @$_GET['repayment_frequency_type_id'];
            if(is_array(json_decode($loan_officer_id_arrays))==true)
            {
               
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where('loans.branch_id',@$branch_id) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            else {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->where('loans.branch_id',@$branch_id) 
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            
        ?>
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
                                    របាយការណ៍អតិថិជនបង់ប្រាក់យឺតប្រចាំថ្ងៃ                        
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
                                   
                                    
                                    <p style="margin-top:-20px;text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>                                                    
                                    <p style="margin-top:-20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        រូបិយប័ណ្ណ៖  <span>ខ្មែរ</span>       
                                    </p> 
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                                      
                            <tr>
                                <td>  
                                @if($frequency_types_id!='All')
                                    
                                    @foreach($repayment_frequency_types->when($repayment_frequency_type_id, function ($query) use ($repayment_frequency_type_id) 
                                    {                                
                                        if($repayment_frequency_type_id!='All')
                                        {
                                            $query->where('name', $repayment_frequency_type_id);
                                        }
                                    })->get() as $reFrequency)
                                        @foreach($officer_list as $offi)   
                                            
                                            <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                   
                                            <br/><span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold;font-style: italic;"> {{ ucwords($reFrequency->name) }} </span></span>                   
                                            <table style="width:100%">
                                                <tr style="background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <th class="border" style="text-align:center">ល.រ</th>
                                                    <th class="border" style="white-space: nowrap">{{trans_choice('client::general.client',1)}}</th>                            
                                                    <th class="border">{{trans_choice('core::general.mobile',1)}}</th>
                                                    <th class="border">អាសយដ្ឋាន</th>
                                                    <th class="border">គណនី</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃប្រមូល</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">#Inst</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃខ្ចីប្រាក់</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃផុតកំណត់</th>
                                                    <th class="border" style="text-align:center">#យឺត</th>                                           
                                                    <th class="border" style="text-align:center">ប្រាក់ដើមខ្ចី</th>
                                                    <th class="border" style="text-align:center">ប្រាក់បង់ទុក</th>
                                                    <th class="border" style="text-align:center">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                    <th class="border" style="text-align:center">ប្រាក់យឺតយ៉ាវ</th>
                                                    <th class="border" style="text-align:center">ប្រាក់ពិន័យ</th>
                                                    <th class="border" style="text-align:center">ប្រាក់ពិន័យបានបង់</th>                                           
                                                    <th class="border" style="text-align:center">ប្រាក់ត្រូវបង់</th>
                                                    <th class="border" style="white-space: nowrap">សំគាល់</th>
    
                                                </tr>
                                            
                                                            
                                                            <?php
                                                                $currentDate = date('Y-m-d');
                                                                $branch_id = $branch_id;
                                                                $end_date = $end_date;
                                                                if($start_arrear==0 && $end_arrear==0 ){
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
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            } else{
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
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)>='".$start_arrear."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)<='".$end_arrear."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                        
                                                            <?php
                                                                
                                                                $total_principal_overdue = 0;
                                                                $principal_approved = 0;
                                                                $total_interest_overdue = 0;
                                                                $prepaymentAmts_overdue= 0;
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
                                                                    $principal_approved = $principal_approved + $key->approved_amount;
                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                    $prepaymentAmts_overdue = $prepaymentAmts_overdue + $key->prepaymentAmts_overdue;
                                                                ?>
                                                                    <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                        <td class="border" style="text-align:center">{{ $i++ }} </td>
                                                                        <td class="border">
                                                                            {{$key->client}}
                                                                        </td>
                                                                        <td class="border">{{ $key->mobile }}</td>     
                                                                        <td class="border" style="font-size:10px;white-space: nowrap">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                        <td class="border" style="white-space: nowrap">{{ $key->account_number }}</td>
                                                                        <td class="border" style="white-space: nowrap">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                        <td class="border" style="margin:0;padding:5px;white-space: nowrap;text-align:center">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>

                                                                        <td class="border" style="white-space: nowrap">{{ $key->disbursed_on_date }}</td>
                                                                        <td class="border" style="white-space: nowrap">{{ $key->MatDate }}</td>
                                                                        <td class="border" style="white-space: nowrap;text-align:center">{{ $key->ageofloan }}</td>
                                                                        
                                                                    
                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                            {{number_format($key->approved_amount,0)}}
                                                                        </td>
                                                                        <td class="border" style="text-align:right">{{ number_format($key->prepaymentAmts_overdue,0) }}</td>                                                      
                                                                        
                                                                        <td class="border" style="text-align:right">
                                                                                @if($_GET['currency_id']=='2')
                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                @else
                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                @endif
                                                                        
                                                                        </td>
                                                                        <td class="border" style="white-space: nowrap;text-align:right">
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
                                                                        <td class="border" style="white-space: nowrap;text-align:right">                                                           
                                                                            {{number_format($key->penalties_overdue,2)}}
                                                                        </td>
                                                                        <td class="border" style="white-space: nowrap">0</td>
                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                        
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
                                                                        
                                                                        <td class="border"></td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                                <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                    <td class="border" colspan="10" style="text-align:right"><b>
                                                                        {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                                    <td class="border">
                                                                        {{number_format($principal_approved,0)}}
                                                                    </td>
                                                                    <td class="border" style="text-align:right">{{number_format($prepaymentAmts_overdue)}}</td> 
                                                                    <td class="border" style="text-align:right">
                                                                            @if($_GET['currency_id']=='2')
                                                                                {{number_format($ending_balance,0)}}
                                                                            @else
                                                                                {{number_format($ending_balance,0)}}
                                                                            @endif
                                                    
                                                                    </td>                          
                                                                    <td class="border" style="text-align:right">
                                                                        {{number_format($total_arrears_amount,0)}}
                                                                    </td>  
                                                                    <td class="border" style="text-align:right">
                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                    </td>
                                                                    <td class="border" style="text-align:right">
                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                    </td>
                                                                                                                        
                                                                    <td class="border" style="text-align:right">
                                                                            
                                                                            @if($_GET['currency_id']=='2')
                                                                                @if($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue>0 && substr($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,-2)<=49 && substr($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,-2)>=01)
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                                @else
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                                @endif
                                                                            @else
                                                                                {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                            @endif
                                                    
                                                                    </td>  
                                                                    
                                                                    <td class="border"></td>
                                                                </tr>
                                                    
                                                        </tbody>                                      
                                            </table>
                                        @endforeach
                                    @endforeach
                                @else
                                        @foreach($officer_list as $offi)   
                                            
                                            <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                   
                                                          
                                            <table style="width:100%">
                                                <tr style="background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <th class="border" style="text-align:center">ល.រ</th>
                                                    <th class="border" style="white-space: nowrap">{{trans_choice('client::general.client',1)}}</th>                            
                                                    <th class="border">{{trans_choice('core::general.mobile',1)}}</th>
                                                    <th class="border">អាសយដ្ឋាន</th>
                                                    <th class="border">គណនី</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃប្រមូល</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">#Inst</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃខ្ចីប្រាក់</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ថ្ងៃផុតកំណត់</th>
                                                    <th class="border" style="text-align:center">#យឺត</th>                                           
                                                    <th class="border" style="text-align:center">ប្រាក់ដើមខ្ចី</th>
                                                    <th class="border" style="text-align:center">ប្រាក់បង់ទុក</th>
                                                    <th class="border" style="text-align:center">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                    <th class="border" style="text-align:center">ប្រាក់យឺតយ៉ាវ</th>
                                                    <th class="border" style="text-align:center">ប្រាក់ពិន័យ</th>
                                                    <th class="border" style="text-align:center">ប្រាក់ពិន័យបានបង់</th>                                           
                                                    <th class="border" style="text-align:center">ប្រាក់បង់ម្តង</th>
                                                    <th class="border" style="white-space: nowrap">សំគាល់</th>
                                                    
                                                </tr>
                                            
                                                            
                                                            <?php
                                                                $currentDate = date('Y-m-d');
                                                                $branch_id = @$branch_id;
                                                                $end_date = @$end_date;
                                                                if($start_arrear==0 && $end_arrear==0 ){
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
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                   
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            } else{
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
                                                                    l.approved_amount,
                                                                    l.disbursed_on_date,
                                                                    `GetMatDate`(`l`.`id`)AS MatDate,
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)>='".$start_arrear."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)<='".$end_arrear."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                    
                                                            <?php
                                                                $total_principal_overdue = 0;
                                                                $principal_approved = 0;
                                                                $total_interest_overdue = 0;
                                                                $prepaymentAmts_overdue= 0;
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
                                                                    $principal_approved = $principal_approved + $key->approved_amount;
                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                    $prepaymentAmts_overdue = $prepaymentAmts_overdue + $key->prepaymentAmts_overdue;
                                                                ?>
                                                                    <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                        <td class="border" style="text-align:center">{{ $i++ }} </td>
                                                                        <td class="border">
                                                                            {{$key->client}}
                                                                        </td>
                                                                        <td class="border">{{ $key->mobile }}</td>     
                                                                        <td class="border" style="font-size:10px;white-space: nowrap">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                        <td class="border" style="white-space: nowrap">{{ $key->account_number }}</td>
                                                                        <td class="border" style="white-space: nowrap">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                        <td class="border" style="margin:0;padding:5px;white-space: nowrap;text-align:center">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>

                                                                        <td class="border" style="white-space: nowrap">{{ $key->disbursed_on_date }}</td>
                                                                        <td class="border" style="white-space: nowrap">{{ $key->MatDate }}</td>
                                                                        <td class="border" style="white-space: nowrap;text-align:center">{{ $key->ageofloan }}</td>                                                                            
                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                            {{number_format($key->approved_amount,0)}}
                                                                        </td>
                                                                        <td class="border" style="text-align:right">{{ number_format($key->prepaymentAmts_overdue,0) }}</td>                                                      
                                                                        
                                                                        <td class="border" style="text-align:right">
                                                                                @if($_GET['currency_id']=='2')
                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                @else
                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                @endif
                                                                        
                                                                        </td>
                                                                        <td class="border" style="white-space: nowrap;text-align:right">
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
                                                                        <td class="border" style="white-space: nowrap;text-align:right">                                                           
                                                                            {{number_format($key->penalties_overdue,2)}}
                                                                        </td>
                                                                        <td class="border" style="white-space: nowrap">0</td>
                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                        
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
                                                                        
                                                                        <td class="border"></td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                                <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                    <td class="border" colspan="10" style="text-align:right"><b>
                                                                        {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                                    <td class="border">
                                                                        {{number_format($principal_approved,0)}}
                                                                    </td>
                                                                    <td class="border" style="text-align:right">{{number_format($prepaymentAmts_overdue)}}</td> 
                                                                    <td class="border" style="text-align:right">
                                                                            @if($_GET['currency_id']=='2')
                                                                                {{number_format($ending_balance,0)}}
                                                                            @else
                                                                                {{number_format($ending_balance,0)}}
                                                                            @endif
                                                    
                                                                    </td>                          
                                                                    <td class="border" style="text-align:right">
                                                                        {{number_format($total_arrears_amount,0)}}
                                                                    </td>  
                                                                    <td class="border" style="text-align:right">
                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                    </td>
                                                                    <td class="border" style="text-align:right">
                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                    </td>
                                                                                                                        
                                                                    <td class="border" style="text-align:right">
                                                                            
                                                                            @if($_GET['currency_id']=='2')
                                                                                @if($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue>0 && substr($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,-2)<=49 && substr($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,-2)>=01)
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                                @else
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                                @endif
                                                                            @else
                                                                                {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                            @endif
                                                    
                                                                    </td>  
                                                                    
                                                                    <td class="border"></td>
                                                                </tr>
                                                    
                                                        </tbody>                                      
                                            </table>
                                        @endforeach
                                @endif
                                </td>
                            </tr>               
                   
                    </table>   
                </div>
            </div>
            <br/>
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
                users: users,
                client_type: "{{old('client_type','client')}}",
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],  
                selected_branch_id:0,
                branches:branches, 
                branch_id: parseInt("{{old('branch_id',@$branch_id)}}"),       
            },           
            methods: {
                getLoanofficer() {
                    axios.get('get_loanofficer/'+this.branch_id)
                    .then((response)=>{
                        this.loan_officer_id = '';
                        this.users = response.data;
                    }); 
                },     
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

