@extends('core::layouts.master')
@section('title')
    {{trans_choice('dashboard::general.dashboard',1)}}
@endsection
@section('styles')
    <style>
        .trash-item {
            position: absolute;
            bottom: 0;
            right: 20px;
            display: none;
        }

        .grid-stack-item-content:hover .trash-item {
            display: block;
            position: absolute;
            bottom: 0;
            right: 20px;
        }
    </style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>{{trans_choice('dashboard::general.dashboard',1)}}</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active"><a href="{{url('dashboard')}}">{{trans_choice('dashboard::general.dashboard',1)}}</a></li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div id="app">
            <div class="row">
               
                <!-- <div class="col-md-12">
                    <button data-toggle="modal" data-target="#add_widget"
                            class="btn btn-info margin float-right">
                        {{trans_choice('core::general.add',1)}}  {{trans_choice('dashboard::general.widget',1)}}
                    </button>
                    <div class="modal fade" id="add_widget">
                        <div class="modal-dialog">
                            <form method="post" action="{{ url('dashboard/store_widget') }}"
                                  enctype="multipart/form-data">
                                {{csrf_field()}}
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">{{trans_choice('core::general.add',1)}}  {{trans_choice('dashboard::general.widget',1)}}</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="widget_id"
                                                   class="control-label">{{trans_choice('dashboard::general.widget',1)}}</label>
                                            <select class="form-control" name="widget_id" id="widget_id" required>
                                                <option value=""></option>
                                                @foreach($available_widgets as $key=>$value)
                                                    <option value="{{$key}}">{{$value["name"]}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default pull-left"
                                                data-dismiss="modal">{{trans_choice('core::general.close',1)}} </button>
                                        <button type="submit"
                                                class="btn btn-primary">{{trans_choice('core::general.save',1)}} </button>
                                    </div>
                                </div>
                            </form>
                           
                        </div>
                       
                    </div>
                </div> -->
                
            </div>
            <div class="row">
                <div class="grid-stack-item loan_statistics">
                    <div class="grid-stack-item-content">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-green elevation-1">
                                        <i class="fas fa-money-bill"></i>
                                    </span>

                                    <div class="info-box-content">
                                        <span class="info-box-text">ទឹកប្រាក់បញ្ចេញ (រៀល)</span>
                                        <?php 
                                         $assignBranchIds = DB::table('assign_branch')
                                         ->where('user_id', Auth::user()->id)
                                         ->pluck('branch_id')
                                         ->toArray();
                                         
                            
                                        ?>
                                        <span class="info-box-number">
                                            @if(Auth::user()->roles[0]->id!=5)

                                                {{number_format(\Modules\Loan\Entities\Loan::where('status','active')
                                                    ->whereIn('loans.branch_id',$assignBranchIds)
                                                    ->where('loans.currency_id',2)
                                                    ->whereBetween('loans.disbursed_on_date', [ date('Y-m-01'), date('Y-m-d')])
                                                    ->sum('principal'))
                                                }}
                                               

                                            @else
                                                {{number_format(\Modules\Loan\Entities\Loan::where('status','active')
                                                    ->where('loans.branch_id',auth::user()->branch_id)
                                                    ->where('loans.currency_id',2)
                                                    ->where('loans.loan_officer_id',Auth::user()->id)
                                                    ->whereBetween('loans.disbursed_on_date', [ date('Y-m-01'), date('Y-m-d')])
                                                    ->sum('principal'))
                                                }}
                                                
                                            @endif
                                            </span>
                                    </div>
                                    <!-- /.info-box-content -->
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-green elevation-1">
                                        <i class="fas fa-dollar-sign"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">ទឹកប្រាក់បានប្រមូល (រៀល)</span>
                                        <span class="info-box-number">
                                            @if(Auth::user()->roles[0]->id!=5)

                                                {{number_format(\Modules\Loan\Entities\LoanTransaction::join('loans','loans.id','loan_transactions.loan_id')->whereBetween('loan_transactions.submitted_on', [ date('Y-m-01'), date('Y-m-d')])->where('reversed',0)->whereIn('loans.branch_id',$assignBranchIds)->where('loans.currency_id',2)->whereIn('loan_transaction_type_id',[2,5,8])->sum('amount'))}}
                                            @else
                                            {{number_format(\Modules\Loan\Entities\LoanTransaction::join('loans','loans.id','loan_transactions.loan_id')
                                                ->where('loans.loan_officer_id',Auth::user()->id)
                                                ->whereBetween('loan_transactions.submitted_on', [ date('Y-m-01'), date('Y-m-d')])->where('reversed',0)->where('loans.branch_id',auth::user()->branch_id)->where('loans.currency_id',2)->whereIn('loan_transaction_type_id',[2,5,8])->sum('amount'))}}
                                            @endif
                                        </span>
                                    </div>
                                    <!-- /.info-box-content -->
                                </div>
                            </div>
                            <?php
                            use Modules\Loan\Entities\Loan;
                            $total_principal = 0;
                            $total_principal_waived = 0;
                            $total_principal_paid = 0;
                            $total_principal_written_off = 0;
                            $total_principal_outstanding = 0;
                            $total_principal_overdue = 0;
                            $total_interest = 0;
                            $total_interest_waived = 0;
                            $total_interest_paid = 0;
                            $total_interest_written_off = 0;
                            $total_interest_outstanding = 0;
                            $total_interest_overdue = 0;
                            $total_fees = 0;
                            $total_fees_waived = 0;
                            $total_fees_paid = 0;
                            $total_fees_written_off = 0;
                            $total_fees_outstanding = 0;
                            $total_fees_overdue = 0;
                            $total_penalties = 0;
                            $total_penalties_waived = 0;
                            $total_penalties_paid = 0;
                            $total_penalties_written_off = 0;
                            $total_penalties_outstanding = 0;
                            $total_penalties_overdue = 0;
                            $total_arrears_amount = 0;
                       
                            $loans_list = Loan::with('repayment_schedules')->where('branch_id',Auth::user()->branch_id)->where('status','active')->get();

                            foreach ($loans_list as $loan) {
                            
                                $total_principal = $total_principal + $loan->repayment_schedules->sum('principal');
                                $total_principal_paid = $total_principal_paid + $loan->repayment_schedules->sum('principal_repaid_derived');
                                $total_principal_written_off = $total_principal_written_off + $loan->repayment_schedules->sum('principal_written_off_derived');
                                $total_interest = $total_interest + $loan->repayment_schedules->sum('interest');
                                $total_interest_waived = $total_interest_waived + $loan->repayment_schedules->sum('interest_waived_derived');
                                $total_interest_paid = $total_interest_paid + $loan->repayment_schedules->sum('interest_repaid_derived');
                                $total_interest_written_off = $total_interest_written_off + $loan->repayment_schedules->sum('interest_written_off_derived');
                                $total_fees = $total_fees + $loan->repayment_schedules->sum('fees') + $loan->disbursement_charges;
                                $total_fees_waived = $total_fees_waived + $loan->repayment_schedules->sum('fees_waived_derived');
                                $total_fees_paid = $total_fees_paid + $loan->repayment_schedules->sum('fees_repaid_derived') + $loan->disbursement_charges;
                                $total_fees_written_off = $total_fees_written_off + $loan->repayment_schedules->sum('fees_written_off_derived');

                                $total_penalties = $total_penalties + $loan->repayment_schedules->sum('penalties');
                                $total_penalties_waived = $total_penalties_waived + $loan->repayment_schedules->sum('penalties_waived_derived');
                                $total_penalties_paid = $total_penalties_paid + $loan->repayment_schedules->sum('penalties_repaid_derived');
                                $total_penalties_written_off = $total_penalties_written_off + $loan->repayment_schedules->sum('penalties_written_off_derived');
                                //arrears
                                $arrears_last_schedule = $loan->repayment_schedules->sortByDesc('due_date')->where('due_date', '<', date("Y-m-d"))->where('total_due', '>', 0)->first();
                                if (!empty($arrears_last_schedule)) {
                                    $overdue_schedules = $loan->repayment_schedules->where('due_date', '<=', $arrears_last_schedule->due_date);
                                    $total_principal_overdue = $total_principal_overdue + $overdue_schedules->sum('principal') - $overdue_schedules->sum('principal_written_off_derived') - $overdue_schedules->sum('principal_repaid_derived');
                                    $total_interest_overdue = $total_interest_overdue + $overdue_schedules->sum('interest') - $overdue_schedules->sum('interest_written_off_derived') - $overdue_schedules->sum('interest_repaid_derived') - $overdue_schedules->sum('interest_waived_derived');
                                    $total_fees_overdue = $total_fees_overdue + $overdue_schedules->sum('fees') - $overdue_schedules->sum('fees_written_off_derived') - $overdue_schedules->sum('fees_repaid_derived') - $overdue_schedules->sum('fees_waived_derived');
                                    $total_penalties_overdue = $total_penalties_overdue + $overdue_schedules->sum('penalties') - $overdue_schedules->sum('penalties_written_off_derived') - $overdue_schedules->sum('penalties_repaid_derived') - $overdue_schedules->sum('penalties_waived_derived');
                                }
                            }
                            $total_principal_outstanding = $total_principal - $total_principal_waived - $total_principal_paid - $total_principal_written_off;
                            $total_interest_outstanding = $total_interest - $total_interest_waived - $total_interest_paid - $total_interest_written_off;
                            $total_fees_outstanding = $total_fees - $total_fees_waived - $total_fees_paid - $total_fees_written_off;
                            $total_penalties_outstanding = $total_penalties - $total_penalties_waived - $total_penalties_paid - $total_penalties_written_off;
                            // $total_balance = $total_principal_outstanding + $total_interest_outstanding + $total_fees_outstanding + $total_penalties_outstanding;
                            $total_arrears_amount = $total_principal_overdue + $total_interest_overdue + $total_fees_overdue + $total_penalties_overdue;
                            $total_balance = $total_principal_outstanding;
                            ?>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-yellow elevation-1">
                                        <i class="fas fa-money-bill"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">ទឹកប្រាក់ក្នុងដៃអតិថិជន (រៀល)</span>
                                        <span class="info-box-number">{{number_format($total_balance)}}</span>
                                    </div>
                                    <!-- /.info-box-content -->
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-red elevation-1">
                                        <i class="fas fa-minus"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">ទឹកប្រាក់យឺត (រៀល)</span>
                                        <span class="info-box-number">{{number_format($total_arrears_amount)}}</span>
                                    </div>
                                    <!-- /.info-box-content -->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
              
            </div>
        </div>
    </section>
@endsection
<!-- @section('scripts')

    <script>
        var grid = GridStack.init();
        grid.on('change', function (event, items) {
            let data = [];
            if (items) {
                items.forEach(function (item, index) {
                    data[index] = {
                        "id": item.id,
                        "x": item.x,
                        "y": item.y,
                        "width": item.w,
                        "height": item.h
                    };
                });
            }
            axios.post('{{url('dashboard/update_widget_positions')}}', {
                widgets: data,
                _token: '{{csrf_token()}}'
            }).then(function (response) {
                //toastr.success("{{trans_choice("dashboard::general.successfully_rearranged", 1)}}");
            }).catch(function (error) {
                toastr.warning("{{trans_choice("dashboard::general.failed_rearrange", 1)}}");
            });
        });
    </script>
@endsection -->
