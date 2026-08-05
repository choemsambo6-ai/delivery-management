@extends('core::layouts.master')
@section('title')
    ផលិតភាពការងារតាមតំបន់ប្រតិបត្ដិការ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>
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
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/user')}}"><i class="fas fa-list"></i> របាយការណ៍ផលិតភាពការងារ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ផលិតភាពការងារតាមតំបន់ប្រតិបត្ដិការ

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
                        <div class="col-md-2" style="display:none">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        v-model="currency_id"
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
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
                                <label for="province_id"
                                       class="control-label">ខេត្ដ</label>
                                        <v-select label="name_kh" :options="province"
                                                :reduce="province => province.province_id"  
                                                v-on:input="change_province"                                              
                                                v-model="province_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('province_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                      
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                    <input type="hidden" name="province_id"
                                           v-model="province_id">
                                    @error('province_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror                                    
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="province_id"
                                       class="control-label">ស្រុក</label>
                                        <v-select label="name_kh" :options="district"
                                                :reduce="district => district.district_id" 
                                                v-on:input="change_district"                                               
                                                v-model="district_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('district_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                      
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                    <input type="hidden" name="district_id"
                                           v-model="district_id">
                                    @error('district_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror                                    
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="province_id"
                                       class="control-label">ឃុំ</label>
                                        <v-select label="name_kh" :options="commune"
                                                :reduce="communes => communes.commune_id"
                                                v-on:input="change_commune"                                                
                                                v-model="commune_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('commune_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                    <input type="hidden" name="commune_id"
                                           v-model="commune_id">
                                    @error('commune_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror                                    
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="province_id"
                                       class="control-label">ភូមិ</label>
                                        <v-select label="name_kh" :options="village"
                                                :reduce="village => village.village_id"                                                
                                                v-model="village_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('village_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                       
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                    <input type="hidden" name="village_id"
                                           v-model="village_id">
                                    @error('village_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror                                    
                            </div>
                        </div>
                            <div class="col-md-1">
                                <span class="input-group-btn">
                                    <button type="submit" style="margin-top:30px;" class="btn btn-success btn-sm" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                        <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                    </button>
                                </span>
                            </div>
                            @if(!empty($start_date))
                            <div class="col-md-4" style="margin-top:-18px;">
                                <span class="input-group-btn" style="margin-left:-20px;">
                                    <div class="card-tools hidden-print" style="margin-top:30px;">
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                                            data-toggle="dropdown">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                            
                                            <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                                <a href="{{url('report/user/locationperformance?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&village_id='.$village_id)}}" class="dropdown-item" target="_blank"><i class="fa fa-file-excel"></i>{{trans_choice('core::general.excel_format',1)}}</a>
                                                <a href="{{url('report/user/locationperformance?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&village_id='.$village_id)}}" class="dropdown-item" target="_blank"><i class="fa fa-file-pdf"></i>{{trans_choice('core::general.pdf_format',1)}}</a>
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
                            
                        @endif -->
                    <table style="width:100%;margin-top:20px;">                    
                        <tr style="margin-top:-10px;">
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
                                    របាយការណ៍ផលិតភាពការងារតាមតំបន់ប្រតិបត្ដិការ                  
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
                                    សាខា៖  <span style="font-style: italic;">{{get_branchName(@$_GET['branch_id'])->name_kh}}</span>                
                                </p> 
                                <p  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                                </p>               
                                 
                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                            </td>
                        </tr>          
                        <tr>
                            <td>
                             <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃ {{ @$_GET['start_date']}} ដល់ថ្ងៃទី {{ @$_GET['end_date']}}</p>
                            </td>
                        </tr>           
                        <tr>
                            <td>                            
                            <table class="table table-bordered table-condensed table-striped table-hover">
                                <thead>                                                     
                                <tr style="background-color: #D1F9FF">                                  
                                <th style="white-space: nowrap;">លរ</th>
                                    <th style="white-space: nowrap;">ឈ្មោះភូមិ</th>
                                    <th style="white-space: nowrap;">អតិ.សកម្ម</th>
                                    <th style="text-align:center">ប្រាក់ដើមជំពាក់</th>
                                    <th style="text-align:center">ការប្រាក់ជំពាក់</th>
                                    <th style="text-align:center">សេវាប្រតិបត្តិការជំពាក់</th>
                                    <th style="text-align:center">សរុបប្រាក់ជំពាក់</th>      
                                    <th style="text-align:center">អតិថិជនយឺត</th>
                                    <th style="text-align:center">ទឹកប្រាក់យឺត</th>  
                                    <th style="text-align:center">ប្រាក់សកម្មយឺត</th>  
                                    <th style="text-align:center">ប្រាក់ប្រមូល</th> 
                                    <th style="text-align:center">អតិថិជនបញ្ចេញថ្មី</th>  
                                    <th style="text-align:center">អតិថិជនបញ្ចេញចាស់</th>                    
                                    <th style="text-align:center">អតិថិជនបញ្ចេញសរុប</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញថ្មី</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញចាស់</th>
                                    <th style="text-align:center">ប្រាក់បញ្ចេញសរុប</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                         $client_disburment = 0;
                                         $new_client_disburment = 0;
                                         $disburment_amount= 0;
                                         $new_client_disburment_amount = 0;
                                         $client_active = 0;
                                         $client_inactive = 0;
                                         $Outstanding = 0;
                                         $interestAmt = 0;
                                         $client_arrea = 0;
                                         $amount_clientarrea = 0;
                                         $client_arrea = 0;
                                         $percentage_clientarrea = 0;
                                         $principalPaided = 0;
                                         $FeePaid = 0;
                                         $InteratPaid = 0;
                                         $PenaltyPaid = 0;
                                         $feedisbursePaid = 0;
                                         $client_notrenew = 0;
                                         $FeeAmt = 0;
                                         $ending_balance = 0;
                                         $i=1;
                                         $total_paid = 0;
                                    ?>

                                    <?php 
                                        $start_date = $_GET["start_date"];
                                        $end_date = $_GET["end_date"];
                                        $currency_id = $_GET["currency_id"];
                                        $Village_id = $_GET["village_id"];
                                        $where="";
                                        if($Village_id!=""){
                                            $where = "where v.village_id='".$_GET['village_id']."'";
                                        }else{
                                            $where = "where v.village_id in(SELECT DISTINCT(c.`village_id`) FROM clients c)";
                                        }
                                        $loan = DB::select("SELECT
                                        v.name_kh as name,
                                        IFNULL(GetDisburmentClientByVillages(v.village_id,'$start_date','$end_date','$currency_id'),0) AS client_disburment,
                                        IFNULL(GetNewClientDisburmentVillages(v.village_id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment,
                                        IFNULL(GetDisburmentAmountByVillages(v.village_id,'$start_date','$end_date','$currency_id'),0) AS disburment_amount,
                                        IFNULL(GetNewClientDisburmentAmountVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS new_client_disburment_amount,
                                        IFNULL(GetClientActiveByVillage(v.village_id,'$currency_id'),0) AS client_active,
                                        IFNULL(GetClientInActiveByVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS client_inactive,
                                        IFNULL(GetClientNotRenewVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS client_notrenew,
                                        IFNULL(GetOutstandingbyLoanVillage(v.village_id,'$currency_id'),0) AS Outstanding,
                                        IFNULL(GetLoanArreaByVillage(v.village_id,'$currency_id'),0) AS client_arrea,
                                        IFNULL(GetLoanAmountArreaByLoanOfficerVillage(v.village_id,'$currency_id'),0) AS amount_clientarrea,
                                        IFNULL((GetLoanAmountArreaByLoanOfficerVillage(v.village_id,'$currency_id') / GetOutstandingbyLoanVillage(v.village_id,'$currency_id'))*100,0) AS percentage_clientarrea,
                                        IFNULL(GetIntAmtVillage(v.village_id,'$currency_id'),0) AS interestAmt,
                                        IFNULL(GetFeeAmtVillage(v.village_id,'$currency_id'),0) AS FeeAmt,
                                        IFNULL(GetPrincipalPaidVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                        IFNULL(GetInteratPaidVillage(v.village_id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                        IFNULL(GetPenaltyGLVillage(v.village_id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                        IFNULL(GetFeePaidVillage(v.village_id,'$currency_id'),0) AS FeePaid,
                                        (SELECT SUM(disbursement_charges) FROM loans l
                                    INNER JOIN clients c ON c.id = l.client_id
                                    WHERE disbursed_on_date 
                                    BETWEEN '$start_date' AND '$end_date' AND currency_id='$currency_id'  
                                    AND c.village_id = v.village_id) 
                                    AS feedisburse
                                    FROM villages v
                                    ".$where."
                                    ");
                                    ?>
                                        @foreach($loan as $key)
                                        <?php
                                            $client_disburment = $client_disburment + $key->client_disburment;
                                            $FeeAmt = $FeeAmt + $key->FeeAmt;
                                            $new_client_disburment = $new_client_disburment + $key->new_client_disburment;
                                            $disburment_amount=$disburment_amount + $key->disburment_amount;
                                            $new_client_disburment_amount= $new_client_disburment_amount + $key->new_client_disburment_amount;
                                            $client_active =$client_active + $key->client_active;
                                            $client_inactive =$client_inactive + $key->client_inactive;
                                            $Outstanding =$Outstanding + $key->Outstanding;                                            
                                            $amount_clientarrea =$amount_clientarrea + $key->amount_clientarrea;
                                            $client_arrea =$client_arrea + $key->client_arrea;
                                            $percentage_clientarrea =$percentage_clientarrea + $key->percentage_clientarrea;
                                            $interestAmt =$interestAmt + $key->interestAmt;

                                            $principalPaided = $principalPaided + $key->principalPaided;
                                            $FeePaid =$FeePaid + $key->FeePaid;
                                            $InteratPaid = $InteratPaid + $key->InteratPaid;
                                            $PenaltyPaid = $PenaltyPaid + $key->PenaltyPaid;
                                            $feedisbursePaid = $feedisbursePaid + $key->feedisburse;
                                            $client_notrenew = $client_notrenew + $key->client_notrenew;

                                            $total_paid = $total_paid + ($key->FeePaid + $key->principalPaided + $key->PenaltyPaid + $key->feedisburse);
                                        ?>
                                        <tr style="text-align:center;white-space: nowrap;">
                                        <td style="white-space: nowrap;margin:0;padding:5px;">{{ $i++ }}</td>
                                            <td style="text-align:left;white-space: nowrap;margin:0;padding:5px;">{{ $key->name }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;">{{ number_format($key->client_active,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->interestAmt,0) }}</td>  
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->FeeAmt,0) }}</td> 
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->Outstanding + $key->interestAmt + $key->FeeAmt,0) }}</td> 
                                            <td style="text-align:center;margin:0;padding:5px;text-align:right">{{ number_format($key->client_arrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->FeePaid + $key->principalPaided + $key->PenaltyPaid + $key->feedisburse,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->amount_clientarrea,0) }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->new_client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->client_disburment-$key->new_client_disburment,0) }}</td>                                
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->client_disburment,0) }}</td>
                                            <td style="white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->new_client_disburment_amount,0) }}</td>
                                            <td style="text-align:center;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount-$key->new_client_disburment_amount,0) }}</td>
                                            <td style="text-align:center;white-space: nowrap;margin:0;padding:5px;text-align:right">{{ number_format($key->disburment_amount,2) }}</td>
                                        </tr>
                                        @endforeach
                                   
                                </tbody>
                                <tfoot>
                                    <tr style="text-align:center;white-space: nowrap;">
                                        <td colspan="2" style="text-align:right;margin:0;padding:5px;"><b>សរុប</b></td>
                                        <td style="margin:0;padding:5px;">{{ number_format($client_active,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($interestAmt,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($FeeAmt,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($Outstanding + $interestAmt + $FeeAmt,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($client_arrea,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($amount_clientarrea,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($total_paid,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($new_client_disburment,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($client_disburment-$new_client_disburment,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($client_disburment,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($new_client_disburment_amount,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount-$new_client_disburment_amount,0) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format($disburment_amount,2) }} </td>                                 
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
                province: province,
                district: [],
                commune: [],
                village: [],
                currency_id:"{{old('currency_id',2)}}",
                province_id: "{{old('province_id')}}",
                district_id: "{{old('district_id')}}",
                commune_id: "{{old('commune_id')}}",
                village_id: "{{old('village_id')}}",  
            },
            methods: {
                change_province() {
                    if (this.province_id != "") {
                        axios.get('get_district/'+this.province_id)
                     .then((response)=>{
                       this.district_id = '';
                       this.commune_id = '';
                       this.village_id = '';
                       this.district = response.data;
                     })
                    }
                },
                change_district() {
                    if (this.district_id != "") {
                        axios.get('get_commune/'+this.district_id)
                     .then((response)=>{
                       this.commune_id = '';
                       this.village_id = '';
                       this.commune = response.data;
                     })
                    }
                },
                change_commune() {
                    if (this.commune_id != "") {
                        axios.get('get_village/'+this.commune_id)
                     .then((response)=>{
                       this.village_id = '';
                       this.village = response.data;
                     })
                    }
                },
            },
        });
    </script>
@endsection