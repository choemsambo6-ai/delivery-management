@extends('core::layouts.master')
@section('title')
{{ trans_choice('loan::general.view',2)}}{{ trans_choice('loan::general.payment',2) }}{{ trans_choice('loan::general.with_shop',2)}}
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
    height: 25px;
    width: 25px;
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ចាត់តាំងការដឹក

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
        
        <div class="col-md-4">
            <form method="get" action="{{Request::url()}}" class="">
                <div class="row gy-4">
                    <div class="col-md-8">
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
                    
                    <div class="col-md-4">
                        <div class="form-group">                                
                            <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}</button>
                        </div>    
                    </div>
                    
                </div>
            </form>
        </div>  
            <div class="card">
                <br/>
                    {{csrf_field()}}
                    <div class="card-body p-2 table-responsive">
                        <table id="approval-payment-data" class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>  
                                    <th>
                                    <span>{{ trans_choice('core::general.id',1) }}</span>
                                    </th> 
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.date',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>ហាង</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>សេវាដឹក ($)</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }} ($)</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }} (៛)</span>
                                    </th>
                                   
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.status',1) }}</span>
                                    </th>
                                    <th>{{ trans_choice('core::general.action',1) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                    $total_usd = 0;
                                    $total_khr = 0;
                                    $i=1;
                                ?>

               
                            @foreach($data as $key)
                            <tr>
                                <td style="text-align:center">
                                    <span>{{ $i++ }}</span>
                                </td>
                                <td>
                                    <span style="white-space: nowrap;">{{$key->date}}</span>
                                </td>
                                <td>
                                    <span style="white-space: nowrap;">{{$key->client}}</span>
                                </td>
                                <td>
                                    <span style="white-space: nowrap;">{{number_format($key->total_service_fee,2)}}</span>
                                </td>
                                <td>
                                    <span style="white-space: nowrap;">{{number_format($key->amount_comfirm_usd,2)}}</span>
                                </td>
                                <td>
                                    <span style="white-space: nowrap;">{{number_format($key->amount_comfirm_khr,0)}}</span>
                                </td>
                                <td>
                                <span  class="badge badge-success">
                                @if($key->shop_status == 'pendding')
                                        <span>pendding</span>
                                    @elseif($key->shop_status == 'paid')
                                        <span>paid</span>
                                    @else
                                        <span>unknown status</span>
                                    @endif
                                </span>
                                </td>
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{url('delivery/payment/' . $key->id . '/detail_payment_shop')}}" class="dropdown-item">
                                            <i class="far fa-eye"></i>
                                            <span>{{trans_choice('core::general.detail',2)}}</span>
                                        </a>
                                        <a href=" {{url('delivery/' . $key->id . '/printQrcode')}}?sid=2" data-toggle="modal" data-target="" class="dropdown-item">
                                            <i class="fas fa-print"></i>
                                            <span>បោះពុម្ព</span>
                                        </a>
                                            @if(($key->status=='submitted'||$key->status=='pending') &&
                                            Auth::user()->can('loan.loans.edit'))
                                        <a href="{{url('loan/' . $key->id . '/edit')}}" class="dropdown-item">
                                            <i class="far fa-edit"></i>
                                            <span>{{trans_choice('core::general.edit',1)}}</span>
                                        </a>
                                        @endif
                                        <div class="divider"></div>
                                        @if(($key->status=='submitted'||$key->status=='pending') &&
                                        Auth::user()->can('loan.loans.destroy'))
                                        <a href="{{url('loan/' . $key->id . '/destroy')}}" class="dropdown-item confirm">
                                            <i class="fas fa-trash"></i>
                                            <span>{{trans_choice('core::general.delete',1)}}</span>
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                     @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="confrim_approve_loan_modal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Assign អ្នកដឹក</h4>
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
                                        <button type="button"
                                            class="btn btn-primary"                                   
                                            :disabled='true'
                                            id='is_show'
                                            style="display:none"
                                            >
                                            <i class="fa fa-bookmark" aria-hidden="true"></i>
                                            Approval
                                        </button>  

                                        <button type="submit"
                                            class="btn btn-primary"                                   
                                            @click="is_loads(true)"
                                            id="is_confrim"
                                            >
                                            <i class="fa fa-bookmark" aria-hidden="true"></i>
                                            Approval
                                        </button> 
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
                selected_data:data_list,
                amount_comfirm_khr:0,
                amount_comfirm_usd:0,
                amount_comfirm_qrkhr:0,
                amount_comfirm_qrusd:0,
                amount_feepaid:0,
                amounttotalPaidKhr:0,
                amounttotalPaidUsd:1,
                amountcheckFee:0,
                branch_id:parseInt("{{old('branch_id',@$branch_id)}}"),
            },methods: {   
                remove_item(event) {
                    var id = event.currentTarget.getAttribute('data-id');
                    this.selected_data.splice(id, 1);
                    //charges.push(original_charges[id]);
                },
                totalamountkh(){
                        return this.selected_data.reduce( (acc, item) => {
                            return acc + parseFloat(item.amount_khrs)
                    }, 0);
                },
               
                totalamountus(){
                        return this.selected_data.reduce( (acc, item) => {
                            return acc + parseFloat(item.amount_usds)
                    }, 0);
                },
               
                totalqrbankkh(){
                        return this.selected_data.reduce( (acc, item) => {
                            return acc + parseFloat(item.qrbank_khrs)
                    }, 0);
                },

                totalservicefee(){
                    const totalfee = this.selected_data.reduce((acc, item) => {
                    return acc + parseFloat(item.service_fees || 0); 
                }, 0);
                    const roundedTotal = parseFloat(totalfee.toFixed(2));
                    return this.formatNumber(roundedTotal);
                },
                totalqrbankus(){
                    let totalPaidKhr = 0;
                    let totalPaidUsd = 0;
                        return this.selected_data.reduce( (accs, items) => {
                            if(items.payment_type_id==1  || items.payment_type_id==4 || items.payment_type_id==3 ){
                                totalPaidKhr += parseFloat(items.amount_khrs) + parseFloat(items.qrbank_khrs);
                                totalPaidUsd += parseFloat(items.qrbank_usds) + parseFloat(items.amount_usds);
                            }
                            this.amounttotalPaidKhr = this.formatNumber(totalPaidKhr);
                            this.amounttotalPaidUsd = this.formatNumber(totalPaidUsd);
                            return accs + parseFloat(items.qrbank_usds)
                    }, 0);
                },

                totalAmountUSD() {
                    if (this.amounttotalPaidUsd > 0) {
                            const difference = this.amounttotalPaidUsd - this.totalservicefee();
                            this.amountcheckFee = this.totalservicefee() - this.amounttotalPaidUsd;
                            if(difference <= 0){
                                return 0;  
                            }
                            return this.formatNumber(difference);
                        } 
                    },
                totalAmountKHR() {
                        if(this.amountcheckFee > 0) {
                            return this.formatNumber(this.amounttotalPaidKhr - (this.amountcheckFee * 4000));
                        }else{
                            return this.formatNumber(this.amounttotalPaidKhr);
                        }
                    },
                formatNumber(value) {
                        return Math.abs(value).toFixed(2);
                    },

                //count total success
                countindex: {
                    remove_item(index) {
                        this.selected_data.splice(index, 1); 
                    }
                },

            },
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
