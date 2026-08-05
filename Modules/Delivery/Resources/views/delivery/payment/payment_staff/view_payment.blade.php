@extends('core::layouts.master')
@section('title')
បញ្ជាក់ការទូទាត់ជាមួយហាង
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជាក់ការទូទាត់ជាមួយហាង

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
                                for="delivery_officer_id">ឈ្មោះហាង៖</label>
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
        <form method="get" action="{{ url('delivery/payment/staff_confirm_payment') }}">  
        {{csrf_field()}}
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
                    </div>
                </div>
                <br/>
                    <div class="card-body p-2 table-responsive">
                        <table id="approval-payment-data" class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>  
                                    <th>
                                    <span>{{ trans_choice('core::general.id',1) }}</span>
                                    </th> 
                                    <th style="white-space: nowrap;">
                                        <span>Invoice Number</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.date',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>	ដឹកដោយ</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }} ($)</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }} (៛)</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>វិធីសាស្រ្តនៃការទូទាត់</span>
                                    </th>
                                    <th style="white-space: nowrap;"> </th>
                                    <th style="white-space: nowrap;">
                                        <span>ស្ថានភាព</span>
                                    </th>
                                    <th>{{ trans_choice('core::general.action',1) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                $i=1;
                            ?> 
                            @foreach($data as $key)
                        <tr>
                        <td style="text-align:center">
                            <span>{{ $i++ }}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->invoice_number}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->date}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->delivery_by}}</span>
                        </td>
                        <td style="width: 200px;">
                            <input type="text" readonly class="form-control" name="amount_confirmusd[]" value="{{number_format($key->amount_comfirm_usd,2)}}" />
                        </td>
                        <td style="width: 200px;">
                            <input type="text" readonly class="form-control" name="amount_confirmkhr[]" value="{{number_format($key->amount_comfirm_khr,0)}}" />
                        </td>
                        <td style="width: 200px;">
                            <div class="controls">
                                <select name="payment_methods[]" class="form-control select2 payment_methods" disabled style="">
                                        @foreach($paymentmethods as $k =>$v)
                                            <option value="{{ $v->id }}" @if($key->payment_method_id ==$v->id) selected  @endif>{{ $v->name_en }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                    <div class="col-md-12">
                                        @if($errors->first('payment_methods'))
                                        <span class="text-danger">{{$errors->first('payment_methods')}}</span>
                                    @endif
                            </div>
                        </td>
                        <td>
                            @if($key->status =='Pendding')
                            <span  class="badge">
                                    <label class="container" style="margin-right:-25px;">
                                    <input type="checkbox" :id="{{ $key->id }}" :value="{{ $key->id }}" v-model="client_check" name="client_check[]" @change="check()" v-bind:checked="selected">
                                        <span class="checkmark"></span>
                                    </label>
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($key->status =='Pendding')
                                <span
                                class="badge badge-warning">Pendding</span>
                            @else
                                <span
                                class="badge badge-success">Paid</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{url('delivery/payment/' . $key->id . '/detail_payment_pdf')}}" class="dropdown-item">
                                    <a href="{{url('delivery/payment/' . $key->id . '/detail_payment_staff')}}" class="dropdown-item">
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
                    <div class="p-2 d-none" style="text-align: right;">
                        <button type="submit" 
                                class="btn btn-primary" 
                                @click="is_loads(true)" 
                                id="is_confirm" 
                                aria-label="Save">
                            <i class="fa fa-bookmark" aria-hidden="true"></i> រក្សាទុក
                        </button>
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
                users:users,
                is_load: false,
                
            },
            methods: {

                check(){
                    client_check = this.client_check;                 
                }, 
                checkAll(){
                    this.client_check = [];
                    if (!this.allSelected) {
                        for (delivery in this.data) { 
                            this.client_check.push(this.data[delivery].id);
                            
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
