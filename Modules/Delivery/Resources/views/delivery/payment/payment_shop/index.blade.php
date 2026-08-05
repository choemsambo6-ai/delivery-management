@extends('core::layouts.master')
@section('title')
{{ trans_choice('delivery::general.payment_with_shop',1) }}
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
    left: 9px;
    top: 5px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 3px 3px 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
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
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ trans_choice('delivery::general.payment_with_shop',1) }}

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
        <div class="col-md-12 p-0">
            <form method="get" action="{{Request::url()}}" class="">
                <div class="card">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="client_id"
                                class="control-label">{{trans_choice('delivery::general.customer',1)}}</label>
                            <v-select label="names" :options="clients"
                                    :reduce="client => client.id"
                                    
                                    v-model="client_id">
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('client_id') is-invalid @enderror"
                                            v-bind="attributes"
                                            v-bind:required="!client_id"
                                            v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="client_id"
                                v-model="client_id">
                            @error('client_id')
                            <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">  
                            <button type="submit" class="btn bg-olive btn-sm btn-flat"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}</button>
                        </div>    
                    </div>
                </div>
            </form>
        </div>  
    
            <div class="card">
            
                    <div class="card-body p-0 table-responsive">
                      
                        <table id="approval-payment-data" class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>  
                                    <th>
                                        <span>{{ trans_choice('core::general.id',1) }}</span>
                                    </th> 
                                   
                                    <th style="white-space: nowrap;width:100px">
                                        <span>{{ trans_choice('delivery::general.customer',1) }}</span>
                                    </th>
                                   
                                     <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('delivery::general.total_packages',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('delivery::general.total_amount',1) }}</span>
                                    </th>
                                    
                                     <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('delivery::general.amount',1) }} (QR {{ trans_choice('delivery::general.shop',1) }})</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('delivery::general.amount',1) }} (POD)</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('delivery::general.confirmed',1) }} (<i class="fa fa-check" aria-hidden="true"></i>/X)</span>
                                    </th>
                                    
                                </tr>
                            </thead>
                            <tbody >
                            <?php 
                                    $total_usd = 0;
                                    $total_khr = 0;
                                    $i=1;
                                ?>

                                @foreach($shop_list as $key)

                                    <tr>
                                        <td style="text-align:center">
                                            <span>{{ $i++ }}</span>
                                        </td>
                                        
                                        <td>
                                        <li style="white-space: nowrap;font-weight:bold;list-style-type: none;"> {{ $key->names }}  </li>
                                            <li style="list-style-type: none;"><span style="">{{ Date("d/m/Y")}}  </span> </li>
                                            <li style="list-style-type: none;"><span style="">{{$key->mobile}} </span></span></li>
                                            <li style="list-style-type: none;"><span><a href="{{ url('report_customer_detail/'.$key->id) }}" style="color:#5298d1;font-style: italic;">Click Detail</a></span></span></li>
                                        </td>
                                        <td style="vertical-align: middle;text-align:left;white-space: nowrap;">
                                            <li style="white-space: nowrap;font-weight:bold"> សរុបរួម ៖​ {{ getTotalPackegeNew(Date("Y-m-d"),$key->id) }} (ថ្មី) / {{ getTotalPackegeOld(Date("Y-m-d"),$key->id)}} (ចាស់)</li>
                                            <br/>
                                            <hr style="border: 1px solid rgb(174 169 169);margin-top:-15px;"/>
                                            <li style="margin-top:-10px;"> ជោគជ័យ ៖ <span style="white-space: nowrap;font-weight:bold">{{ getTotalCompletePackege(Date("Y-m-d"),$key->id)}}</span></li>
                                            <li> កំពុងដំណើរការ​ ៖ <span style="white-space: nowrap;font-weight:bold">{{ getTotalDeliveryPackege(Date("Y-m-d"),$key->id) }}</span></span> </li>
                                            
                                            <li> បោះបង់ ៖ <span style="white-space: nowrap;font-weight:bold">{{ getTotalCancelPackege(Date("Y-m-d"),$key->id) }}</span> (ឥវ៉ានចួកស្កុក)</li>
                                            <li> ត្រឡប់  ៖ <span style="white-space: nowrap;font-weight:bold">{{ getTotalReturnPackege(Date("Y-m-d"),$key->id)}}</span></li>
                                            <br/>
                                            <hr style="border: 1px solid rgb(174 169 169);margin-top:-15px;color:red"/>
                                            <li style="margin-top:-10px;"> ក្នុងស្តុក ៖​  <span style="white-space: nowrap;font-weight:bold">{{ getTotalInStcokPackege(Date("Y-m-d"),$key->id) }} </span> </li>
                                        </td>
                                        <td style="white-space: nowrap;">
                                        <li style="white-space: nowrap;font-weight:bold;"> សរុបរួម ៖​ $ {{number_format(getTotalAmount(Date("Y-m-d"),$key->id,"All"),2)}} </li>
                                            <li> ដុល្លារ ៖ <span style="white-space: nowrap;font-weight:bold">$ {{number_format(getTotalAmount(Date("Y-m-d"),$key->id,"USD"),2)}} </span> </li>
                                            <li> ខ្មែរ ៖ <span style="white-space: nowrap;font-weight:bold">{{number_format(getTotalAmount(Date("Y-m-d"),$key->id,"KHR"),0)}} រៀល</span></span></li>
                                            
                                        </td>
                                        
                                        <td style="white-space: nowrap;">
                                        <li style="white-space: nowrap;font-weight:bold"> សរុបរួម ៖​ $ {{number_format(getTotalQrshop(Date("Y-m-d"),$key->id,"All"),2)}}  </li>
                                            
                                            <li> ដុល្លារ ៖ <span style="white-space: nowrap;font-weight:bold">$ {{number_format(getTotalQrshop(Date("Y-m-d"),$key->id,"USD"),2)}} </span> </li>
                                            <li> ខ្មែរ ៖ <span style="white-space: nowrap;font-weight:bold">{{number_format(getTotalQrshop(Date("Y-m-d"),$key->id,"KHR"),0)}} រៀល</span></span></li>
                                            
                                        </td>
                                        <td style="white-space: nowrap;">
                                        <li style="white-space: nowrap;font-weight:bold"> សរុបរួម ៖​ $ {{number_format(getTotalInPOD(Date("Y-m-d"),$key->id,"All"),2)}} </li> </li>
                                            <li> ដុល្លារ ៖ <span style="white-space: nowrap;font-weight:bold">$ {{number_format(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),2)}} </span> </li>
                                            <li> ខ្មែរ ៖ <span style="white-space: nowrap;font-weight:bold">{{number_format(getTotalInPOD(Date("Y-m-d"),$key->id,"KHR")),0}} រៀល</span></span></li>
                                            <br/>
                                            <hr style="border: 1px solid rgb(174 169 169);margin-top:-15px;"/>
                                            <!-- ..ក្នុងករណីទឹកប្រាក់ដុល្លាច្រើនជាងសេវា.-->
                                          
                                            @php
                                            $usd_base = TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[0] + (TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[1])/4000;
                                            if($usd_base<0){
                                                $usd_base = 0;
                                            }
                                            if($key->link_qrcode_usd!=""){
                                                $urlonlyUsd = resolveRealAbaUrl($key->link_qrcode_usd)
                                                    . "&amount=" . urlencode($usd_base);
                                            }else{
                                                $urlonlyUsd ="";
                                            }
                                               
                                        @endphp

                                        @php  
                                            $usd = TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[0];
                                            if($usd<0){
                                                $usd = 0;
                                            }
                                            if($key->link_qrcode_us!=""){
                                            $urlusd = resolveRealAbaUrl($key->link_qrcode_usd)
                                                . "&amount=" . urlencode($usd);
                                            }else{
                                                $urlusd="";
                                            }  
                                                
                                        @endphp
                                        @php
                                            $khr = TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[1];
                                            if($key->link_qrcode_khr!=""){
                                            $url = resolveRealAbaUrl($key->link_qrcode_khr)
                                                . "&amount=" . urlencode($khr);
                                            }else{
                                                $url = "";
                                            }
                                        @endphp
                                                @php
                                                // Get totals
                                                $usd = getTotalInPOD(date("Y-m-d"), $key->id, "USD");
                                                $khr = getTotalInPOD(date("Y-m-d"), $key->id, "KHR");
                                                $serviceFee = getTotalSevericeFee(date("Y-m-d"), $key->id);

                                                // Calculate amounts
                                                $totalReceive = TotalAmountReviceToCustomer($usd, $khr, $serviceFee, 4000);
                                                // USD and KHR values
                                                $usdAmount = $totalReceive[0];
                                                $khrAmount = $totalReceive[1];
                                            @endphp

                                            @php
                                                $today = date("Y-m-d");
                                                // 1. គណនាសម្រាប់ POD
                                                $AmountUSD = getTotalInPOD($today, $key->id, "USD");
                                                $AmountKHR = getTotalInPOD($today, $key->id, "KHR");
                                                $totalfee  = getTotalSevericeFee($today, $key->id);
                                                $resPOD    = TotalAmountReviceToCustomer($AmountUSD, $AmountKHR, $totalfee, 4000);
                                                $finalUSD  = $resPOD[0];
                                                $finalKHR  = $resPOD[1];
                                        
                                                // 2. គណនាសម្រាប់ Pickup
                                                $PickupUSD = getTotalInPickupAmount($today, $key->id, "USD");
                                                $PickupKHR = getTotalInPickupAmount($today, $key->id, "KHR");
                                                $PickFee   = getTotalFeePickup($today, $key->id);
                                                $resPi     = TotalAmountRevicePickupCustomer($PickupUSD, $PickupKHR, $PickFee, 4000);
                                                $PifinalUSD = $resPi[0];
                                                $PifinalKHR = $resPi[1];
                                               
                                                // 3. ធ្វើប្រមាណវិធីដក (Total Difference)
                                                $diffUSD = $finalUSD - $PifinalUSD;
                                                $diffKHR = $finalKHR - $PifinalKHR ;
                                            @endphp
                                            <li style="list-style-type: none;">ប្រាក់ទូទាត់ជាដុល្លារ ៖ @if(TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[0]<0)<span style="color:red"><span style="white-space: nowrap;font-weight:bold">$ </span> {{ number_format(TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[0],2) }} </span> @else <span style="white-space: nowrap;font-weight:bold">$ </span> {{ number_format(TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[0],2) }} @endif</li>
                                            <li style="list-style-type: none;">ប្រាក់ទូទាត់ជាខ្មែ ៖ {{ number_format(TotalAmountReviceToCustomer(getTotalInPOD(Date("Y-m-d"),$key->id,"USD"),getTotalInPOD(Date("Y-m-d"),$key->id,"KHR"),getTotalSevericeFee(Date("Y-m-d"),$key->id),4000)[1],0) }} <span style="white-space: nowrap;font-weight:bold">៛</span></li>
                                            <li style="list-style-type: none;">សេវាដឹកត្រូវទទួល ៖ <span style="white-space: nowrap;font-weight:bold">$ {{number_format(getTotalSevericeFee(Date("Y-m-d"),$key->id),2)}}</span></li>
                                            <!-- <li style="list-style-type: none;"><a href="{{$urlonlyUsd}}" style="color:#5298d1;" target="_blank">Pay Base USD </a> | <a href="{{ $urlusd }}" style="color:#5298d1;" target="_blank"> Pay USD</a> | <a href="{{$url}}" style="color:#5298d1;" target="_blank">Pay KHR</a></li> -->
                                            <input type="hidden" class="khrAmount" value="{{$khrAmount}}">
                                            <input type="hidden" class="usdAmount" value="{{$usdAmount}}">
                                            <input type="hidden" class="client_id" value="{{$key->id }}">
                                            <input type="hidden" class="diffUSD"  value="{{$diffUSD}}">
                                            <input type="hidden" class="diffKHR" value="{{$diffKHR}}">
                                            <?php ?>
                                            <input type="hidden" class="reference" value="{{$key->reference }}">
                                        </td>
                                
                                    <td style="white-space: nowrap;text-align:center;vertical-align: middle;">
                                        @if(getTotalCompletePackegeChecking(Date("Y-m-d"),$key->id)==0)
                                            <div class="form-group" style="margin-top:30px;">                     
                                                <label class="container" style="font-size: 14px;">
                                                     @if(Auth()->user()->eod_enable == 1)
                                                        <input type="checkbox" disabled readonly> Is Confrim
                                                    @else
                                                        <input type="checkbox" class="is_confrim @if(Auth()->user()->eod_enable == 1) isDisabled @endif" :id="{{ $key->id }}" :value="{{ $key->id }}" v-model="is_confrim" @change="check()" v-bind:checked="selected"> Is Confrim
                                                    @endif
                                                      
                                                    <span class="checkmark @if(Auth()->user()->eod_enable == 1) isDisabled @endif"></span>
                                                </label>  
                                            </div>
                                            
                                            <a href="{{ url('delivery/sendtotalagramCustomer/'.$key->id) }}" class="btn btn-primary btn-xs d-none"><i class="fab fa-telegram" style="color:#0088cc"></i>  Send To Telegram</a>
                                        @else
                                                មិនទាន់ធ្វើការទូទាត់ជាមួយអ្នកដឹក
                                        @endif
                                    </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                    <div class="row">
                        <div class="col-md-4">
                            <div>{{ trans_choice('core::general.page', 1) }} {{ $shop_list->currentPage() }}
                                {{ trans_choice('core::general.of', 1) }} {{ $shop_list->lastPage() }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-center">
                                {{ $shop_list->links() }}
                            </div>
                        </div>
                        <div class="col-md-4">

                        </div>
                    </div>
            </div>
                   
            </div>
      
       <form method="post" action="{{ url('payment/shopClearPayment') }}">
            <div class="modal fade" 
                id="confrim_approve_loan_modal" 
                data-backdrop="static" 
                data-keyboard="false">  
                {{ csrf_field() }}
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">
                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i> 
                                ធ្វើការទូទាត់ប្រាក់ជាមួយហាង
                            </h4>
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
                            <input type="hidden" id="khrAmount"  name="khrAmount" >
                            <input type="hidden" id="usdAmount"  name="usdAmount" >
                            <input type="hidden" id="client_id"  name="client_id" >
                            <input type="hidden" id="reference"  name="reference" >
                            <input type="hidden" id="diffUSD"    name="diffUSD">
                            <input type="hidden" id="diffKHR"    name="diffKHR">
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-default float-left"
                                data-dismiss="modal">
                                <i class="fa fa-window-close" aria-hidden="true"></i>
                                {{ trans_choice('core::general.close',1) }}
                            </button>
                            <button type="button"
                                class="btn btn-primary"                                   
                                :disabled='true'
                                id='is_show'
                                style="display:none"
                                >
                                <i class="fa fa-bookmark" aria-hidden="true"></i>
                                រក្សាទុក
                            </button>  

                            <button type="submit"
                                class="btn btn-primary"                                   
                                @click="is_loads(true)"
                                id="is_confrim" value=""
                                >
                                <i class="fa fa-bookmark" aria-hidden="true"></i>
                            រក្សាទុក
                            </button> 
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
                client_id: 0,
                allSelected: false,
                selectedRecords: [],
                client_id_all: [],
                is_confrim: [],
                khrAmount:[],
                usdAmount:[],
                diffUSD:[],
                diffKHR:[],
                clients:clients,
                is_load: false,
                client_id: parseInt("{{old('client_id',@$_GET['client_id'])}}"),   
                client_check: parseInt("{{old('client_check',@$_GET['client_id'])}}"),
                
            },
            methods: {
                is_loads(){
                    this.is_load = true;   
                    $("#is_confrim").hide(); 
                    $("#is_show").show();       
                    $("#is_close").hide();      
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
            const formatter = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'KHM',
                });

                $(".is_confrim").click(function(){
                    //Create an Array.
                    var selected = new Array();
                    var amount_KHR = new Array();
                    var amount_USD = new Array();
                    var client_id = new Array();
                    var reference = new Array();
                    var amount_diffUSD = new Array();
                    var amount_diffKHR = new Array();
                    //Reference the CheckBoxes and insert the checked CheckBox value in Array.
                    
                    $("#approval-payment-data input[type=checkbox]:checked").each(function () {
                        rowindex = $(this).closest('tr').index();
                        selected.push(this.value);
                        amount_KHR.push(parseFloat($('#approval-payment-data tbody tr:nth-child(' +(rowindex + 1) +') .khrAmount').val().replaceAll(",", "")));
                        amount_USD.push(parseFloat($('#approval-payment-data tbody tr:nth-child(' +(rowindex + 1) +') .usdAmount').val().replaceAll(",", "")));
                        client_id.push(parseFloat($('#approval-payment-data tbody tr:nth-child(' +(rowindex + 1) +') .client_id').val().replaceAll(",", "")));
                        reference.push(parseFloat($('#approval-payment-data tbody tr:nth-child(' +(rowindex + 1) +') .reference').val().replaceAll(",", "")));
                        amount_diffUSD.push(parseFloat($('#approval-payment-data tbody tr:nth-child(' +(rowindex + 1) +') .diffUSD').val().replaceAll(",", "")));
                        amount_diffKHR.push(parseFloat($('#approval-payment-data tbody tr:nth-child(' +(rowindex + 1) +') .diffKHR').val().replaceAll(",", "")));
                    });
                    
                    $('#khrAmount').val(amount_KHR); 
                    $('#usdAmount').val(amount_USD); 
                    $('#usdAmount').val(amount_USD); 
                    $('#client_id').val(client_id); 
                    $('#reference').val(reference); 
                    $('#diffUSD').val(amount_diffUSD);
                    $('#diffKHR').val(amount_diffKHR);
                    $('#confrim_approve_loan_modal').modal('show'); 
                // $('#savebtn').hide();
            });
        });
    </script>
    
@endsection
