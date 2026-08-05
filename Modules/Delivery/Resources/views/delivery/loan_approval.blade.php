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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> អនុម័តកុងត្រាថ្មី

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
        <form method="post" action="{{ url('loan/approval_loanAll') }}">
            {{csrf_field()}}
            <div class="card">
                <div class="card-header">
                    <div class="row gy-4">
                        <div class="col-md-1">                        
                            <label class="container">
                                <input type="checkbox" v-model="allSelected" @click="checkAll()"> All
                                <span class="checkmark"></span>
                            </label>                                  
                        </div>   
                        <input type="hidden" v-model="loan_id_all" name="loan_id_all">
                        <div class="col-md-4" v-if="loan_id_all==''">                        
                           
                            <button type="button" class="btn bg-olive btn-sm btn-flat"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm Approval</button>
                            <!-- <a href="{{Request::url()}}" class="btn btn-sm btn-danger pull-flat"><i class="fa fa-window-restore" aria-hidden="true"></i> Reject</a> -->
                        </div> 
                        <div class="col-md-4" v-if="loan_id_all!=''">
                            <a href="#" class="btn bg-olive btn-sm btn-flat" data-toggle="modal" data-target="#confrim_approve_loan_modal"><i class="fa fa-window-restore" aria-hidden="true"></i> Confirm Approval</a>
                        </div>         
                    </div>
                </div>
                <br/>
                <div class="card-body p-2 table-responsive">
                    <table id="loan-approval-data" class="table table-striped table-condensed table-hover">
                        <thead>
                        <tr>   
                            <th style="text-align:center">                                             
                                ល.រ
                            </th>                    
                            <th style="text-align:center">                                             
                                ជ្រើសរើស
                            </th>
                            <th style="white-space: nowrap;">
                                <a href="{{table_order_link('loan_officer')}}">
                                    <span>{{ trans_choice('loan::general.loan_officer',1) }}</span>
                                </a>
                            </th>
                            <th style="white-space: nowrap;">
                                <a href="{{table_order_link('client')}}">
                                    <span>{{ trans_choice('client::general.client',1) }}</span>
                                </a>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>កូដអតិថិជន</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>ភូមិ</span>
                            </th>
            
                            <th style="white-space: nowrap;">
                                <a href="{{table_order_link('amount')}}">
                                    <span>{{ trans_choice('core::general.amount',1) }}</span>
                                </a>
                            </th>                      
                            <th style="white-space: nowrap;">
                                <a href="{{table_order_link('loan_product')}}">
                                    <span>{{ trans_choice('loan::general.product',1) }}</span>
                                </a>
                            </th>
                            <th style="white-space: nowrap;">
                                <a href="{{table_order_link('status')}}">
                                    <span>{{ trans_choice('loan::general.status',1) }}</span>
                                </a>
                            </th>
                            <th>{{ trans_choice('core::general.action',1) }}</th>
                        </tr>
                        </thead>
                        <?php 
                            $i=1;
                        ?>
                        <tbody>                   
                       
                        @foreach($data as $key)
                            <tr>
                                <td style="text-align:center">{{$i++}}</td>
                                <td style="text-align:center">
                                    <label class="container" style="margin-right:-25px;">
                                    <input type="checkbox" :id="{{ $key->id }}" :value="{{ $key->id }}" v-model="loan_id_all" @change="check()" v-bind:checked="selected">
                                        <span class="checkmark"></span>
                                    </label>
                                </td>                    
                                <td style="white-space: nowrap;">
                                    <a href="{{url('user/'.$key->loan_officer_id.'/show')}}">
                                        <span style="white-space: nowrap;">{{$key->loan_officer}}</span>
                                    </a>
                                </td>  
                                                         
                                <td style="white-space: nowrap;">
                                    <a href="{{url('client/'.$key->client_id.'/show')}}">
                                        <span>{{$key->client}}</span> @if($key->client_coborrower) និង <span> {{ ucwords($key->client_coborrower) }}</span>@endif
                                    </a> 
                                </td>
                                <td>
                                    {{ $key->client_code }}
                                </td>                            
                                <td style="white-space: nowrap;">
                                    <span>{{$key->villages_name}}</span>
                                </td>                          
                                <td>
                                    {{ number_format($key->applied_amount,0) }}
                                </td>                           
                                <td style="font-size:9px;">
                                    <span>{{$key->loan_product}}</span>
                                </td>
                                <td>
                                    @if($key->status == 'pending')
                                        <span class="badge badge-warning">{{trans_choice('loan::general.pending_approval', 1)}}</span>
                                    @endif
                                    @if($key->status == 'submitted')
                                        <span class="badge badge-warning">{{trans_choice('loan::general.pending_approval', 1)}}</span>
                                    @endif
                                    @if($key->status == 'overpaid')
                                        <span class="badge badge-warning">{{trans_choice('loan::general.overpaid', 1)}}</span>
                                    @endif
                                    @if($key->status == 'approved')
                                        <span class="badge badge-warning">{{trans_choice('loan::general.awaiting_disbursement', 1)}}</span>
                                    @endif
                                    @if($key->status == 'active')
                                        <span class="badge badge-info">{{trans_choice('loan::general.active', 1)}}</span>
                                    @endif
                                    @if($key->status == 'rejected')
                                        <span class="badge badge-danger">{{trans_choice('loan::general.rejected', 1)}}</span>
                                    @endif
                                    @if($key->status == 'withdrawn')
                                        <span class="badge badge-danger">{{trans_choice('loan::general.withdrawn', 1)}}</span>
                                    @endif
                                    @if($key->status == 'written_off')
                                        <span class="badge badge-danger">{{trans_choice('loan::general.written_off', 1)}}</span>
                                    @endif
                                    @if($key->status == 'closed')
                                        <span class="badge badge-success">{{trans_choice('loan::general.closed', 1)}}</span>
                                    @endif
                                    @if($key->status == 'pending_reschedule')
                                        <span class="badge badge-warning">{{trans_choice('loan::general.pending_reschedule', 1)}}</span>
                                    @endif
                                    @if($key->status == 'rescheduled')
                                        <span class="badge badge-info">{{trans_choice('loan::general.rescheduled', 1)}}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>                                   
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="{{url('loan/' . $key->id . '/show')}}" class="dropdown-item">
                                                <i class="far fa-eye"></i>
                                                <span>View</span>
                                            </a>                                          
                                            <a href="#" @click="getLoanIdApproval({{ $key->id }},{{$key->applied_amount}})" class="dropdown-item" data-toggle="modal" data-target="#approve_loan_modal"> 
                                            
                                            <i class="fas fa-check"></i>
                                                {{ trans_choice('loan::general.approve',1) }}
                                            </a>  
                                            <a href="#" @click="getLoanIdReject({{ $key->id }})" class="dropdown-item" data-toggle="modal" data-target="#reject_loan_modal">
                                                <i class="fas fa-times"></i>
                                                <span>Reject</span>
                                            </a>                                                           
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            
            </div>
            <div class="modal fade" id="confrim_approve_loan_modal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> អនុម័តព័ត៌មានកម្ចី</h4>
                            <button type="button" class="close" data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        
                            <div class="modal-body" style="text-align:center">   
                                <div class="swal2-icon-content"></div>                        
                                <h6>តើលោកអ្នកប្រាកដទេ មុនពេលអនុម័តកម្ចី?</h6>
                            </div>
                            <div class="modal-footer">
                                <button type="button"
                                    class="btn btn-default float-left"
                                    data-dismiss="modal">
                                    <i class="fa fa-window-close" aria-hidden="true"></i>
                                    {{ trans_choice('core::general.close',1) }}
                                </button>
                                <button type="submit"
                                    class="btn btn-primary">
                                    <i class="fa fa-bookmark" aria-hidden="true"></i>
                                    Approval </button>
                            </div>
                    
                    </div>
                </div>
            </div>
        </form>
       

        <div class="modal fade" id="approve_loan_modal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ trans_choice('loan::general.approve',1) }} {{ trans_choice('loan::general.loan',1) }}</h4>
                        <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <form method="get"
                            action="{{ url('loan/approve_loans') }}">
                        {{csrf_field()}}
                        <div class="modal-body">
                            <input type="hidden" name="loan_id" v-model="loan_id">
                            <div class="form-group">
                                <label for="approved_on_date"
                                        class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                <flat-pickr
                                        class="form-control  @error('approved_on_date') is-invalid @enderror"
                                        name="approved_on_date"
                                        value="{{date("Y-m-d")}}"
                                        id="approved_on_date" required>
                                </flat-pickr>
                            </div>
                            <div class="form-group">
                                <label for="approved_amount"
                                        class="control-label">{{ trans_choice('core::general.amount',1) }}</label>
                                <input type="number" name="approved_amount"
                                        class="form-control numeric"
                                        v-model="approved_amount"
                                        required=""
                                        id="approved_amount">
                            </div>
                            <div class="form-group">
                                <label for="approved_notes"
                                    class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                <textarea name="approved_notes"
                                    class="form-control"
                                    id="approved_notes"
                                    rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-default float-left"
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
        <div class="modal fade" id="reject_loan_modal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ trans_choice('loan::general.reject',1) }} {{ trans_choice('loan::general.loan',1) }}</h4>
                        <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">×</span></button>
                    </div>
                    <form method="get"
                            action="{{ url('loan/reject_loans') }}">
                        {{csrf_field()}}
                        <div class="modal-body">  
                            <input type="hidden" name="loan_id" v-model="loan_id">                                                                                                                                                                                                                                           
                            <div class="form-group">
                                <label for="rejected_notes"
                                    class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                <textarea name="rejected_notes"
                                    class="form-control"
                                    id="rejected_notes"
                                    rows="3">
                                </textarea>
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
            },
            methods: {
                check(){
                    loan_id_all = this.loan_id_all;                    
                }, 
                checkAll(){
                    this.loan_id_all = [];
                    if (!this.allSelected) {
                        for (loans in this.data) {     
                            this.loan_id_all.push(this.data[loans].id);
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
            },
            created() {
                this.allSelected = false;
            },
            computed: {
                selected(){
                    return true;
                },                
            }
        })
    </script>
    <script>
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
