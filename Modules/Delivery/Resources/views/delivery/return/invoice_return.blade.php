@extends('core::layouts.master')
@section('title')
អីវ៉ាន់ត្រឡប់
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
                    <h6>{{trans_choice('loan::general.collection_sheet',1)}}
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
                                    href="{{url('report')}}"><i class="fas fa-list"></i> ប្រតិបត្ដិការអីវ៉ាន់ត្រឡប់</a>
                        </li>
                        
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
                   <form method="get" action="{{ url('delivery/store_return') }}"> 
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
                                        វិក្កយបត្រ (អីវ៉ាន់ត្រឡប់)                 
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
                                            សាខា៖  <span style="font-style: italic;"></span>                
                                        </p>
                                        <p style="margin-top:-20px;text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី   ដល់ </p>                                                    
                                        
                                        <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                    </td>
                                </tr>          
                                            
                                <tr>
                                <td>  
                                {{csrf_field()}}
                                    <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold"> ឈ្មោះហាង៖ {{ $shop->first_name }} {{ $shop->last_name }}
                                    <input type="hidden" value="{{ $shop->id }}" name="client_id">
                                    </span></span>                                     
                                    <table style="width:100%">
                                        <tr style="background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ល.រ</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">កូដ</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ទីតាំង</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ទូរស័ព្ទអ្នកទទួល</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">កាលបរិច្ឆេទ</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">Amount</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">សេវាដឹក</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ស្ថានភាព</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">Reverse</th>
                                            <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ចំណាំ</th>
                                        </tr>
                                       
                                        <tbody> 
                                            
                                            <?php $i = 1;?>
                                            <tr v-for="(dataitem, index) in selected_data" v-bind:id="dataitem.id" style="white-space: nowrap;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <input v-bind:name="'client['+dataitem.id+']'" type="hidden"
                                                v-bind:value="dataitem.id" type="number" step="any">
                                                <input v-bind:name="'payment_id['+dataitem.id+']'" type="hidden"
                                                v-bind:value="dataitem.payment_details_id" type="number" step="any">

                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ index + 1 }}</td> 
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.delivery_number }}</td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.client }}</td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.zone_name }}</td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.destination_phone }}</td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.date}}</td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.cod}}
                                                @{{ dataitem.currency_id == 1 ? 'USD' : 'KHR' }}
                                                </td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">$ @{{dataitem.service_fee}}</td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                                        <span v-if="dataitem.status =='Dispatch'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.dispatch', 1)}}</span>
                                                        <span v-if="dataitem.status =='Booking'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.booking', 1)}}</span>
                                                        <span v-if="dataitem.status =='PickUp'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.pickUp', 1)}}</span>
                                                        <span v-if="dataitem.status =='active'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.active', 1)}}</span>
                                                        <span v-if="dataitem.status =='Delivery'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.delivery', 1)}}</span>
                                                        <span v-if="dataitem.status =='closed'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.closed', 1)}}</span>
                                                        <span v-if="dataitem.status =='Completed'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.completed', 1)}}</span>
                                                        <span v-if="dataitem.status =='Cancel'"
                                                            class="badge badge-warning">{{trans_choice('loan::general.cancel', 1)}}</span>
                                                </td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                                    <button class="btn btn-danger" type="button" v-on:click="remove_item" v-bind:data-id="index"  style=" padding: 0px 10px;" >Revere</button>
                                                </td>
                                                <td style="text-align:center;white-space: nowrap;border:1px solid;"></td>
                                            </tr>
                     
                                           
                                        </tbody>                                      
                                    </table>
                                </td>
                            </tr>   
                        </table>  
                        <div class="card-body">
                            <div class="row">
                                    <div class="col-sm-12 col-lg-12">
                                        <p><strong>Note</strong> : អីវ៉ាន់ត្រឡប់  </p><hr>
                                    </div>
                            </div>
                            <div class="row">
                                
                                <div class="form-group row">
                                    <div class="col-sm-12 control-label"></div>
                                    <div class="col-sm-12" style="padding-top: 25px">
                                        <?php $count = count($data); ?>
                                    <button class="btn btn-md btn-primary btn-square" @if($count <=0 ) disabled @endif type="submit"> @lang('message.save')</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        </div>
                    </form>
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
                selected_data:data_list,
                amount_comfirm_khr:0,
                amount_comfirm_usd:0,
                amount_comfirm_qrkhr:0,
                amount_comfirm_qrusd:0,
                amount_feepaid:0,
                amounttotalPaidKhr:0,
                amounttotalPaidUsd:0,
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
                    this.amountcheckFee = this.totalservicefee() - this.amounttotalPaidUsd;
                    if(this.amounttotalPaidUsd > 0) {
                            const difference = this.amounttotalPaidUsd - this.totalservicefee();
                            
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
