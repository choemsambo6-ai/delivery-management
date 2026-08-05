@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.loan',2) }}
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ចប់កញ្ចប់អីវ៉ាន់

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
        
        <div class="col-md-12">
            <form method="get" action="{{Request::url()}}" class="">
                <div class="row gy-4">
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
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control input-sm @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                    <div class="col-md-3">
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
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label"
                                for="client_id">ហាង៖</label>
                                <v-select label="names" :options="clients"
                                    :reduce="client => client.id"                                       
                                    v-model="client_id"
                                >
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('client_id') is-invalid @enderror"
                                            v-bind="attributes"   
                                            ref="client_id"                                             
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
                            <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}</button>
                        </div>    
                    </div>

                   
                    
                </div>
            </form>
        </div>  
        <form method="post" action="{{ url('delivery/store_assigndelivery') }}">     
            <div class="card">
                <div class="card-header">
                    <div class="row gy-4">         
                        <div class="col-md-1">   
                            <div class="form-group" style="margin-top:30px;">                     
                                <label class="container">
                                    <input type="checkbox" v-model="allSelected" @click="checkAll()"> All
                                    <span class="checkmark"></span>
                                </label>  
                            </div>                                
                        </div>  
                        
                        
                        <input type="hidden" v-model="delivery_id_all" name="delivery_id_all">
                        <div class="col-md-2" v-if="delivery_id_all==''" style="margin-top:30px;">                        
                            <div class="form-group">  
                                <button type="button" class="btn bg-olive btn-sm btn-flat"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm Complete</button>
                            <!-- <a href="{{Request::url()}}" class="btn btn-sm btn-danger pull-flat"><i class="fa fa-window-restore" aria-hidden="true"></i> Reject</a> -->
                            </div>  
                        </div> 
                        <div class="col-md-2" v-if="delivery_id_all!=''" style="margin-top:30px;">
                            <a href="#" class="btn bg-olive btn-sm btn-flat" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm Completed</a>
                        </div>    
                        <div class="col-md-4 btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                                data-toggle="dropdown" style="margin-top:25px;">
                                    ចំនួនត្រូវបង្ហាញ
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span>Show</span></a>
                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>10])}}"
                                    class="dropdown-item {{request('per_page')==10?'active':''}}">
                                        10
                                    </a>
                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>20])}}"
                                    class="dropdown-item {{(request('per_page')==20||!request('per_page'))?'active':''}}">
                                        20
                                    </a>
                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>50])}}"
                                    class="dropdown-item {{request('per_page')==50?'active':''}}">50</a>

                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>100])}}"
                                    class="dropdown-item {{request('per_page')==100?'active':''}}">100</a>

                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>200])}}"
                                    class="dropdown-item {{request('per_page')==200?'active':''}}">200</a>

                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>500])}}"
                                    class="dropdown-item {{request('per_page')==500?'active':''}}">500</a>

                                    <a href="{{request()->fullUrlWithQuery(['per_page'=>1000])}}"
                                    class="dropdown-item {{request('per_page')==1000?'active':''}}">1000</a>
                                    <a class="dropdown-item">Order</a>
                                    <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'asc'])}}"
                                    class="dropdown-item {{(request('order_by_dir')=='asc'||!request('order_by_dir'))?'active':''}}">
                                        ASC
                                    </a>
                                    <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'desc'])}}"
                                    class="dropdown-item {{request('order_by_dir')=='desc'?'active':''}}">
                                        DESC
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div  class="col-md-4" style="margin-top:30px;font-style: italic;font-size:10px;color:red">
                            ដំណោះស្រាយប្រតិបត្ដិការមានបញ្ហា៖
                             * ត្រូវធ្វើការ ត្រួតពិនិត្យមើលទឹកប្រាក់ អោយត្រឹមត្រូវមុនពេលធ្វើការ ចុចបញ្ចប់កញ្ចប់អីវ់ាន់។
                        </div>     
                    </div>
                </div>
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
                                        <span>ជ្រើសរើស</span>
                                    </th>                       
                                    <th style="white-space: nowrap;">
                                    <span>Delivery Number</span>
                                    </th>
                                    
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.date',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;width:100px">
                                        <span>{{ trans_choice('client::general.client',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.zone',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>លេខអ្នកទទួល</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.delivery_by',1) }}</span>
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
                                    <td style="">
                                    
                                        <label class="container" style="margin-right:-25px;">
                                        <input type="checkbox" :id="{{ $key->id }}" :value="{{ $key->id }}" v-model="delivery_id_all" @change="check()" v-bind:checked="selected">
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>   
                            
                                    <td>
                            <span style="white-space: nowrap;">{{$key->delivery_number}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->date}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->client}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->zone_name}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->destination_phone}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->cod}} @if($key->currency_id==1) (KHR) @else  (USD)  @endif</span>
                        </td>
                        <td>
                            @if(!empty($key->delivery_officer_id))
                                <span style="white-space: nowrap;">{{$key->delivery_by }}</span>
                            @else
                                <span  class="badge badge-info"  style="white-space: nowrap;">មិនទាន់ធ្វើការ assign អ្នកដឹក</span>
                            @endif
                        </td>
                        <td>
                            @if($key->status == 'Dispatch')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.dispatch', 1)}}</span>
                            @endif
                            @if($key->status == 'Booking')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.booking', 1)}}</span>
                            @endif
                            @if($key->status == 'PickUp')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.pickUp', 1)}}</span>
                            @endif
   
                            @if($key->status == 'active')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.active', 1)}}</span>
                            @endif
                            @if($key->status == 'Delivery')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.delivery', 1)}}</span>
                            @endif
                            @if($key->status == 'closed')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.closed', 1)}}</span>
                            @endif
                            @if($key->status == 'Completed')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.completed', 1)}}</span>
                            @endif
                            @if($key->status == 'Cancel')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.cancel', 1)}}</span>
                            @endif
                            @if($key->status == 'Return')
                            <span
                                class="badge badge-warning">{{trans_choice('loan::general.return', 1)}}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{url('loan/' . $key->id . '/show')}}" class="dropdown-item">
                                        <i class="far fa-eye"></i>
                                        <span>{{trans_choice('core::general.detail',2)}}</span>
                                    </a>
                                    <a href="#" data-toggle="modal" data-target="#change_delivery_officer_modal"
                                            class="dropdown-item">
                                            <i class="far fa-eye"></i>
                                            <span>Assign Delivery</span>
                                    </a>
                                    <!-- <a data-hint="Print Invoice"  data-toggle="modal" data-target="" class="dropdown-item" href="'.route('delivery.qrcode',$DeliveryModel->id).'?sid= 2""><i class="fa fa-print "></i>បោះពុម្ព</a> -->
                                    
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
                                    <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Comfirm Complete</h4>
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
        </from>
      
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
                client_id:0,
                data:data,
                allSelected: false,
                selectedRecords: [],
                delivery_id_all: [],
                users:users,
                clients:clients,
                is_load: false,
                // delivery_officer_id: parseInt("{{old('delivery_officer_id',@$_GET['delivery_officer_id'])}}"),
                // client_id: parseInt("{{old('client_id',@$_GET['client_id'])}}"),  
                   
                 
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
