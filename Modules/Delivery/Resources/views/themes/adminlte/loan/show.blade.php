@extends('core::layouts.master')
@section('title')
    ព័ត៌មានឥណទានអំលិត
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
                
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('loan')}}"><i class="fas fa-info"></i> ព័ត៌មានកិច្ចសន្យា</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ព័ត៌មានកិច្ចសន្យាលំអិត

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
        <div class="row">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-body">
                        <h5 class="card-title">{{$loan->loan_product->name}}(#{{$loan->id}})</h5>
                        <br/>
                        <br/>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="float-right btn-group">
                                    @if($loan->status=='submitted' ||$loan->status=='pending')
                                        @can('loan.loans.approve_loan')
                                            <a href="#" data-toggle="modal" data-target="#approve_loan_modal"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                        class="fas fa-check"></i>
                                                {{ trans_choice('loan::general.approve',1) }}
                                            </a>
                                            <a href="#" data-toggle="modal" data-target="#reject_loan_modal"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-times"></i>
                                                {{ trans_choice('loan::general.reject',1) }}
                                            </a>
                                            <!-- <a href="#" data-toggle="modal" data-target="#withdraw_loan_modal"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-times"></i>
                                                {{ trans_choice('loan::general.withdraw',1) }}
                                            </a> -->
                                        @endcan
                                        @can('loan.loans.edit')
                                            <a href="{{url('loan/'.$loan->id.'/edit')}}"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                <i class="fa fa-edit"></i>
                                                {{ trans_choice('core::general.edit',1) }}
                                            </a>
                                        @endcan
                                        @can('loan.loans.approve_loan')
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
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/approve_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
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
                                                                           value="{{$loan->applied_amount}}"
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
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/reject_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="rejected_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="rejected_notes"
                                                                              class="form-control"
                                                                              id="rejected_notes"
                                                                              rows="3" required=""></textarea>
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
                                            <div class="modal fade" id="withdraw_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">{{ trans_choice('loan::general.withdraw',1) }} {{ trans_choice('loan::general.loan',1) }}</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/withdraw_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="withdrawn_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="withdrawn_notes"
                                                                              class="form-control"
                                                                              id="withdrawn_notes" rows="3"
                                                                              required=""></textarea>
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
                                        @endcan
                                    @endif
                                    
                                    @if($loan->status=='active')
                                        @can('loan.loans.transactions.create')
                                            <a href="{{url('loan/'.$loan->id.'/repayment/create')}}"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-dollar-sign"></i>
                                               Make Repayment
                                            </a>
                                        @endcan
                                        
                                        @can('loan.loans.disburse_loan')
                                            <?php $is_hastransaction = DB::select("select GetLoanHasPaidNotAllowUndoDisburment($loan->id) as is_hastransaction");
                                               
                                            ?>                
                                            <!-- <a href="{{url('loan/'.$loan->id.'/undo_disbursement')}}"
                                               class="btn btn-primary confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fa fa-undo"></i>
                                               Undo Disbursement
                                            </a> -->
                                            @if($is_hastransaction[0]->is_hastransaction==0)
                                            <a href="{{url('loan/'.$loan->id.'/undo_disbursement')}}"
                                               class="btn btn-primary confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fa fa-undo"></i>
                                               Undo Contract
                                            </a>

                                            @else  
                                                <a                                                
                                                class="btn btn-primary" data-toggle="tooltip" data-placement="left" title="ប្រសិនបើលោកអ្នកចង់ធ្វើការ Undo សូមធ្វើការ Reverse ជាមុនសិន"
                                                id="isDisabled"><i class="fa fa-undo"></i>
                                                    Disabled Undo Contract
                                                </a>                                               
                                            @endif
                                        @endcan
                                        @can('loan.loans.edit')
                                            <a href="#" data-toggle="modal" data-target="#change_loan_officer_modal"
                                               class="btn btn-primary">
                                              Change loan officer
                                            </a>
                                        @endcan
                                        <!-- @can('loan.loans.charges.create')
                                            <a href="{{url('loan/'.$loan->id.'/charge/create')}}"
                                               class="btn btn-primary"><i
                                                        class="fa fa-plus"></i>
                                                        Add Charge
                                            </a>
                                        @endcan -->
                                        @can('loan.loans.transactions.edit')
                                            <a href="#" data-toggle="modal" data-target="#waive_interest_modal"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                {{ trans_choice('loan::general.waive',1) }} Interest
                                            </a>
                                        @endcan

                                        @can('loan.loans.write_off_loan')
                                            <a href="#" data-toggle="modal" data-target="#write_off_loan_modal"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                {{ trans_choice('loan::general.write_off',1) }} Loan
                                            </a>
                                        @endcan
                                        <!-- @can('loan.loans.reschedule_loan')
                                            <a href="#" data-toggle="modal" data-target="#reschedule_loan_modal"
                                               class="btn btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                {{ trans_choice('loan::general.reschedule',1) }} Loan
                                            </a>
                                        @endcan -->
                                        @if($loan->restructure_status=='active')
                                            @can('loan.loans.reschedule_loan')
                                                <a href="{{url('loan/restructure/'.$loan->id.'/undo_restructure')}}"
                                                class="btn btn-primary confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fa fa-undo"></i>
                                                Undo Restructure
                                                </a>                                                
                                            @endcan
                                        @else
                                            @can('loan.loans.reschedule_loan')
                                                <a href="#" data-toggle="modal" data-target="#restructure_loan_modal" v-on:click="AmountDue"
                                                class="btn d-none btn-primary @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                    Restructure Loan
                                                </a>
                                            @endcan
                                        @endif
                                        @can('loan.loans.edit')
                                            <div class="modal fade" id="change_loan_officer_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Change loan officer</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/change_loan_officer') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="loan_officer_id"
                                                                           class="control-label">{{trans_choice('loan::general.loan',1)}} {{trans_choice('loan::general.officer',1)}}</label>
                                                                    <select class="form-control select2"
                                                                            name="loan_officer_id"
                                                                            id="loan_officer_id"
                                                                            v-model="loan_officer_id"
                                                                            required>
                                                                        <option value=""></option>
                                                                        @foreach($users as $key)
                                                                            <option value="{{$key->id}}"
                                                                                    @if($key->id==$loan->loan_officer_id) selected @endif>{{$key->first_name}} {{$key->last_name}}</option>
                                                                        @endforeach
                                                                    </select>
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
                                        @endcan
                                        @can('loan.loans.transactions.edit')
                                            <div class="modal fade" id="waive_interest_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">{{ trans_choice('loan::general.waive',1) }} {{ trans_choice('loan::general.interest',1) }}</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/waive_interest') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="date"
                                                                           class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                                                    <flat-pickr
                                                                            class="form-control  @error('date') is-invalid @enderror"
                                                                            name="date" value="{{date("Y-m-d")}}"
                                                                            id="date" required>
                                                                    </flat-pickr>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="interest_waived_amount"
                                                                           class="control-label">ការប្រាក់លើកលែង</label>
                                                                    <input type="number" name="interest_waived_amount"
                                                                           class="form-control numeric"
                                                                           value="" required="" step='any'
                                                                           id="interest_waived_amount">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="description"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="description"
                                                                              class="form-control"
                                                                              id="description"
                                                                              rows="3"></textarea>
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
                                        @endcan
                                        @can('loan.loans.write_off_loan')
                                            <div class="modal fade" id="write_off_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">{{ trans_choice('loan::general.write_off',1) }} {{ trans_choice('loan::general.loan',1) }}</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/write_off_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="written_off_on_date"
                                                                           class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                                                    <flat-pickr
                                                                            class="form-control  @error('written_off_on_date') is-invalid @enderror"
                                                                            name="written_off_on_date"
                                                                            value="{{date("Y-m-d")}}"
                                                                            id="written_off_on_date" required>
                                                                    </flat-pickr>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="written_off_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="written_off_notes"
                                                                              class="form-control"
                                                                              id="written_off_notes"
                                                                              rows="3" required></textarea>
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
                                        @endcan
                                        
                                        @can('loan.loans.reschedule_loan')
                                            <div class="modal fade" id="reschedule_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">{{ trans_choice('loan::general.reschedule',1) }} {{ trans_choice('loan::general.loan',1) }}</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/reschedule_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="rescheduled_from_date"
                                                                           class="control-label">
                                                                        {{ trans_choice('loan::general.reschedule_from_installment_on',1) }}
                                                                    </label>
                                                                    <flat-pickr v-model="rescheduled_from_date"
                                                                                name="rescheduled_from_date"
                                                                                class="form-control @error('rescheduled_from_date') is-invalid @enderror"
                                                                                :required="true"
                                                                                id="rescheduled_from_date"></flat-pickr>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                        {{ trans_choice('core::general.submitted_on',1) }}
                                                                    </label>
                                                                    <flat-pickr v-model="rescheduled_on_date"
                                                                                name="rescheduled_on_date"
                                                                                class="form-control @error('rescheduled_on_date') is-invalid @enderror"
                                                                                required
                                                                                id="rescheduled_on_date"></flat-pickr>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="reschedule_first_payment_date"
                                                                           class="">
                                                                        <input type="checkbox"
                                                                               id="reschedule_first_payment_date"
                                                                               name="rescheduled_first_payment_date"
                                                                               v-model="reschedule_first_payment_date"
                                                                               class=""/>

                                                                        {{trans_choice('loan::general.change_repayment_date',1)}}
                                                                    </label>
                                                                </div>
                                                                <div class="form-group"
                                                                     v-if="reschedule_first_payment_date">
                                                                    <label for="rescheduled_first_payment_date"
                                                                           class="control-label">
                                                                        {{ trans_choice('loan::general.adjusted_due_date',1) }}
                                                                    </label>
                                                                    <flat-pickr
                                                                            v-model="rescheduled_first_payment_date"
                                                                            name="rescheduled_first_payment_date"
                                                                            class="form-control @error('rescheduled_first_payment_date') is-invalid @enderror"
                                                                            required></flat-pickr>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="reschedule_adjust_loan_interest_rate"
                                                                           class="">
                                                                        <input type="checkbox"
                                                                               id="reschedule_adjust_loan_interest_rate"
                                                                               name="reschedule_adjust_loan_interest_rate"
                                                                               v-model="reschedule_adjust_loan_interest_rate"
                                                                               class=""/>

                                                                        {{trans_choice('loan::general.adjust_loan_interest_rate',1)}}
                                                                    </label>
                                                                </div>
                                                                <div class="form-group"
                                                                     v-if="reschedule_adjust_loan_interest_rate">
                                                                    <label for="reschedule_interest_rate"
                                                                           class="control-label">
                                                                        {{ trans_choice('loan::general.interest',1) }} {{ trans_choice('loan::general.rate',1) }}
                                                                    </label>
                                                                    <input type="text"
                                                                           id="reschedule_interest_rate"
                                                                           name="reschedule_interest_rate"
                                                                           v-model="reschedule_interest_rate"
                                                                           class="form-control" required/>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="reschedule_add_extra_installments"
                                                                           class="">
                                                                        <input type="checkbox"
                                                                               id="reschedule_add_extra_installments"
                                                                               name="reschedule_add_extra_installments"
                                                                               v-model="reschedule_add_extra_installments"
                                                                               class=""/>

                                                                        {{trans_choice('loan::general.add_extra_installments',1)}}
                                                                    </label>
                                                                </div>
                                                                <div class="form-group"
                                                                     v-if="reschedule_add_extra_installments">
                                                                    <label for="reschedule_extra_installments"
                                                                           class="control-label">
                                                                        {{ trans_choice('loan::general.extra_installment',2) }}
                                                                    </label>
                                                                    <input type="text"
                                                                           id="reschedule_extra_installments"
                                                                           name="reschedule_extra_installments"
                                                                           v-model="reschedule_extra_installments"
                                                                           class="form-control numeric" required/>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="reschedule_enable_grace_periods"
                                                                           class="">
                                                                        <input type="checkbox"
                                                                               id="reschedule_enable_grace_periods"
                                                                               name="reschedule_enable_grace_periods"
                                                                               v-model="reschedule_enable_grace_periods"
                                                                               class=""/>

                                                                        {{trans_choice('loan::general.introduce_grace_periods',1)}}
                                                                    </label>
                                                                </div>
                                                                <div class="form-group"
                                                                     v-if="reschedule_enable_grace_periods">
                                                                    <label for="reschedule_grace_on_principal_paid"
                                                                           class="control-label">
                                                                        {{ trans_choice('loan::general.grace_on_principal_paid',1) }}
                                                                    </label>
                                                                    <input type="text"
                                                                           id="reschedule_grace_on_principal_paid"
                                                                           name="reschedule_grace_on_principal_paid"
                                                                           v-model="reschedule_grace_on_principal_paid"
                                                                           class="form-control numeric"/>
                                                                </div>
                                                                <div class="form-group"
                                                                     v-if="reschedule_enable_grace_periods">
                                                                    <label for="reschedule_grace_on_interest_paid"
                                                                           class="control-label">
                                                                        {{ trans_choice('loan::general.grace_on_interest_paid',1) }}
                                                                    </label>
                                                                    <input type="text"
                                                                           id="reschedule_grace_on_interest_paid"
                                                                           name="reschedule_grace_on_interest_paid"
                                                                           v-model="reschedule_grace_on_interest_paid"
                                                                           class="form-control numeric"/>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="rescheduled_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="rescheduled_notes"
                                                                              v-model="rescheduled_notes"
                                                                              class="form-control"
                                                                              id="rescheduled_notes"
                                                                              rows="3" required></textarea>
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
                                        @endcan

                                        @can('loan.loans.reschedule_loan')
                                            <div class="modal fade" id="restructure_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">{{ trans_choice('loan::general.loan',1) }} Restructure</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="get"
                                                              action="{{ url('loan/restructure/'.$loan->id.'/restructure_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">                                                          
                                                    
                                                                <div class="form-group">
                                                                <table class="table table-striped table-bordered">
                                                                    <tr>
                                                                        <th>មន្ដ្រីឥណទាន</th>
                                                                        <th><input type="text"name="loan_officer" v-model="loan_officer" style="width:120px;border:none" readonly></th></th>
                                                                        <th></th>
                                                                    </tr>
                                                                    <tr>
                                                                    <th>ទឹកប្រាក់ត្រូវធ្វើ Restructure សរុប</th>
                                                                    <th><input type="number" name="TotalRequiredToClose" id="TotalRequiredToClose" v-model="TotalRequiredToClose" style="width:120px;border:none" readonly></th>
                                                                    <th></th>
                                                                    </tr>
                                                                    <tr>
                                                                    <th>ប្រាក់ដើម</th>
                                                                    <th><input type="text" name="principal" v-model="principal" style="width:120px;border:none" readonly></th>
                                                                    <th></th>
                                                                    </tr>
                                                                    <tr>
                                                                    <th>ការប្រាក់</th>
                                                                    <th><input type="text" name="interest" v-model="interest" style="width:120px;border:none" readonly></th>
                                                                    <th style="text-align:right">
                                                                        
                                                                    </th>
                                                                    </tr>
                                                                    <tr>
                                                                    <th>សេវាផ្សេងៗ</th>
                                                                    <th><input type="text" name="fees" v-model="fees" style="width:120px;border:none" readonly></th>
                                                                    <th style="text-align:right">
                                                                        
                                                                </th>
                                                                    </tr>
                                                                    <tr>
                                                                    <th>ប្រាក់ពិន័យ</th>
                                                                    <th><input type="text" name="penalties" v-model="penalties" style="width:120px;border:none" readonly></th>
                                                                    <th style="text-align:right"></th>
                                                                    </tr>
                                                                </table>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="rescheduled_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="rescheduled_notes"
                                                                              v-model="rescheduled_notes"
                                                                              class="form-control"
                                                                              id="rescheduled_notes"
                                                                              rows="3" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button"
                                                                        class="btn btn-default pull-left"
                                                                        data-dismiss="modal">
                                                                    {{ trans_choice('core::general.close',1) }}
                                                                </button>
                                                                <button type="submit"
                                                                        class="btn btn-primary">Next</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endcan
                                    @endif
                                    @if($loan->status=='written_off')
                                        <!-- <a href="{{url('loan/'.$loan->id.'/repayment/create')}}"
                                           class="btn btn-primary"><i class="fas fa-dollar-sign"></i>
                                            {{ trans_choice('loan::general.recovery',1) }} {{ trans_choice('loan::general.payment',1) }}
                                        </a> -->
                                        <a href="#" data-toggle="modal" data-target="#WriteOffrestructure_loan_modal" v-on:click="AmountDue"
                                        class="btn btn-primary">
                                            <i class="fa fa-undo"></i> ធ្វើតារាងឡើងវិញ
                                        </a>
                                        @can('loan.loans.reschedule_loan')
                                            <div class="modal fade" id="WriteOffrestructure_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">បង្កើតតារាងសង់ប្រាក់ឡើងវិញ</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="get"
                                                              action="{{ url('loan/restructurewritten/'.$loan->id.'/restructurewritten_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">                                                          
                                                    
                                                                <div class="form-group">
                                                                <table class="table table-striped table-bordered">

                                                                   
                                                                    <tr>
                                                                        <th>ទឹកប្រាក់សរុប</th>
                                                                        <th><input type="number" name="TotalRequiredToWrite" id="TotalRequiredToWrite" v-model="TotalRequiredToWrite" style="width:120px;border:none" readonly></th>
                                                                        <th></th>
                                                                    </tr>
                                                                   
                                                                </table>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="rescheduled_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                                                    <textarea name="rescheduled_notes"
                                                                              v-model="rescheduled_notes"
                                                                              class="form-control"
                                                                              id="rescheduled_notes"
                                                                              rows="3" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button"
                                                                        class="btn btn-default pull-left"
                                                                        data-dismiss="modal">
                                                                    {{ trans_choice('core::general.close',1) }}
                                                                </button>
                                                                <button type="submit"
                                                                        class="btn btn-primary">Next</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endcan
                                        <a href="{{url('loan/'.$loan->id.'/undo_write_off')}}"
                                           class="btn btn-primary confirm"><i class="fa fa-undo"></i>
                                            {{ trans_choice('loan::general.undo',1) }} {{ trans_choice('loan::general.loan',1) }} {{ trans_choice('loan::general.write_off',1) }}
                                        </a>
                                        
                                        <a href="#" data-toggle="modal" data-target="#change_loan_officer_modal"
                                               class="btn btn-primary">
                                              Change loan officer
                                            </a>
                                            
                                
                                            <div class="modal fade" id="change_loan_officer_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Change loan officer</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/change_loan_officer') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="loan_officer_id"
                                                                           class="control-label">{{trans_choice('loan::general.loan',1)}} {{trans_choice('loan::general.officer',1)}}</label>
                                                                    <select class="form-control select2"
                                                                            name="loan_officer_id"
                                                                            id="loan_officer_id"
                                                                            v-model="loan_officer_id"
                                                                            required>
                                                                        <option value=""></option>
                                                                        @foreach($users as $key)
                                                                            <option value="{{$key->id}}"
                                                                                    @if($key->id==$loan->loan_officer_id) selected @endif>{{$key->first_name}} {{$key->last_name}}</option>
                                                                        @endforeach
                                                                    </select>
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
                                 
                                    @endif
                                    @if($loan->status=='approved')
                                        @can('loan.loans.disburse_loan')
                                            <a href="#" data-toggle="modal" data-target="#disburse_loan_modal"
                                               class="btn btn-primary"><i class="fas fa-flag"></i>
                                                {{ trans_choice('loan::general.disburse',1) }}
                                            </a>
                                        @endcan
                                        @can('loan.loans.edit')
                                            <a href="#" data-toggle="modal" data-target="#change_loan_officer_modal"
                                               class="btn btn-primary">
                                               Change loan officer
                                            </a>
                                        @endcan
                                        @can('loan.loans.approve_loan')
                                            <a href="{{url('loan/'.$loan->id.'/undo_approval')}}"
                                               class="btn btn-primary confirm"><i class="fa fa-undo"></i>
                                                {{ trans_choice('loan::general.undo',1) }} {{ trans_choice('loan::general.approval',1) }}
                                            </a>
                                        @endcan
                                        @can('loan.loans.edit')
                                            <div class="modal fade" id="change_loan_officer_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Change loan officer</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/change_loan_officer') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="loan_officer_id"
                                                                           class="control-label">{{trans_choice('loan::general.loan',1)}} {{trans_choice('loan::general.officer',1)}}</label>
                                                                    <select class="form-control select2"
                                                                            name="loan_officer_id"
                                                                            id="loan_officer_id"
                                                                            v-model="loan_officer_id"
                                                                            required>
                                                                        <option value=""></option>
                                                                        @foreach($users as $key)
                                                                            <option value="{{$key->id}}"
                                                                                    @if($key->id==$loan->loan_officer_id) selected @endif>{{$key->first_name}} {{$key->last_name}}</option>
                                                                        @endforeach
                                                                    </select>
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
                                        @endcan
                                        
                                        @can('loan.loans.disburse_loan')
                                            <div class="modal fade in" id="disburse_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">{{ trans_choice('loan::general.disburse',1) }}</h4>
                                                            <button type="button" class="close"
                                                                    data-dismiss="modal">
                                                                <span>×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/disburse_loan') }}"
                                                              class="form-horizontal">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="disbursed_on_date"
                                                                           class="control-label">{{ trans_choice('loan::general.disbursed',1) }}</label>

                                                                    <flat-pickr
                                                                            name="disbursed_on_date"
                                                                            value="{{$loan->expected_disbursement_date}}"
                                                                            class="form-control @error('disbursed_on_date') is-invalid @enderror"
                                                                            :required="true"
                                                                            id="rescheduled_from_date"></flat-pickr>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="first_payment_date"
                                                                           class="control-label">{{ trans_choice('loan::general.expected_first_payment_date',1) }}</label>

                                                                    <flat-pickr
                                                                            name="first_payment_date"
                                                                            value="{{$loan->expected_first_payment_date}}"
                                                                            class="form-control @error('first_payment_date') is-invalid @enderror"
                                                                            :required="true"
                                                                            id="first_payment_date"></flat-pickr>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="payment_type_id"
                                                                           class="control-label">{{ trans_choice('loan::general.payment_type',1) }}
                                                                    </label>
                                                                    <select class="form-control select2"
                                                                            name="payment_type_id"
                                                                            id="payment_type_id"
                                                                            v-model="payment_type_id"
                                                                            required>
                                                                        <option value=""></option>
                                                                        @foreach($payment_types as $key)
                                                                            <option value="{{$key->id}}">{{$key->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="approved_amount"
                                                                           class="control-label">
                                                                        {{ trans_choice('core::general.detail',2) }}</label>
                                                                    <button type="button"
                                                                            class="btn btn-primary collapsed"
                                                                            data-toggle="collapse"
                                                                            data-target="#show_payment_details"
                                                                            aria-expanded="false">
                                                                        <i class="fa fa-plus"></i>
                                                                    </button>
                                                                </div>
                                                                <div id="show_payment_details" class="collapse">
                                                                    <!-- <div class="form-group">
                                                                        <label for="account_number"
                                                                               class="control-label">{{ trans_choice('core::general.account',1) }}
                                                                            #</label>

                                                                        <input type="text" name="account_number"
                                                                               class="form-control" value=""
                                                                               id="account_number">
                                                                    </div> -->
                                                                    <!-- <div class="form-group">
                                                                        <label for="cheque_number"
                                                                               class="control-label">{{ trans_choice('core::general.cheque',1) }}
                                                                            #</label>
                                                                        <input type="text" name="cheque_number"
                                                                               class="form-control" value=""
                                                                               id="cheque_number">
                                                                    </div> -->
                                                                    <!-- <div class="form-group">
                                                                        <label for="routing_code"
                                                                               class="control-label">{{ trans_choice('core::general.routing_code',1) }}</label>
                                                                        <input type="text" name="routing_code"
                                                                               class="form-control" value=""
                                                                               id="routing_code">
                                                                    </div> -->
                                                                    <div class="form-group">
                                                                        <label for="receipt_number"
                                                                               class="control-label">បណ្ណទទូលប្រាក់
                                                                            #</label>
                                                                        <input type="text" name="receipt_number"
                                                                               class="form-control" value=""
                                                                               id="receipt_number">
                                                                    </div>
                                                                    <!-- <div class="form-group">
                                                                        <label for="bank"
                                                                               class="control-label">{{ trans_choice('core::general.bank',1) }}
                                                                            #</label>
                                                                        <input type="text" name="bank"
                                                                               class="form-control"
                                                                               value="" id="bank">
                                                                    </div> -->
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="disbursed_notes"
                                                                           class="control-label">{{ trans_choice('core::general.note',2) }}</label>

                                                                    <textarea name="disbursed_notes"
                                                                              class="form-control"
                                                                              id="disbursed_notes"
                                                                              rows="3"></textarea>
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
                                        @endcan
                                    @endif
                                    @if($loan->status=='rejected')
                                        @can('loan.loans.approve_loan')
                                            <a href="{{url('loan/'.$loan->id.'/undo_rejection')}}"
                                               class="btn btn-primary confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fa fa-undo"></i>
                                                {{ trans_choice('loan::general.undo',1) }} {{ trans_choice('loan::general.rejection',1) }}
                                            </a>
                                        @endcan
                                    @endif
                                    @if($loan->status=='withdrawn')
                                        @can('loan.loans.approve_loan')
                                            <a href="{{url('loan/'.$loan->id.'/undo_withdrawn')}}"
                                               class="btn btn-primary confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fa fa-undo"></i>
                                                {{ trans_choice('loan::general.undo',1) }} {{ trans_choice('loan::general.withdrawn',1) }}
                                            </a>
                                        @endcan
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 20px">
                            <div class="col-sm-8 col-md-8 p-10">
                                @if($loan->status=='submitted' ||$loan->status=='pending'||$loan->status=='withdrawn'||$loan->status=='approved'||$loan->status=='rejected')
                                    @if($loan->status=='submitted')
                                        <span class="badge badge-warning badge-lg m-2 status-label">{{ trans_choice('loan::general.pending_approval',1) }}</span>
                                    @endif
                                    @if($loan->status=='approved')
                                        <span class="badge badge-warning badge-lg m-2  status-label">{{ trans_choice('loan::general.awaiting_disbursement',1) }}</span>
                                    @endif
                                    @if($loan->status=='withdrawn')
                                        <span class="badge badge-danger badge-lg m-2  status-label">{{ trans_choice('loan::general.withdrawn',1) }}</span>

                                    @endif
                                    @if($loan->status=='rejected')
                                        <span class="badge badge-danger badge-lg m-2  status-label">{{ trans_choice('loan::general.rejected',1) }}</span>
                                    @endif
                                @endif
                                @if($loan->status=='active' ||$loan->status=='closed'||$loan->status=='written_off'||$loan->status=='overpaid'||$loan->status=='rescheduled')
                                    <?php
                                    $balance = 0;
                                    $timely_repayments = 0;
                                    date_default_timezone_set('asia/phnom_penh');
                                    $principal = $loan->repayment_schedules->sum('principal');
                                    $principal_waived = $loan->repayment_schedules->sum('principal_waived_derived');
                                    $principal_paid = $loan->repayment_schedules->sum('principal_repaid_derived');
                                    $principal_written_off = 0;
                                    $principal_outstanding = 0;
                                    $principal_overdue = 0;
                                    $interest = $loan->repayment_schedules->sum('interest');
                                    $interest_waived = $loan->repayment_schedules->sum('interest_waived_derived');
                                    $interest_paid = $loan->repayment_schedules->sum('interest_repaid_derived');
                                    $interest_written_off = $loan->repayment_schedules->sum('interest_written_off_derived');
                                    $interest_outstanding = 0;
                                    $interest_overdue = 0;
                                    $fees = $loan->repayment_schedules->sum('fees') + $loan->disbursement_charges;
                                    $fees_waived = $loan->repayment_schedules->sum('fees_waived_derived');
                                    $fees_paid = $loan->repayment_schedules->sum('fees_repaid_derived') + $loan->disbursement_charges;
                                    $fees_written_off = $loan->repayment_schedules->sum('fees_written_off_derived');
                                    $fees_outstanding = 0;
                                    $fees_overdue = 0;
                                    $penalties = $loan->repayment_schedules->sum('penalties');
                                    $penalties_waived = $loan->repayment_schedules->sum('penalties_waived_derived');
                                    $penalties_paid = $loan->repayment_schedules->sum('penalties_repaid_derived');
                                    $penalties_written_off = $loan->repayment_schedules->sum('penalties_written_off_derived');
                                    $penalties_outstanding = 0;
                                    $penalties_overdue = 0;
                                    //arrears
                                    $arrears_days = 0;
                                    $arrears_amount = 0;
                                    $arrears_last_schedule = $loan->repayment_schedules->sortByDesc('due_date')->where('due_date', '<', date("Y-m-d"))->where('total_due', '>', 0)->first();
                                    if (!empty($arrears_last_schedule)) {
                                        $overdue_schedules = $loan->repayment_schedules->where('due_date', '<=', $arrears_last_schedule->due_date);
                                        $principal_overdue = $overdue_schedules->sum('principal') - $overdue_schedules->sum('principal_written_off_derived') - $overdue_schedules->sum('principal_repaid_derived');
                                        $interest_overdue = $overdue_schedules->sum('interest') - $overdue_schedules->sum('interest_written_off_derived') - $overdue_schedules->sum('interest_repaid_derived') - $overdue_schedules->sum('interest_waived_derived');
                                        $fees_overdue = $overdue_schedules->sum('fees') - $overdue_schedules->sum('fees_written_off_derived') - $overdue_schedules->sum('fees_repaid_derived') - $overdue_schedules->sum('fees_waived_derived');
                                        $penalties_overdue = $overdue_schedules->sum('penalties') - $overdue_schedules->sum('penalties_written_off_derived') - $overdue_schedules->sum('penalties_repaid_derived') - $overdue_schedules->sum('penalties_waived_derived');
                                        $arraers = DB::select("select IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) as ageofloan,IFNULL(GetArrears_amount(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_paid from loans l where l.id='".$loan->id."'");
                                        $arrears_days = @$arraers[0]->ageofloan;
                                    }

                                    $principal_outstanding = $principal - $principal_waived - $principal_paid - $principal_written_off;
                                    $interest_outstanding = $interest - $interest_waived - $interest_paid - $interest_written_off;
                                    $fees_outstanding = $fees - $fees_waived - $fees_paid - $fees_written_off;
                                    $penalties_outstanding = $penalties - $penalties_waived - $penalties_paid - $penalties_written_off;
                                    $balance = $principal_outstanding + $interest_outstanding + $fees_outstanding + $penalties_outstanding;
                                    $arrears_amount = @$arraers[0]->total_paid;
                                    ?>
                                    <h5 class="">{{ trans_choice('loan::general.balance',1) }}
                                        :
                                        <b>{{number_format($balance,$loan->decimals)}}</b>
                                    </h5>
                                    <h5 class="hidden">
                                        {{ trans_choice('loan::general.timely',1) }}
                                        :
                                        <b> 0%</b>
                                    </h5>
                                    <h5 class="">
                                        {{ trans_choice('loan::general.arrears_amount',1) }}
                                        :
                                        <b class=" @if($arrears_amount) text-danger @endif">{{number_format($arrears_amount,$loan->decimals)}}</b>
                                    </h5>
                                    <h5 class="">
                                        {{ trans_choice('loan::general.arrears_days',1) }}
                                        :
                                        <b class=" @if($arrears_days) text-danger @endif">{{$arrears_days}}</b>
                                    </h5>
                                    <table class="pretty displayschedule" id="summarytable">
                                        <thead>
                                        <tr>
                                            <th class="empty"></th>
                                            <th>{{ trans_choice('loan::general.contract',1) }}</th>
                                            <th>{{ trans_choice('loan::general.paid',1) }}</th>
                                            <th>{{ trans_choice('loan::general.waived',1) }}</th>
                                            <th>{{ trans_choice('loan::general.written_off',1) }}</th>
                                            <th>{{ trans_choice('loan::general.outstanding',1) }}</th>
                                            <th>{{ trans_choice('loan::general.overdue',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <th>{{ trans_choice('loan::general.principal',1) }}</th>
                                            <td>{{number_format($principal,$loan->decimals)}}</td>
                                            <td>{{number_format($principal_paid,$loan->decimals)}}</td>
                                            <td>{{number_format($principal_waived,$loan->decimals)}}</td>
                                            <td>{{number_format($principal_written_off,$loan->decimals)}}</td>
                                            <td>{{number_format($principal_outstanding,$loan->decimals)}}</td>
                                            <td>{{number_format($principal_overdue,$loan->decimals)}}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans_choice('loan::general.interest',1) }}</th>
                                            <td>{{number_format($interest,$loan->decimals)}}</td>
                                            <td>{{number_format($interest_paid,$loan->decimals)}}</td>
                                            <td>{{number_format($interest_waived,$loan->decimals)}}</td>
                                            <td>{{number_format($interest_written_off,$loan->decimals)}}</td>
                                            <td>{{number_format($interest_outstanding,$loan->decimals)}}</td>
                                            <td>{{number_format($interest_overdue,$loan->decimals)}}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans_choice('loan::general.fee',2) }}</th>
                                            <td>{{number_format($fees,$loan->decimals)}}</td>
                                            <td>{{number_format($fees_paid,$loan->decimals)}}</td>
                                            <td>{{number_format($fees_waived,$loan->decimals)}}</td>
                                            <td>{{number_format($fees_written_off,$loan->decimals)}}</td>
                                            <td>{{number_format($fees_outstanding,$loan->decimals)}}</td>
                                            <td>{{number_format($fees_overdue,$loan->decimals)}}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans_choice('loan::general.penalty',2) }}</th>
                                            <td>{{number_format($penalties,$loan->decimals)}}</td>
                                            <td>{{number_format($penalties_paid,$loan->decimals)}}</td>
                                            <td>{{number_format($penalties_waived,$loan->decimals)}}</td>
                                            <td>{{number_format($penalties_written_off,$loan->decimals)}}</td>
                                            <td>{{number_format($penalties_outstanding,$loan->decimals)}}</td>
                                            <td>{{number_format($penalties_overdue,$loan->decimals)}}</td>
                                        </tr>
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <th>{{ trans_choice('loan::general.total',1) }}</th>
                                            <th>{{number_format(($principal+$interest+$penalties+$fees),$loan->decimals)}}</th>
                                            <th>{{number_format(($principal_paid+$interest_paid+$fees_paid+$penalties_paid),$loan->decimals)}}</th>
                                            <th>{{number_format(($principal_waived+$interest_waived+$fees_waived+$penalties_waived),$loan->decimals)}}</th>
                                            <th>{{number_format(($principal_written_off+$interest_written_off+$fees_written_off+$penalties_written_off),$loan->decimals)}}</th>
                                            <th>{{number_format(($principal_outstanding+$interest_outstanding+$fees_outstanding+$penalties_outstanding),$loan->decimals)}}</th>
                                            <th>{{number_format(($principal_overdue+$interest_overdue+$fees_overdue+$penalties_overdue),$loan->decimals)}}</th>
                                        </tr>
                                        </tfoot>
                                    </table>
                                @endif
                            </div>
                            <div class="col-sm-4 col-md-4">
                                <table class="table table-striped table-bordered ">
                                    <tbody>
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('loan::general.status',1) }}</th>
                                        <td>
                                            @if($loan->status=='submitted')
                                                <span class="badge badge-warning">{{ trans_choice('loan::general.pending_approval',1) }}</span>
                                            @endif
                                            @if($loan->status=='approved')
                                                <span class="badge badge-warning">{{ trans_choice('loan::general.awaiting_disbursement',1) }}</span>
                                            @endif
                                            @if($loan->status=='active')
                                                <span class="badge badge-success">{{ trans_choice('loan::general.active',1) }}</span>
                                            @endif
                                            @if($loan->status=='withdrawn')
                                                <span class="badge badge-danger">{{ trans_choice('loan::general.withdrawn',1) }}</span>
                                            @endif
                                            @if($loan->status=='rejected')
                                                <span class="badge badge-danger">{{ trans_choice('loan::general.rejected',1) }}</span>
                                            @endif
                                            @if($loan->status=='closed')
                                                <span class="badge badge-info">{{ trans_choice('loan::general.closed',1) }}</span>
                                            @endif
                                            @if($loan->status=='written_off')
                                                <span class="badge badge-danger">{{ trans_choice('loan::general.written_off',1) }}</span>
                                            @endif
                                            @if($loan->status=='rescheduled')
                                                <span class="badge badge-warning">{{ trans_choice('loan::general.rescheduled',1) }}</span>
                                            @endif
                                            @if($loan->status=='overpaid')
                                                <span class="badge badge-info">{{ trans_choice('loan::general.overpaid',1) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('client::general.client',1) }}</th>
                                        <td>
                                            @if(!empty($loan->client))
                                                <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->first_name}} {{$loan->client->last_name}} @if(!empty($loan->client->middle_name)) ({{$loan->client->middle_name }}) @endif</a>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('core::general.currency',1) }}</th>
                                        <td>
                                            @if(!empty($loan->currency))
                                                {{$loan->currency->name}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('loan::general.officer',1) }}</th>
                                        <td>
                                            @if(!empty($loan->loan_officer))
                                                {{$loan->loan_officer->first_name}} {{$loan->loan_officer->last_name}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('loan::general.purpose',1) }}</th>
                                        <td>
                                            @if(!empty($loan->loan_purpose))
                                                {{$loan->loan_purpose->name}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('loan::general.fund',1) }}</th>
                                        <td>
                                            @if(!empty($loan->fund))
                                                {{$loan->fund->name}}
                                            @endif
                                        </td>
                                    </tr>
                                    @if(Auth::user()->branch_id==2)
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('loan::general.customer_deposit',1) }}</th>
                                        <td>
                                            <?php 
                                                $customer=DB::table('custom_fields_meta')->where('parent_id',$loan->id)->where('custom_field_id',1)->first();
                                                echo @$customer->value;
                                            ?>
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th class="table-bold-loan">{{ trans_choice('loan::general.applied_amount',1) }}</th>
                                        <td>
                                            {{number_format($loan->applied_amount,$loan->decimals)}}
                                        </td>
                                    </tr>
                                    @if($loan->status=='active' ||$loan->status=='closed'||$loan->status=='approved'||$loan->status=='written_off'||$loan->status=='overpaid'||$loan->status=='rescheduled')

                                        <tr>
                                            <th class="table-bold-loan">{{ trans_choice('loan::general.approved_amount',1) }}</th>
                                            <td>
                                                {{number_format($loan->approved_amount,$loan->decimals)}}
                                            </td>
                                        </tr>
                                    @endif
                                    @if($loan->status=='pending' ||$loan->status=='approved'||$loan->status=='submitted')
                                        <tr>
                                            <th class="table-bold-loan">{{ trans_choice('loan::general.expected',1) }} {{ trans_choice('loan::general.disbursement',1) }} {{ trans_choice('core::general.date',1) }}</th>
                                            <td>
                                                {{$loan->expected_disbursement_date}}
                                            </td>
                                        </tr>
                                    @endif
                                    @if($loan->status=='active' ||$loan->status=='closed'||$loan->status=='written_off'||$loan->status=='overpaid'||$loan->status=='rescheduled')
                                        <tr>
                                            <th class="table-bold-loan">{{ trans_choice('loan::general.disbursed_amount',1) }}</th>
                                            <td>
                                                {{number_format($loan->principal,$loan->decimals)}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="table-bold-loan">{{ trans_choice('loan::general.disbursement_date',1) }}</th>
                                            <td>
                                                {{$loan->disbursed_on_date}}
                                            </td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row my-4">
            <div class="col-md-12">
                <div class="card card-primary card-outline card-outline-tabs">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a href="#account_details" class="nav-link active"
                                   data-toggle="tab">
                                    {{ trans_choice('core::general.detail',2) }}
                                </a>
                            </li>
                            @if($loan->status=='active' || $loan->status=='approved' || $loan->status=='closed'||$loan->status=='written_off'||$loan->status=='overpaid'||$loan->status=='rescheduled')
                                <li class="nav-item">
                                    <a href="#repayment_schedule" class="nav-link"
                                       data-toggle="tab">
                                        {{ trans_choice('loan::general.repayment_schedule',1) }}
                                    </a>
                                </li>
                                @can('loan.loans.transactions.index')
                                    <li class="nav-item">
                                        <a href="#loan_transactions" class="nav-link"
                                           data-toggle="tab">
                                            {{ trans_choice('loan::general.transaction',2) }}
                                        </a>
                                    </li>
                                @endcan
                            @endif
                            @can('loan.loans.charges.index')
                                <li class="nav-item">
                                    <a href="#loan_charges" class="nav-link"
                                       data-toggle="tab">
                                        {{ trans_choice('loan::general.charge',2) }}
                                    </a>
                                </li>
                            @endcan
                            @can('loan.loans.files.index')
                                <li class="nav-item">
                                    <a href="#loan_files" class="nav-link"
                                       data-toggle="tab">
                                        {{ trans_choice('loan::general.file',2) }}
                                    </a>
                                </li>
                            @endcan
                            @can('loan.loans.collateral.index')
                                <li class="nav-item">
                                    <a href="#loan_collateral" class="nav-link"
                                       data-toggle="tab">
                                        {{ trans_choice('loan::general.collateral',2) }}
                                    </a>
                                </li>
                            @endcan
                            @can('loan.loans.guarantors.index')
                                <li class="nav-item">
                                    <a href="#loan_guarantors" class="nav-link"
                                       data-toggle="tab">
                                        {{ trans_choice('loan::general.guarantor',2) }}
                                    </a>
                                </li>
                            @endcan
                            @can('loan.loans.notes.index')
                                <li class="nav-item">
                                    <a href="#loan_notes" class="nav-link"
                                       data-toggle="tab">
                                        {{ trans_choice('core::general.note',2) }}
                                    </a>
                                </li>
                            @endcan
                            <li class="nav-item">
                                <a href="#loan_contract" class="nav-link"
                                    data-toggle="tab">
                                    កិច្ចសន្យា
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#addNewInfo" class="nav-link"
                                    data-toggle="tab">
                                    ព័ត៌មានបន្ថែម
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="account_details">
                                <table class="table table-striped table-hover">
                                    <tbody>
                                    <tr>
                                        <td>{{trans_choice('loan::general.loan_transaction_processing_strategy',1)}}</td>
                                        <td>
                                            @if(!empty($loan->loan_transaction_processing_strategy))
                                                {{$loan->loan_transaction_processing_strategy->translated_name}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.term',1)}}</td>
                                        <td>
                                            {{$loan->loan_term}}
                                            @if($loan->repayment_frequency_type=='days')
                                                {{trans_choice('loan::general.day',2)}}
                                            @endif
                                            @if($loan->repayment_frequency_type=='weeks')
                                                {{trans_choice('loan::general.week',2)}}
                                            @endif
                                            @if($loan->repayment_frequency_type=='months')
                                                {{trans_choice('loan::general.month',2)}}
                                            @endif
                                            @if($loan->repayment_frequency_type=='years')
                                                {{trans_choice('loan::general.year',2)}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.repayment',2)}}</td>
                                        <td>
                                            {{trans_choice('loan::general.every',1)}} {{$loan->repayment_frequency}}
                                            @if($loan->repayment_frequency_type=='days')
                                                {{trans_choice('loan::general.day',2)}}
                                            @endif
                                            @if($loan->repayment_frequency_type=='weeks')
                                                {{trans_choice('loan::general.week',2)}}
                                            @endif
                                            @if($loan->repayment_frequency_type=='months')
                                                {{trans_choice('loan::general.month',2)}}
                                            @endif
                                            @if($loan->repayment_frequency_type=='years')
                                                {{trans_choice('loan::general.year',2)}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.interest_methodology',1)}}</td>
                                        <td>
                                            @if($loan->interest_methodology=='flat')
                                                {{trans_choice('loan::general.flat',1)}}
                                            @endif
                                            @if($loan->interest_methodology=='declining_balance')
                                                {{trans_choice('loan::general.declining_balance',1)}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.interest',1)}}</td>
                                        <td>
                                            {{number_format($loan->interest_rate,2)}} %
                                            {{trans_choice('loan::general.per',1)}}
                                            @if($loan->interest_rate_type=='month')
                                                {{trans_choice('loan::general.month',1)}}
                                            @endif
                                            @if($loan->interest_rate_type=='year')
                                                {{trans_choice('loan::general.year',1)}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.grace_on_principal_paid',1)}}</td>
                                        <td>
                                            {{$loan->grace_on_principal_paid}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.grace_on_interest_paid',1)}}</td>
                                        <td>
                                            {{$loan->grace_on_interest_paid}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.grace_on_interest_charged',1)}}</td>
                                        <td>
                                            {{$loan->grace_on_interest_charged}}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>{{trans_choice('core::general.submitted_on',1)}}</td>
                                        <td>
                                            {{$loan->submitted_on_date}}
                                            @if(!empty($loan->submitted_by))
                                                {{trans_choice('core::general.by',1)}}
                                                {{$loan->submitted_by->first_name}} {{$loan->submitted_by->last_name}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.approved',1)}}</td>
                                        <td>
                                            {{$loan->approved_on_date}}
                                            @if(!empty($loan->approved_by))
                                                {{trans_choice('core::general.by',1)}}
                                                {{$loan->approved_by->first_name}} {{$loan->approved_by->last_name}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{trans_choice('loan::general.disbursed',1)}}</td>
                                        <td>
                                            {{$loan->disbursed_on_date}}
                                            @if(!empty($loan->disbursed_by))
                                                {{trans_choice('core::general.by',1)}}
                                                {{$loan->disbursed_by->first_name}} {{$loan->disbursed_by->last_name}}
                                            @endif
                                        </td>
                                    </tr>
                                    @foreach($custom_fields as $custom_field)
                                        <?php
                                        $field = custom_field_build_form_field($custom_field, $loan->id);
                                        ?>
                                        <tr>
                                            <td>{{$field['label']}}</td>
                                            <td>
                                                @if($custom_field->type=='checkbox')
                                                    @foreach(explode(',',$field['current'] ) as $key)
                                                        {{$key}}<br>
                                                    @endforeach
                                                @else
                                                    {{$field['current'] }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($loan->status=='active' ||$loan->status=='closed'||$loan->status=='written_off'||$loan->status=='overpaid'||$loan->status=='rescheduled')
                                <div class="tab-pane" id="repayment_schedule">
                                    <div class="m-4">
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-info dropdown-toggle @if(Auth()->user()->eod_enable==1) isDisabled @endif"
                                                    data-toggle="dropdown">
                                                {{trans_choice('core::general.print_schedule',1)}}
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-left">
                                                <!-- <a href="{{url('loan/'.$loan->id.'/schedule/email')}}"
                                                   class="dropdown-item confirm">
                                                    <i class="fas fa-envelope"></i>
                                                    {{trans_choice('core::general.email',1)}} {{trans_choice('loan::general.schedule',1)}}
                                                </a> -->

                                                <a href="{{url('loan/'.$loan->id.'/schedule/print')}}"
                                                   class="dropdown-item"
                                                   target="_blank">
                                                    <i class="fas fa-print"></i>
                                                    បោះពុម្ពតារាងសង់ប្រាក់សម្រាប់អតិថិជន
                                                    <!-- {{trans_choice('core::general.print',1)}} {{trans_choice('loan::general.schedule',1)}} -->
                                                </a>
                                                <a href="{{url('loan/'.$loan->id.'/schedule/print_office')}}"
                                                   class="dropdown-item"
                                                   target="_blank">
                                                    <i class="fas fa-print"></i>
                                                    បោះពុម្ពតារាងសង់ប្រាក់សម្រាប់រក្សាទុកនៅការិយាល័យ
                                                    <!-- {{trans_choice('core::general.print',1)}} {{trans_choice('loan::general.schedule',1)}} -->
                                                </a>
                                                <a href="{{url('loan/'.$loan->id.'/schedule/history_print')}}"
                                                   class="dropdown-item"
                                                   target="_blank">
                                                   <i class="fas fa-print"></i>
                                                    បោះពុម្ពប្រវត្ថិសង់ប្រាក់
                                                </a>
                                               
                                                <a href="{{url('loan/contract/'.@$loan->id.'/print_receipt')}}"
                                                   class="dropdown-item"
                                                   target="_blank">
                                                    <i class="fas fa-file-pdf"></i>
                                                    បណ្ណបើកប្រាក់អតិថិជន
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <table class="pretty displayschedule" id="repaymentschedule"
                                           style="margin-top: 20px;">
                                        <colgroup span="3"></colgroup>
                                        <colgroup span="3">
                                            <col class="lefthighlightcol">
                                            <col>
                                            <col class="righthighlightcol">
                                        </colgroup>
                                        <colgroup span="3">
                                            <col class="lefthighlightcol">
                                            <col>
                                            <col class="righthighlightcol">
                                        </colgroup>
                                        <colgroup span="3"></colgroup>
                                        <thead>
                                        <tr>
                                            <th class="empty" scope="colgroup" colspan="5">&nbsp;</th>
                                            <th class="highlightcol" scope="colgroup"
                                                colspan="3">{{trans_choice('loan::general.loan_amount_and_balance',1)}}</th>
                                            <th class="highlightcol" scope="colgroup"
                                                colspan="3">{{trans_choice('loan::general.total_cost_of_loan',1)}}</th>
                                            <th class="empty" scope="colgroup" colspan="1">&nbsp;</th>
                                        </tr>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">{{trans_choice('core::general.date',1)}}</th>
                                            <th scope="col"># {{trans_choice('loan::general.day',2)}}</th>
                                            <th scope="col">{{trans_choice('loan::general.paid',1)}}{{trans_choice('core::general.by',1)}}</th>
                                            <th scope="col"></th>
                                            <th class="lefthighlightcolheader"
                                                scope="col">{{trans_choice('loan::general.disbursement',1)}}</th>
                                            <th scope="col">{{trans_choice('loan::general.principal_paid',1)}}</th>
                                            <th class="righthighlightcolheader"
                                                scope="col">{{trans_choice('loan::general.principal_ending',1)}}</th>

                                            <th class="lefthighlightcolheader"
                                                scope="col">{{trans_choice('loan::general.interest_paid',1)}}</th>
                                            <th scope="col">{{trans_choice('loan::general.fee',2)}}</th>
                                            <th class="righthighlightcolheader"
                                                scope="col">{{trans_choice('loan::general.penalty',2)}}

                                            </th>
                                            <th scope="col">{{trans_choice('loan::general.total_paid',1)}}</th>
                                            <th scope="col">{{trans_choice('loan::general.total_paided',1)}}</th>
                                            <th scope="col">{{trans_choice('loan::general.total_outstanding',1)}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        <tr>
                                            <td scope="row"></td>
                                            <td>{{$loan->disbursed_on_date}}</td>
                                            <td></td>
                                            <td><span style="color: #eb2442;"></span></td>
                                            <td>&nbsp;</td>
                                            <td class="lefthighlightcolheader">{{number_format($loan->principal,$loan->decimals)}}</td>
                                            <td></td>
                                            <td class="righthighlightcolheader">{{number_format($loan->principal,$loan->decimals)}}</td>
                                            <td class="lefthighlightcolheader"></td>
                                            <td>{{number_format($loan->disbursement_charges,$loan->decimals)}}</td>
                                            <td class="righthighlightcolheader"></td>
                                            <td>{{number_format($loan->disbursement_charges,$loan->decimals)}}</td>
                                            <td>{{number_format($loan->disbursement_charges,$loan->decimals)}}</td>
                                            <td></td>
                                        </tr>
                                        <?php
                                        $count = 1;
                                        $total_days = 0;
                                        $total_principal = 0;
                                        $total_interest = 0;
                                        $total_fees = 0 + $loan->disbursement_charges;
                                        $total_penalties = 0;
                                        $total_due = 0;
                                        $total_paid = 0 + $loan->disbursement_charges;
                                        $total_outstanding = 0;
                                        $balance = $loan->principal
                                        ?>
                                        @foreach($loan->repayment_schedules as $key)
                                            <?php
                                            $days = \Carbon\Carbon::parse($key->due_date)->diffInDays(\Illuminate\Support\Carbon::parse($key->from_date));
                                            if($days==0){
                                                $total_days = $total_days + 1;
                                            } else {
                                                $total_days = $total_days + $days;
                                            }
                                            $balance = $balance - $key->principal;
                                            $principal = $key->principal - $key->principal_waived_derived - $key->principal_written_off_derived;
                                            $interest = $key->interest - $key->interest_waived_derived - $key->interest_written_off_derived;
                                            $fees = $key->fees - $key->fees_waived_derived - $key->fees_written_off_derived;
                                            $penalties = $key->penalties - $key->penalties_waived_derived - $key->penalties_written_off_derived;
                                            $due = $principal + $interest + $fees + $penalties;
                                            $paid = $key->principal_repaid_derived + $key->interest_repaid_derived + $key->fees_repaid_derived + $key->penalties_repaid_derived;
                                            $outstanding = $due - $paid;
                                            $total_principal = $total_principal + $principal;
                                            $total_interest = $total_interest + $interest;
                                            $total_fees = $total_fees + $fees;
                                            $total_penalties = $total_penalties + $penalties;
                                            $total_due = $total_due + $due;
                                            $total_paid = $total_paid + $paid;
                                            $total_outstanding = $total_outstanding + $outstanding;

                                            ?>
                                            <tr>
                                                <td scope="row">{{$count}}</td>
                                                <td>{{$key->due_date}}</td>
                                                <td>{{$key->num_days}}</td>
                                                <td>
                                                    @if($outstanding<=0)
                                                        <span style="@if(\Illuminate\Support\Carbon::parse($key->paid_by_date)->greaterThan(\Illuminate\Support\Carbon::parse($key->due_date)))color: #eb2442; @endif">{{$key->paid_by_date}}</span>
                                                    @elseif($outstanding>0 && \Illuminate\Support\Carbon::now()->greaterThan(\Illuminate\Support\Carbon::parse($key->due_date)))
                                                        
                                                        @if($key->due_date==Date("Y-m-d"))
                                                            <span style="color: #eb2442;">ថ្ងៃបង់</span>
                                                        @else
                                                            <span style="color: #eb2442;">{{ trans_choice('loan::general.overdue',1) }}</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($outstanding<=0)
                                                        @if(\Illuminate\Support\Carbon::parse($key->paid_by_date)->greaterThan(\Illuminate\Support\Carbon::parse($key->due_date)))
                                                            <i class="fa fa-question-circle"></i>
                                                        @else
                                                            <i class="fa fa-check-circle"></i>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="lefthighlightcolheader"></td>
                                                <td>{{number_format($principal,$loan->decimals)}}</td>
                                                <td class="righthighlightcolheader">{{number_format($balance,$loan->decimals)}}</td>
                                                <td class="lefthighlightcolheader">
                                                    {{number_format($interest,$loan->decimals)}}
                                                </td>
                                                <td>{{number_format($fees,$loan->decimals)}}</td>
                                                <td class="righthighlightcolheader">{{number_format($penalties,$loan->decimals)}}</td>
                                                <td>{{number_format($due,$loan->decimals)}}</td>
                                                <td>{{number_format($paid,$loan->decimals)}}</td>
                                                <td>{{number_format($outstanding,$loan->decimals)}}</td>
                                            </tr>
                                            <?php
                                            $count++;
                                            ?>
                                        @endforeach
                                        </tbody>
                                        <tfoot class="ui-widget-header">
                                        <tr>
                                            <th colspan="2">{{trans_choice('loan::general.total',1)}}</th>
                                            <th>{{$total_days}}</th>
                                            <th></th>
                                            <th></th>
                                            <th class="lefthighlightcolheader">{{number_format($loan->principal,$loan->decimals)}}</th>
                                            <th>{{number_format($total_principal,$loan->decimals)}}</th>
                                            <th class="righthighlightcolheader">&nbsp;</th>
                                            <th class="lefthighlightcolheader">{{number_format($total_interest,$loan->decimals)}}</th>
                                            <th>{{number_format($total_fees,$loan->decimals)}}</th>
                                            <th class="righthighlightcolheader">{{number_format($total_penalties,$loan->decimals)}}</th>
                                            <th>{{number_format($total_due,$loan->decimals)}}</th>
                                            <th>{{number_format($total_paid,$loan->decimals)}}</th>
                                            <th>{{number_format($total_outstanding,$loan->decimals)}}</th>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                @can('loan.loans.transactions.index')
                                    <div class="tab-pane" id="loan_transactions">
                                        <table class="table table-striped table-hover" id="loan_transactions_table">
                                            <thead>
                                            <tr>
                                                <th>{{trans_choice('core::general.date',1)}}</th>
                                                <th>{{trans_choice('core::general.submitted_on',1)}}</th>
                                                <th>ធ្វើប្រតិបត្ដិការដោយ</th>
                                                <th>{{trans_choice('core::general.type',1)}}{{trans_choice('loan::general.transaction',1)}}</th>
                                                <th>លេខ{{trans_choice('loan::general.transaction',1)}}</th>
                                                <th>{{trans_choice('accounting::general.debit',1)}}</th>
                                                <th>{{trans_choice('accounting::general.credit',1)}}</th>
                                                <th>{{trans_choice('loan::general.balance',1)}}</th>
                                                <th>{{trans_choice('core::general.action',1)}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $balance = $loan->principal;
                                          
                                            ?>
                                            @foreach(\DB::select("
                                                    SELECT * FROM(SELECT * FROM `loan_transactions` 
                                                    WHERE loan_id='".$loan->id."' AND due_date IS NULL
                                                    UNION ALL 
                                                    SELECT t.* FROM `loan_transactions` t
                                                    INNER JOIN `loan_repayment_schedules` lr ON lr.loan_id = t.loan_id AND t.due_date = lr.due_date
                                                    WHERE t.loan_id='".$loan->id."' AND t.due_date IS NOT NULL AND t.id = get_maxLoanTransaction(t.loan_id,t.due_date)
                                                    GROUP BY t.due_date
                                                    )x 
                                                    ORDER BY x.id ASC
                                            ") as $key)
                                                <?php

                                                    if ($key->loan_transaction_type_id == 11) {
                                                        $balance = $balance + $key->amount;
                                                    }
                                                    
                                                    if ($key->loan_transaction_type_id == 10 && $key->branch_id==null){
                                                        $balance =  $balance + $key->amount;
                                                    }
                                                    if($key->loan_transaction_type_id == 10 && $key->branch_id!=null){
                                                        $balance = $balance + get_installment_fee($loan->id);
                                                    }
                                                    
                                                    if ($key->loan_transaction_type_id == 2 || $key->loan_transaction_type_id == 4 || $key->loan_transaction_type_id == 8 || $key->loan_transaction_type_id == 9 || $key->loan_transaction_type_id == 6 || $key->loan_transaction_type_id == 12) {
                                                        $balance = $balance - $key->amount;

                                                    }

                                                ?>
                                                <tr>
                                                    <td>{{$key->created_on}}</td>
                                                    <td>{{$key->submitted_on}}</td>
                                                    <td>{{ get_Createdby($key->created_by_id)}}</td>
                                                    <td>
                                                        @if($key->loan_transaction_type_id == 1)
                                                            {{trans_choice('loan::general.disbursement',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 2)
                                                            {{trans_choice('loan::general.repayment',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 3)
                                                            {{trans_choice('loan::general.contra',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 4)
                                                            {{trans_choice('loan::general.waive',1)}} {{trans_choice('loan::general.interest',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 5)
                                                            {{trans_choice('loan::general.repayment',1)}} {{trans_choice('core::general.at',1)}} {{trans_choice('loan::general.disbursement',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 6)
                                                            {{trans_choice('loan::general.write_off',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 7)
                                                            {{trans_choice('loan::general.marked_for_rescheduling',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 8)
                                                            {{trans_choice('loan::general.recovery',1)}} {{trans_choice('loan::general.repayment',1)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 9)
                                                            {{trans_choice('loan::general.waive',1)}} {{trans_choice('loan::general.charge',2)}}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 10)
                                                            {{ $key->name }}
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 11)
                                                            សរុបការប្រាក់ក្នុងតារាង
                                                        @endif
                                                        @if($key->loan_transaction_type_id == 12)
                                                        {{ $key->name }}
                                                        @endif
                                                        
                                                        @if($key->reversed==1)
                                                            <span style="font-style: italic;color:red">ធ្វើប្រតិបត្ដិការដោយ {{ $key->reversed_by }} ( Reversed )</span>
                                                        @endif
                                                        @if($key->reversed==2)
                                                            <span style="font-style: italic;color:red">( Waiting Approval )</span>
                                                        @endif
                                                        
                                                    </td>
                                                    <td>{{$key->id}}</td>
                                                    @if($key->loan_transaction_type_id==10 && $key->branch_id!=null)
                                                    <td>{{number_format(get_installment_fee($loan->id),$loan->decimals)}}</td>
                                                    @else
                                                        <td>{{number_format($key->debit,$loan->decimals)}}</td>
                                                    @endif
                                                    <td>{{number_format($key->credit,$loan->decimals)}}</td>
                                                    <td>{{number_format($balance,$loan->decimals)}}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <button href="#" class="btn btn-default dropdown-toggle @if(Auth()->user()->eod_enable==1) isDisabled @endif"
                                                                    data-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-h"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                                <a href="{{url('loan/transaction/' . $key->id . '/show') }}"
                                                                   class="dropdown-item"><i
                                                                            class="fas fa-eye"></i> {{ trans_choice('core::general.view', 2) }}
                                                                </a>
                                                                <a href="{{url('loan/repayment/' . $key->id . '/reverse') }}"
                                                                                class="dropdown-item confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                class="fas fa-undo"></i> {{ trans_choice('loan::general.reverse', 1) }}
                                                                            </a>

                                                                @if($key->loan_transaction_type_id == 2 && $key->reversed==2)
                                                                <a href="{{url('loan/repayment/' . $key->id . '/reverse') }}"
                                                                    class="dropdown-item confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                            class="fas fa-undo"></i> {{ trans_choice('loan::general.reverse', 1) }} Before Approval
                                                                </a>
                                                                @endif
                                                                @if($key->loan_transaction_type_id == 2 && $key->reversed==0)
                                                                    <a href="{{url('loan/transaction/' . $key->id . '/pdf') }}"
                                                                       target="_blank" class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                class="fas fa-file-pdf"></i> {{ trans_choice('core::general.receipt', 1) }}
                                                                    </a>

                                                                    <a href="{{url('loan/transaction/' . $key->id . '/print') }}"
                                                                       target="_blank" class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                class="fas fa-print"></i> {{ trans_choice('core::general.print', 1) }}
                                                                    </a>
                                                                    <!-- @can('loan.loans.transactions.edit')
                                                                        <a href="{{url('loan/repayment/' . $key->id . '/edit') }}"
                                                                           class="dropdown-item @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                    class="fas fa-edit"></i> {{ trans_choice('core::general.edit', 1) }}
                                                                        </a>

                                                                    @endcan -->
                                                                   
                                                                    @if(Auth::user()->allow_reversed==1)
                                                                    <a href="{{url('loan/repayment/' . $key->id . '/reverse') }}"
                                                                                class="dropdown-item confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                class="fas fa-undo"></i> {{ trans_choice('loan::general.reverse', 1) }}
                                                                            </a>
                                                                    @endif
                                                                    @can('loan.loans.transactions.reversed')
                                                                        
                                                                            @if($key->id==get_maxTrnID($key->loan_id))
                                                                                @if(\Carbon\Carbon::parse($key->created_on)->diffInDays(\Carbon\Carbon::now()) <=10)
                                                                                <a href="{{url('loan/repayment/' . $key->id . '/reverse') }}"
                                                                                    class="dropdown-item confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                    class="fas fa-undo"></i> {{ trans_choice('loan::general.reverse', 1) }}
                                                                                </a>
                                                                                @else
                                                                                        <a href="#"
                                                                                            class="dropdown-item isDisabled"><i
                                                                                            class="fas fa-undo"></i> កាលបរិច្ឆេទមិនអាច Reverse បានទេ។
                                                                                        </a>
                                                                                @endif
                                                                            @endif
                                                                       
                                                                    @endcan
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endcan
                            @endif
                            @can('loan.loans.charges.index')
                                <div class="tab-pane" id="loan_charges">
                                    @can('loan.loans.charges.create')
                                        <a href="{{url('loan/'.$loan->id.'/charge/create')}}"
                                           class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif">បន្ថែមសេវារដ្ឋបាល</a>
                                    @endcan
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('core::general.charge_name',1) }}</th>
                                            <th>{{ trans_choice('core::general.type',1) }}{{ trans_choice('loan::general.charge',1) }}</th>
                                            <th>ចំនួនទឹកប្រាក់</th>
                                            <th>{{ trans_choice('loan::general.collected_on',1) }}</th>
                                            <th>{{ trans_choice('core::general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->charges as $key)
                                            <tr>
                                                <td>{{$key->name}}</td>
                                                <td>
                                                    @if($key->loan_charge_option_id==1)
                                                        {{number_format($key->amount,2)}} {{ trans_choice('loan::general.flat',1) }}
                                                    @endif
                                                    @if($key->loan_charge_option_id==2)
                                                        {{number_format($key->amount,2)}}
                                                        % {{ trans_choice('loan::general.principal_due_on_installment',1) }}
                                                    @endif
                                                    @if($key->loan_charge_option_id==3)
                                                        {{number_format($key->amount,2)}}
                                                        %  {{ trans_choice('loan::general.principal_interest_due_on_installment',1) }}
                                                    @endif
                                                    @if($key->loan_charge_option_id==4)
                                                        {{number_format($key->amount,2)}}
                                                        % {{ trans_choice('loan::general.interest_due_on_installment',1) }}
                                                    @endif
                                                    @if($key->loan_charge_option_id==5)
                                                        {{number_format($key->amount,2)}}
                                                        %  {{ trans_choice('loan::general.total_outstanding_loan_principal',1) }}
                                                    @endif
                                                    @if($key->loan_charge_option_id==6)
                                                        {{number_format($key->amount,2)}}
                                                        % {{ trans_choice('loan::general.percentage_of_original_loan_principal_per_installment',1) }}
                                                    @endif
                                                    @if($key->loan_charge_option_id==7 && $key->type=="fix amount")
                                                        Fix Amount ({{number_format($key->amount,2)}})                                                      
                                                        <!-- {{ trans_choice('loan::general.original_loan_principal',1) }} -->
                                                    @else
                                                        {{number_format($key->amount,2)}}
                                                        % {{ trans_choice('loan::general.original_loan_principal',1) }}
                                                    @endif
                                                </td>
                                                <td>
                                                        @if($key->loan_charge_option_id==7 && $key->type=="fix amount")
                                                            {{ number_format($key->amount,2) }}
                                                        @elseif($key->loan_charge_option_id==7 && $key->type=="percentage")
                                                        {{number_format($key->amount*$loan->principal/100,$loan->decimals)}}
                                                        @else
                                                            {{number_format($key->calculated_amount,$loan->decimals)}}
                                                        @endif
                                                </td>
                                                <td>
                                                    @if($key->loan_charge_type_id==1)
                                                        {{ trans_choice('loan::general.disbursement',1) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==2)
                                                        {{ trans_choice('loan::general.specified_due_date',1) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==3)
                                                        {{ trans_choice('loan::general.installment',1) }} {{ trans_choice('loan::general.fee',2) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==4)
                                                        {{ trans_choice('loan::general.overdue',1) }} {{ trans_choice('loan::general.installment',1) }} {{ trans_choice('loan::general.fee',1) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==5)
                                                        {{ trans_choice('loan::general.disbursement_paid_with_repayment',1) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==6)
                                                        {{ trans_choice('loan::general.loan_rescheduling_fee',1) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==7)
                                                        {{ trans_choice('loan::general.overdue_on_loan_maturity',1) }}
                                                    @endif
                                                    @if($key->loan_charge_type_id==8)
                                                        {{ trans_choice('loan::general.last_installment_fee',1) }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($key->loan_charge_type_id==1 ||$key->loan_charge_type_id==5)
                                                        {{ trans_choice('loan::general.charge',1) }} {{ trans_choice('loan::general.paid',1) }}
                                                    @else
                                                        @if($key->waived==1)
                                                            {{ trans_choice('loan::general.charge',1) }} {{ trans_choice('loan::general.waived',1) }}
                                                        @else
                                                            @can('loan.loans.transactions.edit')
                                                                <a href="{{url('loan/charge/'.$key->id.'/waive')}}"
                                                                   class="btn btn-danger confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                                    {{ trans_choice('loan::general.waive',1) }} {{ trans_choice('loan::general.charge',1) }}</a>
                                                            @endcan
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endcan
                            @can('loan.loans.files.index')
                                <div class="tab-pane" id="loan_files">
                                    @can('loan.loans.files.create')
                                        <a href="{{url('loan/'.$loan->id.'/file/create')}}"
                                           class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif">បន្ថែមឯកសារ</a>
                                    @endcan
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('core::general.file_name',1) }}</th>
                                            <th>{{ trans_choice('core::general.description',1) }}</th>
                                            <th>{{ trans_choice('core::general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->files as $key)
                                            <tr>
                                                <td>{{$key->name}}</td>
                                                <td>{{$key->description}}</td>
                                                <td>
                                                    <a href="{{asset('storage/uploads/loans/'.$key->link)}}"
                                                       target="_blank"><i class="fas fa-download"></i> </a>
                                                    @can('loan.loans.files.edit')
                                                        <a href="{{url('loan/file/'.$key->id.'/edit')}}"><i
                                                                    class="fas fa-edit"></i> </a>
                                                    @endcan
                                                    @can('loan.loans.files.destroy')
                                                        <a href="{{url('loan/file/'.$key->id.'/destroy')}}"
                                                           class="confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-trash"></i> </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endcan
                            @can('loan.loans.collateral.index')
                                <div class="tab-pane" id="loan_collateral">
                                    @can('loan.loans.collateral.create')
                                        <a href="{{url('loan/'.$loan->id.'/collateral/create')}}"
                                           class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif">បន្ថែមទ្រព្យធានា</a>
                                    @endcan
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>ល.រ</th>
                                            <th>ឈ្មោះឯកសារទ្រព្យបញ្ចាំ</th>
                                            <!-- <th>កាលបរិច្ឆេទចុះ</th>
                                            <th>កាលបរិច្ឆេទផុតកំណុត</th> -->
                                            
                                            <th>ម្ចាស់កម្មសិទ្ធ</th>
                                            <!-- <th>លេខទ្រព្យ</th> -->
                                            <th>តម្លៃទ្រព្យបញ្ចាំ</th>
                                            <th>មន្ត្រីឥណទាន</th>
                                            <th>{{ trans_choice('core::general.description',1) }}</th>
                                            <th>{{ trans_choice('core::general.action',1) }}</th>
                                            <!-- <th>បោះពុម្ព</th> -->

                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->collateral as $k=> $key)
                                            
                                            <tr>
                                                <td>{{$k+1}}</td>
                                                <td>
                                                    @if(!empty($key->collateral_type))
                                                        {{$key->collateral_type->name}}
                                                    @endif
                                                </td>
                                                <!-- <td>{{$key->collateral_date_create}}</td>
                                                <td>{{$key->collateral_expiry_date}}</td> -->
                                               
                                                <td>@if($key->collateral_owe==null) 
                                                    {{$loan->client->first_name}} {{$loan->client->last_name}} @else {{ $key->collateral_owe }} @endif
                                                </td>
                                                <!-- <td>{{$key->collateral_number}}</td> -->
                                                <td>{{ $key->property_hot_sale }}</td>
                                                <td>
                                                    {{$loan->loan_officer->first_name}} {{$loan->loan_officer->last_name}} 
                                                </td>
                                                <td>{{ $key->description}}</td>
                                                <td>                                                
                                                    @can('loan.loans.collateral.edit')
                                                        <a href="{{url('loan/collateral/'.$key->id.'/edit')}}"><i
                                                                    class="fas fa-edit"></i> </a>
                                                    @endcan
                                                    @can('loan.loans.collateral.destroy')
                                                        <a href="{{url('loan/collateral/'.$key->id.'/destroy')}}"
                                                           class="confirm"><em class="fas fa-trash"></em> </a>
                                                    @endcan
                                                </td>
                                                <!-- <td>
                                                   
                                                    @if($key->collateral_type->types == "realestate")
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_03_collateral_land')}}/{{$key->id}}"
                                                            target="_blank">01 Collateral Land | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_02_pawn_agreement')}}/{{$key->id}}"
                                                            target="_blank">02 Pawn Agreement | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_05_contract_buy_sale_land')}}/{{$key->id}}"
                                                            target="_blank">03 Buy-Sale Land
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_04_hypotech')}}/{{$key->id}}"
                                                            target="_blank">04 Hypotech Land
                                                        </a>
                                                    @elseif ($key->collateral_type->types == "document")
                                                        <a href=""
                                                            target="_blank">Document
                                                        </a>
                                                    @else
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_op_02_collateral_vehicle')}}/{{$key->id}}"
                                                            target="_blank">01 Collateral | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_op_01_areement_contracct')}}/{{$key->id}}"
                                                            target="_blank">02 Pawn Agreement | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_op_03_buy_sale_vehicle')}}/{{$key->id}}"
                                                            target="_blank">03 Buy-Sale | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_4_op_contract_rent_id')}}/{{$key->id}}"
                                                            target="_blank">04 Rent ID
                                                        </a>
                                                    @endif
                                                </td> -->
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    <!-- <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>@lang('general.collateral_file_name')</th>
                                            <th>@lang('general.collateral_date')</th>
                                            <th>@lang('general.collateral_end_date')</th>
                                            <th>@lang('general.collateral')</th>
                                            <th>@lang('general.collateral_number')</th>
                                            <th>@lang('general.collateral_cost')</th>
                                            <th>@lang('general.description')</th>
                                            <th>@lang('general.action')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->collateral as $key)
                                            <tr>
                                                <td>
                                                    @if(!empty($key->collateral_type))
                                                        {{$key->collateral_type->name}}
                                                    @endif
                                                </td>
                                                <td>{{$key->collateral_date_create}}</td>
                                                <td>{{$key->collateral_expiry_date}}</td>
                                                <td>{{$key->collateral_owe}}</td>
                                                <td>{{$key->collateral_number}}</td>
                                                <td>{{ number_format($key->value,$loan->decimals)}}</td>
                                                <td>{{ $key->description}}</td>
                                                <td>
                                                

                                                    @can('loan.loans.collateral.edit')
                                                        <a href="{{url('loan/collateral/'.$key->id.'/edit')}}"><i
                                                                    class="fas fa-edit"></i> </a>
                                                    @endcan

                                                    @can('loan.loans.collateral.destroy')
                                                        <a href="{{url('loan/collateral/'.$key->id.'/destroy')}}"
                                                           class="confirm"><em class="fas fa-trash"></em> </a>
                                                    @endcan

                                                </td>
                                                <td>
                                                   
                                                    @if($key->collateral_type->types == "realestate")
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_03_collateral_land')}}/{{$key->id}}"
                                                            target="_blank">01 Collateral Land | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_02_pawn_agreement')}}/{{$key->id}}"
                                                            target="_blank">02 Pawn Agreement | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_05_contract_buy_sale_land')}}/{{$key->id}}"
                                                            target="_blank">03 Buy-Sale Land
                                                        </a>
                                                    @elseif ($key->collateral_type->types == "document")
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/home_op_02_pawn_agreement')}}/{{$key->id}}"
                                                            target="_blank">Document
                                                        </a>
                                                    @else
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_op_02_collateral_vehicle')}}/{{$key->id}}"
                                                            target="_blank">01 Collateral | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_op_01_areement_contracct')}}/{{$key->id}}"
                                                            target="_blank">02 Pawn Agreement | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_op_03_buy_sale_vehicle')}}/{{$key->id}}"
                                                            target="_blank">03 Buy-Sale | 
                                                        </a>
                                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/car_4_op_contract_rent_id')}}/{{$key->id}}"
                                                            target="_blank">04 Rent ID
                                                        </a>
                                                    @endif

                                                    
                                                    
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table> -->
                                </div>
                            @endcan
                            @can('loan.loans.guarantors.index')
                                <div class="tab-pane" id="loan_guarantors">
                                    @can('loan.loans.guarantors.create')
                                        <a href="{{url('loan/'.$loan->id.'/guarantor/create')}}"
                                           class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif">បន្ថែមអ្នកធានា</a>
                                    @endcan
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('core::general.name',1) }}</th>
                                            <th>ប្រភេទទំនាក់ទំនង</th>
                                            <th>{{ trans_choice('core::general.amount',1) }}</th>
                                            <th>{{ trans_choice('core::general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($client_gurantor as $key)
                                            <tr>
                                                <td>
                                                    
                                                    {{$key->first_name}} 
                                              
                                                </td>
                                                <td>{{ @$key->client_relationship->name }}</td>
                                                <td>{{number_format($key->guaranteed_amount,$loan->decimals)}}</td>
                                                <td>
                                                  
                                                    <a href="{{url('loan/guarantor/'.$key->id.'/show')}}" class="@if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                        class="fas fa-eye"></i> </a>
                                                   

                                                    @can('loan.loans.guarantors.edit')
                                                        <a href="{{url('loan/guarantor/'.$key->id.'/edit')}}" class="@if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                    class="fas fa-edit"></i> </a>
                                                    @endcan
                                                    @can('loan.loans.guarantors.destroy')
                                                        <a href="{{url('loan/guarantor/'.$key->id.'/destroy')}}"
                                                           class="confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-trash"></i> </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endcan
                            @can('loan.loans.notes.index')
                                <div class="tab-pane" id="loan_notes">
                                    @can('loan.loans.notes.create')
                                        <a href="{{url('loan/'.$loan->id.'/note/create')}}"
                                           class="btn btn-info float-right m-2">បន្ថែមការកំណត់ចំណាំ</a>
                                    @endcan

                                    <div class="comments-list clearfix">
                                        @foreach($loan->notes as $key)
                                            <div class="media pt-2">
                                                <div class="media-body">
                                                    <h4 class="media-heading user_name">
                                                        @if(!empty($key->created_by))
                                                            <a>{{$key->created_by->first_name}} {{$key->created_by->last_name}}</a>
                                                        @endif
                                                        <small>{{trans_choice('core::general.on',1)}} {{$key->created_at}}</small>
                                                    </h4>
                                                    <p>{{$key->description}}</p>
                                                    <p>
                                                        @can('loan.loans.notes.edit')
                                                            <a href="{{url('loan/note/'.$key->id.'/edit')}}"
                                                               class="btn btn-xs btn-tool @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                        class="fas fa-edit"></i> </a>
                                                        @endcan
                                                        @can('loan.loans.notes.destroy')
                                                            <a href="{{url('loan/note/'.$key->id.'/destroy')}}"
                                                               class="btn btn-xs btn-tool link-danger confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                        class="fas fa-trash"></i> </a>
                                                        @endcan
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endcan
                            <div class="tab-pane" id="loan_contract">
                                    <!-- @can('loan.loans.notes.create')
                                        <a href="{{url('loan/'.$loan->id.'/contract/create')}}"
                                           class="btn btn-info float-right m-2">បន្ថែមកិច្យសន្យា</a>
                                    @endcan                                 -->
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                    <tr>
                                        <th>ឈ្មោះឯកសារ</th>
                                        <th>ប្រភេទកិច្ចសន្យា</th>
                                        <th>{{ trans_choice('core::general.action',1) }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>  
                                    <tr>
                                        <td>1-សម្រង់ព័ត៌មានអតិថិជនខ្ចីប្រាក់</td>
                                        <td>សម្រង់ព័ត៌មានអតិថិជនខ្ចីប្រាក់</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/contract_loan_infor')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr>      
                                    <tr>
                                        <td>2-កិច្ចសន្យាកម្ចីបរិភោគ​</td>
                                        <td>កិច្ចសន្យាកម្ចីបរិភោគ​</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/contract_hypotech')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr>
                                    <tr>
                                        <td>3-កិច្ចសន្យាដាក់បញ្ចាំ</td>
                                        <td>កិច្ចសន្យាដាក់បញ្ចាំ</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/contract_pawn_agreement')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr>      
                                    <tr>
                                        <td>4-ពាក្យស្នើសុំរក្សាទុកឯកសារកម្មសិទ្ធិ</td>
                                        <td>ពាក្យស្នើសុំរក្សាទុកឯកសារកម្មសិទ្ធិ</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/collateral_contract')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr> 
                                    <tr>
                                        <td>5-បង្កាន់ដៃតម្កល់ទ្រព្យ-ទ្រព្យធានា</td>
                                        <td>បង្កាន់ដៃតម្កល់ទ្រព្យ-ទ្រព្យធានា</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/collateral_receipt')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr>   
                                    <tr>
                                        <td>៦-លិខិតបញ្ជាក់កម្មសិទ្ធិលើចលនទ្រព្យ (ម៉ូតូ/ឡាន)</td>
                                        <td>លិខិតបញ្ជាក់កម្មសិទ្ធិលើចលនទ្រព្យ (ម៉ូតូ/ឡាន)</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/collateral_receipt_property')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr>    
                                    <tr>
                                        <td>៧-ទម្រង់ត្រួតពិនិត្យសំណុំឯកសារឥណទាន</td>
                                        <td>ទម្រង់ត្រួតពិនិត្យសំណុំឯកសារឥណទាន</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/collateral_check_ducoment_co_property')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr> 
                                    <tr>
                                        <td>៨-ឯកសារបណ្ណបើកប្រាក់</td>
                                        <td>បណ្ណបើកប្រាក់អតិថិជន</td>
                                        <td>
                                        <a href="{{url('loan/contract/'.@$key->loan_id.'/print_receipt')}}"
                                            target="_blank"><i class="fas fa-print"></i> 
                                        </a> 
                                    </tr>        
                                    <?php $contract = DB::table('loan_contract')
                                    ->join('contract_type','contract_type.id','loan_contract.contract_type_id')
                                    ->where('loan_id',$loan->id)
                                    ->select("loan_contract.name","loan_contract.loan_id","contract_type.name as contract_name","contract_type.id as contract_type_id","loan_contract.id")
                                    ->get();?>              
                                    <!-- @foreach($contract as $key)        
                                        <tr>
                                            <td>{{ $key->name }}</td>
                                            <td>{{ $key->contract_name }}</td>
                                            <td>
                                            @if($key->contract_type_id==1)
                                                <a href="{{url('loan/contract/'.@$key->loan_id.'/print_contract')}}"
                                                    target="_blank"><i class="fas fa-print"></i> 
                                                </a>  
                                            @else
                                                <a href="{{url('loan/contract/'.@$key->loan_id.'/print_collateral')}}"
                                                    target="_blank"><i class="fas fa-print"></i> 
                                                </a>  
                                            @endif                                             
                                            </td>
                                        </tr>
                                    @endforeach
                                        <tr>
                                            <td>ឯកសារបណ្ណបើកប្រាក់</td>
                                            <td>បណ្ណបើកប្រាក់អតិថិជន</td>
                                            <td>
                                            <a href="{{url('loan/contract/'.@$key->loan_id.'/print_receipt')}}"
                                                target="_blank"><i class="fas fa-print"></i> 
                                            </a> 
                                        </tr>
                                        <tr>
                                            <td>បង្កាន់ដៃតម្គល់ទ្រព្យដាក់បញ្ចាំ</td>
                                            <td>បង្កាន់ដៃតម្គល់ទ្រព្យដាក់បញ្ចាំ</td>
                                            <td>
                                            <a href="{{url('loan/contract/'.@$key->loan_id.'/collateral_receipt')}}"
                                                target="_blank"><i class="fas fa-print"></i> 
                                            </a> 
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane" id="addNewInfo">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                    <tr>
                                        <th style="text-align:center">ល.រ</th>            
                                        <th>ប្រភេទព័ត៌មាន</th>
                                        <th>{{ trans_choice('core::general.action',1) }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>                         
                                        <tr>
                                            <td style="text-align:center">1</td>
                                            <td>ព័ត៌មានទ្រព្យសម្បត្តិ</td>
                                            <td>
                                                <a href="#" data-toggle="modal" data-target="#client_collateral" class="btn btn-primary btn-xs">បន្ថែមព័ត៌មាន</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">2</td>
                                            <td>ព័ត៌មានលំហូរសាច់ប្រាក់របស់អតិថិជន</td>
                                            <td>
                                                <a href="#" data-toggle="modal" data-target="#client_cashflow" class="btn btn-primary btn-xs">បន្ថែមព័ត៌មាន</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">3</td>
                                            <td>ព័ត៌មានចំណាយ</td>
                                            <td>
                                                <a href="#" data-toggle="modal" data-target="#client_exspance" class="btn btn-primary btn-xs">បន្ថែមព័ត៌មាន</a>
                                            </td> 
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">4</td>
                                            <td>ព័ត៌មានបំណុល</td>
                                            <td>
                                                <a href="#" data-toggle="modal" data-target="#client_debt" class="btn btn-primary btn-xs">បន្ថែមព័ត៌មាន</a>
                                            </td> 
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="modal fade" id="client_collateral">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">បង្កើតព័ត៌មានទ្រព្យសម្បត្តិ</h4>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                <span aria-hidden="true">×</span></button>
                                        </div>
                                        <form method="post"
                                                action="{{ url('loan/'.$loan->id.'/client_assets') }}">
                                            {{csrf_field()}}
                                            <div class="modal-body">
                                                <table class="table">
                                                   <tr>
                                                    <td></td>
                                                    <td>បរិយាយ</td>
                                                    <td>ឯកត្តា</td>
                                                    <td>ចំនួនឯកត្តា</td>
                                                    <td>តម្លៃក្នុង១ឯកត្តា</td>
                                                    <td>តម្លៃសរុប</td>
                                                  </tr>
                                                  <tr>                                                    
                                                    <td style="white-space: nowrap;vertical-align: middle;">ដីទំហំ
                                                    <input type="hidden" name="clients_asset_types[]" id="clients_asset_types"
                                                            class="form-control @error('clients_asset_types') is-invalid @enderror numeric"
                                                            value="ដីទំហំ">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{ @$client_assets[0]->notes }} </textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]" value="{{ @$client_assets[0]->units }}"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty_units[]" value="{{ @$client_assets[0]->qty_units }}"
                                                            id="qty_units"
                                                            class="form-control @error('qty_units') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_in_units[]"
                                                            id="price_in_units" value="{{ @$client_assets[0]->price_in_units }}"
                                                            class="form-control @error('price_in_units') is-invalid @enderror numeric"
                                                        >

                                                    </td>
                                                    <td>
                                                        <input type="number" name="total_price[]" value="{{ @$client_assets[0]->total_price }}"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">ផ្ទះទំហំ
                                                    <input type="hidden" name="clients_asset_types[]" id="clients_asset_types" 
                                                            class="form-control @error('clients_asset_types') is-invalid @enderror numeric"
                                                            value="ផ្ទះទំហំ">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{ @$client_assets[1]->notes }}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{ @$client_assets[1]->units }}"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty_units[]"
                                                            id="qty_units"
                                                            value="{{ @$client_assets[1]->qty_units }}"
                                                            class="form-control @error('qty_units') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_in_units[]"
                                                            id="price_in_units"
                                                            value="{{ @$client_assets[1]->price_in_units }}"
                                                            class="form-control @error('price_in_units') is-invalid @enderror numeric"
                                                        >

                                                    </td>
                                                    <td>
                                                        <input type="number" name="total_price[]"
                                                            id="total_price"
                                                            value="{{ @$client_assets[1]->total_price }}"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">សណ្ឋានផ្ទះ
                                                    <input type="hidden" name="clients_asset_types[]" id="clients_asset_types"
                                                            class="form-control @error('clients_asset_types') is-invalid @enderror numeric"
                                                            value="សណ្ឋានផ្ទះ">
                                                    </td>  
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{ @$client_assets[2]->notes }} </textarea></td>                                                  
                                                    <td>
                                                        <input type="text" name="units[]" value="{{ @$client_assets[2]->units }}"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty_units[]" value="{{ @$client_assets[2]->qty_units }}"
                                                            id="qty_units"
                                                            class="form-control @error('qty_units') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_in_units[]" value="{{ @$client_assets[2]->price_in_units }}"
                                                            id="price_in_units"
                                                            class="form-control @error('price_in_units') is-invalid @enderror numeric"
                                                        >

                                                    </td>
                                                    <td>
                                                        <input type="number" name="total_price[]" value="{{ @$client_assets[2]->total_price }}"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                  </tr>                                                
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">ម៉ូតូ
                                                        <input type="hidden" name="clients_asset_types[]" id="clients_asset_types"
                                                            class="form-control @error('clients_asset_types') is-invalid @enderror numeric"
                                                            value="ម៉ូតូ">
                                                    </td>   
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control"  name="notes[]" rows="1">{{ @$client_assets[3]->notes }} </textarea></td>                                                 
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            value="{{ @$client_assets[3]->units }}"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty_units[]"
                                                            id="qty_units"
                                                            value="{{ @$client_assets[3]->qty_units }}"
                                                            class="form-control @error('qty_units') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_in_units[]"
                                                            id="price_in_units"
                                                            value="{{ @$client_assets[3]->price_in_units }}"
                                                            class="form-control @error('price_in_units') is-invalid @enderror numeric"
                                                        >

                                                    </td>
                                                    <td>
                                                        <input type="number" name="total_price[]"
                                                            id="total_price"
                                                            value="{{ @$client_assets[3]->total_price }}"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                        >
                                                    </td>
                                                  </tr>                                                 
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">ឡាន
                                                        <input type="hidden" name="clients_asset_types[]" id="clients_asset_types"
                                                            class="form-control @error('clients_asset_types') is-invalid @enderror numeric"
                                                            value="ឡាន">
                                                    </td>    
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{ @$client_assets[4]->notes }}</textarea></td>                                                
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{ @$client_assets[4]->units }}"
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty_units[]"
                                                            id="qty_units"
                                                            value="{{ @$client_assets[4]->qty_units }}"
                                                            class="form-control @error('qty_units') is-invalid @enderror numeric"
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_in_units[]"
                                                            id="price_in_units"
                                                            value="{{ @$client_assets[4]->price_in_units }}"
                                                            class="form-control @error('price_in_units') is-invalid @enderror numeric"
                                                            >

                                                    </td>
                                                    <td>
                                                        <input type="number" name="total_price[]"
                                                            id="total_price"
                                                            value="{{ @$client_assets[4]->total_price }}"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            >
                                                    </td>
                                                  </tr>                                                 
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">សត្វចិញ្ចឹមផ្សេងៗ
                                                    <input type="hidden" name="clients_asset_types[]" id="clients_asset_types"
                                                            class="form-control @error('clients_asset_types') is-invalid @enderror numeric"
                                                            value="សត្វចិញ្ចឹមផ្សេងៗ">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{ @$client_assets[5]->notes }}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            value="{{ @$client_assets[5]->units }}"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty_units[]"
                                                            id="qty_units"
                                                            value="{{ @$client_assets[5]->qty_units }}"
                                                            class="form-control @error('qty_units') is-invalid @enderror numeric"
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_in_units[]"
                                                            id="price_in_units"
                                                            value="{{ @$client_assets[5]->price_in_units }}"
                                                            class="form-control @error('price_in_units') is-invalid @enderror numeric"
                                                            >

                                                    </td>
                                                    <td>
                                                        <input type="number" name="total_price[]"
                                                            id="total_price"
                                                            value="{{ @$client_assets[5]->total_price }}"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            >
                                                    </td>
                                                  </tr>                                                                                              
                                                </table>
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
                            
                            <div class="modal fade" id="client_cashflow">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">បង្កើតព័ត៌មានលំហូរសាច់ប្រាក់របស់អតិថិជន</h4>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                <span aria-hidden="true">×</span></button>
                                        </div>
                                        <form method="post"
                                                action="{{ url('loan/'.$loan->id.'/cash_flow') }}">
                                            {{csrf_field()}}
                                            <div class="modal-body">
                                                <table class="table">
                                                <tr>
                                                    <td></td>
                                                    <td>បរិយាយ</td>
                                                    <td>ឯកត្តា</td>                                                 
                                                    <td>តម្លៃសរុប</td>
                                                  </tr>
                                                  <tr>                                                    
                                                    <td style="vertical-align: middle;">មុខរបរទី១
                                                    <input type="hidden" name="jobs_title[]" id="jobs_title"
                                                            class="form-control @error('jobs_title') is-invalid @enderror numeric"
                                                            value="មុខរបរទី១">
                                                </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="notes[]">{{@$ClientsCashFlow[0]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[0]->units}}"
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[0]->total_price}}">
                                                    </td>    
                                                   
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">មុខរបរទី២
                                                    <input type="hidden" name="jobs_title[]" id="jobs_title"
                                                            class="form-control @error('jobs_title') is-invalid @enderror numeric"
                                                            value="មុខរបរទី២">
                                                </td>
                                                <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="notes[]">{{@$ClientsCashFlow[1]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[1]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[1]->total_price}}">
                                                    </td>    
                                                   
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">មុខរបរទី៣
                                                        <input type="hidden" name="jobs_title[]" id="jobs_title"
                                                            class="form-control @error('jobs_title') is-invalid @enderror numeric"
                                                            value="មុខរបរទី៣">
                                                </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="notes[]">{{@$ClientsCashFlow[2]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[2]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[2]->total_price}}">
                                                    </td>    
                                                   
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">មុខរបរទី៤
                                                        <input type="hidden" name="jobs_title[]" id="jobs_title"
                                                            class="form-control @error('jobs_title') is-invalid @enderror numeric"
                                                            value="មុខរបរទី៤">
                                                </td>
                                                <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="notes[]">{{@$ClientsCashFlow[3]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[3]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[3]->total_price}}">
                                                    </td>
                                                    
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">មុខរបរទី៥
                                                    <input type="hidden" name="jobs_title[]" id="jobs_title"
                                                            class="form-control @error('jobs_title') is-invalid @enderror numeric"
                                                            value="មុខរបរទី៥">
                                                </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="notes[]">{{@$ClientsCashFlow[4]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[4]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsCashFlow[4]->total_price}}">
                                                    </td>                                                    
                                                  </tr>                                                 
                                                </table>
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
                            
                            <div class="modal fade" id="client_exspance">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">បង្កើតព័ត៌មានចំណាយ</h4>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                <span aria-hidden="true">×</span></button>
                                        </div>
                                        <form method="post"
                                                action="{{ url('loan/'.$loan->id.'/client_exspance') }}">
                                            {{csrf_field()}}
                                            <div class="modal-body">
                                                <table class="table">
                                                <tr>
                                                    <td></td>
                                                    <td>បរិយាយ</td>
                                                    <td>ឯកត្តា</td>                                                 
                                                    <td>តម្លៃសរុប</td>
                                                  </tr>
                                                  <tr>                                                    
                                                    <td style="vertical-align: middle;">ចំណាយលើមុខរបរទី១
                                                        <input type="hidden" name="exspance_title[]" id="exspance_title"
                                                            class="form-control @error('exspance_title') is-invalid @enderror numeric"
                                                            value="ចំណាយលើមុខរបរទី១">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{@$ClientsExpenses[0]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[0]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[0]->total_price}}">
                                                    </td>
                                                   
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">ចំណាយលើមុខរបរទី២
                                                        <input type="hidden" name="exspance_title[]" id="exspance_title"
                                                            class="form-control @error('exspance_title') is-invalid @enderror numeric"
                                                            value="ចំណាយលើមុខរបរទី១">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{@$ClientsExpenses[1]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[1]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[1]->total_price}}">
                                                    </td>
                                                   
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">ចំណាយលើមុខរបរទី៣
                                                    <input type="hidden" name="exspance_title[]" id="exspance_title"
                                                            class="form-control @error('exspance_title') is-invalid @enderror numeric"
                                                            value="ចំណាយលើមុខរបរទី៣">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{@$ClientsExpenses[2]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[2]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[2]->total_price}}">
                                                    </td>
                                                   
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">ចំណាយលើមុខរបរទី៤
                                                        <input type="hidden" name="exspance_title[]" id="exspance_title"
                                                            class="form-control @error('exspance_title') is-invalid @enderror numeric"
                                                            value="ចំណាយលើមុខរបរទី៤">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{@$ClientsExpenses[3]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[3]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[3]->total_price}}">
                                                    </td>
                                                    
                                                  </tr>
                                                  <tr>
                                                    <td style="vertical-align: middle;">ចំណាយលើមុខរបរទី៥
                                                        <input type="hidden" name="exspance_title[]" id="exspance_title"
                                                            class="form-control @error('exspance_title') is-invalid @enderror numeric"
                                                            value="ចំណាយលើមុខរបរទី៥">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{@$ClientsExpenses[4]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[4]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[4]->total_price}}">
                                                    </td>                                                
                                                  </tr>    
                                                  <tr>
                                                    <td style="vertical-align: middle;">ចំណាយអាហារគ្រួសារ(គិត៣០ថ្ងៃ)
                                                        <input type="hidden" name="exspance_title[]" id="exspance_title"
                                                            class="form-control @error('exspance_title') is-invalid @enderror numeric"
                                                            value="ចំណាយអាហារគ្រួសារ(គិត៣០ថ្ងៃ)">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" name="notes[]" rows="1">{{@$ClientsExpenses[5]->notes}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="units[]"
                                                            id="units"
                                                            class="form-control @error('units') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[5]->units}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="total_price[]"
                                                            id="total_price"
                                                            class="form-control @error('total_price') is-invalid @enderror numeric"
                                                            value="{{@$ClientsExpenses[5]->total_price}}">
                                                    </td>                                                  
                                                  </tr>   
                                                               
                                                </table>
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
                            
                            <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="client_debt">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">បង្កើតព័ត៌មានបំណុល</h4>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                <span aria-hidden="true">×</span></button>
                                        </div>
                                        <form method="post"
                                                action="{{ url('loan/'.$loan->id.'/client_debt') }}">
                                            {{csrf_field()}}
                                            <div class="modal-body">
                                                <table class="table">
                                                <tr>
                                                    <td>ល.រ</td>
                                                    <td style="width:300px;">បរិយាយ</td>
                                                    <td style="width:300px;">ឈ្មោះស្ថាប័ន</td>
                                                    <td style="width:300px;">ទំហំកម្ចីអនុម័ត</td>                                                 
                                                    <td style="width:300px;">ប្រាក់ដើមនៅសល់</td>
                                                    <td style="width:300px;">រយៈពេលនៅសល់</td>
                                                    <td style="width:300px;">ប្រាក់សំណងប្រចាំខែ</td>
                                                  </tr>
                                                  <tr>                                                   
                                                    <td style="white-space: nowrap;vertical-align: middle;">1
                                                    <input type="hidden" name="rows[]" id="rows"
                                                            class="form-control @error('rows') is-invalid @enderror numeric"
                                                            value="1">
                                                
                                                </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="noted[]">{{@$ClientsDebt[0]->noted}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="company[]"
                                                            id="company"
                                                            class="form-control @error('company') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[0]->company}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="amount_aproval[]"
                                                            id="amount_aproval"
                                                            class="form-control @error('amount_aproval') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[0]->amount_aproval}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="balance[]"
                                                            id="balance"
                                                            class="form-control @error('balance') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[0]->balance}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="inst_ending[]"
                                                            id="inst_ending"
                                                            class="form-control @error('inst_ending') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[0]->inst_ending}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="monthly_payment[]"
                                                            id="monthly_payment"
                                                            class="form-control @error('monthly_payment') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[0]->monthly_payment}}">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">2
                                                        <input type="hidden" name="rows[]" id="rows"
                                                            class="form-control @error('rows') is-invalid @enderror numeric"
                                                            value="2">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="noted[]">{{@$ClientsDebt[1]->noted}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="company[]"
                                                            id="company"
                                                            class="form-control @error('company') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[1]->noted}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="amount_aproval[]"
                                                            id="amount_aproval"
                                                            class="form-control @error('amount_aproval') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[1]->amount_aproval}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="balance[]"
                                                            id="balance"
                                                            class="form-control @error('balance') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[1]->balance}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="inst_ending[]"
                                                            id="inst_ending"
                                                            class="form-control @error('inst_ending') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[1]->inst_ending}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="monthly_payment[]"
                                                            id="monthly_payment"
                                                            class="form-control @error('monthly_payment') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[1]->monthly_payment}}">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">3
                                                        <input type="hidden" name="rows[]" id="rows"
                                                            class="form-control @error('rows') is-invalid @enderror numeric"
                                                            value="3">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="noted[]">{{@$ClientsDebt[1]->noted}}</textarea></td>
                                                    <td>
                                                        <input type="text" name="company[]"
                                                            id="company"
                                                            class="form-control @error('company') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[2]->company}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="amount_aproval[]"
                                                            id="amount_aproval"
                                                            class="form-control @error('amount_aproval') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[2]->amount_aproval}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="balance[]"
                                                            id="balance"
                                                            class="form-control @error('balance') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[2]->balance}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="inst_ending[]"
                                                            id="inst_ending"
                                                            class="form-control @error('inst_ending') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[2]->inst_ending}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="monthly_payment[]"
                                                            id="monthly_payment"
                                                            class="form-control @error('monthly_payment') is-invalid @enderror numeric"
                                                            value="{{@$ClientsDebt[2]->monthly_payment}}">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td style="white-space: nowrap;vertical-align: middle;">4
                                                        <input type="hidden" name="rows[]" id="rows"
                                                            class="form-control @error('rows') is-invalid @enderror numeric"
                                                            value="4">
                                                    </td>
                                                    <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="noted[]">{{ @$ClientsDebt[3]->noted }}</textarea></td>
                                                    <td>
                                                        <input type="text" name="company[]"
                                                            id="company"
                                                            class="form-control @error('company') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[3]->company }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="amount_aproval[]"
                                                            id="amount_aproval"
                                                            class="form-control @error('amount_aproval') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[3]->amount_aproval }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="balance[]"
                                                            id="balance"
                                                            class="form-control @error('balance') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[3]->balance }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="inst_ending[]"
                                                            id="inst_ending"
                                                            class="form-control @error('inst_ending') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[3]->inst_ending }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="monthly_payment[]"
                                                            id="monthly_payment"
                                                            class="form-control @error('monthly_payment') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[3]->monthly_payment }}">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                   <td style="white-space: nowrap;vertical-align: middle;">5
                                                        <input type="hidden" name="rows[]" id="rows"
                                                            class="form-control @error('rows') is-invalid @enderror numeric"
                                                            value="5">
                                                    </td>
                                                   <td style="white-space: nowrap;vertical-align: middle;"><textarea class="form-control" rows="1" name="noted[]">{{ @$ClientsDebt[4]->noted }}</textarea></td>
                                                    <td>
                                                        <input type="text" name="company[]"
                                                            id="company"
                                                            class="form-control @error('company') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[4]->company }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="amount_aproval[]"
                                                            id="amount_aproval"
                                                            class="form-control @error('amount_aproval') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[4]->amount_aproval }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="balance[]"
                                                            id="balance"
                                                            class="form-control @error('balance') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[4]->balance }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="inst_ending[]"
                                                            id="inst_ending"
                                                            class="form-control @error('inst_ending') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[4]->inst_ending }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="monthly_payment[]"
                                                            id="monthly_payment"
                                                            class="form-control @error('monthly_payment') is-invalid @enderror numeric"
                                                            value="{{ @$ClientsDebt[4]->monthly_payment }}">
                                                    </td>
                                                  </tr>
                                                                                              
                                                </table>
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
                        <!-- /.tab-content -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    
@endsection
@section('scripts')
    @if($loan->status=='active')
        <script>
            $("#interest_waived_amount").val("{{$interest_outstanding}}")
        </script>
    @endif
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                loan_officer_id: '{{old('loan_officer_id',$loan->loan_officer_id)}}',
                rescheduled_on_date: '{{old('rescheduled_on_date',date('Y-m-d'))}}',
                rescheduled_from_date: '{{old('rescheduled_from_date')}}',
                rescheduled_first_payment_date: '{{old('rescheduled_first_payment_date')}}',
                reschedule_on: 'outstanding_principal',
                payment_type_id: '{{old('payment_type_id',1)}}',
                rescheduled_notes: '',
                reschedule_enable_grace_periods: false,
                reschedule_adjust_loan_interest_rate: false,
                reschedule_add_extra_installments: false,
                reschedule_first_payment_date: false,
                reschedule_grace_on_principal_paid: '',
                reschedule_grace_on_interest_paid: '',
                reschedule_grace_on_interest_charged: '',
                reschedule_interest_rate: '',
                reschedule_extra_installments: '',
                client_id: '{{old('client_id',$loan->client_id)}}',
                total_amount: 0,
                principal: 0,
                fees: 0,
                interest: 0,
                penalties: 0,
                penalties_amount: 0,
                notes: "{{old('notes')}}",
                description: '',
                loan_officer: '',
                loan_id: 0,
                TotalRequiredToWrite: 0,
                TotalRequiredToClose: 0,
            },
            created:function(){
                this.AmountDue();
                this.AmountWriteOff();
            },
            methods: {                
                AmountDue() {
                    if (this.client_id != "") {
                    //     axios.get('getAmountDue/'+this.client_id)
                    //  .then((response)=>{                      
                    //    this.total_amount = response.data;
                    //  });
                     axios.get('show/getTotalRequiredToClose_detail/'+this.client_id)
                     .then((response)=>{                      
                       console.log(this.principal);
                       this.principal = response.data["principal"];
                       this.loan_officer = response.data["loan_officer"];
                       this.fees = response.data["fees"];
                       this.interest = response.data["interest"];
                       this.penalties = response.data["penalties"];
                       this.TotalRequiredToClose = response.data["total_outstanding"];
                       this.loan_id = response.data["loan_id"];
                     });
                    }
                },
                AmountWriteOff(){
                    if (this.client_id != "") {                    
                     axios.get('show/getTotalRequiredToWritenoff_detail/'+this.client_id)
                     .then((response)=>{                      
                       console.log(this.principal);
                       this.principal = response.data["principal"];
                       this.loan_officer = response.data["loan_officer"];
                       this.fees = response.data["fees"];
                       this.interest = response.data["interest"];
                       this.penalties = response.data["penalties"];
                       this.TotalRequiredToWrite = response.data["total_outstanding"];
                       this.loan_id = response.data["loan_id"];
                     });
                    }
                },
            },
        })
    </script>
@endsection
