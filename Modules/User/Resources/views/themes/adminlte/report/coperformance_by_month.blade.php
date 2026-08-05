@extends('core::layouts.master')
@section('title')
របាយការណ៍ប្រមូលទឹកប្រាក់ដើម និង ការប្រាក់ប្រចាំខែ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-2">
                    
                    <a href="#" onclick="window.history.back()"
                        class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                        <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                    </a>
                    
                </div> -->
                <div class="col-sm-10">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/user')}}"><i class="fas fa-list"></i> របាយការណ៍ផលិតភាពការងារ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍ប្រមូលទឹកប្រាក់ដើម និង ការប្រាក់ប្រចាំខែ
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
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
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
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($start_date))
                            <div class="col-md-2">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-info btn-sm btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                        </a>
                                        <?php 
                                            if($loan_officer_id_array==null){                               
                                                $loan_officer_id_arrays = '';
                                            }else{
                                                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
                                            }
                                        ?>
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <!-- <a href="{{url('report/loan/repayment?download=1&type=csv&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.csv_format',1)}}</a> -->
                                            <a href="{{url('report/user/coperformance_by_month?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_arrays.'')}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                            <!-- <a href="{{url('report/loan/repayment?download=1&type=excel_2007&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_2007_format',1)}}</a> -->
                                            <a href="{{url('report/user/coperformance_by_month?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_arrays.'')}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        <?php
            use KhmerDateTime\KhmerDateTime;
            if($end_date==null){
                $dateTime = KhmerDateTime::parse(Now());
            }else{
                $dateTime = KhmerDateTime::parse($end_date);
            }
        ?>
        @if(!empty($start_date))
            <div class="card" style="padding:10px;">
        <?php
            if(is_array(json_decode($loan_officer_id_arrays))==true){
                $officer_list = DB::table('users')
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where('loans.branch_id',$_GET['branch_id']) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                    ->distinct()->get();
            }else{
                $officer_list = DB::table('users')
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->when($branch_id, function ($query) use ($branch_id) {
                        $query->where('loans.branch_id', $branch_id);
                    }) 
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                    ->distinct()->get();
            }
        ?>
                <div class="card-body table-responsive p-0">
                    <table style="width:100%;margin-top:20px;">    
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                {{$company_name}}
                                </span>
                            </td>                    
                        </tr>                  
                        <tr style="margin-top:-10px;">
                            <td style="text-align:center;">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name_eng}}
                                </span>
                            </td>                               
                        </tr>
                        <tr>
                            <td> 
                                <tr style="margin-top:-10px;">
                                    <td style="text-align:center;">                       
                                        <span>
                                        របាយការណ៍ប្រមូលទឹកប្រាក់ដើម និង ការប្រាក់ប្រចាំខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}  របស់មន្រ្តីឥណទាន
                                        </span>
                                    </td>                               
                                </tr>
                            </td>
                        </tr>     
                        <tr>
                            <td>                            
                                <table style="width:100%;">
                                    <thead>     
                                        <tr style="background-color: #D1F9FF;text-align:center;border: 1px solid #00000085 !important;">                                  
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ការិយាល័យកណ្ដាល</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">លទ្ធផលចាប់ពី</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">{{ @$_GET['start_date']}} </th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">{{ @$_GET['end_date']}}</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;"></th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ថ្ងៃទាញរបាយការណ៍</th>
                                            <?php 
                                                $currentdate = date("Y-m-d");
                                            ?>
                                            <th style="white-space: nowrap;">
                                                {{$currentdate}}
                                            </th>
                                        </tr>                                                
                                        <tr style="background-color: #D1F9FF;text-align:center;border: 1px solid #00000085 !important;">                                  
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">SCO</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ចំនួនប័ណ្ណបង់ប្រាក់</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ដើមប្រមូលបាន</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ការប្រាក់ប្រមូល</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">សេវាប្រមូល</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">សេវារៀបចំ</th>
                                            <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ប្រាក់ពិន័យ</th> 
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $principalPaided = 0;
                                            $FeePaid = 0;
                                            $InteratPaid = 0;
                                            $PenaltyPaid = 0;
                                            $feedisburse = 0;
                                            $Receiptcount = 0;
                                            $gl_penalties = 0;
                                        ?>
                                        @foreach($officer_list as $offi)
                                        <?php 
                                            $start_date = $_GET["start_date"];
                                            $end_date = $_GET["end_date"];
                                            $currency_id = $_GET["currency_id"];
                                            $loan = DB::select("SELECT
                                            CONCAT(u.first_name,' ',u.last_name) AS loan_officer,
                                            IFNULL(GetReceipt(u.id,'$start_date','$end_date','$currency_id'),0) AS Receiptcount,
                                            IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                            IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                            IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                            (SELECT SUM(disbursement_charges) FROM loans WHERE disbursed_on_date BETWEEN '$start_date' AND '$end_date' AND currency_id='$currency_id'  AND loan_officer_id = u.id) AS feedisburse,
                                            IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0) AS FeePaid,
                                            u.id
                                            FROM users u
                                            where u.id ='".$offi->id."'
                                            and u.branch_id='".$offi->branch_id."'
                                        ");
                                        ?>
                                            @foreach($loan as $key)
                                            <?php
                                                $principalPaided =$principalPaided + $key->principalPaided;
                                                $FeePaid =$FeePaid + $key->FeePaid;
                                                $feedisburse =$feedisburse + $key->feedisburse;
                                                $InteratPaid =$InteratPaid + $key->InteratPaid;
                                                $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                                                $Receiptcount =$Receiptcount + $key->Receiptcount;
                                                $gl_penalties = $gl_penalties + get_repayment_penaltyByCO($key->id,$start_date,$end_date,@$_GET['branch_id']);
                                            ?>
                                            <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:left">{{ $key->loan_officer }}</td>
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">{{ $key->Receiptcount }}</td>
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($key->principalPaided,0) }}</td>
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($key->InteratPaid,0) }}</td>
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($key->FeePaid,0) }}</td>
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($key->feedisburse,0) }}</td>
                                                <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format(get_repayment_penaltyByCO($key->id,$start_date,$end_date,@$_GET['branch_id']),0) }}</td>
                                            </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">
                                            <td colspan="1" style="text-align:center;border: 1px solid #00000085 !important;padding:5px;"><b>សរុប</b></td>
                                            <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($Receiptcount,0) }}</td>
                                            <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($principalPaided,0) }}</td>
                                            <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($InteratPaid,0) }}</td>
                                            <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($FeePaid,0) }}</td>
                                            <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($feedisburse,0) }}</td>
                                            <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($gl_penalties,0) }}</td>                                  
                                        </tr>
                                    </tfoot>
                                </table>
                            </td>
                        </tr>               
                    </table>   
                </div>
            </div>
        @endif
        <div class="modal fade" id="confrim_approve_loan_modal">            
            <div class="modal-dialog">
                <div>                   
                    <div style="text-align:center">  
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
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),
                branches:branches, 
                selected_loanofficer:[], 
                branch_id:parseInt("{{old('branch_id',@$branch_id)}}"),    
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
        })
    </script>
@endsection