<?php 
    $loan_officer = json_decode($_GET['loan_officer_id']);
    
    if(count($loan_officer)>1){                
        
        $officer_list = DB::table('users')
                ->join('loans','loans.loan_officer_id','users.id')
                ->where('users.branch_id',auth::user()->branch_id)
                ->whereIn('loans.loan_officer_id',json_decode($_GET['loan_officer_id']))              
                ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                ->distinct()->get();
    }else{
        $officer_list = DB::table('users')
            ->join('loans','loans.loan_officer_id','users.id')
            ->where('users.branch_id',auth::user()->branch_id)
                ->where('loans.status','active')                
                ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                ->distinct()->get();
    }

    
?>
    <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
    ?>
<table style="width:100%;padding:10px;">    
    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
        <td>   
            <table style="width:100%;">
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Khmer OS Content';">
                    <td colspan="10" style="font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;">
                        របាយការណ៍ បញ្ចេញឥណទាន                  
                    </td>
                </tr>                                        
               
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td colspan="10" style="text-align:left;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">                                    
                        <span style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                    </td>
                </tr>
            </table>     
        <?php 
            
            foreach($officer_list as $offi){

                $start_date = $_GET['start_date'];
                $end_date = $_GET['end_date'];
                $branch_id = $_GET['branch_id'];                
                $loan_product_id = $_GET['loan_product_id'];
                $loan_officer_id = $offi->id;
                $currency_id = $_GET['currency_id'];

                $data = Loan::with("repayment_schedules")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("funds", "loans.fund_id", "funds.id")
                ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")                                    
                //->where('loans.currency_id',$_GET['currency_id'])
                ->whereBetween('loans.disbursed_on_date', [$start_date, $end_date])
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                    })
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                        $query->where('loans.loan_officer_id', $loan_officer_id);
                    })
                    ->when($currency_id, function ($query) use ($currency_id) {
                        if($currency_id!='All'){
                            $query->where('loans.currency_id', $currency_id);
                        }
                    })
                    ->when($loan_product_id, function ($query) use ($loan_product_id) {
                        $query->where('loans.loan_product_id', $loan_product_id);
                    })                                        
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                right(loans.account_number,8) as account_number,
                loans.disbursement_charges,
                clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.expected_maturity_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.repayment_frequency,loans.currency_id,loans.repayment_frequency_type")
                ->get();
                
                ?>      
                            
                    <table style="width:100%">
                        <thead>                                                         
                            <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>                                       
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.mobile',1)}}</th>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">គណនី</td>
                                <!-- <th >{{trans_choice('loan::general.loan',1)}}#</th> -->
                                
                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{trans_choice('loan::general.product',1)}}</th> -->
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.disbursed',1)}}</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">បរិច្ឆេទផុតកំណត់</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">រូបិយប័ណ្ណ</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.principal',1)}}</th>
                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th> -->
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.fee',2)}}</th>
                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th> -->
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;text-align:center">ទឹកប្រាក់អតិថិជនទទួលបានសរុប</th>                            
                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.purpose',1) }}</th> -->
                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.status',1) }}</th> -->
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;text-align:center">ផ្សេងៗ</th>        
                            </tr>
                            <tr>
                                <td  colspan="10" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                    <span style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ strtoupper($offi->name) }}</span>                                      
                                </td>
                            </tr>
                        </thead>
                        

                                    <tbody>                                    
                                    <?php   
                                        
                                        $total_principal= 0;
                                        $total_principal_outstanding = 0;
                                        $total_principal_overdue = 0;
                                        $total_interest = 0;
                                        $total_interest_outstanding = 0;
                                        $total_interest_overdue = 0;
                                        $total_fees = 0;
                                        $total_fees_outstanding = 0;
                                        $total_fees_overdue = 0;
                                        $total_penalties = 0;
                                        $total_penalties_outstanding = 0;
                                        $total_penalties_overdue = 0;
                                        $total_arrears_amount = 0;
                                        $i=1;
                                        $disbursement_charges = 0;
                                        ?>
                                    @foreach($data as $key)
                                        <?php
                                        
                                        $total_principal = $total_principal + $key->repayment_schedules->sum('principal');
                                        $total_interest = $total_interest + $key->repayment_schedules->sum('interest');
                                        $total_fees = $total_fees + $key->repayment_schedules->sum('fees');
                                        $total_penalties = $total_penalties + $key->repayment_schedules->sum('penalties');
                                        $principal_outstanding = $key->repayment_schedules->sum('principal') - $key->repayment_schedules->sum('principal_written_off_derived') - $key->repayment_schedules->sum('principal_repaid_derived');
                                        $interest_outstanding = $key->repayment_schedules->sum('interest') - $key->repayment_schedules->sum('interest_waived_derived') - $key->repayment_schedules->sum('interest_repaid_derived') - $key->repayment_schedules->sum('interest_written_off_derived');
                                        $fees_outstanding = $key->repayment_schedules->sum('fees') + $key->disbursement_charges - $key->repayment_schedules->sum('fees_waived_derived') - $key->repayment_schedules->sum('fees_repaid_derived') + $key->disbursement_charges - $key->repayment_schedules->sum('fees_written_off_derived');
                                        $penalties_outstanding = $key->repayment_schedules->sum('penalties') - $key->repayment_schedules->sum('penalties_waived_derived') - $key->repayment_schedules->sum('penalties_repaid_derived') - $key->repayment_schedules->sum('penalties_written_off_derived');
                                        $total_principal_outstanding = $total_principal_outstanding + $principal_outstanding;
                                        $total_interest_outstanding = $total_interest_outstanding + $interest_outstanding;
                                        $total_fees_outstanding = $total_fees_outstanding + $fees_outstanding;
                                        $total_penalties_outstanding = $total_penalties_outstanding + $penalties_outstanding;
                                        //arrears
                                        $principal_overdue = 0;
                                        $interest_overdue = 0;
                                        $fees_overdue = 0;
                                        $penalties_overdue = 0;
                                        $arrears_days = 0;
                                        $past_schedules = $key->repayment_schedules->sortByDesc('due_date')->where('due_date', '<', date("Y-m-d"))->count();
                                        $trp = 0;
                                        $disbursement_charges=$disbursement_charges + $key->disbursement_charges;
                                        $arrears_last_schedule = $key->repayment_schedules->sortByDesc('due_date')->where('due_date', '<', date("Y-m-d"))->where('total_due', '>', 0)->first();
                                        if (!empty($arrears_last_schedule)) {
                                            $overdue_schedules = $key->repayment_schedules->where('due_date', '<=', $arrears_last_schedule->due_date);

                                            $principal_overdue = $overdue_schedules->sum('principal') - $overdue_schedules->sum('principal_written_off_derived') - $overdue_schedules->sum('principal_repaid_derived');
                                            $interest_overdue = $overdue_schedules->sum('interest') - $overdue_schedules->sum('interest_written_off_derived') - $overdue_schedules->sum('interest_repaid_derived') - $overdue_schedules->sum('interest_waived_derived');
                                            $fees_overdue = $overdue_schedules->sum('fees') - $overdue_schedules->sum('fees_written_off_derived') - $overdue_schedules->sum('fees_repaid_derived') - $overdue_schedules->sum('fees_waived_derived');
                                            $penalties_overdue = $overdue_schedules->sum('penalties') - $overdue_schedules->sum('penalties_written_off_derived') - $overdue_schedules->sum('penalties_repaid_derived') - $overdue_schedules->sum('penalties_waived_derived');

                                            $total_principal_overdue = $total_principal_overdue + $principal_overdue;
                                            $total_interest_overdue = $total_interest_overdue + $interest_overdue;
                                            $total_fees_overdue = $total_fees_overdue + $fees_overdue;
                                            $total_penalties_overdue = $total_penalties_overdue + $penalties_overdue;
                                            $arrears_days = $arrears_days + \Illuminate\Support\Carbon::today()->diffInDays(\Illuminate\Support\Carbon::parse($overdue_schedules->sortBy('due_date')->first()->due_date));

                                        }
                                        $total_overdue = $principal_overdue + $interest_overdue + $fees_overdue + $penalties_overdue;
                                        $balance = $principal_outstanding + $interest_outstanding + $penalties_outstanding + $fees_outstanding;
                                    
                                        ?>
                                        <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++}}</td>                                       
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                                                {{$key->client}}
                                            </td>
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->mobile }}</td>
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->account_number }}</td>
                                            <!-- <td>{{ $key->id }}</td> -->
                                            <!-- <td style="margin:0;padding:5px;">{{ $key->loan_product }}</td> -->
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->disbursed_on_date }}</td>
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $key->expected_maturity_date }}</td>
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ get_currency(2)->code }}</td>
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ number_format(round($key->repayment_schedules->sum('principal'),-2),0) }}</td>
                                            <!-- <td style="margin:0;padding:5px;">{{ number_format($key->repayment_schedules->sum('interest'),2) }}</td> -->
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;text-align:center">{{ number_format(round($key->disbursement_charges,-2),0) }}</td>
                                            <!-- <td style="margin:0;padding:5px;">{{ number_format($key->repayment_schedules->sum('penalties'),2) }}</td> -->
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;text-align:center">{{ number_format(round($key->repayment_schedules->sum('principal')-$key->disbursement_charges,-2),0) }}</td>
                                        
                                            <!-- <td style="margin:0;padding:5px;">{{ $key->loan_purpose }}</td> -->
                                            <!-- <td style="margin:0;padding:5px;">
                                                @if($key->status=='active')
                                                    {{trans_choice('loan::general.active',1)}}
                                                @endif
                                                @if($key->status=='closed')
                                                    {{trans_choice('loan::general.closed',1)}}
                                                @endif
                                                @if($key->status=='rescheduled')
                                                    {{trans_choice('loan::general.rescheduled',1)}}
                                                @endif
                                                @if($key->status=='written_off')
                                                    {{trans_choice('loan::general.written_off',1)}}
                                                @endif
                                            </td> -->
                                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                        </tr>
                                    @endforeach
                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="7" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format(round($total_principal,0),0)}}</td>
                                        <!-- <td style="margin:0;padding:5px;">{{number_format($total_interest,2)}}</td> -->
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format(round($disbursement_charges,-2),0)}}</td>
                                        <!-- <td style="margin:0;padding:5px;">{{number_format($total_penalties,2)}}</td> -->
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format(round($total_principal-$disbursement_charges,-2),0)}}</td>
                                        <!-- <td colspan="3" style="margin:0;padding:5px;"></td> -->
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                    </tr>
                    </table>
                <?php }?>
        
        </td>
    </tr>               

</table>  