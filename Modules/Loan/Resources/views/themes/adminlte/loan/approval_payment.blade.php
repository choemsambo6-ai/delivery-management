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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ចាត់តាំងអ្នកដឹក 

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
                    <div class="col-md-8" >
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
        <form method="post" action="{{ url('loan/approval_repaymentAll') }}">     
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
                        <input type="hidden" v-model="loan_id_all" name="loan_id_all">
                        <div class="col-md-2" v-if="loan_id_all==''" style="margin-top:30px;">                        
                            <div class="form-group">  
                                <button type="button" class="btn bg-olive btn-sm btn-flat"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm Approval</button>
                            <!-- <a href="{{Request::url()}}" class="btn btn-sm btn-danger pull-flat"><i class="fa fa-window-restore" aria-hidden="true"></i> Reject</a> -->
                            </div>  
                        </div> 
                        <div class="col-md-2" v-if="loan_id_all!=''" style="margin-top:30px;">
                            <a href="#" class="btn bg-olive btn-sm btn-flat" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm Approval</a>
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
                             * ត្រូវធ្វើការ Reverse ប្រតិបត្ដិការដែលបានបង់ប្រាក់រួច ធ្វើការ Post ចូលម្ដងទៀត។
                        </div>     
                    </div>
                </div>
                <br/>

                    {{csrf_field()}}
                    <div class="card-body p-2 table-responsive">
                      
                        <table id="approval-payment-data" class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>                            
                                    <th style="text-align:center">ល.រ</th>
                                    <th style="text-align:center">ជ្រើសរើស</th>
                                    
                                    <th>
                                        <a href="{{table_order_link('date')}}">
                                            {{ trans_choice('core::general.date',1) }}
                                        </a>
                                    </th>
                                
                                    <th style="text-align:center">
                                        អ្នកធ្វើប្រតិបត្ដិការ
                                    </th>
                                    <th>
                                    ប្រមូលដោយ
                                    </th>
                                    <th>
                                        អតិថិជន
                                    </th>
                                    <th>
                                        រូបិយប័ណ្ណ
                                    </th>
                                    <th>
                                        ប្រាក់បានបង់
                                    </th>      
                                    
                                    <th>@lang('general.action')</th>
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
                                    <td style="text-align:center">
                                    <!-- @if($key->is_missTran==0)
                                    <span class="text-warning">ប្រតិបត្ដិការមានបញ្ហា</span>
                                    @else
                                        
                                    @endif -->
                                        <label class="container" style="margin-right:-25px;">
                                        <input type="checkbox" :id="{{ $key->loan_id }}" :value="{{ $key->loan_id }}" v-model="loan_id_all" @change="check()" v-bind:checked="selected">
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>   
                                
                                    <td class="">
                                        <span>{{ date('d-m-Y', strtotime($key->collect_date)) }}</span>
                                        <br/><span class="badge badge-info">Time {{ date("h:i:sa",strtotime($key->created_at)) }} </span>
                                    </td>
                                    
                                    <td style="text-align:center">
                                        <span>{{$key->created_by}}</span>
                                        
                                    </td>
                                    <td class="">
                                        <span>{{$key->collected_by}}</span>
                                    </td>
                                    <td class="">
                                        <span>
                                            <a href="{{table_order_link('transaction_number')}}">
                                            {{ $key->client_name }}
                                            </a>
                                        </span>
                                        <br/>
                                        @if($key->reversed=='2')
                                            <span class="badge badge-warning">Waiting Approval</span>
                                        @elseif($key->reversed=='1')
                                            <span class="badge badge-danger">Rejected</span>
                                        @else
                                            <span class="badge badge-info">Approved</span>
                                        @endif
                                    </td> 
                                    <td class="">
                                        @if($key->currency_id==1)
                                            USD
                                            <?php 
                                                $total_usd=$total_usd+$key->amount_usd;
                                            ?>
                                        @else
                                            <?php 
                                                $total_khr=$total_khr+$key->amount_khr;
                                            ?>
                                            KHR
                                        @endif
                                    </td> 
                                    <td class="">
                                        
                                        <span>{{ number_format($key->amount,2) }}</span>
                                    </td>                                                   
                                    <input type="hidden" value="{{$key->unpost_transaction}}" name="unpost_transaction[]">
                                    <td>
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-default dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                @if($key->status!="approved" && $key->status!="rejected")
                                                    @if($key->is_missTran>0)
                                                    <a href="{{url('accounting/journal_entry/' . $key->transaction_number . '/show')}}"
                                                        class="dropdown-item">
                                                        <i class="far fa-eye"></i>
                                                        <span>@lang('general.detail')</span>
                                                    </a>
                                                    
                                                    <a href="{{url('loan/'.$key->loan_id.'/approval_repayment/'.$key->unpost_transaction)}}" class="dropdown-item confirm">
                                                        <i class="fas fa-check"></i>
                                                        <span>អនុម័ត</span>
                                                    </a>     
                                                    <a href="{{url('loan/'.$key->loan_id.'/reject_repayment/'.$key->unpost_transaction)}}" class="dropdown-item confirm">
                                                        <i class="fas fa-times"></i>
                                                        <span>បដិសេដ</span>
                                                    </a>   
                                                    @else
                                                    <a href="{{url('loan/' . $key->loan_id . '/show')}}" class="dropdown-item">
                                                        <i class="far fa-eye"></i>
                                                        <span>{{trans_choice('core::general.detail',2)}}</span>
                                                    </a>
                                                    @endif                                                        
                                                @else                                   
                                                @endif                                 
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                            
                                <td colspan="6" style="text-align:right">
                                    សរុបទឹកប្រាក់ (KHR): {{ number_format($total_khr,2) }}
                                </td>
                                <td colspan="2" style="text-align:left">
                                    សរុបទឹកប្រាក់ (USD): {{ number_format($total_usd,2) }}
                                </td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="confrim_approve_loan_modal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> អនុម័តពត៌មានសង់ប្រាក់</h4>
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
                loan_id: 0,
                data:data,
                allSelected: false,
                selectedRecords: [],
                loan_id_all: [],
                users:users,
                is_load: false,
                delivery_officer_id: parseInt("{{old('delivery_officer_id',@$_GET['delivery_officer_id'])}}"),   
            },
            
            methods: {
                check(){
                    loan_id_all = this.loan_id_all;                    
                }, 
                checkAll(){
                    this.loan_id_all = [];
                    if (!this.allSelected) {
                        for (loans in this.data.data) { 
                            this.loan_id_all.push(this.data.data[loans].loan_id);
                        }                        
                    }
                },
                getLoanIdApproval(loan_id,approved_amount){
                    this.approved_amount = approved_amount;
                    this.loan_id = loan_id;
                },
                getLoanIdReject(loan_id){
                    this.loan_id = loan_id;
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
