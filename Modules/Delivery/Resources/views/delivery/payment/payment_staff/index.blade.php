@extends('core::layouts.master')
@section('title')
    {{ trans_choice('delivery::general.payment_staff',1) }}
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
    /* The container */
    .container {
    display: block;
    position: relative;
    padding-left: 35px;
    margin-bottom: 12px;
    cursor: pointer;
    font-size: 22px;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    }

    /* Hide the browser's default checkbox */
    .container input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
    }

    /* Create a custom checkbox */
    .checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: #17a2b8;
    }

    /* On mouse-over, add a grey background color */
    .container:hover input ~ .checkmark {
    background-color: #ccc;
    }

    /* When the checkbox is checked, add a blue background */
    .container input:checked ~ .checkmark {
    background-color: #2196F3;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
    content: "";
    position: absolute;
    display: none;
    }

    /* Show the checkmark when checked */
    .container input:checked ~ .checkmark:after {
    display: block;
    }

    /* Style the checkmark/indicator */
    .container .checkmark:after {
    left: 7px;
    top: 4px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 3px 3px 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
    }
    .autoprint {
    position: absolute;
    top: 0;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: #17a2b8;
    }

    /* On mouse-over, add a grey background color */
    .container:hover input ~ .autoprint {
    background-color: #ccc;
    }

    /* When the checkbox is checked, add a blue background */
    .container input:checked ~ .autoprint {
    background-color: #2196F3;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .autoprint:after {
    content: "";
    position: absolute;
    display: none;
    }

    /* Show the checkmark when checked */
    .container input:checked ~ .autoprint:after {
    display: block;
    }

    /* Style the checkmark/indicator */
    .container .autoprint:after {
    left: 7px;
    top: 4px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 3px 3px 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
    }
    @media print {
  body * {
    visibility: hidden;
  }
  #print-area, #print-area * {
    visibility: visible;
  }
  #print-area {
    position: absolute;
    left: 0;
    top: 0;
  }
}

    
</style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                            href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ trans_choice('delivery::general.payment_staff',1) }}

                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        
        <div class="card p-2">
            <form method="get" action="{{Request::url()}}" class="">
                <div class="row gy-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label"
                                for="delivery_officer_id">{{ trans_choice('delivery::general.delivery_officer',1) }}</label>
                                <v-select label="name" :options="users"
                                    :reduce="user => user.id"                                       
                                    v-model="delivery_officer_id"
                                >
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('delivery_officer_id') is-invalid @enderror"
                                            v-bind="attributes"   
                                            ref="delivery_officer_id"                                             
                                            v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="delivery_officer_id"
                                v-model="delivery_officer_id">
                                @error('delivery_officer_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">                                
                            <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}</button>
                        </div>    
                    </div>
                    
                </div>
            </form>
        </div>  
        <form method="get" action="{{ url('payment/list_invoicestaff') }}">  
        {{csrf_field()}}   
            <div class="card">
                <div class="card">
                    <div class="row gy-4"> 
                        <div class="row col-md-12" style="padding-left:30px;">   
                            <div class="form-group" style="margin-top:30px;">                     
                                <label class="container" style="font-size: 14px;">
                                    <input type="checkbox" v-model="allSelected" @click="checkAll()"> All
                                    <span class="checkmark"></span>
                                </label>  
                            </div>    
                             
                            <div class="form-group" style="margin-top:30px;">                     
                                <label class="container" style="font-size: 14px;">
                                    <input type="checkbox" v-model="Autoprint" @change="handleAutoPrint"> <i class="fa fa-print"></i>
                                    <span class="autoprint" style="margin-left:10px;"></span>
                                </label>  
                            </div>  
                            <div class="form-group">
                                <div v-if="delivery_id_all!='' && delivery_officer_check > 0" style="margin-top: 26px; width: 20px;">
                                    <a href="#" class="btn bg-olive btn-sm btn-flat @if (Auth()->user()->eod_enable == 1) isDisabled @endif" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" style="white-space: nowrap;"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm All</a>
                                </div>   
                            </div>  
                        </div>  
                        <input type="hidden" v-model="delivery_id_all" name="delivery_id_all">
                       
                        <input type="hidden" v-model="delivery_officer_check" name="delivery_officer_check">  
                    </div>
                </div>
                <br/>
                <div class="card-body p-0 table-responsive">
                    
                    <table id="approval-payment-data" class="table table-striped table-condensed table-hover">
                        <thead>
                            <tr>  
                                <th  style="white-space: nowrap;" class="d-none">
                                    <span>សកម្មភាព</span>
                                </th> 
                                <th >
                                <span>{{ trans_choice('core::general.id',1) }}</span>
                                </th> 
                                <th  style="white-space: nowrap;">
                                    <span>Check (<i class="fa fa-check" aria-hidden="true"></i>)</span>
                                </th>                       
                               
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.date',1) }}</span>
                                </th>
                                <th style="white-space: nowrap;width:100px">
                                    <span>{{ trans_choice('delivery::general.customer',1) }}</span>
                                </th>
                                <!-- <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.zone',1) }}</span>
                                </th> -->
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.receive_number',1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.amount',1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.service_fee',1) }}</span>
                                </th>
                                    <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.cash_receive_paid',1) }}</span>
                                </th>
                                </th>
                                    <th style="white-space: nowrap;">
                                    <span>QR {{ trans_choice('delivery::general.company',1) }}</span>
                                </th>
                                </th>
                                    <th style="white-space: nowrap;">
                                    <span>QR {{ trans_choice('delivery::general.shop',1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('delivery::general.delivery_by',1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('core::general.status',1) }}</span>
                                </th>
                               
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                                $total_usd = 0;
                                $total_khr = 0;
                                $amountkhr = 0;
                                $amountusd = 0;
                                $amount_usd = 0;
                                $amount_khr = 0;
                                $amountkhr_companyAll = 0;
                                $amountusd_companyAll = 0;
                                $amountkhr_shopAll = 0;
                                $amountusd_shopAll = 0;
                                $amountusd_codAll = 0;
                                $amountkhr_codAll = 0;
                                $totalfeeAll = 0;
                                
                                
                            $i=1;
                            ?>
                            @foreach($data as $key)
                            <?php 
                         
                                $amountkhr_company = 0;
                                $amountusd_company = 0;
                                $amountkhr_shop = 0;
                                $amountusd_shop = 0;
                                $transactions = getLastTransactionAmount($key->id);
                                 // collection of 2 rows
                                if(!empty($transactions)){
                                    foreach ($transactions as $tr) {
                                        $total_usd += $tr->amount_usd ?? 0;
                                        $total_khr += $tr->amount_khr ?? 0;
                                    }

                                }
                               

                                $delivery_officer_id = $key->delivery_officer_id;

                                $last = getLastTransactionAmount($key->id);
                                if(!empty($last)){
                                    foreach ($last as $tr) {
                                        $amount_usd = $tr->amount_usd ?? 0;
                                        $amount_khr = $tr->amount_khr ?? 0;
                                    }
                                }
                                $cod = $key->cod ?? 0;

                              
                            $transactionsedit = getLastTransaction($key->id);
                            if(!empty($transactionsedit)){
                                $amountusd = $transactionsedit->sum('amount_usd');
                                $amountkhr = $transactionsedit->sum('amount_khr');
                            }
                           

                            // Compay
                            $transactionsecompay = getLastTransactionAmountCompany($key->id);
                            $amountkhr_company =  $transactionsecompay->sum('amount_khr');
                            $amountusd_company =  $transactionsecompay->sum('amount_usd');
                            // Shop
                            $transactionseshop = getLastTransactionAmountShop($key->id);
                            $amountkhr_shop = $transactionseshop->sum('amount_khr');
                            $amountusd_shop = $transactionseshop->sum('amount_usd');

                            // Total All
                            $amountkhr_companyAll = $amountkhr_companyAll + $amountkhr_company;
                            $amountusd_companyAll = $amountusd_companyAll + $amountusd_company;
                            $amountkhr_shopAll = $amountkhr_shopAll + $amountkhr_shop;
                            $amountusd_shopAll = $amountusd_shopAll + $amountusd_shop;

                             $totalfeeAll =  $totalfeeAll + $key->service_fee;
                            

                            // Compare based on currency type
                            $isMismatch = false;
                            if ($key->currency_id == 2) {
                                // If currency is KHR
                                $amountkhr_codAll = $amountkhr_codAll + $cod;
                                $isMismatch = number_format($cod, $key->decimals) != number_format($amountkhr, $key->decimals);
                            } else {
                                // If currency is USD
                                $amountusd_codAll = $amountusd_codAll + $cod;
                                $isMismatch = number_format($cod, $key->decimals) != number_format($amountusd, $key->decimals);
                            }

                               
                            ?>
                                <tr>
                                    <td class="d-none">
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-default dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                            
                                                <button
                                                    type="button"
                                                    class="dropdown-item"
                                                    data-toggle="modal"
                                                    data-target="#modalModify"
                                                    @click="modifyget({
                                                        id: {{ $key->id }},
                                                        amountusd: {{ $amountusd }},
                                                        amountkhr: {{ $amountkhr }},
                                                        service_fee: {{ $key->service_fee ?? 0 }},
                                                        cod: {{ $key->cod ?? 0 }},
                                                        payment_by: '{{ @getPaymentBy($key->id) ?? '' }}',
                                                        currencies: '{{ $key->currency_id == 2 ? 'KHR' : 'USD' }}',
                                                    })" ><i class="fas fa-edit"></i> កែប្រែ
                                                    </button>

                                            </div>
                                        </div>
                                    </td>
                                    <td style="text-align:center;vertical-align: middle;">
                                        <span>{{ $i++ }}</span>
                                    </td>
                                    <td style="vertical-align: middle;">
                                    
                                        <label class="container" style="margin-right:-25px;">
                                        <input type="checkbox" :id="{{ $key->id }}" :value="{{ $key->id }}" v-model="delivery_id_all" @change="check()" v-bind:checked="selected">
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>   
                            
                                    <!-- <td style="vertical-align: middle;">
                                        <span style="white-space: nowrap;">{{$key->delivery_number}}</span>
                                    </td> -->
                                    <td style="vertical-align: middle;">
                                        <span style="white-space: nowrap;">{{$key->submitted_on_date}}</span>
                                    </td>
                                    <td style="vertical-align: middle;">
                                        <span style="white-space: nowrap;">{{$key->client}}</span>
                                        <br/>
                                        <span class="badge badge-info">{{$key->zone_name}}</span>
                                    </td>
                        
                                    <td style="vertical-align: middle;">
                                        <span style="white-space: nowrap;">{{$key->destination_phone}}</span>
                                        <br>
                                        <span style="white-space: nowrap;"class="badge badge-warning">{{ getRemark(@$key->remark_id)}}</span>
                                    </td>
                                    
                                    <td style="vertical-align: middle; text-align: right;">
                                        <span style="white-space: nowrap; font-weight: bold; {{ $isMismatch ? 'color:red;' : '' }}">
                                            @if($key->currency_id == 1)
                                                $ {{ number_format($cod, 2) }}</br>
                                                ៛ {{ number_format(0, 0) }}
                                            @else
                                                $ {{ number_format(0, 2) }}</br>
                                                ៛ {{ number_format($cod, 0) }}
                                            @endif
                                            
                                        </span>
                                    </td>
                                    <td style="vertical-align: middle; text-align: right;">
                                        <span style="white-space: nowrap; font-weight: bold; {{ $isMismatch ? 'color:red;' : '' }}">
                                            $ {{ number_format($key->service_fee,2) }}
                                        </span>
                                    </td>

                                    <td style="vertical-align: middle; text-align: right;">
                                        <span style="white-space: nowrap; font-weight: bold; {{ $isMismatch ? 'color:red;' : '' }}">
                                            $ {{ number_format($amountusd,2) }}
                                        </span>
                                        <br/>
                                        <span style="{{ $isMismatch ? 'color:red;' : '' }}">
                                            ៛ {{ number_format($amountkhr, 0) }}
                                        </span>
                                        
                                    </td>
                                     <td style="vertical-align: middle; text-align: right;">
                                        <span style="white-space: nowrap; font-weight: bold; {{ $isMismatch ? 'color:red;' : '' }}">
                                            $ {{ number_format($amountusd_company,2) }}
                                        </span>
                                        <br/>
                                        <span style="{{ $isMismatch ? 'color:red;' : '' }}">
                                            ៛ {{ number_format($amountkhr_company, 0) }}
                                        </span>
                                    </td>
                                     <td style="vertical-align: middle; text-align: right;">
                                        <span style="white-space: nowrap; font-weight: bold; {{ $isMismatch ? 'color:red;' : '' }}">
                                            $ {{ number_format($amountusd_shop, 2) }}
                                        </span>
                                        <br/>
                                        <span style="{{ $isMismatch ? 'color:red;' : '' }}">
                                            ៛ {{ number_format($amountkhr_shop, 0) }}
                                        </span>
                                    </td>

                                    <td style="vertical-align: middle;">
                                        @if(!empty($key->delivery_officer_id))
                                            <span style="white-space: nowrap;">{{$key->delivery_by }}</span>
                                            <br/>
                                            <span class="badge badge-info">{{ @getPaymentBy($key->id) }}</span>
                                        @else
                                            <span  class="badge badge-info"  style="white-space: nowrap;">មិនទាន់ធ្វើការ assign អ្នកដឹក</span>
                                        @endif
                                    </td>
                                    
                                <td style="vertical-align: middle;">
                                @if($key->status == 'Dispatch')
                                    <span
                                        class="badge badge-secondary">{{trans_choice('loan::general.dispatch', 1)}}</span>
                                    @endif
                                    @if($key->status == 'Booking')
                                    <span
                                        class="badge badge-secondary">{{trans_choice('loan::general.booking', 1)}}</span>
                                    @endif
                                    @if($key->status == 'PickUp')
                                    <span
                                        class="badge badge-info">{{trans_choice('loan::general.pickUp', 1)}}</span>
                                    @endif
        
                                    @if($key->status == 'active')
                                    <span
                                        class="badge badge-info">{{trans_choice('loan::general.active', 1)}}</span>
                                    @endif
                                    @if($key->status == 'Delivery')
                                    <span
                                        class="badge badge-info">{{trans_choice('loan::general.delivery', 1)}}</span>
                                    @endif
                                    @if($key->status == 'closed')
                                    <span
                                        class="badge badge-danger">{{trans_choice('loan::general.closed', 1)}}</span>
                                    @endif
                                    @if($key->status == 'Completed')
                                    <span
                                        class="badge badge-success">{{trans_choice('loan::general.completed', 1)}}</span>
                                    @endif
                                    @if($key->status == 'Cancel')
                                    <span
                                        class="badge badge-warning">{{trans_choice('loan::general.cancel', 1)}}</span>
                                    @endif
                                    @if($key->status == 'Return')
                                    <span
                                        class="badge badge-danger">{{trans_choice('loan::general.return', 1)}}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td style="text-align:right;vertical-align: middle;font-weight:bold;" colspan="5">{{ trans_choice('delivery::general.total', 1) }}</td>
                                <td style="text-align:right;vertical-align: middle;white-space: nowrap;">
                                    <span>$ {{ number_format($amountusd_codAll,2 ) }}</span></br>
                                    <span>៛ {{ number_format($amountkhr_codAll,0) }}</span></td>
                                <td style="text-align:right;vertical-align: middle;">
                                    <span style="color: #f70e0e;">$ {{ number_format($totalfeeAll,2 ) }}</span>
                                <td style="text-align:right;vertical-align: middle;">
                                    <span>$ {{ number_format(@getLastTransactionAmountUSD($delivery_officer_id, date('Y-m-d')), 2) }}</span></br>
                                    <span>៛ {{ number_format(@getLastTransactionAmountKHR($delivery_officer_id, date('Y-m-d')), 0) }}</span></td>
                                <td style="text-align:right;vertical-align: middle;">
                                    <span>$ {{ number_format($amountusd_companyAll,2 ) }}</span></br>
                                    <span>៛ {{ number_format($amountkhr_companyAll,0) }}</span></td>
                                <td style="text-align:right;vertical-align: middle;">
                                    <span>$ {{ number_format($amountusd_shopAll,2 ) }}</span></br>
                                    <span>៛ {{ number_format($amountkhr_shopAll,0) }}</span>
                                </td>
                                <td></td>
                                <td></td>
                            </tr>

                            @php
                                $today = date("Y-m-d");
                                $AmountUSD = getLastTransactionAmountUSD($delivery_officer_id,$today,);
                                $AmountKHR = getLastTransactionAmountKHR($delivery_officer_id,$today,);
                                $commission = getCommissionBydriver($delivery_officer_id,$today);
                              

                                $result = TotalAmountReviceDriver($AmountUSD, $AmountKHR, $commission, 4000);
                                $finalUSD = $result[0];
                                $finalKHR = $result[1];
                            @endphp
                            @if(count($data)>0)
                             <tr>
                                <td colspan="8" style="text-align:right;font-weight:bold;">ទឹកប្រាក់កម្រៃជើងសាររបស់អ្នកដឹក (USD)</td>
                                <td style="text-align:right;vertical-align: middle;"><span style="color: #f70e0e;">$ {{ number_format(@getCommissionBydriver($delivery_officer_id,date('Y-m-d')),2) }}</span></td>
                                <td colspan="2" style="vertical-align: middle;"><input type="hidden"
                                    value="{{ number_format(@getCommissionBydriver($delivery_officer_id, date('Y-m-d')), 2) }}" 
                                    name="total_commision"
                                    class="form-control" 
                                    placeholder="Commission USD">
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="8" style="text-align:right;font-weight:bold;vertical-align: middle;">ទឹកប្រាក់ត្រូវទទួលជាក់ស្ដែង (KHR)</td>
                                <td style="text-align:right;vertical-align: middle;">{{ number_format(@getLastTransactionAmountKHR($delivery_officer_id, date('Y-m-d')), 0) }}</td>
                                <td colspan="2" style="vertical-align: middle;"><input type="text"  value="{{ number_format($finalKHR,0)}}" name="confirm_amount_khr" class="form-control @error('confirm_amount_khr') is-invalid @enderror" placeholder="បញ្ជាក់សាច់ប្រាក់ទទួលបានជាខ្មែរ" style="background-color : #EBA24D;"></td>
                                <td></td>
                                
                            </tr>
                            <tr>
                                <td colspan="8" style="text-align:right;font-weight:bold;">ទឹកប្រាក់ត្រូវទទួលជាក់ស្ដែង (USD)</td>
                                <td style="text-align:right;vertical-align: middle;">$ {{ number_format(@getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d'))-@getCommissionBydriver($delivery_officer_id,date('Y-m-d')),2) }}</td>
                                <td colspan="2" style="vertical-align: middle;"><input type="text"  value="{{ number_format($finalUSD, 2) }}" name="confirm_amount_usd"  class="form-control @error('confirm_amount_usd') is-invalid @enderror" placeholder="បញ្ជាក់សាច់ប្រាក់ទទួលបានជាខ្មែរ" style="background-color : #EBA24D "></td>
                                <td></td>
                            </tr>
                            
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="modal fade" id="confrim_approve_loan_modal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> ធ្វើការទូទាត់ជាមួយអ្នកដឹក </h4>
                                <button type="button" class="close" data-dismiss="modal"
                                        aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            
                                <div class="modal-body" style="text-align:center">   
                                    <div class="swal2-icon-content"></div>                        
                                    <h6>តើលោកអ្នកប្រាកដទេ មុនពេលប្រតិបត្ដិការនេះ?</h6>
                                    <div class="preload" v-if="is_load==true">
                                        <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px" />
                                    </div>
                                </div>
                                
                                <div class="modal-footer">
                                    <button type="button"
                                        class="btn btn-default float-left"
                                        data-dismiss="modal">
                                        <i class="fa fa-window-close" aria-hidden="true"></i>
                                        {{ trans_choice('core::general.close',1) }}
                                    </button>
                                    {{-- <button type="button"
                                        class="btn btn-primary"                                   
                                        :disabled='true'
                                        id='is_show'
                                        style="display:none"
                                        >
                                        <i class="fa fa-bookmark" aria-hidden="true"></i>
                                        រក្សាទុក
                                    </button>   --}}

                                    <button type="submit"
                                        class="btn btn-primary"                                   
                                        @click="is_loads(true)"
                                        id="is_confrim"
                                        >
                                        <i class="fa fa-bookmark" aria-hidden="true"></i>
                                        រក្សាទុក
                                    </button> 
                                </div>
                        
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <form method="post" action="{{ url('payment/modify_amount') }}">
                    <div class="modal fade" id="modalModify" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog " role="document">
                                {{ csrf_field() }}
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalModifyLabel">ប្រតិបត្ដិការធ្វើការកែប្រែទឹកប្រាក់!</h5>
                                        <input type="hidden" name="delivery_id" v-model="delivery_id">
                                       
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        {{-- <label class="d-block mb-2">សូមធ្វើការជ្រើរើស</label>
                                        <div class="form-check form-check-inline">
                                            <input  class="form-check-input"  type="radio"   id="modify_amount"  value="1" v-model="option"  name="option">
                                            <label class="form-check-label" for="modify_amount">
                                            កែប្រែប្រាក់ទទួលជាក់ស្ដែង
                                            </label>
                                        </div> --}}
                                        {{-- <div class="form-check form-check-inline" >
                                            <input  class="form-check-input"  type="radio"   id="modify_fee"  value="2" v-model="option"  name="option">
                                            <label class="form-check-label" for="modify_fee">
                                            កែប្រែប្រាក់សេវាដឹក
                                            </label>
                                        </div> --}}
                                        <div class="form-check form-check-inline" style="display: none" >
                                            <input  class="form-check-input"  type="radio"  id="return_delivery"  value="3"  v-model="option"  name="option">
                                            <label class="form-check-label" for="return_delivery">
                                                Return for Delivery
                                            </label>
                                        </div>
                                        <!-- Validation Error -->
                                        @error('option')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                         
                                        <div  class="mt-3">
                                        <div class="row mt-3" >
                                            <div class="col-md-6">
                                                <label for="cod">ទឹកប្រាក់ដើម</label>
                                                <input  type="number"  id="cod"   name="cod"   v-model="cod" class="form-control"  step="0.01" />
                                            </div>
                                            <div class="col-md-6">
                                                <label for="cod">រួបិយប័ណ្ណ</label>
                                                <select id="currencies" name="currencies" v-model="currencies" class="form-control" required>
                                                    @foreach($currencies as $type)
                                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                    @endforeach
                                                    <option v-if="currencies && !paymentTypeList.includes(currencies)" :value="currencies">
                                                        @{{ currencies }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        </div>  
                                        <div  class="mt-3">
                                        <div class="row mt-3" >
                                            <div class="col-md-6">
                                                <label for="amount_usd">ទឹកប្រាក់បានទទួល USD</label>
                                                <input  type="number"  id="amount_usd"   name="amount_usd"   v-model="amount_usd" class="form-control"  step="0.01" />
                                            </div>

                                            <div class="col-md-6">
                                                <label for="amount_khr">ទឹកប្រាក់បានទទួល KHR</label>
                                                <input  type="number" id="amount_khr"  name="amount_khr"  v-model="amount_khr" class="form-control"/>
                                            </div>
                                            
                                            <div class="col-md-6 mt-2">
                                                <label for="amount_khr">បន្ថែមសេវាដឹក</label>
                                                <input  type="number" id="service_fee"  name="service_fee"  v-model="service_fee" class="form-control" step="0.01" />
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                 <label for="amount_khr">វិធីសាស្ត្ត្រទូទាត់</label>
                                                <select id="payment_by" name="payment_by" v-model="payment_by" class="form-control" required>
                                                    @foreach($payment_types as $type)
                                                        <option value="{{ $type->name }}">{{ $type->name }}</option>
                                                    @endforeach
                                                    <option v-if="payment_by && !paymentTypeList.includes(payment_by)" :value="payment_by">
                                                        @{{ payment_by }}
                                                    </option>
                                                </select>
                                            </div>

                                    </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger btn-square"
                                            data-dismiss="modal">{{ trans_choice('loan::general.cancel', 1) }}</button>
                                        <button type="submit" class="btn btn-success btn-square">confirm</button>
                                    </div>
                                </div>
                             </div>
                        </div>
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                selectAll: false,
                approved_amount: 0,
                delivery_officer_id: 0,
                data:data,
                allSelected: false,
                selectedRecords: [],
                delivery_id_all: [],
                users:users,
                is_load: false,
                delivery_officer_id: parseInt("{{old('delivery_officer_id',@$_GET['delivery_officer_id'])}}"),   
                delivery_officer_check: parseInt("{{old('delivery_officer_check',@$_GET['delivery_officer_id'])}}"),
                Autoprint: true,
                modify_amount:false,
                delivery_id: null,
                option: '',
                fee: null,
                amount_usd:  amount_usd,
                amount_khr:  amount_khr,
                service_fee: service_fee,
                cod:cod,
                payment_by: '',
                currencies: '',
                confirm_amount_usd: "",
                confirm_amount_khr: "",
                handleAutoPrint: true,
                paymentTypeList: @json($payment_types->pluck('name')),
            },
            methods: {
                check(){
                    delivery_id_all = this.delivery_id_all;                 
                }, 
                checkAll(){
                    this.delivery_id_all = [];
                    if (!this.allSelected) {
                        for (delivery in this.data) { 
                            this.delivery_id_all.push(this.data[delivery].id);
                            
                        }                        
                    }

                },
               
                is_loads(){
                    this.is_load = true;     
                    $("#is_confrim").hide(); 
                    $("#is_show").show();       
                    $("#is_close").hide(); 

                },
                // handleAutoPrint() {
                //     if (this.Autoprint) {
                //         this.print();
                //     }
                //     },
                // print() {
                //     // Optional delay before printing
                //     setTimeout(() => {
                //         window.print();
                //     }, 500); // 0.5s delay
                //     }
               
               modifyget(data) {
                    this.delivery_id = data.id;            
                    this.amount_usd  = data.amount_usd;   
                    this.amount_khr  = data.amount_khr; 
                    this.service_fee = data.service_fee; 
                    this.cod         = data.cod;
                    this.option = ''; 
                    this.currencies = data.currencies || '' ; 
                    this.payment_by = data.payment_by || '';               
                },
            },
            
            created() {
                this.allSelected = false;
            },
            computed: {
                selected(){
                    return true;
                },                
            }
           
    
        });

        $(document).ready(function () {

            $('#loan-approval-data').DataTable(
                {
                    "pageLength": 1000000,
                    "aoColumnDefs": [
                    { "bSearchable": false, "aTargets": [ 0,1,2,5,6,7,8 ] }
                    ],
                }
            );
        });
    </script>
    
@endsection
