@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.payment',2) }} {{ trans_choice('loan::general.with_staff',2) }}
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ការទូទាត់ប្រាក់

                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        
        <div class="col-md-6">
            <form method="get" action="{{Request::url()}}" class="">
                <div class="row gy-4">
                    <div class="col-sm-5 col-md-5">
                        <div class="form-group">
                            <label class="control-label"
                                for="delivery_officer_id">ឈ្មោះបុគ្គលិក៖</label>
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
                    <div class="col-sm-3 col-md-3"> 
                        <div class="form-group">
                             <label class="control-label"
                                for="delivery_officer_id">អត្រាប្តូប្រាក់</label>
                                <input type="text"  v-model="exchange_rate" v-on:input="exchangerate" name=""  class="form-control" placeholder=" 4000"> 
                           
                        </div> 
                    </div> 
                    
                    <div class="col-sm-2 col-md-2">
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
                        <div class="row col-md-4" style="padding-left:30px;">   
                            <div class="form-group" style="margin-top:30px;">                     
                                <label class="container" style="font-size: 14px;">
                                    <input type="checkbox" v-model="allSelected" @click="checkAll()"> All
                                    <span class="checkmark"></span>
                                </label>  
                            </div>    
                            <div class="form-group" style="margin-top:30px;"> 
                                <label class="container" style="font-size: 14px;"> 
                                    <input type="checkbox" v-model="Autoprint" @change="onToggleAutoPrint"> 
                                    <i class="fa fa-print"></i> 
                                    <span class="autoprint" style="margin-left:10px;"></span>
                                 </label> 
                            </div>
                            <div class="form-group">
                                <div v-if="delivery_id_all!='' && delivery_officer_check > 0 && btn_checkShow" style="margin-top: 26px; width: 20px;">
                                    <a href="#" class="btn bg-olive btn-sm btn-flat" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" style="white-space: nowrap;"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm All</a>
                                </div>   
                            </div>  
                        </div>  
                        <input type="hidden" v-model="delivery_id_all" name="delivery_id_all">
                        <input type="hidden"  v-model="exchange_rate" name="exchange_rate"  class="form-control" placeholder=" 4000"> 
                        <input type="hidden" v-model="delivery_officer_check" name="delivery_officer_check">  
                    </div>
                </div>
                <br/>
                <div class="card-body p-2 table-responsive">
                    <table id="approval-payment-data" class="table table-striped table-condensed table-hover">
                        <thead>
                            <tr>  
                                <th style="white-space: nowrap;">
                                    <span>សកម្មភាព</span>
                                </th> 
                                <th>
                                <span>{{ trans_choice('core::general.id',1) }}</span>
                                </th> 
                                <th style="white-space: nowrap;">
                                    <span>ជ្រើសរើស</span>
                                </th>                       
                                <th style="white-space: nowrap;">
                                <span>លេខកូដ</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.date',1) }}</span>
                                </th>
                                <th style="white-space: nowrap;width:100px">
                                    <span>{{ trans_choice('client::general.client',1) }}</span>
                                </th>
                                <!-- <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.zone',1) }}</span>
                                </th> -->
                                <th style="white-space: nowrap;">
                                    <span>លេខអ្នកទទួល</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>ប្រាក់បានបញ្ចូល(COD)</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>សេវាដឹក</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>សេវាខេត្ត</span>
                                </th>
                                    <th style="white-space: nowrap;">
                                    <span>ប្រាក់ទទួលជាក់ស្ដែង</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.delivery_by',1) }}</span>
                                </th>
                
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.status',1) }}</span>
                                </th>
                               
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                                $total_usd = 0;
                                $total_khr = 0;
                            $i=1;
                            ?>
                            @foreach($data as $key)
                            <?php 
                                $total_usd = $total_usd + @getLastTransactionAmount($key->id)->amount_usd ?? 0;
                                $total_khr = $total_khr + @getLastTransactionAmount($key->id)->amount_khr ?? 0;
                                $delivery_officer_id = $key->delivery_officer_id;
                               
                            ?>
                                <tr>
                                    <td>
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
                                                    amount_usd: {{ getLastTransactionAmount($key->id)->amount_usd ?? 0 }},
                                                    amount_khr: {{ getLastTransactionAmount($key->id)->amount_khr ?? 0 }},
                                                    service_fee: {{ $key->service_fee ?? 0 }},
                                                    service_feekhr: {{ $key->service_feekhr ?? 0 }},
                                                    service_feecar: {{ $key->service_feecar ?? 0 }},
                                                    service_feecar_khr: {{ $key->service_feecar_khr ?? 0 }},
                                                    cod: {{ $key->cod ?? 0 }},
                                                    cod_usd: {{ $key->cod_usd ?? 0 }},
                                                    cod_khr: {{ $key->cod_khr ?? 0 }},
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
                                        <input type="checkbox" :id="{{ $key->id }}" 
                                         v-model="delivery_id_all" @change="check()" v-bind:checked="selected">
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>   
                            
                                    <td style="vertical-align: middle;">
                                        <span style="white-space: nowrap;">{{$key->delivery_number}}</span>
                                    </td>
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
                                        <span style="white-space: nowrap;"class="badge badge-info">{{ getRemark(@$key->remark_id)}}</span>
                                    </td>
                                    <td style="vertical-align: middle;text-align:right">
                                        <span style="white-space: nowrap;font-weight:bold">
                                            
                                            ${{ number_format($key->cod_usd,2) }} <br>
                                            ៛{{ number_format($key->cod_khr,0) }}
                                            </span>
                                    </td>
                                    <td style="vertical-align: middle;text-align:right">
                                            <span style="white-space: nowrap;font-weight:bold">$ {{$key->service_fee,2}}</span> <br>
                                            <span style="white-space: nowrap;font-weight:bold">៛ {{$key->service_feekhr}}</span> <br>
                                    </td>
                                    <td style="vertical-align: middle;text-align:right">
                                            <span style="white-space: nowrap;font-weight:bold">$ {{$key->service_feecar,2}}</span> <br>
                                            <span style="white-space: nowrap;font-weight:bold">៛ {{$key->service_feecar_khr}}</span> <br>
                                    </td>
                                    <td style="vertical-align: middle;text-align:right">
                                        <span style="white-space: nowrap;font-weight:bold"> 
                                            $ {{ number_format(@getLastTransactionAmount($key->id)->amount_usd,$key->decimals) ?? '0.00' }}
                                        </span>
                                        <br/>
                                        <span> ៛ {{ number_format(@getLastTransactionAmount($key->id)->amount_khr,$key->decimals) ?? '0' }}</span>
                                    </td>
                                    <td style="vertical-align: middle;">
                                        @if(!empty($key->delivery_officer_id)  )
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
                            @if(count($data)>0)
                            <tr>
                                <td colspan="5" style="text-align:right;font-weight:bold;vertical-align: middle;">សរុបប្រាក់ទទួលជាក់ស្ដែងជារៀល (KHR)</td>
                                <td style="text-align:right;vertical-align: middle;">{{ number_format(@getLastTransactionAmountKHR($delivery_officer_id,date('Y-m-d')), 0) }}</td>
                                <td colspan="2" style="vertical-align: middle;">
                                    <input type="text"  value="{{ number_format(getLastTransactionAmountKHR($delivery_officer_id,date('Y-m-d')),0) }}" v-model="confirmamount_khr" v-on:input="confirmamount" name="confirm_amount_khr" class="form-control @error('confirm_amount_khr') is-invalid @enderror" placeholder="បញ្ជាក់សាច់ប្រាក់ទទួលបានជាខ្មែរ" style="background-color : #EBA24D;">
                                </td>
                                <td  colspan="2" style="text-align:right;font-weight:bold;vertical-align: middle;"> ABA (KHR) </td>
                                <td colspan="2" style="vertical-align: middle;">
                                    <input type="text"  value="{{ number_format(getLastTransactionAmountKHR($delivery_officer_id,date('Y-m-d')),0) }}" v-model="confirmamount_bank_khr" v-on:input="confirmamount" name="confirmamount_bank_khr" class="form-control @error('confirmamount_bank_khr') is-invalid @enderror" placeholder="បញ្ជាក់ទទួលបានជាខ្មែរ" style="background-color : #EBA24D;">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align:right;font-weight:bold;">សរុបប្រាក់ទទួលជាក់ស្ដែងជាដុល្លា (USD)</td>
                                <td style="text-align:right;vertical-align: middle;">{{ number_format(@getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d')),2) }}</td>
                                <td colspan="2" style="vertical-align: middle;"><input type="text"  value="{{ number_format(@getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d')),2) }}" v-model="confirmamount_usd" v-on:input="confirmamount" name="confirm_amount_usd"  class="form-control @error('confirm_amount_usd') is-invalid @enderror" placeholder="បញ្ជាក់សាច់ប្រាក់ទទួលបានជាដុល្លារ" style="background-color : #EBA24D ">
                                    <div class="alert-success d-flex align-items-center" v-if="usd_doneShow" style="font-size:12px">
                                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                                        <div>
                                           <span class="text-left">Payment Compare Done! </span></br>
                                           <span class="text-left">ទឹកប្រាក់ទទួលបាន = {{ number_format(@getLastTransactionAmountKHR($delivery_officer_id,date('Y-m-d')), 0) }} KHR | {{ number_format(@getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d')),2) }} USD</span> </br>
                                           <span class="text-left">ទឹកប្រាក់បានទូទាត់ = @{{confirmamount_khr}}  KHR | @{{confirmamount_usd}} USD</span> </br>
                                           <span class="text-left">ទឹកប្រាក់បានទូទាត់ ABA = @{{confirmamount_bank_khr}}  KHR | @{{confirmamount_bank_usd}} USD</span> </br>
                                           <input type="hidden" name="balance_amount_khr" :value="sumInKHR()">
                                           <input type="hidden" name="balance_amount_usd" :value="sumInUSD()">
                                           <input type="hidden" name="compaire" :value="compaire">
                                           <span class="text-left" v-if="compaire == 2">
                                                <span class="text-left"> <span>មិនគ្រប់ចំនួន: </span>@{{formatkhr(sumInKHR())}} KHR</span>|
                                                <span class="text-left">@{{formatusd(sumInUSD())}} USD</span>
                                            </span>
                                            <span class="text-left" v-if="compaire == 3">
                                                លើសចំនួន: @{{formatkhr(sumInKHR())}} KHR | @{{formatusd(sumInUSD())}} USD
                                            </span>
                                            <span class="text-left" v-if="compaire == 1">
                                                គ្រប់ចំនួន: @{{formatkhr(sumInKHR())}} KHR | @{{formatusd(sumInUSD())}} USD
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Error Payment -->
                                    <div class="alert-warning d-flex align-items-center" role="alert" v-if="usd_errorShow" style="font-size:10px">
                                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                        <div>
                                            <span class="text-left">Payment KHR and USD not Currect ! </span></br>
                                            <span class="text-left">ទឹកប្រាក់បញ្ចូល KHR   = @{{confirmamount_khr}} ៛</span></br>
                                            <span class="text-left">ទឹកប្រាក់បញ្ចូល USD   = @{{confirmamount_usd}} $</span></br>
                                            <span class="text-left">Total KHR +  USD   = @{{usd_doneamount_total}} $</span></br>
                                            <span class="text-left">Amount KHR + USD   = @{{usd_doneamount}} $ </span>
                                        </div>
                                    </div>
                                </td>
                                <td colspan="2" style="text-align:right;font-weight:bold;">ABA (USD)</td>
                                <td colspan="2" style="vertical-align: middle;">
                                    <input type="text"  value="{{ number_format(@getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d')),2) }}" v-model="confirmamount_bank_usd" v-on:input="confirmamount" name="confirmamount_bank_usd"  class="form-control @error('confirmamount_bank_usd') is-invalid @enderror" placeholder="បញ្ជាក់ទទួលបានជាដុល្លារ" style="background-color : #EBA24D ">
                                </td>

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
                                        @click="saveAndRedirect"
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
                                                <label for="cod">ទឹកប្រាក់ដើម USD</label>
                                                <input  type="number"  id="cod_usd"   name="cod_usd"   v-model="cod_usd" class="form-control"  step="0.01" />
                                            </div>
                                             <div class="col-md-6">
                                                <label for="cod">ទឹកប្រាក់ដើម KHR</label>
                                                <input  type="number"  id="cod_khr"   name="cod_khr"   v-model="cod_khr" class="form-control"  step="0.01" />
                                            </div>
                                            <div class="col-md-6  d-none">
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
                                                <label for="amount_khr">បន្ថែមសេវាដឹក​ USD</label>
                                                <input  type="number" id="service_fee"  name="service_fee"  v-model="service_fee" class="form-control" step="0.01" />
                                            </div>
                                             <div class="col-md-6 mt-2">
                                                <label for="amount_khr">បន្ថែមសេវាដឹក KHR</label>
                                                <input  type="number" id="service_feekhr"  name="service_feekhr"  v-model="service_feekhr" class="form-control" step="0.01" />
                                            </div>
                                            <div class="col-md-12 mt-2">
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
                confirmamount_khr: "{{ old('confirmamount_khr',getLastTransactionAmountKHR($delivery_officer_id,date('Y-m-d'))) }}",
                confirmamount_usd: "{{ old('confirmamount_usd',getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d'))) }}",
                confirmamount_bank_khr: 0,
                confirmamount_bank_usd: 0,
                Autoprint: true, 
                modify_amount:false,
                khr_doneShow:false,
                usd_doneShow:false,
                khr_doneamount:0,
                usd_doneamount_total:0,
                due_amount_usd: 0,
                due_amount_khr: 0,
                khr_errorShow:false,
                usd_errorShow:false,
                btn_checkShow:true,
                exchange_rate:4000,
                confirmamount_getkhr:"{{ old('confirmamount_getkhr',getLastTransactionAmountKHR($delivery_officer_id,date('Y-m-d'))) }}",
                confirmamount_getusd:"{{ old('confirmamount_getusd',getLastTransactionAmountUSD($delivery_officer_id,date('Y-m-d'))) }}",
                delivery_id: null,
                option: '',
                fee: null,
                amount_usd:amount_usd,
                amount_khr:amount_khr,
                service_fee:service_fee,
                service_feekhr:0,
                service_feecar:0,
                service_feecar_khr:0,
                cod_usd:cod_usd,
                cod_khr:cod_khr,
                cod:0,
                payment_by: '',
                currencies: '',
                confirm_amount_usd: "",
                confirm_amount_khr: "",
                paymentTypeList: @json($payment_types->pluck('name')),
                compaire: 1
                // if compire = 1 "គ្រប់ចំនួន", compire = 2 "ខ្វះ",compire = 3 លើស
            },
            methods: {
                onToggleAutoPrint() {
                    console.log("AutoPrint:", this.Autoprint);
                    // If checked → enable print
                    if (this.Autoprint) {
                        this.handleAutoPrint = true;
                    } else {
                        this.handleAutoPrint = false;
                    }
                },
                saveAndRedirect() {
    this.is_load = true;

    // <-- Auto print check -->
    if (this.Autoprint) {
        console.log("Auto print is ON → print now");
    } else {
        console.log("Auto print is OFF → skip print");
    }

    let form = new FormData(document.querySelector('form'));
    axios.get("{{ url('payment/list_invoicestaff') }}", {
        params: Object.fromEntries(form)
    })
    .then(res => {
        $('#confrim_approve_loan_modal').modal('hide');

        if (this.Autoprint) {
            // Do your print
            let officer = this.delivery_officer_id;
            let today = new Date();
            let start_date = today.toISOString().split("T")[0];
            let end_date = start_date;
            let branch_id = this.branch_id ?? 1;

            let url = "/report/delivery_summary?download=1&type=pdf"
                    + "&start_date=" + start_date
                    + "&end_date=" + end_date
                    + "&driver_id=" + officer
                    + "&branch_id=" + branch_id;

            window.location = url;
        }

    })
    .catch(err => {
        this.is_load = false;
        console.log(err);
    });
},

                formatusd(value){
                    if (!value) return "0.00";
                    return Number(value).toFixed(2);
                },
                 formatkhr(value){
                    if (!value) return "0";
                    return Number(value).toFixed(0);
                },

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
               modifyget(data) {
                    this.delivery_id            = data.id;            
                    this.amount_usd             = data.amount_usd;   
                    this.amount_khr             = data.amount_khr; 
                    this.service_fee            = data.service_fee; 
                    this.service_feekhr         = data.service_feekhr;
                    this.service_feecar         = data.service_feecar;
                    this.service_feecar_khr     = data.service_feecar_khr;
                    this.cod                    = data.cod;
                    this.cod_usd                = data.cod_usd;
                    this.cod_khr                = data.cod_khr;
                    this.option                 = ''; 
                    this.currencies             = data.currencies || '' ; 
                    this.payment_by             = data.payment_by || '';               
                },
                // Check Conpare
                // confirmamount(){
                //     if((parseFloat(this.confirmamount_getkhr) - parseFloat(this.confirmamount_khr)) >=0 ){

                //         if(parseFloat(this.confirmamount_getusd) - parseFloat(this.confirmamount_usd) <=0 ){
                //             this.due_amount_usd = 0;
                //             this.due_amount_khr = parseFloat(parseFloat(this.confirmamount_getkhr) - parseFloat(this.confirmamount_khr)) - ((parseFloat(this.confirmamount_usd) - parseFloat(this.confirmamount_getusd)) * parseFloat(this.exchange_rate));
                //         }else{
                //             this.due_amount_usd = parseFloat(parseFloat(this.confirmamount_getusd) - parseFloat(this.confirmamount_usd));
                //             this.due_amount_khr = parseFloat(parseFloat(this.confirmamount_getkhr) - parseFloat(this.confirmamount_khr));
                //         }
                //     }else{
                //         if(parseFloat(this.confirmamount_getusd) - parseFloat(this.confirmamount_usd) <= 0 ){
                //             this.due_amount_usd = parseFloat(parseFloat(this.confirmamount_usd) - parseFloat(this.confirmamount_getusd));
                //             this.due_amount_khr = parseFloat(parseFloat(this.confirmamount_khr) - parseFloat(this.confirmamount_getkhr));
                //         }else{
                //             this.due_amount_khr = 0;
                //             this.due_amount_usd = parseFloat(parseFloat(this.confirmamount_getusd) - parseFloat(this.confirmamount_usd)) - ((parseFloat(this.confirmamount_khr) - parseFloat(this.confirmamount_getkhr)) / parseFloat(this.exchange_rate));
                //         }
                //     }
                //     this.usd_doneShow = true;
                   
                // }


                 confirmamount(){
                    if((parseFloat(this.confirmamount_getkhr) - (parseFloat(this.confirmamount_khr) + parseFloat(this.confirmamount_bank_khr))) >= 0 ){
                        if(parseFloat(this.confirmamount_getusd) - (parseFloat(this.confirmamount_usd) + parseFloat(this.confirmamount_bank_usd)) <=0 ){
                            this.due_amount_usd = 0;
                            this.due_amount_khr = parseFloat(parseFloat(this.confirmamount_getkhr) - (parseFloat(this.confirmamount_khr) + parseFloat(this.confirmamount_bank_khr))) - ((parseFloat(this.confirmamount_usd) + parseFloat(this.confirmamount_bank_usd) - parseFloat(this.confirmamount_getusd)) * parseFloat(this.exchange_rate));
        
                            if(this.due_amount_khr > 0){
                                this.compaire =2; 
                            }else if(this.due_amount_khr == 0){
                                this.compaire =1; 
                            }else{
                                this.compaire =3;
                            }
                            
                        }else{
                            this.due_amount_usd = parseFloat(parseFloat(this.confirmamount_getusd) - (parseFloat(this.confirmamount_usd) + parseFloat(this.confirmamount_bank_usd)));
                            this.due_amount_khr = parseFloat(parseFloat(this.confirmamount_getkhr) - (parseFloat(this.confirmamount_khr) + parseFloat(this.confirmamount_bank_khr)));
                            if(this.due_amount_usd > 0 || this.due_amount_khr > 0){
                                this.compaire =2; 
                            }
                        }
                    }else{
                        if(parseFloat(this.confirmamount_getusd) - (parseFloat(this.confirmamount_usd) + parseFloat(this.confirmamount_bank_usd)) <= 0 ){
                            this.due_amount_usd = (parseFloat(parseFloat(this.confirmamount_usd) + parseFloat(this.confirmamount_bank_usd)) - parseFloat(this.confirmamount_getusd));
                          
                            this.due_amount_khr = (parseFloat(parseFloat(this.confirmamount_khr) + parseFloat(this.confirmamount_bank_khr)) - parseFloat(this.confirmamount_getkhr));
                            if(this.due_amount_usd > 0 || this.due_amount_khr > 0){
                                this.compaire =3; 
                            }else{
                                this.compaire =1; 

                            }
                        }else{
                            this.due_amount_khr = 0;
                            this.due_amount_usd = parseFloat(parseFloat(this.confirmamount_getusd) - (parseFloat(this.confirmamount_usd) + parseFloat(this.confirmamount_bank_usd))) - ((parseFloat(this.confirmamount_khr) + parseFloat(this.confirmamount_bank_khr) - parseFloat(this.confirmamount_getkhr)) / parseFloat(this.exchange_rate));
                            if(this.due_amount_usd > 0){
                                this.compaire =2; 
                            }else if(this.due_amount_usd== 0 ){
                                this.compaire =1; 
                            }else{
                                this.compaire =3; 
                            }
                        }
                    }
                    this.usd_doneShow = true;
                   
                },
                sumInKHR() {
                    const usd = parseFloat(this.due_amount_usd || 0);
                    const khr = parseFloat(this.due_amount_khr || 0);
                    const rate = parseFloat(this.exchange_rate);
                    return khr + (usd * rate);
                },
               sumInUSD() {
                    const usd = parseFloat(this.due_amount_usd || 0);
                    const khr = parseFloat(this.due_amount_khr || 0);
                    const rate = parseFloat(this.exchange_rate);
                    return usd + (khr / rate);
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
