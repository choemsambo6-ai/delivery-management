<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="{{ asset('themes/adminlte/css/adminlte.css') }}" type="text/css">
        <link rel="stylesheet" href="{{ asset('themes/adminlte/css/custom.css') }}" type="text/css"/>
        <link rel="preload" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer"></noscript>
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">   
        <?php 
            use KhmerDateTime\KhmerDateTime;
                if($_GET['start_date'] == $_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }else if($_GET['start_date'] != $_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }else{
                    $dateTime = KhmerDateTime::parse(NOW());
                }
            use Modules\Loan\Entities\Loan;
            $i=1;
        ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 100%;          
            margin: auto;
            background: rgb(204,204,204); 
            padding:10px;
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
            margin-bottom: 5;
            margin-left: 5;
            margin-right: 5;
            margin-top:5;   
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 5;
            margin-right: 5;
            margin-top:5;            
            font-family: Battambang,'Roboto', sans-serif !important; 

            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                   

                }
            /* ... the rest of the rules ... */
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            }  
            th {
                white-space: nowrap;
            }  
            .pagebreak {page-break-after: always;}   
    </style>
    </head>
    <body>
        <?php 
            if($loan_officer_id_array==null){                               
                $loan_officer_id_arrays = '';
            }else{
                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
            }
            $repayment_frequency_type_id  = @$_GET['repayment_frequency_type_id'];
        ?>
            <page size="A4 landscape" style="padding:10px;">  
        @if(!empty($start_date))
        <?php 
            if(is_array(json_decode($loan_officer_id_arrays))==true)
            {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')    
                ->where('loans.branch_id',Auth::user()->branch_id) 
                ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                    $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                })    
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                ->distinct()->get();
            }
            else {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')
                ->where('loans.branch_id',Auth::user()->branch_id) 
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                ->distinct()->get();
            }
        ?>   
                <table style="width:100%;padding:10px;">    
                    <tr>
                        <td>   
                            <table style="width:100%;">
                                <tr style="margin-top:-10px;">
                                    <td colspan="13" style="text-align:center;">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                            {{$company_name}}
                                        </span>
                                    </td>                               
                                </tr>
                                <tr style="margin-top:-10px;">
                                    <td colspan="13" style="text-align:center;">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                            {{$company_name_eng}}
                                        </span>
                                    </td>                               
                                </tr>
                                
                              
                                <tr>
                                    <td colspan="13" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        របាយការណ៍ បញ្ចេញឥណទាន                  
                                    </td>
                                </tr>                                         
                                <tr>
                                    <td colspan="13">   
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;border-radius: 10px;margin-top:-100px;"/>                                        
                                        @endif 
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        @if($_GET['start_date']!=$_GET['end_date'])
                                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                                @elseif($_GET['start_date']==$_GET['end_date'])
                                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                                @else
                                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                                @endif
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                    </td>
                                </tr>
                            </table>     
                        <?php 
                            
                            foreach($officer_list as $offi){
                                $start_date = $_GET['start_date'];
                                $end_date = $_GET['end_date'];
                                $branch_id = $_GET['branch_id'];             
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
                                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                                loans.disbursement_charges,
                                right(loans.account_number,8) as account_number,
                                clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.expected_maturity_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.repayment_frequency,loans.currency_id,loans.repayment_frequency_type")
                                ->get();
                                
                                ?>   
                                <tr>
                                    <td colspan="11" style="margin-top:-15px;"> 
                                        <span style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                   
                                    </td>                                                            
                                </tr>   
                                    <table style="width:100%">
                                        <thead>                                                         
                                            <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <th style="border-right:1px solid;padding:5px;text-align:center">ល.រ</th>                                       
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">{{trans_choice('client::general.client',1)}}</th>
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">{{trans_choice('core::general.mobile',1)}}</th>
                                                <td style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">គណនី</td>
                                                <!-- <th >{{trans_choice('loan::general.loan',1)}}#</th> -->
                                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{trans_choice('loan::general.product',1)}}</th> -->
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">{{trans_choice('loan::general.disbursed',1)}}</th>
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">បរិច្ឆេទផុតកំណត់</th>
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">រូបិយប័ណ្ណ</th>
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">{{trans_choice('loan::general.principal',1)}}</th>
                                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th> -->
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">{{trans_choice('loan::general.fee',2)}}</th>
                                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th> -->
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;text-align:center">ទឹកប្រាក់អតិថិជនទទួលបានសរុប</th>                            
                                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.purpose',1) }}</th> -->
                                                <!-- <th style="border-right:1px solid;padding:5px;white-space: nowrap;">{{ trans_choice('loan::general.status',1) }}</th> -->
                                                <th style="border-right:1px solid;padding:5px;white-space: nowrap;width:200px;text-align:center">ផ្សេងៗ</th>        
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
                                                            <td style="margin:0;padding:5px;text-align:center;;border-right:1px solid;">{{ $i++}}</td>                                       
                                                            <td style="margin:0;padding:5px;border-right:1px solid;">
                                                                {{$key->client}}
                                                            </td>
                                                            <td style="margin:0;padding:5px;border-right:1px solid;">{{ $key->mobile }}</td>
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->account_number }}</td>
                                                            <!-- <td>{{ $key->id }}</td> -->
                                                            <!-- <td style="margin:0;padding:5px;">{{ $key->loan_product }}</td> -->
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->disbursed_on_date }}</td>
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ $key->expected_maturity_date }}</td>
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ get_currency(2)->code }}</td>
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:right">{{ number_format(round($key->repayment_schedules->sum('principal'),-2),0) }}</td>
                                                            <!-- <td style="margin:0;padding:5px;">{{ number_format($key->repayment_schedules->sum('interest'),2) }}</td> -->
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ number_format(round($key->disbursement_charges,-2),0) }}</td>
                                                            <!-- <td style="margin:0;padding:5px;">{{ number_format($key->repayment_schedules->sum('penalties'),2) }}</td> -->
                                                            <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{ number_format(round($key->repayment_schedules->sum('principal')-$key->disbursement_charges,-2),0) }}</td>
                                                        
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
                                                            <td></td>
                                                        </tr>
                                                    @endforeach
                                                    <tr style="border:1px solid;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td colspan="7" style="margin:0;padding:5px;border-right:1px solid;text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:right">{{number_format(round($total_principal,0),0)}}</td>
                                                        <!-- <td style="margin:0;padding:5px;">{{number_format($total_interest,2)}}</td> -->
                                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:right">{{number_format(round($disbursement_charges,-2),0)}}</td>
                                                        <!-- <td style="margin:0;padding:5px;">{{number_format($total_penalties,2)}}</td> -->
                                                        <td style="margin:0;padding:5px;border-right:1px solid;text-align:center">{{number_format(round($total_principal-$disbursement_charges,-2),0)}}</td>
                                                        <!-- <td colspan="3" style="margin:0;padding:5px;"></td> -->
                                                        <td></td>
                                                    </tr>
                                    </table>
                                <?php }?>
                      
                        </td>
                    </tr>               
                    <tr>
                        <td>
                            <table style="text-align:center;width:100%" >
                                <tr>
                                    <td style="width:25%" align="center">
                                        <div>
                                            <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:16px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២...
                                        </div>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">គណនេយ្យករ</h6>
                                                
                                                <div style="padding-top: 60px;;font-size:16px;">......................</div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>  
                @endif          
            </page>
    </body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        $( document ).ready(function() {

            window.print();
            window.onafterprint = function() {
                // var url = "{{ route('accounting.end_off_days.print_fees') }}";
                // window.location.href=url;
            };
            
        });
    </script>
</html>
