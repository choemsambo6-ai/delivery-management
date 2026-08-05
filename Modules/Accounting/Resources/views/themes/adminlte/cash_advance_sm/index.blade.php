@extends('core::layouts.master')
@section('title')
    Cash Advance SM
@endsection
@section('styles')
<style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
</style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>Cash Advance</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">Cash Advance Teller</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="row my-4">
            <div class="col-md-12">
                <div class="card card-primary card-outline card-outline-tabs">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a href="#cash_advance_teller" class="nav-link active"
                                    data-toggle="tab">
                                    Cash Advance Teller
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#cash_advance_sm" class="nav-link"
                                    data-toggle="tab">
                                    Cash Advance SM
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#sumnary_eod_sm" class="nav-link"
                                    data-toggle="tab">
                                    Sumnary EOD SM
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="cash_advance_teller"> 
                                <a href="#" class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif" data-toggle="modal" data-target="#cash_advance_tellers">បន្ថែមថ្មី</a>
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>ល.រ</th>
                                            <th>{{trans_choice('core::general.branch',1)}}</th>
                                            <th>ឈ្មោះបុគ្គលិក</th>
                                            <th>{{trans_choice('core::general.type',1)}}</th>
                                            <th>{{trans_choice('core::general.currency',1)}}</th>
                                            <th>{{trans_choice('core::general.date',1)}}</th>
                                            <th>ទឹកប្រាក់</th>
                                            <th>លេខយោង</th>
                                            <th>លេខបណ្ណ</th>
                                            <th>{{ trans_choice('core::general.action',1) }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <a href="#"><i class="fas fa-edit"></i></a>
                                                <a href="#" class="confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane" id="cash_advance_sm">
                                <div class="card-header p-0 border-bottom-0">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Date :</th>
                                            </tr>
                                            <tr>
                                                <th>Amount :</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <a href="#" class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif" data-toggle="modal" data-target="#cash_advance_sms">បន្ថែមថ្មី</a>
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>ល.រ</th>
                                            <th>{{trans_choice('core::general.branch',1)}}</th>
                                            <th>SM</th>
                                            <th>ឈ្មោះបុគ្គលិក</th>
                                            <th>Amount</th>
                                            <th>Type</th>
                                            <th>{{trans_choice('core::general.currency',1)}}</th>
                                            <th>{{ trans_choice('core::general.description',1) }}</th>
                                            <th>{{ trans_choice('core::general.action',1) }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>                                         
                                                <a href="#"><i class="fas fa-edit"></i> </a>
                                                <a href="#" class="confirm"><em class="fas fa-trash"></em></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane" id="sumnary_eod_sm">
                                <div class="content" id="app">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <form method="get" action="{{Request::url()}}" class="">
                                            <div class="card card-bordered card-preview">
                                                <div class="card-body box-profile">
                                                    <?php 
                                                        use KhmerDateTime\KhmerDateTime;
                                                        if(!empty($start_date)){
                                                            $start_dates = date("d-m-Y",strtotime($start_date));
                                                            $dateTime_end = date("d-m-Y",strtotime($end_date));
                                                        }else{
                                                            $start_dates = date("d-m-Y",strtotime(now()));  
                                                            $end_date = date("d-m-Y",strtotime(now()));     
                                                        }
                                                        use Modules\Loan\Entities\Loan;
                                                    ?>
                                                    <div class="text-center">
                                                        @if(!empty($users->photo))
                                                            <a href="{{asset('storage/uploads/$userss/'.$users->photo)}}"
                                                            class="fancybox">
                                                                <img
                                                                        class="profile-user-img img-fluid img-circle"
                                                                        src="{{asset('storage/uploads/$userss/'.$users->photo)}}"
                                                                        alt="User profile picture">
                                                            </a>
                                                        @else
                                                            <img class="profile-user-img img-fluid img-circle"
                                                                src="{{asset('themes/adminlte/img/user.png')}}"
                                                                alt="User profile picture">
                                                        @endif
                                                    </div>

                                                    <h3 class="profile-username text-center">
                                                        {{ $users->first_name }} {{ $users->last_name }}
                                                    </h3>
                                                
                                                    <p class="text-muted text-center">#{{$users->staff_code}}</p>
                                                    <p class="text-muted text-left"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $start_dates }}  ដល់ {{ $dateTime_end }}</p>
                                                    <p class="text-muted text-left"><span style="font-weight:bold">{{trans_choice('core::general.branch',1)}}៖</span> {{ get_branchName($branch_id)->name_kh }}</p>
                                                    <div class="row">
                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="form-group">
                                                                <label class="control-label"
                                                                    for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                                                <flat-pickr value="{{$start_date}}"
                                                                            class="form-control  @error('start_date') is-invalid @enderror"
                                                                            name="start_date" id="start_date" required>
                                                                </flat-pickr>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="form-group">
                                                                <label class="control-label"
                                                                    for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                                                <flat-pickr value="{{$end_date}}"
                                                                            class="form-control input-sm @error('end_date') is-invalid @enderror"
                                                                            name="end_date" id="end_date" required>
                                                                </flat-pickr>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12">
                                                            <button type="submit"
                                                                class="col-md-12 col-sm-12 btn btn-success"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                        <!-- /.col -->
                                        <div class="col-md-9">
                                            <div class="card card-primary card-outline card-outline-tabs">
                                                <div class="card-body">
                                                <?php
                                                    $total_principal = 0;
                                                    $principal_paidKHR = 0;
                                                    $principal_paidUSD = 0;
                                                    $interest_paidKHR = 0;
                                                    $interest_paidUSD = 0;
                                                    $fee_paidKHR = 0;
                                                    $fee_paidUSD = 0;
                                                    $fee_dis_paidKHR = 0;
                                                    $fee_dis_paidUSD = 0;
                                                    $penalty_paidKHR = 0;
                                                    $penalty_paidUSD = 0;
                                                    $disburseAmt = 0;

                                                    $total_interest = 0;
                                                    $total_fees = 0;
                                                    $total_fees_dis = 0;
                                                    $total_penalties = 0;
                                                    $total_amount = 0;
                                                    $i=1;
                                                    $currency_id=2;
                                                    ?>
                                                    @foreach($data as $key)
                                                        <?php
                                            
                                                            $principal_paidKHR = get_repayment_pricipal($key->coid,$start_date,$end_date,$branch_id,2);
                                                        
                                                            $interest_paidKHR = get_repayment_interest($key->coid,$start_date,$end_date,$branch_id,2);
                                                        
                                                            $fee_paidKHR      = get_repayment_fee($key->coid,$start_date,$end_date,$branch_id,2);
                                                        
                                                            $fee_dis_paidKHR = get_repayment_fee_dis($key->coid,$start_date,$end_date,$branch_id,2);
                                                        
                                                            $penalty_paidKHR = get_repayment_penalty_co($key->coid,$start_date,$end_date,$branch_id,2);
                                                            $disburseAmt = Loan::where('loans.loan_officer_id', $key->coid)
                                                            ->whereIn('loans.status',['active','closed'])
                                                            ->whereBetween('loans.disbursed_on_date', [$start_date, $end_date])
                                                            ->selectRaw("sum(loans.principal) as principal")
                                                            ->groupBy('loans.loan_officer_id')
                                                            ->first();
                                                        ?>
                                                    <table class="table table-bordered table-condensed table-hover" id="repayment-data">
                                                        <thead>
                                                            <tr style="background-color: #D1F9FF">
                                                                <th colspan="2" style="text-align:center;white-space: nowrap;">សង្ខេបការប្រមូល</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr style="text-align:left;white-space: nowrap;font-weight:bold;">
                                                                <td style="width:100px">ប្រាក់ប្រមូលសរុប ៖</td>
                                                                <td>{{number_format($principal_paidKHR + $interest_paidKHR + $fee_paidKHR + $penalty_paidKHR,0)}} ៛</td>
                                                            </tr>
                                                            <tr style="text-align:left;white-space: nowrap;">
                                                                <td style="width:100px"> {{trans_choice('loan::general.principal',1)}} ​៖</td>
                                                                <td>{{number_format($principal_paidKHR,0)}} ៛</td>
                                                            </tr style="text-align:left;white-space: nowrap;"> 
                                                            <tr>
                                                                <td style="width:100px">{{ trans_choice('loan::general.interest',1) }} ៖</td>
                                                                <td>{{number_format($interest_paidKHR,0)}} ៛</td>
                                                            </tr>
                                                            <tr style="text-align:left;white-space: nowrap;">
                                                                <td style="width:100px">សេវាប្រតិបត្ដិការ ៖</td>
                                                                <td>{{number_format($fee_paidKHR,0)}} ៛</td>
                                                            </tr>
                                                            <tr style="text-align:left;white-space: nowrap;">
                                                                <td style="width:100px">{{ trans_choice('loan::general.penalty',2) }} ៖</td>
                                                                <td>{{number_format($penalty_paidKHR,0)}} ៛</td>
                                                            </tr>
                                                            
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-bordered table-condensed table-hover" id="repayment-data">
                                                        <thead>
                                                            <tr style="background-color: #D1F9FF">
                                                                <th colspan="2" style="text-align:center;white-space: nowrap;">សង្ខេបការទំលាក់ទុន</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr style="text-align:left;white-space: nowrap;font-weight:bold;">
                                                                <td style="width:100px">ទម្លាក់ទុន សរុប ៖</td>
                                                                <td>@if(!empty($disburseAmt->principal)) {{number_format($disburseAmt->principal,0)}} ៛ @else {{number_format(0,0)}} ៛ @endif</td>
                                                            </tr>
                                                            <tr style="text-align:left;white-space: nowrap;">
                                                                <td style="width:100px">សេវារដ្ឋបាល ៖</td>
                                                                <td>{{number_format($fee_dis_paidKHR,0)}} ៛</td>
                                                            </tr>
                                                            
                                                        </tbody>
                                                    </table>
                                                    @endforeach
                                                </div>

                                            </div>
                                        </div>
                                        <!-- /.col -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="cash_advance_tellers">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Cash Advance Teller</h4>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                <span aria-hidden="true">×</span></button>
                                        </div>
                                        <form method="post" action="{{url('accounting/cash_advance_sm/cash_advance_teller_store')}}">
                                            {{csrf_field()}}
                                            <div class="card card-bordered card-preview">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="branch_id"
                                                                    class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                                                        id="branch_id" v-model="branch_id" required>
                                                                    <option value="" disabled
                                                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                                                    @foreach($branches as $key)
                                                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('branch_id')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-sm-6">
                                                            <label for="branch_id"
                                                                class="control-label">ឈ្មោះបុគ្គលិក
                                                            </label>
                                                            <v-select label="name" :options="create_by"
                                                                    :reduce="create_by => create_by.id"
                                                                    v-on:input="getClearAdv"
                                                                    v-model="employee_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search @error('employee_id') is-invalid @enderror"
                                                                            :required="!employee_id"
                                                                            v-bind="attributes"
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                            <input type="hidden" name="employee_id"
                                                                v-model="employee_id">
                                                            @error('employee_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                            <strong>{{ $message }}</strong>
                                                                        </span>
                                                            @enderror
                                                        </div>  
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="control-label"
                                                                    for="advance_type">{{trans_choice('core::general.type',1)}}</label>
                                                                <select class="form-control select2" v-model="advance_type" name="advance_type" id="advance_type" required>
                                                                    <option value="advance" 
                                                                            selected>Advance</option>
                                                                    <option value="clear" 
                                                                            >Clear </option>
                                                                    
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="currency_id"
                                                                    class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                                                <v-select label="name" :options="currencies"
                                                                        :reduce="currency => currency.id"
                                                                        v-on:input="change_currency"
                                                                        v-model="currency_id">
                                                                    <template #search="{attributes, events}">
                                                                        <input autocomplete="off" class="vs__search @error('currency_id') is-invalid @enderror" :required="!currency_id"                                           
                                                                            v-bind="attributes" v-on="events"                                           
                                                                        />
                                                                    </template>
                                                                </v-select>
                                                                <input type="hidden" name="currency_id"
                                                                    v-model="currency_id">
                                                                @error('currency_id')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="date"
                                                                    class="control-label">{{trans_choice('core::general.date',1)}}</label>
                                                                <flat-pickr v-model="date" class="form-control  @error('date') is-invalid @enderror" name="date" required>
                                                                </flat-pickr>
                                                                @error('date')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="amount"
                                                                    class="control-label">ទឹកប្រាក់</label>
                                                                <input type="number" name="amount" v-model="amount"
                                                                    id="amount"
                                                                    class="form-control numeric @error('amount') is-invalid @enderror" step='any' required>
                                                                @error('amount')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="reference"
                                                                    class="control-label">លេខយោង</label>
                                                                <input type="text" name="reference" v-model="reference"
                                                                    id="reference"
                                                                    class="form-control @error('reference') is-invalid @enderror">
                                                                @error('reference')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="receipt"
                                                                    class="control-label">លេខបណ្ណ</label>
                                                                <input type="text" name="receipt" v-model="receipt"
                                                                    id="receipt"
                                                                    class="form-control @error('receipt') is-invalid @enderror">
                                                                @error('receipt')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="notes"
                                                                    class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                                                <textarea type="text" name="notes" v-model="notes" id="notes"
                                                                    class="form-control @error('notes') is-invalid @enderror">
                                                                </textarea>
                                                                @error('notes')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">
                                                    {{ trans_choice('core::general.close',1) }}
                                                </button>
                                                <button type="submit" class="btn btn-primary">{{ trans_choice('core::general.save',1) }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="cash_advance_sms">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Cash Advance SM</h4>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                            <span aria-hidden="true">×</span></button>
                                        </div>
                                        <form method="post" action="{{url('accounting/cash_advance_sm/cash_advance_sm_store')}}>
                                            {{csrf_field()}}
                                            <div class="card card-bordered card-preview">
                                                <div class="card-body">
                                                    <div class="row">
                                                    <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="branch_id"
                                                                    class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                                                        id="branch_id" v-model="branch_id" required>
                                                                    <option value="" disabled
                                                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                                                    @foreach($branches as $key)
                                                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('branch_id')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-sm-6">
                                                            <label for="branch_id"
                                                                class="control-label">ឈ្មោះបុគ្គលិក
                                                            </label>
                                                            <v-select label="name" :options="create_by"
                                                                    :reduce="create_by => create_by.id"
                                                                    v-on:input="getClearAdv"
                                                                    v-model="employee_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search @error('employee_id') is-invalid @enderror"
                                                                            :required="!employee_id"
                                                                            v-bind="attributes"
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                            <input type="hidden" name="employee_id"
                                                                v-model="employee_id">
                                                            @error('employee_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                            <strong>{{ $message }}</strong>
                                                                        </span>
                                                            @enderror
                                                        </div>  
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="control-label"
                                                                    for="advance_type">{{trans_choice('core::general.type',1)}}</label>
                                                                <select class="form-control select2" v-model="advance_type" name="advance_type" id="advance_type" required>
                                                                    <option value="advance" 
                                                                            selected>Advance</option>
                                                                    <option value="clear" 
                                                                            >Clear </option>
                                                                    
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="currency_id"
                                                                    class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                                                <v-select label="name" :options="currencies"
                                                                        :reduce="currency => currency.id"
                                                                        v-on:input="change_currency"
                                                                        v-model="currency_id">
                                                                    <template #search="{attributes, events}">
                                                                        <input autocomplete="off" class="vs__search @error('currency_id') is-invalid @enderror" :required="!currency_id"                                           
                                                                            v-bind="attributes" v-on="events"                                           
                                                                        />
                                                                    </template>
                                                                </v-select>
                                                                <input type="hidden" name="currency_id"
                                                                    v-model="currency_id">
                                                                @error('currency_id')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="date"
                                                                    class="control-label">{{trans_choice('core::general.date',1)}}</label>
                                                                <flat-pickr v-model="date" class="form-control  @error('date') is-invalid @enderror" name="date" required>
                                                                </flat-pickr>
                                                                @error('date')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="amount"
                                                                    class="control-label">Amount</label>
                                                                <input type="number" name="amount" v-model="amount"
                                                                    id="amount"
                                                                    class="form-control numeric @error('amount') is-invalid @enderror" step='any' required>
                                                                @error('amount')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="notes"
                                                                    class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                                                <textarea type="text" name="notes" v-model="notes" id="notes"
                                                                    class="form-control @error('notes') is-invalid @enderror">
                                                                </textarea>
                                                                @error('notes')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-default pull-left"
                                                        data-dismiss="modal">
                                                    {{ trans_choice('core::general.close',1) }}
                                                </button>
                                                <button type="submit"
                                                        class="btn btn-primary">{{ trans_choice('core::general.save',1) }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <style>
       
        .select2-container .select2-selection--single{
            height: 34px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height: 34px !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field{
            border: 1px solid #dadada !important;
            outline: blanchedalmond;
        }
        .timeline>div>.timeline-item>.timeline-body{
            padding-left:20px;
        }
        .icon{
            border-radius: 50px;
            background-color: #adb5bd;
            color:white;
            border: 2px solid ;
            margin-left:17px;
            padding-left:7px;
            padding-top:5px;
            width:35px;
            height:35px;
        }
        .icon_1{
            border-radius: 50px;
            background-color: #adb5bd;
            color:white;
            border: 2px solid ;
            margin-left:17px;
            padding-left:9px;
            padding-top:6px;
            width:35px;
            height:35px;
        }
        .icon_2{
            border-radius: 50px;
            background-color: #adb5bd;
            color:white;
            border: 2px solid ;
            margin-left:17px;
            padding-left:10px;
            padding-top:6px;
            width:35px;
            height:35px;
        }
        
    </style>
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                currency_id: 2,
                debit: "{{old('debit')}}",
                credit: "{{old('credit')}}",
                sm_amount: "{{old('sm_amount')}}",
                amount: "{{old('amount')}}",
                reference: "{{old('reference')}}",
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: "{{old('payment_type_id',1)}}",
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt')}}",
                advance_type: "{{old('advance_type','advance')}}",
                bank_name: "{{old('bank_name')}}",
                notes: "{{old('notes')}}",
                employee_id: parseInt("{{old('employee_id')}}"),
                create_by: {!! json_encode($create_by) !!},
                currencies: {!! json_encode($currencies) !!},
                chart_of_accounts: chart_of_accounts,
                advanceAmt: 0 ,
                disbursementAmt: 0,
                repaymentAmt: 0,
                feeAmt:0,
            },
            methods: {
                change_currency(){
                    this.debit = '';
                    this.credit = '';
                    if (this.currency_id != "") {
                        axios.get('get_ChartOfAccount/'+this.currency_id)
                     .then((response)=>{
                       this.chart_of_accounts = response.data.ChartOfAccount;
                     })
                    }
                },  
                getClearAdv(){
                    axios.get('get_ClearAdv/'+this.employee_id+'/'+this.date)
                     .then((response)=>{
                       this.advanceAmt = response.data.CashAdv;
                       this.disbursementAmt = response.data.Disb;
                       this.repaymentAmt = response.data.Repay;
                       this.feeAmt = response.data.FeeAmt;
                     })
                }
            }
        })
    </script>
@endsection
